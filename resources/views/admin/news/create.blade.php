@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>📢 新增消息</h2>
    <hr>

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">標題</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">內容</label>
            <textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">發布日期</label>
            <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">封面圖片</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
            <label class="form-check-label" for="is_active">立即上架</label>
        </div>

        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">取消</a>
        <button type="submit" class="btn btn-success">新增</button>
    </form>
</div>
@endsection