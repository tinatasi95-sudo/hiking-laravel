@extends('layouts.app')

@section('title', '台灣登山網 - 首頁')

@section('content')

{{-- Hero Banner --}}
<div class="hero text-white text-center d-flex align-items-center justify-content-center"
     style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1600') center/cover; height: 500px;">
    <div>
        <h1 class="display-4 fw-bold">探索台灣山岳之美</h1>
        <p class="lead">發現最美的登山路線，開啟你的山林之旅</p>
        <a href="/trails" class="btn btn-success btn-lg mt-3">瀏覽所有路線</a>
    </div>
</div>

{{-- 熱門路線 --}}
<div class="container my-5">
    <h2 class="text-center mb-4">🔥 熱門路線</h2>
    <div class="row g-4">
        @foreach([
            ['name' => '玉山主峰', 'difficulty' => '困難', 'duration' => '2天1夜', 'badge' => 'danger'],
            ['name' => '合歡山主峰', 'difficulty' => '簡單', 'duration' => '1天', 'badge' => 'success'],
            ['name' => '雪山主峰', 'difficulty' => '中等', 'duration' => '2天1夜', 'badge' => 'warning'],
        ] as $trail)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $trail['name'] }}</h5>
                    <span class="badge bg-{{ $trail['badge'] }}">{{ $trail['difficulty'] }}</span>
                    <p class="card-text mt-2">⏱ {{ $trail['duration'] }}</p>
                    <a href="/trails" class="btn btn-outline-success btn-sm">查看詳情</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- 關於我們 --}}
<div class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-3">關於我們</h2>
        <p class="lead text-muted mx-auto" style="max-width: 600px;">
            台灣登山網致力於提供最完整的登山路線資訊，讓每位登山愛好者都能安全、愉快地探索台灣壯麗山景。
        </p>
        <a href="/about" class="btn btn-outline-secondary mt-2">了解更多</a>
    </div>
</div>

{{-- 最新消息 --}}
<div class="container my-5">
    <h2 class="text-center mb-4">📢 最新消息</h2>
    <div class="list-group">
        <a href="#" class="list-group-item list-group-item-action">
            <div class="d-flex justify-content-between">
                <h6 class="mb-1">玉山國家公園入山管制公告</h6>
                <small class="text-muted">2024-01-15</small>
            </div>
            <p class="mb-1 text-muted small">因氣候因素，本週末暫停開放申請...</p>
        </a>
        <a href="#" class="list-group-item list-group-item-action">
            <div class="d-flex justify-content-between">
                <h6 class="mb-1">合歡山新步道正式開放</h6>
                <small class="text-muted">2024-01-10</small>
            </div>
            <p class="mb-1 text-muted small">全長3.2公里的新步道現已正式對外開放...</p>
        </a>
        <a href="#" class="list-group-item list-group-item-action">
            <div class="d-flex justify-content-between">
                <h6 class="mb-1">冬季登山安全須知更新</h6>
                <small class="text-muted">2024-01-05</small>
            </div>
            <p class="mb-1 text-muted small">請登山者注意冬季低溫及結冰路面...</p>
        </a>
    </div>
</div>

@endsection