<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless(in_array($user->role, ['customer','seller'], true), 403);

        return view('pages.profile', compact('user'));
    }

    // Memperbarui informasi profil
    public function update(Request $request)
    {
        $user = $request->user();

        abort_unless(in_array($user->role, ['customer','seller'], true), 403);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
        ]);

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    // Mengubah password
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        abort_unless(in_array($user->role, ['customer','seller'], true), 403);

        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $request->session()->regenerate();

        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }
}
