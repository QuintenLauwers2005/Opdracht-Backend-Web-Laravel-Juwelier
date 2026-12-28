<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use PragmaRX\Google2FA\Google2FA;

/*
|--------------------------------------------------------------------------
| Tweestapsverificatie
|--------------------------------------------------------------------------
*/

/**
 * Gebruiker met 2FA aan, zoals na het instellen via het profiel.
 */
function userWithTwoFactor(array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->forceFill([
        'two_factor_secret' => app(Google2FA::class)->generateSecretKey(32),
        'two_factor_recovery_codes' => ['aaaaa-bbbbb', 'ccccc-ddddd'],
        'two_factor_confirmed_at' => now(),
    ])->save();

    return $user;
}

function currentCode(User $user): string
{
    return app(Google2FA::class)->getCurrentOtp($user->two_factor_secret);
}

test('two factor can be enabled with a code from the app', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/profiel/tweestapsverificatie')
        ->assertOk()
        ->assertSee('<svg', false);

    $secret = session('two_factor.pending_secret');
    expect($secret)->not->toBeNull();

    $this->actingAs($user)
        ->post('/profiel/tweestapsverificatie', ['code' => app(Google2FA::class)->getCurrentOtp($secret)])
        ->assertRedirect('/profiel/tweestapsverificatie')
        ->assertSessionHas('two_factor.recovery_codes');

    $user->refresh();
    expect($user->hasTwoFactorEnabled())->toBeTrue()
        ->and($user->two_factor_recovery_codes)->toHaveCount(8);
});

test('two factor is not enabled with a wrong code', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/profiel/tweestapsverificatie');
    $this->actingAs($user)
        ->post('/profiel/tweestapsverificatie', ['code' => '000000'])
        ->assertSessionHasErrors('code');

    expect($user->refresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('the secret is stored encrypted in the database', function () {
    $user = userWithTwoFactor();

    $raw = DB::table('users')->where('id', $user->id)->value('two_factor_secret');

    expect($raw)->not->toBe($user->two_factor_secret);
});

test('login with two factor asks for a code before logging in', function () {
    $user = userWithTwoFactor();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('two-factor.challenge'));

    $this->assertGuest();

    $this->post('/tweestapsverificatie', ['code' => currentCode($user)])
        ->assertRedirect(route('home', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('a wrong two factor code does not log in', function () {
    $user = userWithTwoFactor();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post('/tweestapsverificatie', ['code' => '123456'])
        ->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('a two factor code cannot be used twice', function () {
    $user = userWithTwoFactor();
    $code = currentCode($user);

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post('/tweestapsverificatie', ['code' => $code]);
    $this->assertAuthenticatedAs($user);

    $this->post('/logout');

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post('/tweestapsverificatie', ['code' => $code])
        ->assertSessionHasErrors('code');
    $this->assertGuest();
});

test('a recovery code works exactly once', function () {
    $user = userWithTwoFactor();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post('/tweestapsverificatie', ['recovery_code' => 'aaaaa-bbbbb']);
    $this->assertAuthenticatedAs($user);

    expect($user->refresh()->two_factor_recovery_codes)->toBe(['ccccc-ddddd']);
});

test('the challenge page cannot be used without entering the password first', function () {
    $this->get('/tweestapsverificatie')->assertRedirect(route('login'));
    $this->post('/tweestapsverificatie', ['code' => '123456'])->assertRedirect(route('login'));
    $this->assertGuest();
});

test('disabling two factor requires the password', function () {
    $user = userWithTwoFactor();

    $this->actingAs($user)
        ->delete('/profiel/tweestapsverificatie', ['password' => 'fout'])
        ->assertSessionHasErrorsIn('disable', 'password');
    expect($user->refresh()->hasTwoFactorEnabled())->toBeTrue();

    $this->actingAs($user)
        ->delete('/profiel/tweestapsverificatie', ['password' => 'password']);
    expect($user->refresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('admins without two factor are sent to the setup page when it is required', function () {
    config(['shop.admin_requires_2fa' => true]);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin/dashboard')
        ->assertRedirect(route('two-factor.show'));
});

test('admins with two factor can use the admin panel when it is required', function () {
    config(['shop.admin_requires_2fa' => true]);
    $admin = userWithTwoFactor();
    $admin->is_admin = true;
    $admin->save();

    $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
});
