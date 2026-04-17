@extends('layouts.app')

@section('title', $trail->name)

@section('content')
<div class="container my-5">

    {{-- 返回按鈕 --}}
    <a href="/trails" class="btn btn-outline-secondary mb-4">← 返回路線列表</a>

    {{-- 主要內容區：左邊介紹 右邊圖片 --}}
    <div class="row mb-4 align-items-stretch">
        {{-- 左邊：路線介紹 --}}
        <div class="col-md-6 d-flex flex-column">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">{{ $trail->name }}</h2>
                        <span class="badge fs-6 bg-{{
                            $trail->difficulty === '簡單' ? 'success' :
                            ($trail->difficulty === '中等' ? 'warning' : 'danger')
                        }}">{{ $trail->difficulty }}</span>
                    </div>
                    <p class="text-muted mt-2">📍 {{ $trail->location }}</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="fs-2">⏱</div>
                            <h6 class="text-muted">所需時間</h6>
                            <h6>{{ $trail->duration }}</h6>
                        </div>
                    </div>
                </div>
                @if($trail->distance)
                <div class="col-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="fs-2">📏</div>
                            <h6 class="text-muted">路線距離</h6>
                            <h6>{{ $trail->distance }} km</h6>
                        </div>
                    </div>
                </div>
                @endif
                <div class="col-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="fs-2">⛰</div>
                            <h6 class="text-muted">爬升高度</h6>
                            <h6>{{ $trail->elevation }} m</h6>
                        </div>
                    </div>
                </div>
            </div>

          <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <h5 class="card-title">路線介紹</h5>
                    <p class="card-text" style="white-space: pre-line;">{{ $trail->description }}</p>
                </div>
            </div>

             @if($trail->tips)
            <div class="mt-3 rounded px-3 py-2" style="background-color: #d1e7dd; border-left: 5px solid #198754;">
                <p class="fw-bold mb-1" style="color: #0f5132;">💡 Tips</p>
                <p class="mb-0" style="color: #0f5132; white-space: pre-line;">{{ $trail->tips }}</p>
            </div>
            @endif
        </div>

        {{-- 右邊：圖片輪播 --}}
        <div class="col-md-6">
            @if($trail->image1)
            <div id="trailCarousel" class="carousel slide shadow-sm rounded overflow-hidden w-100" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#trailCarousel" data-bs-slide-to="0" class="active"></button>
                    @if($trail->image2)
                    <button type="button" data-bs-target="#trailCarousel" data-bs-slide-to="1"></button>
                    @endif
                    @if($trail->image3)
                    <button type="button" data-bs-target="#trailCarousel" data-bs-slide-to="2"></button>
                    @endif
                    @if($trail->image4)
                    <button type="button" data-bs-target="#trailCarousel" data-bs-slide-to="3"></button>
                    @endif
                </div>
                <div class="carousel-inner h-100" style="min-height: 400px;max-height: 650px; background: #000;">
                    <div class="carousel-item active h-100">
                        <img src="{{ asset('storage/' . $trail->image1) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="{{ $trail->name }}">
                    </div>
                    @if($trail->image2)
                    <div class="carousel-item h-100">
                        <img src="{{ asset('storage/' . $trail->image2) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="{{ $trail->name }}">
                    </div>
                    @endif
                    @if($trail->image3)
                    <div class="carousel-item h-100">
                        <img src="{{ asset('storage/' . $trail->image3) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="{{ $trail->name }}">
                    </div>
                    @endif
                    @if($trail->image4)
                    <div class="carousel-item h-100">
                        <img src="{{ asset('storage/' . $trail->image4) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="{{ $trail->name }}">
                    </div>
                    @endif
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#trailCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#trailCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection