<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderBy('published_at', 'desc')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'title'        => 'required|string|max:255',
        'content'      => 'required',
        'published_at' => 'required|date',
        'image'        => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('news', 'public');
    }

    $data['is_active'] = $request->has('is_active');

    News::create($data);

    return redirect()->route('admin.news.index')->with('success', '消息新增成功！');
}

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required',
            'published_at' => 'required|date',
            'image'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', '消息更新成功！');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', '消息已刪除！');
    }
}