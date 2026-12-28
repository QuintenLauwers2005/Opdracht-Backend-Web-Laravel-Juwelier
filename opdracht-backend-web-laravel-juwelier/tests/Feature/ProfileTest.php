<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

test('profile edit page is displayed', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/profiel')
        ->assertOk();
});

test('profile page of a user is displayed', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profile.show', $user))
        ->assertOk()
        ->assertSee($user->name);
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profiel', [
            'username' => 'nieuwenaam',
            'about_me' => 'Liefhebber van goud.',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.show', $user));

    $user->refresh();

    expect($user->username)->toBe('nieuwenaam');
    expect($user->about_me)->toBe('Liefhebber van goud.');
});

test('password can be changed with the current password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profiel', [
            'current_password' => 'password',
            'password' => 'nieuw-wachtwoord',
            'password_confirmation' => 'nieuw-wachtwoord',
        ])
        ->assertSessionHasNoErrors();

    expect(Hash::check('nieuw-wachtwoord', $user->refresh()->password))->toBeTrue();
});

test('password cannot be changed without the correct current password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profiel', [
            'current_password' => 'fout',
            'password' => 'nieuw-wachtwoord',
            'password_confirmation' => 'nieuw-wachtwoord',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

test('a profile photo can be uploaded', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profiel', [
            'profile_photo' => UploadedFile::fake()->image('foto.jpg'),
        ])
        ->assertSessionHasNoErrors();

    Storage::disk('public')->assertExists($user->refresh()->profile_photo);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->delete('/profiel', [
            'password' => 'password',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from('/profiel')
        ->delete('/profiel', [
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profiel');

    $this->assertNotNull($user->fresh());
});
