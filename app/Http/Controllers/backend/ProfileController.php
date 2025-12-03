<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserProfile;

class ProfileController extends Controller
{
    public function index()
    {
        return view('backend.profile');
    }

    public function create(Request $request)
    {
        $profile = new UserProfile();
        $profile->user_id = auth()->user()->id;
        $profile->profile_img = $request->input('profile_img');
        $profile->banner_img = $request->input('banner_img');
        $profile->profile_name = $request->input('profile_name');
        $profile->about = $request->input('about');
        $profile->country = $request->input('country');
        $profile->state = $request->input('state');
        $profile->city = $request->input('city');
        $profile->pin_code = $request->input('pin_code');
        $profile->address = $request->input('address');
        $profile->phone = $request->input('phone');
        $profile->facebook = $request->input('facebook');
        $profile->twitter = $request->input('twitter');
        $profile->instagram = $request->input('instagram');
        $profile->linkedin = $request->input('linkedin');
        $profile->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}
