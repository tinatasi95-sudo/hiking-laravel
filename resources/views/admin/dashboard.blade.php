@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h2>🏔️ Trail Log 後台管理</h2>
            <p class="text-muted">歡迎回來，管理員！</p>
            <hr>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">路線管理</h5>
                    <p class="card-text">管理所有登山路線資料</p>
                    <a href="{{ route('admin.trails.index') }}" class="btn btn-light btn-sm">前往管理</a>
                </div>
            </div>
        </div>

  <div class="col-md-4">
    <div class="card text-white bg-warning mb-3">
        <div class="card-body">
            <h5 class="card-title">消息管理</h5>
            <p class="card-text">管理最新消息公告</p>
            <a href="{{ route('admin.news.index') }}" class="btn btn-light btn-sm">前往管理</a>
        </div>
    </div>
</div>

        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">登出</h5>
                    <p class="card-text">結束後台管理工作階段</p>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">登出</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection