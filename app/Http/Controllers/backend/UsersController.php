<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function index()
    {
        $user = User::all();
        //echo"<pre>";
        //print_r($register->toArray()); 
        //echo"</pre>";
        //die;    

        $data = compact('user');
        return view('backend.users')->with($data);
    }
}
