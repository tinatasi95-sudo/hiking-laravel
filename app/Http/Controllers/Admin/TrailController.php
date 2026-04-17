<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class TrailController extends Controller
{
    public function index()
    {
        $trails = Trail::orderBy('created_at', 'desc')->get();
        return view('admin.trails.index', compact('trails'));
    }

    public function create()
    {
        return view('admin.trails.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'difficulty'  => 'required|string',
            'location'    => 'required|string|max:255',
            'distance'    => 'nullable|numeric',
            'elevation'   => 'nullable|numeric',
            'duration'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'tips'        => 'nullable|string',
            'image1'      => 'required|image|max:20480',
            'image2'      => 'nullable|image|max:20480',
            'image3'      => 'nullable|image|max:20480',
            'image4'      => 'nullable|image|max:20480',
        ]);

        $data = $request->only([
            'name', 'difficulty', 'location', 'distance', 'elevation', 'duration', 'description', 'tips'
        ]);

        for ($i = 1; $i <= 4; $i++) {
            if ($request->hasFile("image$i")) {
                $file = $request->file("image$i");
                $filename = 'trails/' . uniqid() . '.jpg';
                $img = Image::read($file);
                $img->scaleDown(1080, 1920);
                $img->toJpeg(90)->save(storage_path('app/public/' . $filename));
                $data["image$i"] = $filename;
            }
        }

        Trail::create($data);

        return redirect()->route('admin.trails.index')->with('success', '路線新增成功！');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $trail = Trail::findOrFail($id);
        return view('admin.trails.edit', compact('trail'));
    }

    public function update(Request $request, string $id)
    {
        $trail = Trail::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'difficulty'  => 'required|string',
            'location'    => 'required|string|max:255',
            'distance'    => 'nullable|numeric',
            'elevation'   => 'nullable|numeric',
            'duration'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'tips'        => 'nullable|string',
            'image1'      => 'nullable|image|max:20480',
            'image2'      => 'nullable|image|max:20480',
            'image3'      => 'nullable|image|max:20480',
            'image4'      => 'nullable|image|max:20480',
        ]);

        $data = $request->only([
            'name', 'difficulty', 'location', 'distance', 'elevation', 'duration', 'description', 'tips'
        ]);

        for ($i = 1; $i <= 4; $i++) {
            if ($request->hasFile("image$i")) {
                if ($trail->{"image$i"}) {
                    Storage::disk('public')->delete($trail->{"image$i"});
                }
                $file = $request->file("image$i");
                $filename = 'trails/' . uniqid() . '.jpg';
                $img = Image::read($file);
                $img->scaleDown(1080, 1920);
                $img->toJpeg(90)->save(storage_path('app/public/' . $filename));
                $data["image$i"] = $filename;
            }
        }

        $trail->update($data);

        return redirect()->route('admin.trails.index')->with('success', '路線更新成功！');
    }

    public function destroy(string $id)
    {
        $trail = Trail::findOrFail($id);

        for ($i = 1; $i <= 4; $i++) {
            if ($trail->{"image$i"}) {
                Storage::disk('public')->delete($trail->{"image$i"});
            }
        }

        $trail->delete();

        return redirect()->route('admin.trails.index')->with('success', '路線已刪除！');
    }
}