<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        Auth::user()->update([
            'username' => $request->string('username'),
            'phone' => $request->input('phone'),
            'bio' => $request->input('bio'),
            'email_notifications' => $request->boolean('email_notifications'),
            'chat_notifications' => $request->boolean('chat_notifications'),
            'push_notifications' => $request->boolean('push_notifications'),
        ]);

        return back()->with('status', 'Profile updated successfully!');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
        ]);

        $user = Auth::user();
        $filename = ImageUploader::store($request->file('avatar'), 'avatars', 'avatar_'.$user->id);
        ImageUploader::delete($user->avatar, 'avatars', 'default-avatar.jpg');

        $user->update(['avatar' => $filename]);

        return back()->with('status', 'Avatar updated successfully!');
    }
}
