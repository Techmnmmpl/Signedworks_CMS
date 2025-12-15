<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtMedium;

class ArtMediumController extends Controller
{
    public function show()
    {
        $medium = ArtMedium::all();
        $data = compact('medium');
        return view('backend.artmediumlist')->with($data);
    }

    public function index()
    {
        $medium = new ArtMedium();
        $url=url('/artmedium');
        $title="Add New Medium";
        $data=compact('medium','url', 'title');
        return view('backend.artmedium')->with($data);
    }

    public function create(Request $request)
    {   
        $request->validate([
            'medium_name' => 'required|string|max:255',
            'medium_description' => 'nullable|string|max:255',
        ]);

        $medium = new ArtMedium();
        $medium->medium_name = $request->input('medium_name');
        $medium->medium_description = $request->input('medium_description');
        $medium->save();
        
        // Redirect back with a success message
        return redirect('/artmediumlist');
    }

    public function delete($id)
    {
        $medium = ArtMedium::find($id);
        
        if ($medium) {
            $medium->delete();
            return redirect()->back();
        } else {
            return redirect('/artmediumlist')->with('error', 'medium not found.');
        }
    }

    public function edit($id)
    {
        $medium = ArtMedium::find($id);
        
        if(is_null($medium)) {
            return redirect('/artmedium');
        } else {
            $url=url('/artmedium/update/') ."/". $id;
            $title="Update Medium Details";
            $data = compact('medium', 'url', 'title');
            return view('backend.artmedium')->with($data);
        }
    }

    public function update($id, Request $request)
    {
        $medium = ArtMedium::find($id);
        
        if ($medium) {
            $medium->medium_name = $request->input('medium_name');
            $medium->medium_description = $request->input('medium_description');
            $medium->save();
            
            return redirect('/artmediumlist');
        } else {
            return redirect('/artmediumlist')->with('error', 'medium not found.');
        }
    }



}
