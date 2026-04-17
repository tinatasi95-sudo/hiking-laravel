@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="container py-5" style="max-width: 800px;">
    <a href="/" class="btn btn-outline-secondary btn-sm mb-4">← 返回首頁</a>

    <h1 class="mb-2">{{ $news->title }}</h1>
    <p class="text-muted small mb-4">📅 {{ $news->published_at->format('Y-m-d') }}</p>

    @if($news->image)
        <img src="{{ asset('storage/' . $news->image) }}" class="img-fluid rounded mb-4 w-100" style="max-height: 400px; object-fit: cover;">
    @endif

    <div class="lh-lg">
        {!! nl2br(e($news->content)) !!}
    </div>
</div>
@endsection