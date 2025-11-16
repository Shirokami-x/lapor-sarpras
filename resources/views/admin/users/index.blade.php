@extends('layouts.app')

@section('title', 'Manajemen User - Admin')

@section('content')
<style>
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 16px;
        border: 1px solid #e6e6e6;
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .stat-icon.users { background: #dbeafe; color: #1e40af; }
    .stat-icon.admins { background: #fef3c7; color: #92400e; }
    .stat-icon.residents { background: #dbeafe; color: #1e40af; }
    .stat-icon.petugas { background: #d1fae5; color: #065f46; }
    .stat-info h3 {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .stat-info p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .search-box {
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .search-box input {
        flex: 1;
        padding: 10px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
    }
    .search-box input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
    }
    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .user-details {
        display: flex;
        flex-direction: column;
    }
    .user-name {
        font-weight: 600;
        color: #1e293b;
    }
    .user-email {
        font-size: 12px;
        color: #64748b;
    }
    .badge-admin {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-resident {
        background: #dbeafe;
        color: #1e40af;
    }
    .badge-petugas {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-no-role {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<!-- Statistics -->
<div class="stats">
    <div class="stat-card">
        <div class="stat-icon users">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $users->count() }}</h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon admins">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $users->where('role_name', 'admin')->count() }}</h3>
            <p>Admin</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon residents">
            <i class="fas fa-user"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $users->where('role_name', 'resident')->count() }}</h3>
            <p>Resident</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon petugas">
            <i class="fas fa-user-tie"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $users->where('role_name', 'petugas')->count() }}</h3>
            <p>Petugas</p>
        </div>
    </div>
</div>

<div class="card-app">
    <h3 style="margin:0 0 16px 0">Daftar User</h3>
    
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Cari user berdasarkan nama, email, atau username...">
    </div>

    <div class="table-responsive">
        <table class="table-app" id="usersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Username</th>
                    <th>Role</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td><strong>#{{ $user->id }}</strong></td>
                <td>
                    <div class="user-info">
                        <x-avatar :model="$user" size="40" class="avatar" />
                        <div class="user-details">
                            <span class="user-name">{{ $user->name }}</span>
                            <span class="user-email">{{ $user->email }}</span>
                        </div>
                    </div>
                </td>
                <td>{{ $user->username }}</td>
                <td>
                    @if($user->role_name)
                        <span class="badge badge-{{ $user->role_name }}">
                            @if($user->role_name === 'admin')
                                <i class="fas fa-user-shield"></i>
                            @elseif($user->role_name === 'petugas')
                                <i class="fas fa-user-tie"></i>
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                            {{ ucfirst($user->role_name) }}
                        </span>
                    @else
                        <span class="badge badge-no-role">
                            <i class="fas fa-exclamation-triangle"></i>
                            No Role
                        </span>
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                    <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 12px; opacity: 0.3;"></i>
                    <p>Tidak ada user yang ditemukan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

<script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endsection
