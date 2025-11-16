@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Edit Pengguna</h3>
            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username (opsional)</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            @php
                $isEditingOtherAdmin = $user->hasRole('admin') && auth()->id() !== $user->id;
            @endphp

            <div class="mb-3">
                <label class="form-label">Password (opsional)</label>
                @if($isEditingOtherAdmin)
                    <input type="password" class="form-control" disabled placeholder="Tidak dapat mengubah password admin lain">
                    <div class="small-muted" style="color:#ef4444">
                        <i class="fas fa-lock"></i> Anda tidak dapat mengubah password admin lain untuk keamanan sistem.
                    </div>
                @else
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                    <div class="small-muted">Biarkan kosong jika tidak ingin mengubah password.</div>
                @endif
            </div>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
