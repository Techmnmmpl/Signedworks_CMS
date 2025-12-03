<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Art;
use App\Models\ArtCategory;

class ArtListController extends Controller
{
    public function index()
    {
        $art = Art::with('categoryInfo')->get(); // Eager load category information
        $data = compact('art');
        return view('backend.art-list')->with($data);
    }

    
}
