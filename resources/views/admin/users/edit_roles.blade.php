@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Edit Roles: {{ $user->name }} <span class="small-muted">(ID: {{ $user->id }})</span></h3>
            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        @if($errors && $errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update_roles', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label"><strong>Pilih Role (hanya 1 role)</strong></label>
                <div class="small-muted" style="margin-bottom:12px;color:#6b7280">
                    <i class="fas fa-info-circle"></i> Setiap user hanya dapat memiliki 1 role untuk menghindari konflik akses.
                </div>
                
                @foreach($roles as $role)
                    <div style="margin-bottom:8px">
                        <label style="display:flex;align-items:center;cursor:pointer;padding:8px;border:1px solid #e5e7eb;border-radius:6px">
                            <input type="radio" name="role" value="{{ $role->id }}" 
                                {{ $user->hasRole($role->name) ? 'checked' : '' }}
                                style="margin-right:8px">
                            <span style="font-weight:500">{{ ucfirst($role->name) }}</span>
                        </label>
                    </div>
                @endforeach
            </div>

            <div style="display:flex;gap:8px">
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
