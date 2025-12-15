<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Art;
use App\Models\ArtCategory;
use App\Models\ArtMedium;
use App\Models\ArtStyle;
use App\Models\ArtTag;

class ArtUploadController extends Controller
{
    public function show()
    {
        $art = Art::with('categoryInfo')->get(); // Eager load category information
        $data = compact('art');
        return view('backend.art-list')->with($data);
    }

    public function index()
    {
        $categories = ArtCategory::all();
        $medium = ArtMedium::all();
        $style = ArtStyle::all();
        $tag = ArtTag::all();
        $art = new Art();
        $url=url('/art-upload');
        $title="Upload New Artwork";
        $data=compact('art','url', 'title');

        return view('backend.art-upload', compact('art', 'url', 'title', 'categories', 'medium', 'style', 'tag' ));
    }

    public function create(Request $request)
    {
        $art = new Art();
        $art->user_id = auth()->id();
        $art->art_name = $request->input('art_name');
        $art->category = $request->input('category');
        $art->medium = $request->input('medium');
        $art->style = $request->input('style');
        $art->tag = $request->input('tag');
        $art->price = $request->input('price');
        $art->height = $request->input('height');
        $art->width = $request->input('width');
        $fileName = time().'_'.$request->file('main_image')->getClientOriginalName();
        $art->main_image = $request->file('main_image')->storeAs('art_images', $fileName, 'public');
        $art->save();
        // Redirect back with a success message
        return redirect('/art-list');
    }

    public function delete($id)
    {
        $art = Art::find($id);
        if ($art) {
            // Delete image from storage
            if ($art->main_image && file_exists(storage_path('app/public/' . $art->main_image))) {
                unlink(storage_path('app/public/' . $art->main_image));
            }

            // Delete DB record
            $art->delete();
            return redirect()->back()->with('success', 'Art deleted successfully.');
        }

        return redirect('/art-list')->with('error', 'Art not found.');
    }

    public function edit($id)
    {
        $categories = ArtCategory::select('category_id', 'category_name')->get();
        $medium = ArtMedium::select('medium_id', 'medium_name')->get();
        $style = ArtStyle::select('style_id', 'style_name')->get();
        $tag = ArtTag::select('tag_id', 'tag_name')->get();
        $art = Art::find($id);
        
        if(is_null($art)) {
            return redirect('/art-upload');
        }

        $url=url('/art-upload/update/') ."/". $id;
        $title="Update Artwork Details";
        return view('backend.art-upload', compact('art', 'url', 'title', 'categories', 'medium', 'style', 'tag' ));
        
    }
    
    public function update($id, Request $request)
    {
        $art = Art::findOrFail($id);
        $art->art_name = $request->input('art_name');
        $art->category = $request->input('category');
        $art->medium = $request->input('medium');
        $art->style = $request->input('style');
        $art->tag = $request->input('tag');
        $art->price = $request->input('price');
        $art->height = $request->input('height');
        $art->width = $request->input('width');

        // Update image if new image uploaded
        if ($request->hasFile('main_image')) {

            // Delete old image
            if ($art->main_image && file_exists(storage_path('app/public/' . $art->main_image))) {
                unlink(storage_path('app/public/' . $art->main_image));
            }

            // Upload new image
            $fileName = time() . '_' . $request->file('main_image')->getClientOriginalName();
            $art->main_image = $request->file('main_image')->storeAs('art_images', $fileName, 'public');
        }
        
        $art->save();
        return redirect('/art-list');
        
    }

}