<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;



class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('admin.users.edit_profile', [
            'user' => $request->user(),
        ]);
    }

public function update(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'nullable|min:6|same:confirm_password',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'phone' => 'nullable',
    ]);

    $user = $request->user();
    $photo = $request->file('photo');

    if ($request->hasFile('photo') && $photo->isValid()) {
        $fileName = $user->id . '_' . time() . '.' . $photo->getClientOriginalExtension();
        $path = public_path('uploads/users');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if ($user->image && File::exists(public_path($user->image))) {
            File::delete(public_path($user->image));
        }

    $manager = new ImageManager(new Driver());
    $image = $manager->read($photo);

    $image->scale(width: 300);

    $image->save($path . '/' . $fileName);

    $user->image = 'uploads/users/' . $fileName;

    }

    $user->name  = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone; // handles 0 or empty

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Profile updated successfully',
    ]);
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
