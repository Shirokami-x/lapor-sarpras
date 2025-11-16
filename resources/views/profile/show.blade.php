@extends('layouts.app')

@section('head')
    {{-- Force browser to NOT cache this page --}}
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
@endsection

@section('content')
    <style>
        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr !important;
            }
            .profile-header {
                flex-direction: column !important;
                text-align: center;
            }
            .profile-avatar-large {
                margin: 0 auto 16px auto;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
    
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px">
            <h3 class="page-title" style="margin:0">Profil Saya</h3>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary"><i class="fas fa-edit"></i> Edit Profil</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="padding:12px;background:#d1fae5;border:1px solid #6ee7b7;border-radius:8px;margin-bottom:12px">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-header" style="display:flex;align-items:center;gap:20px;margin-bottom:20px">
            <div class="profile-avatar-large" style="width:100px;height:100px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2.5rem;font-weight:700;box-shadow:0 4px 6px rgba(0,0,0,0.1)">
                <x-avatar :model="$user" size="100" />
            </div>
            <div>
                <h2 style="margin:0 0 4px 0">{{ $user->username ?? $user->name ?? 'Pengguna' }}</h2>
                <div class="small-muted">{{ $user->email }}</div>
                @if($user->resident)
                    {{-- contoh field resident yang mungkin ada: avatar sudah ditampilkan, tambahkan informasi lain jika tersedia --}}
                    @if(!empty($user->resident->created_at))
                        <div class="small-muted" style="margin-top:6px">Akun Resident sejak: {{ optional($user->resident->created_at)->format('d M Y') }}</div>
                    @endif
                @endif
                @if($user->roles && $user->roles->count())
                    <div style="margin-top:6px">
                        @foreach($user->roles as $role)
                            <span class="badge" style="background:#e0e7ff;color:#3730a3;margin-right:4px">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="row profile-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Username</div>
                <div><strong>{{ $user->username ?? '—' }}</strong></div>
                
                <div class="small-muted" style="margin-top:12px">Nama Lengkap</div>
                <div><strong>{{ $user->name ?? '—' }}</strong></div>
                
                <div class="small-muted" style="margin-top:12px">Email</div>
                <div><strong>{{ $user->email ?? '—' }}</strong></div>
                
                <div class="small-muted" style="margin-top:12px">No. Telepon</div>
                <div><strong>{{ $user->phone ?? '—' }}</strong></div>
            </div>
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Alamat</div>
                <div><strong>{{ $user->address ?? '—' }}</strong></div>
                
                <div class="small-muted" style="margin-top:12px">Terdaftar Sejak</div>
                <div><strong>{{ optional($user->created_at)->format('d M Y H:i') ?? '—' }}</strong></div>
                
                <div class="small-muted" style="margin-top:12px">Terakhir Diperbarui</div>
                <div><strong>{{ optional($user->updated_at)->format('d M Y H:i') ?? '—' }}</strong></div>
            </div>
        </div>

        @if($reportStats && $myReports)
            {{-- Statistik Laporan untuk User Biasa --}}
            <div style="margin-top:20px">
                <h4 style="margin:0 0 12px 0">Statistik Laporan Saya</h4>
                <div class="row stats-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px">
                    <div class="card-app" style="padding:12px;text-align:center">
                        <div class="small-muted">Total Laporan</div>
                        <div style="font-size:1.8rem;font-weight:700;color:#0ea5a4;margin-top:4px">{{ $reportStats['total'] }}</div>
                    </div>
                    <div class="card-app" style="padding:12px;text-align:center">
                        <div class="small-muted">Selesai</div>
                        <div style="font-size:1.8rem;font-weight:700;color:#10b981;margin-top:4px">{{ $reportStats['completed'] }}</div>
                    </div>
                    <div class="card-app" style="padding:12px;text-align:center">
                        <div class="small-muted">Sedang Dikerjakan</div>
                        <div style="font-size:1.8rem;font-weight:700;color:#f59e0b;margin-top:4px">{{ $reportStats['in_progress'] }}</div>
                    </div>
                    <div class="card-app" style="padding:12px;text-align:center">
                        <div class="small-muted">Menunggu</div>
                        <div style="font-size:1.8rem;font-weight:700;color:#6b7280;margin-top:4px">{{ $reportStats['pending'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Histori Laporan Terbaru --}}
            <div style="margin-top:20px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <h4 style="margin:0">Histori Laporan Terbaru</h4>
                    <a href="{{ route('my.reports.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
                </div>
                
                @if($myReports->count())
                    <div style="overflow-x:auto">
                        <table class="table-app">
                            <thead>
                                <tr>
                                    <th style="width:100px">Kode</th>
                                    <th>Judul</th>
                                    <th style="width:150px">Kategori</th>
                                    <th style="width:150px">Status</th>
                                    <th style="width:140px">Tanggal</th>
                                    <th style="width:100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($myReports as $r)
                                    @php($last = $r->statuses ? $r->statuses->sortBy('created_at')->last() : null)
                                    @php(
                                        $lastLabel = match(optional($last)->status) {
                                            'in_progres' => 'Sedang dikerjakan',
                                            'completed' => 'Selesai',
                                            'rejected' => 'Ditolak',
                                            'delivered' => 'Terkirim',
                                            default => 'Menunggu',
                                        }
                                    )
                                    <tr>
                                        <td><span class="badge">{{ $r->code ?? ('#'.$r->id) }}</span></td>
                                        <td>{{ \Illuminate\Support\Str::limit($r->title, 50) }}</td>
                                        <td>{{ data_get($r,'category.name','-') }}</td>
                                        <td>
                                            @if(optional($last)->status === 'in_progres')
                                                <span class="badge" style="background:#fde68a;color:#78350f">{{ $lastLabel }}</span>
                                            @elseif(optional($last)->status === 'completed')
                                                <span class="badge" style="background:#bbf7d0;color:#14532d">{{ $lastLabel }}</span>
                                            @elseif(optional($last)->status === 'rejected')
                                                <span class="badge" style="background:#fecaca;color:#7f1d1d">{{ $lastLabel }}</span>
                                            @else
                                                <span class="badge">{{ $lastLabel }}</span>
                                            @endif
                                        </td>
                                        <td>{{ optional($r->created_at)->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('my.reports.show', $r->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-app" style="padding:20px;text-align:center">
                        <div class="small-muted">Belum ada laporan yang dibuat.</div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <script>
        // Force reload page if avatar was just updated
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('avatar_updated'))
                console.log('Avatar was updated, forcing page reload in 1 second...');
                
                // Reload after 1 second to ensure database is updated
                setTimeout(function() {
                    // Hard reload to bypass cache
                    window.location.reload(true);
                }, 1000);
            @endif
        });
    </script>
@endsection
