@extends('layouts.app')

@section('head')
    @if($sarpras->latitude && $sarpras->longitude)
        <!-- Leaflet CSS for Maps -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endif
@endsection

@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Detail Sarpras</h3>
            <div style="display:flex;gap:8px">
                <a href="{{ route('admin.sarpras.edit', $sarpras->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.sarpras.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card-app" style="padding:12px">
            <div class="small-muted">Nama Sarpras</div>
            <div><strong>{{ $sarpras->name }}</strong></div>
            
            <div class="small-muted" style="margin-top:12px">Deskripsi</div>
            <div>{{ $sarpras->description ?? '—' }}</div>
            
            <div class="small-muted" style="margin-top:12px">Lokasi</div>
            <div>{{ $sarpras->location ?? '—' }}</div>

            <!-- Peta dan Link Google Maps -->
            @if($sarpras->latitude && $sarpras->longitude)
                <div class="small-muted" style="margin-top:12px">
                    <i class="fas fa-map-marker-alt" style="color:#0ea5a4"></i> Peta Lokasi
                </div>
                <div style="margin-top:8px">
                    <div id="map" style="height:300px;border-radius:8px;border:2px solid #e5e7eb"></div>
                    <div style="font-size:12px;color:#374151;margin-top:8px;padding:10px;background:#f9fafb;border-radius:6px">
                        <div style="margin-bottom:4px">
                            <strong><i class="fas fa-map-pin"></i> Koordinat:</strong> 
                            {{ $sarpras->latitude }}, {{ $sarpras->longitude }}
                        </div>
                        <a href="https://www.google.com/maps?q={{ $sarpras->latitude }},{{ $sarpras->longitude }}" 
                           target="_blank" 
                           class="btn btn-sm btn-info" 
                           style="margin-top:8px">
                            <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
            @endif
            
            <div class="small-muted" style="margin-top:12px">Kondisi</div>
            <div>
                @if($sarpras->condition == 'baik')
                    <span class="badge" style="background:#10b981;color:#fff">Baik</span>
                @elseif($sarpras->condition == 'rusak')
                    <span class="badge" style="background:#ef4444;color:#fff">Rusak</span>
                @elseif($sarpras->condition == 'perlu_perbaikan')
                    <span class="badge" style="background:#f59e0b;color:#fff">Perlu Perbaikan</span>
                @else
                    —
                @endif
            </div>
            
            <div class="small-muted" style="margin-top:12px">Tanggal Pembelian</div>
            <div>{{ optional($sarpras->purchase_date)->format('Y-m-d') ?? '—' }}</div>
            
            <div class="small-muted" style="margin-top:12px">Harga</div>
            <div>{{ $sarpras->price ? 'Rp ' . number_format($sarpras->price, 0, ',', '.') : '—' }}</div>
            
            <div class="small-muted" style="margin-top:12px">Dibuat</div>
            <div>{{ optional($sarpras->created_at)->format('Y-m-d H:i') }}</div>
        </div>
    </div>

    @if($sarpras->latitude && $sarpras->longitude)
        <!-- Leaflet JS for Maps -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        
        <script>
            // Initialize map with sarpras location
            const map = L.map('map').setView([{{ $sarpras->latitude }}, {{ $sarpras->longitude }}], 16);
            
            // Add Google Maps tiles
            L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                attribution: '© Google Maps'
            }).addTo(map);
            
            // Add marker for sarpras location
            const marker = L.marker([{{ $sarpras->latitude }}, {{ $sarpras->longitude }}]).addTo(map);
            marker.bindPopup('<strong>{{ $sarpras->name }}</strong><br>{{ $sarpras->location }}').openPopup();
        </script>
    @endif
@endsection
