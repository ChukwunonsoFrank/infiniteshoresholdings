<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function show_password(Request $request)
    {
        return view('profile.password', [
            'user' => $request->user(),
        ]);
    }

    public function personal(Request $request)
    {
        $user_id = auth()->user()->id;

        User::where('id', $user_id)->update([
            'fullname' => $request->fullname,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'marital_status' => $request->marital_status,
            'country' => $request->country,
            'address' => $request->address
        ]);

        $user = User::where('id', $user_id)->first();
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function password(Request $request)
    {
        $user_id = auth()->user()->id;

        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::where('id', $user_id)->update([
            'password' => Hash::make($request->password),
            'unhashed_password' => $request->password
        ]);

        $user = User::where('id', $user_id)->first();
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function contact(Request $request)
    {
        $user_id = auth()->user()->id;

        User::where('id', $user_id)->update([
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        $user = User::where('id', $user_id)->first();
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function profile_picture(Request $request)
    {
        $request->validate([
            'profile_picture' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ], [
            'profile_picture.required' => 'Please choose an image to upload.',
            'profile_picture.uploaded' => 'The image could not be uploaded. Please choose an image under 4MB.',
            'profile_picture.image' => 'The file must be a valid image (JPEG, JPG or PNG).',
            'profile_picture.mimes' => 'Only JPEG, JPG or PNG images are allowed.',
            'profile_picture.max' => 'The image may not be larger than 4MB.',
        ]);

        $user = $request->user();
        $previous_picture = $user->profile_picture;
        $profile_picture_path = $request->file('profile_picture')->store('profile_picture', 'public');

        if (! $profile_picture_path) {
            return back()->withErrors([
                'profile_picture' => 'We could not save your image. Please try again.',
            ]);
        }

        $user->profile_picture = $profile_picture_path;
        $user->save();

        if ($previous_picture && $previous_picture !== $profile_picture_path) {
            Storage::disk('public')->delete($previous_picture);
        }

        return redirect()->route('profile.edit')->with('message', 'Profile picture updated successfully.');
    }
}
