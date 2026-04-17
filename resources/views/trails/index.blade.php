@extends('layouts.app')

@section('title', '路線列表')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">🥾 台中登山路線</h2>
    <div class="row g-4">
        @foreach($trails as $trail)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $trail->name }}</h5>
                    <p class="text-muted small">📍 {{ $trail->location }}</p>
                    <span class="badge bg-{{
                        $trail->difficulty === '簡單' ? 'success' :
                        ($trail->difficulty === '中等' ? 'warning' : 'danger')
                    }}">{{ $trail->difficulty }}</span>
                    <ul class="list-unstyled mt-3">
                        <li>⏱ {{ $trail->duration }}</li>
                        @if($trail->distance)
                        <li>📏 {{ $trail->distance }} km</li>
                        @endif
                        <li>⛰ {{ $trail->elevation }} m</li>
                    </ul>
                    <a href="/trails/{{ $trail->id }}" class="btn btn-outline-success btn-sm mt-2">查看詳情</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection