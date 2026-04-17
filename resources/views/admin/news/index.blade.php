@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2>📢 消息管理</h2>
            <a href="{{ route('admin.news.create') }}" class="btn btn-success">+ 新增消息</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>標題</th>
                <th>發布日期</th>
                <th>狀態</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($news as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->published_at->format('Y-m-d') }}</td>
                <td>
                    @if($item->is_active)
                        <span class="badge bg-success">上架</span>
                    @else
                        <span class="badge bg-secondary">下架</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-warning btn-sm">編輯</a>
                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('確定刪除？')">刪除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $news->links() }}
</div>
@endsection