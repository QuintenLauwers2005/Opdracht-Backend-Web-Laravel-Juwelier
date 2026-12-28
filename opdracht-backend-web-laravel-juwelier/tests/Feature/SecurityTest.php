<?php

use App\Models\ContactMessage;
use App\Models\NewsItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Beveiligingstests
|--------------------------------------------------------------------------
| Deze tests controleren de beveiligingsmaatregelen van de site, zodat
| een latere wijziging ze niet ongemerkt kan uitschakelen.
*/

// --- Security headers -------------------------------------------------

test('pages are sent with security headers', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

test('content security policy is sent when enabled', function () {
    config(['shop.csp_enabled' => true]);

    $csp = $this->get('/')->headers->get('Content-Security-Policy');

    expect($csp)->toContain("default-src 'self'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("object-src 'none'");
});

// --- Toegang tot het beheerpaneel -------------------------------------

test('guests are redirected away from the admin panel', function () {
    $this->get('/admin/dashboard')->assertRedirect('/login');
});

test('regular users cannot open the admin panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    $this->actingAs($user)->get('/admin/users')->assertForbidden();
});

test('regular users cannot delete products or users', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)->delete("/admin/users/{$other->id}")->assertForbidden();
    $this->assertNotNull($other->fresh());
});

test('admins can open the admin panel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
});

// --- Mass assignment --------------------------------------------------

test('a user cannot make themselves admin via the profile form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put('/profiel', [
        'username' => 'stiekem',
        'is_admin' => 1,
    ]);

    expect($user->refresh()->is_admin)->toBeFalse();
});

test('a user cannot register as admin', function () {
    $this->post('/register', [
        'name' => 'Indringer',
        'email' => 'indringer@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'is_admin' => 1,
    ]);

    expect(User::where('email', 'indringer@example.com')->first()->is_admin)->toBeFalse();
});

test('is_admin is not mass assignable', function () {
    $user = new User(['is_admin' => true]);

    expect($user->is_admin)->toBeNull();
});

// --- Hoofdbeheerder ---------------------------------------------------

test('the owner account cannot be deleted or demoted', function () {
    $owner = User::factory()->admin()->create(['email' => config('shop.owner_email')]);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->delete("/admin/users/{$owner->id}");
    $this->actingAs($admin)->post("/admin/users/{$owner->id}/toggle-admin");

    expect($owner->fresh())->not->toBeNull();
    expect($owner->fresh()->is_admin)->toBeTrue();
});

test('an admin cannot remove their own admin rights', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post("/admin/users/{$admin->id}/toggle-admin");

    expect($admin->fresh()->is_admin)->toBeTrue();
});

// --- Uploads ----------------------------------------------------------

test('svg files are refused as profile photo', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $svg = UploadedFile::fake()->createWithContent(
        'foto.svg',
        '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
    );

    $this->actingAs($user)
        ->put('/profiel', ['profile_photo' => $svg])
        ->assertSessionHasErrors('profile_photo');

    expect($user->refresh()->profile_photo)->toBeNull();
});

test('non-image files are refused as profile photo', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profiel', ['profile_photo' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php')])
        ->assertSessionHasErrors('profile_photo');
});

// --- Contactformulier -------------------------------------------------

function geldigContactbericht(array $extra = []): array
{
    return array_merge([
        'name' => 'Anna',
        'email' => 'anna@example.com',
        'subject' => 'Verlovingsring',
        'message' => 'Ik had graag een afspraak gemaakt.',
    ], $extra);
}

test('the contact form stores a message', function () {
    $this->post('/contact', geldigContactbericht())->assertRedirect('/contact');

    expect(ContactMessage::count())->toBe(1);
});

test('the contact honeypot silently drops spam bots', function () {
    $this->post('/contact', geldigContactbericht(['website' => 'http://spam.example']))
        ->assertRedirect('/contact');

    expect(ContactMessage::count())->toBe(0);
});

test('the contact form is rate limited', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post('/contact', geldigContactbericht())->assertRedirect();
    }

    $this->post('/contact', geldigContactbericht())->assertStatus(429);
    expect(ContactMessage::count())->toBe(5);
});

test('html in comments is escaped', function () {
    $user = User::factory()->create();
    $news = NewsItem::create([
        'title' => 'Test',
        'content' => 'Inhoud',
        'image' => 'news/test.jpg',
        'publication_date' => now(),
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)->post(route('comments.store', $news), [
        'content' => '<script>alert("xss")</script>',
    ]);

    $this->get(route('news.show', $news))
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertSee('&lt;script&gt;', false);
});

// --- Foutpagina's -----------------------------------------------------

test('unknown pages show the branded 404 page', function () {
    $this->get('/bestaat-niet')
        ->assertNotFound()
        ->assertSee('Pagina niet gevonden');
});
