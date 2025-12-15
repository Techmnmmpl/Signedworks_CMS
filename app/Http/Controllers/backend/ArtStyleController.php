<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtStyle;

class ArtStyleController extends Controller
{
    public function show()
    {
        $style = ArtStyle::all();
        $data = compact('style');
        return view('backend.artstylelist')->with($data);
    }

    public function index()
    {
        $style = new ArtStyle();
        $url=url('/artstyle');
        $title="Add New style";
        $data=compact('style','url', 'title');
        return view('backend.artstyle')->with($data);
    }

    public function create(Request $request)
    {   
        $request->validate([
            'style_name' => 'required|string|max:255',
            'style_description' => 'nullable|string|max:255',
        ]);

        $style = new ArtStyle();
        $style->style_name = $request->input('style_name');
        $style->style_description = $request->input('style_description');
        $style->save();
        
        // Redirect back with a success message
        return redirect('/artstylelist');
    }

    public function delete($id)
    {
        $style = ArtStyle::find($id);
        
        if ($style) {
            $style->delete();
            return redirect()->back();
        } else {
            return redirect('/artstylelist')->with('error', 'style not found.');
        }
    }

    public function edit($id)
    {
        $style = ArtStyle::find($id);
        
        if(is_null($style)) {
            return redirect('/artstyle');
        } else {
            $url=url('/artstyle/update/') ."/". $id;
            $title="Update style Details";
            $data = compact('style', 'url', 'title');
            return view('backend.artstyle')->with($data);
        }
    }

    public function update($id, Request $request)
    {
        $style = ArtStyle::find($id);
        
        if ($style) {
            $style->style_name = $request->input('style_name');
            $style->style_description = $request->input('style_description');
            $style->save();
            
            return redirect('/artstylelist');
        } else {
            return redirect('/artstylelist')->with('error', 'style not found.');
        }
    }
}
