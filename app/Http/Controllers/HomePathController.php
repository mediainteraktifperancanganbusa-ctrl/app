<?php

namespace App\Http\Controllers;

use App\Models\Path;

class HomePathController extends Controller
{
    public function index()
    {
        $paths = Path::latest()->paginate(9);

        return view('homePath.index', compact('paths'));
    }
}
