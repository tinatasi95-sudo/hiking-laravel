<?php

namespace App\Http\Controllers;

use App\Models\Trail;

class TrailController extends Controller
{
    public function index()
    {
        $trails = Trail::all();
        return view('trails.index', compact('trails'));
    }

    public function show($id)
    {
        $trail = Trail::findOrFail($id);
        return view('trails.show', compact('trail'));
    }
}