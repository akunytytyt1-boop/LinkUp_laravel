<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Interest;
use App\Models\Profile;
use App\Models\ProfilePhoto;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the specified user's public profile.
     */
    public function show($username)
    {
        $user = \App\Models\User::where('username', $username)
            ->with(['profile.primaryPhoto', 'interests', 'posts' => function($q) {
                $q->latest()->take(5);
            }])
            ->firstOrFail();

        return view('profile.show', compact('user'));
    }

    /**
     * Display the user's profile edit form.
     */
    public function edit(Request $request): View
    {
        // Ambil semua daftar hobi dari database untuk ditampilkan di form
        $interests = Interest::all();
        
        return view('profile.edit', [
            'user' => $request->user(),
            'interests' => $interests,
        ]);
    }

    /**
     * Update the user's dating profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // 1. Validasi Input
        $request->validate([
            'display_name' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'age' => 'nullable|integer|min:17|max:100',
            'location' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'interests' => 'array',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // 2. Simpan Data Teks ke Tabel Profiles
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);
        $profile->display_name = $request->display_name;
        $profile->bio = $request->bio;
        $profile->age = $request->age;
        $profile->location = $request->location;
        $profile->gender = $request->gender;
        $profile->save();

        // 3. Simpan Tag Hobi (Interests)
        if ($request->has('interests')) {
            $user->interests()->sync($request->interests);
        } else {
            $user->interests()->detach();
        }

        // 4. Simpan Foto (Jika user mengunggah foto baru)
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profiles', 'public');
            
            // Hapus foto lama agar penyimpanan server tidak bengkak
            $oldPhoto = $profile->primaryPhoto;
            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto->file_path);
                $oldPhoto->delete();
            }

            ProfilePhoto::create([
                'profile_id' => $profile->id,
                'file_path' => $path,
                'is_primary' => true,
            ]);
        }

        return Redirect::route('profile.show', $user->username)->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}