@extends('layouts.app')

@section('title', 'Detail Laporan - ' . ($report->code ?? $report->id))

@section('content')
<div class="card-app">
    <div style="margin-bottom:20px">
        <a href="{{ route('public.reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:16px;gap:16px">
        <div>
            <h3 style="margin:0 0 8px 0">{{ $report->title }}</h3>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <span class="badge">{{ $report->code ?? ('#'.$report->id) }}</span>
                @if($report->category)
                    <span class="badge" style="background:#e0e7ff;color:#3730a3">
                        <i class="fas fa-tag"></i> {{ $report->category->name }}
                        @if($report->custom_category)
                            → {{ $report->custom_category }}
                        @endif
                    </span>
                @endif
                @php
                    $lastStatus = $report->statuses->last();
                    $statusText = $lastStatus ? $lastStatus->status : 'Menunggu';
                    $statusColor = match($statusText) {
                        'Selesai' => 'background:#d1fae5;color:#065f46',
                        'Proses' => 'background:#dbeafe;color:#1e40af',
                        'Ditolak' => 'background:#fee2e2;color:#991b1b',
                        default => 'background:#fef3c7;color:#92400e',
                    };
                @endphp
                <span class="badge" style="{{ $statusColor }}">
                    <i class="fas fa-info-circle"></i> {{ $statusText }}
                </span>
            </div>
        </div>
        <div style="text-align:right">
            <div class="small-muted">Dibuat pada</div>
            <strong>{{ optional($report->created_at)->format('d M Y H:i') }}</strong>
        </div>
    </div>

    {{-- Deskripsi --}}
    @if($report->description)
        <div style="margin-bottom:20px">
            <h4 style="margin:0 0 8px 0;font-size:1rem">Deskripsi</h4>
            <div style="background:#f8fafc;padding:12px;border-radius:8px;border-left:3px solid var(--primary,#0ea5a4)">
                {{ $report->description }}
            </div>
        </div>
    @endif

    {{-- Informasi Pelapor --}}
    <div style="margin-bottom:20px">
        <h4 style="margin:0 0 8px 0;font-size:1rem">
            <i class="fas fa-user" style="color:var(--primary,#0ea5a4)"></i> Informasi Pelapor
        </h4>
        <div style="background:#f8fafc;padding:12px;border-radius:8px;border-left:3px solid var(--primary,#0ea5a4)">
            @if($report->is_anonymous)
                {{-- Laporan Anonim --}}
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:40px;height:40px;background:#9ca3af;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:18px">
                        <i class="fas fa-user-secret"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;color:#6b7280">
                            <i class="fas fa-eye-slash"></i> Pelapor Anonim
                        </div>
                        <div class="small-muted">Identitas dirahasiakan</div>
                    </div>
                </div>
            @else
                {{-- Laporan Publik --}}
                @php
                    $reporter = $report->resident->user ?? null;
                    $isLoggedIn = auth()->check();
                    
                    // Function to censor text
                    $censorText = function($text, $showCount = 2) {
                        if (strlen($text) <= $showCount * 2) {
                            return str_repeat('*', strlen($text));
                        }
                        return substr($text, 0, $showCount) . str_repeat('*', strlen($text) - ($showCount * 2)) . substr($text, -$showCount);
                    };
                    
                    $censorEmail = function($email) {
                        if (!$email) return '***@***.***';
                        $parts = explode('@', $email);
                        if (count($parts) !== 2) return '***@***.***';
                        $localPart = $parts[0];
                        $domainPart = $parts[1];
                        
                        $censoredLocal = strlen($localPart) > 2 
                            ? substr($localPart, 0, 2) . str_repeat('*', strlen($localPart) - 2)
                            : str_repeat('*', strlen($localPart));
                        
                        $domainParts = explode('.', $domainPart);
                        $censoredDomain = strlen($domainParts[0]) > 1
                            ? substr($domainParts[0], 0, 1) . str_repeat('*', strlen($domainParts[0]) - 1)
                            : str_repeat('*', strlen($domainParts[0]));
                        
                        return $censoredLocal . '@' . $censoredDomain . '.' . (isset($domainParts[1]) ? $domainParts[1] : '***');
                    };
                    
                    $displayName = $isLoggedIn && $reporter 
                        ? ($reporter->name ?? $reporter->username ?? 'Unknown')
                        : ($reporter ? $censorText($reporter->name ?? $reporter->username ?? 'Unknown', 2) : 'Unknown');
                    
                    $displayUsername = $isLoggedIn && $reporter
                        ? ('@' . ($reporter->username ?? 'unknown'))
                        : ($reporter ? ('@' . $censorText($reporter->username ?? 'unknown', 2)) : '@unknown');
                    
                    $displayEmail = $isLoggedIn && $reporter
                        ? ($reporter->email ?? 'email@hidden.com')
                        : ($reporter ? $censorEmail($reporter->email ?? 'email@hidden.com') : 'email@hidden.com');
                @endphp
                
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                    @if($reporter)
                        <x-avatar :model="$reporter" size="48" />
                    @else
                        <div style="width:48px;height:48px;background:#d1d5db;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:20px">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                    <div>
                        <div style="font-weight:600;display:flex;align-items:center;gap:8px">
                            {{ $displayName }}
                            @if(!$isLoggedIn)
                                <span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:500">
                                    <i class="fas fa-eye-slash"></i> Tersensor
                                </span>
                            @endif
                        </div>
                        <div class="small-muted">{{ $displayUsername }}</div>
                    </div>
                </div>
                
                <div style="display:grid;grid-template-columns:auto 1fr;gap:8px;font-size:14px">
                    <div style="color:#6b7280"><i class="fas fa-calendar"></i> Bergabung:</div>
                    <div>
                        @if($isLoggedIn && $reporter)
                            {{ optional($reporter->created_at)->format('d M Y') }}
                        @else
                            <span style="filter:blur(3px);user-select:none;pointer-events:none">{{ optional($reporter->created_at ?? now())->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                
                @if(!$isLoggedIn)
                    <div style="margin-top:12px;padding:10px;background:#fffbeb;border-radius:6px;border-left:3px solid #f59e0b">
                        <div style="font-size:13px;color:#92400e">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Login untuk melihat identitas lengkap pelapor</strong>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Lokasi --}}
    @if($report->address || $report->location_text || ($report->latitude && $report->longitude))
        <div style="margin-bottom:20px">
            <h4 style="margin:0 0 8px 0;font-size:1rem">
                <i class="fas fa-map-marker-alt" style="color:var(--primary,#0ea5a4)"></i> Lokasi Kejadian
            </h4>
            <div style="background:#f8fafc;padding:12px;border-radius:8px;border-left:3px solid var(--primary,#0ea5a4)">
                @if($report->address)
                    <div style="margin-bottom:8px">
                        <strong>Alamat:</strong> {{ $report->address }}
                    </div>
                @endif
                @if($report->location_text)
                    <div style="margin-bottom:8px">
                        <strong>Detail Lokasi:</strong> {{ $report->location_text }}
                    </div>
                @endif
                @if($report->latitude && $report->longitude)
                    <div style="margin-bottom:8px">
                        <strong>Koordinat:</strong> {{ $report->latitude }}, {{ $report->longitude }}
                        <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" 
                           target="_blank" 
                           style="margin-left:8px;color:var(--primary,#0ea5a4);text-decoration:none">
                            <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Lampiran --}}
    @if(!empty($report->image))
        <div style="margin-bottom:20px">
            <h4 style="margin:0 0 8px 0;font-size:1rem">Lampiran</h4>
            @php
                $img = Illuminate\Support\Str::startsWith($report->image, ['http://','https://','data:'])
                    ? $report->image
                    : (Illuminate\Support\Facades\Storage::disk('public')->exists($report->image)
                        ? route('attachments.show', ['path' => ltrim($report->image, '/\\')])
                        : null);
            @endphp
            @if($img)
                <a href="{{ $img }}" target="_blank">
                    <img src="{{ $img }}" alt="Lampiran" style="max-width:400px;border-radius:8px;border:1px solid #e6e6e6">
                </a>
            @else
                <span class="small-muted">Lampiran tidak tersedia</span>
            @endif
        </div>
    @endif

    {{-- Info Petugas yang Menghandle --}}
    @if($report->assignedTo)
        <div style="margin-bottom:20px">
            <h4 style="margin:0 0 8px 0;font-size:1rem">Ditangani Oleh</h4>
            <div style="display:flex;align-items:center;gap:12px;background:#f8fafc;padding:12px;border-radius:8px">
                <x-avatar :model="$report->assignedTo" size="48" />
                <div>
                    <div style="font-weight:600">{{ $report->assignedTo->username ?? $report->assignedTo->name }}</div>
                    <div class="small-muted">{{ $report->assignedTo->email }}</div>
                    @if($report->assigned_at)
                        <div class="small-muted">
                            <i class="fas fa-clock"></i> Diambil: {{ optional($report->assigned_at)->format('d M Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div style="margin-bottom:20px">
            <div style="background:#fef3c7;padding:12px;border-radius:8px;border-left:3px solid #f59e0b">
                <i class="fas fa-exclamation-triangle"></i> Laporan ini belum diteruskan ke instansi terkait
            </div>
        </div>
    @endif

    {{-- Riwayat Status --}}
    @if($report->statuses && $report->statuses->count())
        <div style="margin-bottom:20px">
            <h4 style="margin:0 0 12px 0;font-size:1rem">Riwayat Status</h4>
            <div style="position:relative;padding-left:32px">
                @foreach($report->statuses as $index => $status)
                    <div style="position:relative;margin-bottom:16px">
                        {{-- Timeline dot --}}
                        <div style="position:absolute;left:-32px;top:0;width:20px;height:20px;background:var(--primary,#0ea5a4);border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 2px var(--primary,#0ea5a4)"></div>
                        
                        {{-- Timeline line --}}
                        @if($index < $report->statuses->count() - 1)
                            <div style="position:absolute;left:-23px;top:20px;width:2px;height:calc(100% + 16px);background:#e6e6e6"></div>
                        @endif

                        {{-- Content --}}
                        <div style="background:#f8fafc;padding:12px;border-radius:8px;border-left:3px solid var(--primary,#0ea5a4)">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                                <strong>{{ $status->status }}</strong>
                                <span class="small-muted">{{ optional($status->created_at)->format('d M Y H:i') }}</span>
                            </div>
                            @if($status->notes)
                                <div class="small-muted">{{ $status->notes }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div style="background:#fef3c7;padding:12px;border-radius:8px;border-left:3px solid #f59e0b">
            <i class="fas fa-info-circle"></i> Belum ada riwayat status untuk laporan ini
        </div>
    @endif
</div>
@endsection
