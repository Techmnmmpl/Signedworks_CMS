<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtCategory;

class ArtCategoryController extends Controller
{
    public function index()
    {
        $category = new ArtCategory();
        $url=url('/artcategory');
        $title="Add New Category";
        $data=compact('category','url', 'title');
        return view('backend.artcategory')->with($data);
    }

    public function create(Request $request)
    {   
        $category = new ArtCategory();
        $category->category_name = $request->input('category_name');
        $category->description = $request->input('description');
        $category->save();
        
        // Redirect back with a success message
        return redirect('/artcategorylist');
    }

    public function delete($id)
    {
        $category = ArtCategory::find($id);
        
        if ($category) {
            $category->delete();
            return redirect()->back();
        } else {
            return redirect('/artcategorylist')->with('error', 'Category not found.');
        }
    }

    public function edit($id)
    {
        $category = ArtCategory::find($id);
        
        if(is_null($category)) {
            return redirect('/artcategory');
        } else {
            $url=url('/artcategory/update/') ."/". $id;
            $title="Update Category Details";
            $data = compact('category', 'url', 'title');
            return view('backend.artcategory')->with($data);
        }
    }

    public function update($id, Request $request)
    {
        $category = ArtCategory::find($id);
        
        if ($category) {
            $category->category_name = $request->input('category_name');
            $category->description = $request->input('description');
            $category->save();
            
            return redirect('/artcategorylist');
        } else {
            return redirect('/artcategorylist')->with('error', 'Category not found.');
        }
    }
}
