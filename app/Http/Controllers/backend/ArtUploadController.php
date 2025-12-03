<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Art;
use App\Models\ArtCategory;

class ArtUploadController extends Controller
{
    public function index()
    {
        $categories = ArtCategory::all();
        $art = new Art();
        $url=url('/art-upload');
        $title="Upload New Artwork";
        $data=compact('art','url', 'title');

        return view('backend.art-upload', compact('art', 'url', 'title', 'categories'));
    }

    public function create(Request $request)
    {
        $art = new Art();
        $art->art_name = $request->input('art_name');
        $art->category = $request->input('category');
        $art->price = $request->input('price');
        $art->height = $request->input('height');
        $art->width = $request->input('width');
        $art->save();
        
        // Redirect back with a success message
        return redirect('/art-list');
    }

    public function delete($id)
    {
        $art = Art::find($id);
        
        if ($art) {
            $art->delete();
            return redirect()->back();
        } else {
            return redirect('/art-list')->with('error', 'Art not found.');
        }
    }

    public function edit($id)
    {
        $categories = ArtCategory::select('category_id', 'category_name')->get();
        $art = Art::find($id);
        
        if(is_null($art)) {
            return redirect('/art-upload');
        }

        $url=url('/art-upload/update/') ."/". $id;
        $title="Update Artwork Details";
        return view('backend.art-upload', compact('art', 'url', 'title', 'categories'));
        
    }
    
    public function update($id, Request $request)
    {
        $art = Art::find($id);
        $art->art_name = $request->input('art_name');
        $art->category = $request->input('category');
        $art->price = $request->input('price');
        $art->height = $request->input('height');
        $art->width = $request->input('width');
        $art->save();
        return redirect('/art-list');
        
    }

}
