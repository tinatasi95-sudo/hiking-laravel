@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>🏔️ 新增路線</h2>
    <hr>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.trails.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 基本資訊 --}}
        <h5 class="mt-3 mb-3 text-muted">基本資訊</h5>

        <div class="mb-3">
            <label class="form-label">路線名稱 *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">難度 *</label>
            <select name="difficulty" class="form-select" required>
                <option value="">請選擇</option>
                <option value="簡單" {{ old('difficulty') == '簡單' ? 'selected' : '' }}>簡單</option>
                <option value="中等" {{ old('difficulty') == '中等' ? 'selected' : '' }}>中等</option>
                <option value="困難" {{ old('difficulty') == '困難' ? 'selected' : '' }}>困難</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">地區 *</label>
            <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">路線距離 (km)</label>
                <input type="number" step="0.1" name="distance" class="form-control" value="{{ old('distance') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">爬升高度 (m)</label>
                <input type="number" step="1" name="elevation" class="form-control" value="{{ old('elevation') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">所需時間</label>
                <input type="text" name="duration" class="form-control" value="{{ old('duration') }}" placeholder="例：3小時">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">路線介紹</label>
            <textarea name="description" class="form-control" rows="4" placeholder="描述這條路線的特色、景觀、注意事項...">{{ old('description') }}</textarea>
        </div>

        {{-- Tips --}}
        <h5 class="mt-4 mb-3 text-muted">Tips</h5>

        <div class="mb-3">
            <label class="form-label">登山小提示</label>
            <textarea name="tips" class="form-control" rows="3" placeholder="例：&#10;1. 建議早上出發&#10;2. 常有午後雷陣雨，建議帶雨衣">{{ old('tips') }}</textarea>
        </div>

        {{-- 圖片上傳 --}}
        <h5 class="mt-4 mb-3 text-muted">步道照片（最多 4 張）</h5>

        <div class="row">
            @foreach([1,2,3,4] as $i)
            <div class="col-md-3 mb-3">
                <label class="form-label">圖片 {{ $i }}{{ $i == 1 ? ' *' : '' }}</label>
                <input type="file" name="image{{ $i }}" class="form-control" accept="image/*" {{ $i == 1 ? 'required' : '' }}>
            </div>
            @endforeach
        </div>

        {{-- 按鈕 --}}
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('admin.trails.index') }}" class="btn btn-secondary">取消</a>
            <button type="submit" class="btn btn-success">新增路線</button>
        </div>

    </form>
</div>
@endsection