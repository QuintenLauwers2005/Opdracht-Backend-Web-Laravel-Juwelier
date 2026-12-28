<?php

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\JewelryCategory;
use App\Models\JewelryProduct;
use App\Models\NewsItem;
use App\Models\User;
use App\Support\ErrorNotifier;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Privacy, e-mailverificatie, wachtrij, foto's, SEO en foutmeldingen
|--------------------------------------------------------------------------
*/

// --- Privacy -------------------------------------------------------------

test('the privacy statement is reachable and linked in the footer', function () {
    $this->get('/privacy')->assertOk()->assertSee('Privacyverklaring');
    $this->get('/')->assertSee(route('privacy'));
});

test('a birthday is hidden from other members by default', function () {
    $owner = User::factory()->create(['birthday' => '1990-05-15']);
    $other = User::factory()->create();

    $this->actingAs($other)->get("/profiel/{$owner->id}")
        ->assertOk()
        ->assertDontSee('Verjaardag');
});

test('a birthday is visible to the member and to admins', function () {
    $owner = User::factory()->create(['birthday' => '1990-05-15']);

    $this->actingAs($owner)->get("/profiel/{$owner->id}")->assertSee('Verjaardag');
    $this->actingAs(User::factory()->admin()->create())->get("/profiel/{$owner->id}")->assertSee('Verjaardag');
});

test('members can choose to show their birthday', function () {
    $owner = User::factory()->create(['birthday' => '1990-05-15']);

    $this->actingAs($owner)->put('/profiel', ['show_birthday' => '1'])->assertSessionHasNoErrors();
    expect($owner->refresh()->show_birthday)->toBeTrue();

    $this->actingAs(User::factory()->create())->get("/profiel/{$owner->id}")->assertSee('Verjaardag');
});

test('changing the password does not reset the birthday setting', function () {
    $owner = User::factory()->create(['show_birthday' => true]);

    $this->actingAs($owner)->put('/profiel', [
        'current_password' => 'password',
        'password' => 'nieuw-wachtwoord',
        'password_confirmation' => 'nieuw-wachtwoord',
    ])->assertSessionHasNoErrors();

    expect($owner->refresh()->show_birthday)->toBeTrue();
});

test('old contact messages are pruned after the retention period', function () {
    config(['shop.contact_retention_months' => 24]);

    $old = ContactMessage::create(['name' => 'Oud', 'email' => 'oud@example.com', 'subject' => 'Oud', 'message' => 'Een oud bericht.']);
    $old->forceFill(['created_at' => now()->subMonths(25)])->save();
    $recent = ContactMessage::create(['name' => 'Nieuw', 'email' => 'nieuw@example.com', 'subject' => 'Nieuw', 'message' => 'Een nieuw bericht.']);

    $this->artisan('model:prune', ['--model' => [ContactMessage::class]])->assertSuccessful();

    expect(ContactMessage::find($old->id))->toBeNull()
        ->and(ContactMessage::find($recent->id))->not->toBeNull();
});

// --- E-mailverificatie -----------------------------------------------------

function makeNewsItem(): NewsItem
{
    return NewsItem::create([
        'title' => 'Nieuwe collectie',
        'content' => 'Ontdek onze nieuwe ringen.',
        'image' => 'news/test.jpg',
        'publication_date' => now(),
        'user_id' => User::factory()->admin()->create()->id,
    ]);
}

test('members with an unverified email cannot comment', function () {
    $news = makeNewsItem();
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->post("/nieuws/{$news->id}/reacties", ['content' => 'Mooie collectie!'])
        ->assertRedirect(route('verification.notice'));

    expect($news->comments()->count())->toBe(0);
});

test('members with a verified email can comment', function () {
    $news = makeNewsItem();

    $this->actingAs(User::factory()->create())
        ->post("/nieuws/{$news->id}/reacties", ['content' => 'Mooie collectie!'])
        ->assertRedirect();

    expect($news->comments()->count())->toBe(1);
});

// --- Mail via de wachtrij -------------------------------------------------

test('the contact form queues the notification mail', function () {
    Mail::fake();

    $this->post('/contact', [
        'name' => 'Klant',
        'email' => 'klant@example.com',
        'subject' => 'Vraag',
        'message' => 'Hebben jullie deze ring ook in maat 54?',
    ])->assertSessionHas('success');

    Mail::assertQueued(NewContactMessage::class, function (NewContactMessage $mail) {
        return $mail->hasTo(config('shop.contact_email'))
            && $mail->hasReplyTo('klant@example.com');
    });
});

// --- Foto's -----------------------------------------------------------------

test('uploaded photos are resized and converted to webp', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)->put('/profiel', [
        'profile_photo' => UploadedFile::fake()->image('foto.jpg', 2400, 1600),
    ])->assertSessionHasNoErrors();

    $path = $user->refresh()->profile_photo;
    expect($path)->toEndWith('.webp');
    Storage::disk('public')->assertExists($path);

    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($path));
    expect($width)->toBe(600)->and($height)->toBe(400);
});

// --- SEO ----------------------------------------------------------------------

test('the sitemap lists public pages and products', function () {
    $product = JewelryProduct::create([
        'name' => 'Gouden ring',
        'description' => 'Een ring in 18 karaat goud.',
        'price' => 450,
        'image' => 'products/ring.webp',
        'stock' => 2,
        'jewelry_category_id' => JewelryCategory::create(['name' => 'Ringen'])->id,
    ]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('jewelry.index'), false)
        ->assertSee(route('jewelry.show', $product), false);
});

test('robots.txt blocks everything outside production', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
});

test('the home page has a description and store data for google', function () {
    $this->get('/')
        ->assertSee('<meta name="description"', false)
        ->assertSee('"@type":"JewelryStore"', false)
        ->assertSee(config('shop.store.phone'));
});

test('login and profile pages are not indexed', function () {
    $this->get('/login')->assertSee('<meta name="robots" content="noindex">', false);

    $user = User::factory()->create();
    $this->actingAs($user)->get('/profiel')->assertSee('<meta name="robots" content="noindex">', false);
});

// --- Foutmeldingen per mail ---------------------------------------------------

test('server errors are mailed to the owner at most once per hour', function () {
    config(['shop.error_mail' => true, 'mail.default' => 'array']);
    $transport = app('mail.manager')->mailer('array')->getSymfonyTransport();

    $error = new RuntimeException('Iets ging mis');
    ErrorNotifier::report($error);
    ErrorNotifier::report($error);

    expect($transport->messages())->toHaveCount(1);
});

test('no error mails are sent when disabled', function () {
    config(['shop.error_mail' => false]);
    $transport = app('mail.manager')->mailer('array')->getSymfonyTransport();

    ErrorNotifier::report(new RuntimeException('Iets ging mis'));

    expect($transport->messages())->toHaveCount(0);
});
