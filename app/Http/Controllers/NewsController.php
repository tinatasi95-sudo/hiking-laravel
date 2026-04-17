<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function show(News $news)
    {
        // 只有上架的才能看
        abort_if(!$news->is_active, 404);
        
        return view('news.show', compact('news'));
    }
}

