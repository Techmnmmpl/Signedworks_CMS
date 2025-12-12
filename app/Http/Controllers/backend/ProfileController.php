<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserProfile;

class ProfileController extends Controller
{
    public function index()
    {
        // Load existing profile data
        $profile = UserProfile::where('user_id', auth()->id())->first();
        return view('backend.profile', compact('profile'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'profile_name' => 'required|string|max:255',
            'about' => 'nullable|string',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'pin_code' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'is_active' => 'nullable|boolean',
            'profile_img' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'banner_img' => 'nullable|file|mimes:jpeg,png,jpg|max:5048',
        ]);

        $profile = UserProfile::firstOrNew(
            ['user_id' => auth()->id()]
        );

        // ---- Profile Image Upload ----
        if ($request->hasFile('profile_img')) {

            // delete old image
            if ($profile->profile_img && file_exists(storage_path('app/public/'.$profile->profile_img))) {
                unlink(storage_path('app/public/'.$profile->profile_img));
            }

            // upload new image
            $fileName = time().'_'.$request->file('profile_img')->getClientOriginalName();
            $profile->profile_img = $request->file('profile_img')->storeAs('art_images', $fileName, 'public');
        }

        // ---- Banner image upload ----
        if ($request->hasFile('banner_img')) {

            if ($profile->banner_img && file_exists(storage_path('app/public/'.$profile->banner_img))) {
                unlink(storage_path('app/public/'.$profile->banner_img));
            }

            $fileName = time().'_'.$request->file('banner_img')->getClientOriginalName();
            $profile->banner_img = $request->file('banner_img')->storeAs('art_images', $fileName, 'public');
        }

        // ---- Update all simple fields ----
        $profile->profile_name = $request->profile_name;
        $profile->about = $request->about;
        $profile->country = $request->country;
        $profile->state = $request->state;
        $profile->city = $request->city;
        $profile->pin_code = $request->pin_code;
        $profile->address = $request->address;
        $profile->phone = $request->phone;
        $profile->facebook = $request->facebook;
        $profile->twitter = $request->twitter;
        $profile->instagram = $request->instagram;
        $profile->linkedin = $request->linkedin;
        $profile->is_active = $request->has('is_active') ? 1 : 0;
        $profile->profile_img = $profile->profile_img;
        $profile->banner_img = $profile->banner_img;

        $profile->save();
        return redirect('/profile');
    }

    public function profileForm()
    {
        $profile = UserProfile::where('user_id', auth()->id())->first();
        return view('profile.form', compact('profile'));
    }
}
