@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Edit Kategori</h3>
            <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom:12px">
                <label class="small">Nama Kategori <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>

            <div style="margin-bottom:12px">
                <label class="small">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
            </div>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
