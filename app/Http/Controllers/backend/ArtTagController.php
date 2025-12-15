<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtTag;

class ArtTagController extends Controller
{
    public function show()
    {
        $tag = ArtTag::all();
        $data = compact('tag');
        return view('backend.arttaglist')->with($data);
    }

    public function index()
    {
        $tag = new ArtTag();
        $url=url('/arttag');
        $title="Add New tag";
        $data=compact('tag','url', 'title');
        return view('backend.arttag')->with($data);
    }

    public function create(Request $request)
    {   
        $request->validate([
            'tag_name' => 'required|string|max:255',
            'tag_description' => 'nullable|string|max:255',
        ]);

        $tag = new ArtTag();
        $tag->tag_name = $request->input('tag_name');
        $tag->tag_description = $request->input('tag_description');
        $tag->save();
        
        // Redirect back with a success message
        return redirect('/arttaglist');
    }

    public function delete($id)
    {
        $tag = ArtTag::find($id);
        
        if ($tag) {
            $tag->delete();
            return redirect()->back();
        } else {
            return redirect('/arttaglist')->with('error', 'tag not found.');
        }
    }

    public function edit($id)
    {
        $tag = ArtTag::find($id);
        
        if(is_null($tag)) {
            return redirect('/arttag');
        } else {
            $url=url('/arttag/update/') ."/". $id;
            $title="Update tag Details";
            $data = compact('tag', 'url', 'title');
            return view('backend.arttag')->with($data);
        }
    }

    public function update($id, Request $request)
    {
        $tag = ArtTag::find($id);
        
        if ($tag) {
            $tag->tag_name = $request->input('tag_name');
            $tag->tag_description = $request->input('tag_description');
            $tag->save();
            
            return redirect('/arttaglist');
        } else {
            return redirect('/arttaglist')->with('error', 'tag not found.');
        }
    }
}
