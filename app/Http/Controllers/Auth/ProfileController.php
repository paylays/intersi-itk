<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function ProfilePage(): Response
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load(['dosen', 'mahasiswa']);

        return Inertia::render('Auth/EditProfile', [
            'user' => $user,
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            $request->user()->update([
                'password' => Hash::make($request->password),
            ]);

            return back()->with('success', 'Password berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal update password: '.$e->getMessage());
        }
    }

    public function updateAssets(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['nullable', 'image', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:png', 'max:2048'],
        ]);

        $user = $request->user();

        try {
            if ($request->hasFile('photo')) {
                if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                    Storage::disk('public')->delete($user->photo);
                }
                $user->photo = $request->file('photo')->store('user-photos', 'public');
            }

            if ($request->hasFile('signature')) {
                if ($user->signature && Storage::disk('public')->exists($user->signature)) {
                    Storage::disk('public')->delete($user->signature);
                }
                $user->signature = $request->file('signature')->store('user-signatures', 'public');
            }

            $user->save();

            return back()->with('success', 'Profil berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui profil: '.$e->getMessage());
        }
    }

    public function deleteAssets(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->photo) {
            if (Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->update(['photo' => null]);

            return back()->with('success', 'Profil berhasil dihapus.');
        }

        return back()->with('error', 'Gagal menghapus profil');
    }
}
