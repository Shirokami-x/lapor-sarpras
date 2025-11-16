@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Detail Kategori</h3>
            <div style="display:flex;gap:8px">
                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card-app" style="padding:12px">
            <div class="small-muted">Nama Kategori</div>
            <div><strong>{{ $category->name }}</strong></div>
            
            <div class="small-muted" style="margin-top:12px">Deskripsi</div>
            <div>{{ $category->description ?? '—' }}</div>
            
            <div class="small-muted" style="margin-top:12px">Jumlah Laporan</div>
            <div>{{ $category->reports_count ?? $category->reports()->count() }}</div>
            
            <div class="small-muted" style="margin-top:12px">Dibuat</div>
            <div>{{ optional($category->created_at)->format('Y-m-d H:i') }}</div>
        </div>
    </div>
@endsection
