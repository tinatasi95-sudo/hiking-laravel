<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $news = News::where('is_active', true)
                    ->orderBy('published_at', 'desc')
                    ->take(3)
                    ->get();

        return view('home', compact('news'));
    }
}
