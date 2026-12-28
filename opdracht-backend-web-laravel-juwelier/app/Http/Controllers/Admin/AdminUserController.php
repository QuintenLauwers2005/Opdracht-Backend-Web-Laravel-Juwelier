<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'is_admin' => 'nullable|boolean',
        ]);

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        // is_admin is niet mass-assignable, daarom expliciet zetten
        $user->is_admin = $request->boolean('is_admin');
        // Door de beheerder aangemaakt: e-mailadres geldt als bevestigd
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Gebruiker aangemaakt!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Gebruiker bijgewerkt!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Je kunt jezelf niet verwijderen!');
        }

        if ($user->isOwner()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'De hoofdadmin kan niet verwijderd worden!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Gebruiker verwijderd!');
    }

    public function toggleAdmin(User $user)
    {
        if ($user->isOwner()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'De hoofdadmin rechten kunnen niet worden aangepast!');
        }

        // Voorkom dat een admin zichzelf per ongeluk buitensluit
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Je kunt je eigen admin-rechten niet aanpassen!');
        }

        $user->is_admin = ! $user->is_admin;
        $user->save();

        $message = $user->is_admin
            ? 'Gebruiker is nu admin!'
            : 'Admin rechten zijn verwijderd!';

        return redirect()->route('admin.users.index')
            ->with('success', $message);
    }
}
