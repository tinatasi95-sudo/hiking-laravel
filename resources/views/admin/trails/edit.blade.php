@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>🏔️ 編輯路線</h2>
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

    <form action="{{ route('admin.trails.update', $trail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">路線名稱 *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $trail->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">難度 *</label>
            <select name="difficulty" class="form-select" required>
                <option value="">請選擇</option>
                <option value="簡單" {{ old('difficulty', $trail->difficulty) == '簡單' ? 'selected' : '' }}>簡單</option>
                <option value="中等" {{ old('difficulty', $trail->difficulty) == '中等' ? 'selected' : '' }}>中等</option>
                <option value="困難" {{ old('difficulty', $trail->difficulty) == '困難' ? 'selected' : '' }}>困難</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">地區 *</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $trail->location) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">距離 (km)</label>
            <input type="number" step="0.1" name="distance" class="form-control" value="{{ old('distance', $trail->distance) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">爬升高度 (m)</label>
            <input type="number" step="1" name="elevation" class="form-control" value="{{ old('elevation', $trail->elevation) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">所需時間</label>
            <input type="text" name="duration" class="form-control" value="{{ old('duration', $trail->duration) }}" placeholder="例：3小時">
        </div>
       <div class="mb-3">
    <label class="form-label">圖片（最多4張）</label>
    @for($i = 1; $i <= 4; $i++)
    <div class="mb-2">
        <label class="form-label text-muted small">圖片 {{ $i }}</label>
        @if($trail->{"image$i"})
            <div class="mb-1">
                <img src="{{ asset('storage/' . $trail->{"image$i"}) }}" width="150" class="rounded">
            </div>
        @endif
        <input type="file" name="image{{ $i }}" class="form-control" accept="image/*">
    </div>
    @endfor
</div>
<div class="mb-3">
    <label class="form-label">路線介紹</label>
    <textarea name="description" class="form-control" rows="4" placeholder="路線詳細介紹...">{{ old('description', $trail->description) }}</textarea>
</div>
  <div class="mb-3">
    <label class="form-label">Tips（注意事項）</label>
    <textarea name="tips" class="form-control" rows="3" placeholder="例：建議攜帶雨具、注意路滑...">{{ old('tips', $trail->tips) }}</textarea>
</div>
        <a href="{{ route('admin.trails.index') }}" class="btn btn-secondary">取消</a>
        <button type="submit" class="btn btn-success">儲存變更</button>
    </form>
</div>
@endsection