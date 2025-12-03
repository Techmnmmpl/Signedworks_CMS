<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtCategory;

class ArtCategoryListController extends Controller
{
    public function index()
    {
        $category = ArtCategory::all();
        $data = compact('category');
        return view('backend.artcategorylist')->with($data);
    }
}
