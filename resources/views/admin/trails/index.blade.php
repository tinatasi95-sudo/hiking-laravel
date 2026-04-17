@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🏔️ 路線管理</h2>
        <a href="{{ route('admin.trails.create') }}" class="btn btn-success">＋ 新增路線</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>路線名稱</th>
                <th>難度</th>
                <th>地區</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trails as $trail)
            <tr>
                <td>{{ $trail->id }}</td>
                <td>{{ $trail->name }}</td>
                <td>{{ $trail->difficulty }}</td>
                <td>{{ $trail->location }}</td>
                <td>
                    <a href="{{ route('admin.trails.edit', $trail->id) }}" class="btn btn-sm btn-warning">編輯</a>
                    <form action="{{ route('admin.trails.destroy', $trail->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('確定刪除？')">刪除</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">目前沒有路線資料</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection