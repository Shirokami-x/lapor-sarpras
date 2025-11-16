@extends('layouts.app')

@section('head')
    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Edit Sarpras</h3>
            <a href="{{ route('admin.sarpras.show', $sarpras->id) }}" class="btn btn-secondary">Kembali</a>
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

        <form action="{{ route('admin.sarpras.update', $sarpras->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom:12px">
                <label class="small">Nama Sarpras <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $sarpras->name) }}" required>
            </div>

            <div style="margin-bottom:12px">
                <label class="small">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $sarpras->description) }}</textarea>
            </div>

            {{-- Lokasi via Google Maps --}}
            <div style="margin-bottom:15px">
                <label class="small">
                    <i class="fas fa-map-marker-alt" style="color:#0ea5a4"></i> Lokasi Sarpras <span style="color:red">*</span>
                    <span style="font-size:11px;color:#666;font-weight:normal"> - Klik pada peta untuk menandai lokasi</span>
                </label>
                <div style="margin-top:8px;position:relative">
                    <button type="button" id="getMyLocationBtn" class="btn btn-info" style="margin-bottom:8px">
                        <i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya
                    </button>
                    <div id="map" style="height:350px;border-radius:8px;border:2px solid #e5e7eb;z-index:1"></div>
                    <div style="font-size:12px;color:#374151;margin-top:8px;padding:10px;background:#f9fafb;border-radius:6px">
                        <div style="margin-bottom:4px">
                            <strong><i class="fas fa-map-pin"></i> Koordinat:</strong> 
                            <span id="coordinatesDisplay">{{ $sarpras->latitude && $sarpras->longitude ? $sarpras->latitude.', '.$sarpras->longitude : 'Belum dipilih' }}</span>
                        </div>
                        <div id="addressDisplay" style="{{ $sarpras->location ? '' : 'display:none' }}">
                            <strong><i class="fas fa-map-marker-alt"></i> Alamat:</strong> 
                            <span id="addressText">{{ $sarpras->location ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="latitudeInput" name="latitude" value="{{ old('latitude', $sarpras->latitude) }}" required>
                <input type="hidden" id="longitudeInput" name="longitude" value="{{ old('longitude', $sarpras->longitude) }}" required>
                <input type="hidden" id="locationInput" name="location" value="{{ old('location', $sarpras->location) }}">
            </div>

            <div style="margin-bottom:12px">
                <label class="small">Kondisi</label>
                <select name="condition" class="form-control">
                    <option value="">Pilih Kondisi</option>
                    <option value="baik" {{ old('condition', $sarpras->condition) == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ old('condition', $sarpras->condition) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="perlu_perbaikan" {{ old('condition', $sarpras->condition) == 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                </select>
            </div>

            <div style="margin-bottom:12px">
                <label class="small">Tanggal Pembelian</label>
                <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', optional($sarpras->purchase_date)->format('Y-m-d')) }}">
            </div>

            <div style="margin-bottom:12px">
                <label class="small">Harga</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $sarpras->price) }}" step="0.01" min="0">
            </div>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.sarpras.show', $sarpras->id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <!-- Leaflet JS for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        // Initialize map with existing location or default
        let defaultLat = {{ $sarpras->latitude ?? -6.200000 }};
        let defaultLng = {{ $sarpras->longitude ?? 106.816666 }};
        let hasExistingLocation = {{ $sarpras->latitude && $sarpras->longitude ? 'true' : 'false' }};
        
        const map = L.map('map').setView([defaultLat, defaultLng], hasExistingLocation ? 16 : 13);
        
        // Add Google Maps tiles
        L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '© Google Maps'
        }).addTo(map);
        
        let marker = null;
        
        // Add existing marker if location exists
        if (hasExistingLocation) {
            marker = L.marker([defaultLat, defaultLng], {
                draggable: true
            }).addTo(map);
            
            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updateLocation(position.lat, position.lng);
            });
        }
        
        // Function to get address from coordinates
        async function getAddressFromCoords(lat, lng) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                const data = await response.json();
                
                if (data && data.display_name) {
                    return data.display_name;
                }
                return null;
            } catch (error) {
                console.error('Error getting address:', error);
                return null;
            }
        }
        
        // Function to update marker and coordinates
        async function updateLocation(lat, lng) {
            if (marker) {
                map.removeLayer(marker);
            }
            
            marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);
            
            document.getElementById('latitudeInput').value = lat.toFixed(8);
            document.getElementById('longitudeInput').value = lng.toFixed(8);
            
            document.getElementById('coordinatesDisplay').innerHTML = 
                lat.toFixed(6) + ', ' + lng.toFixed(6) + 
                ' <span style="color:#16a34a"><i class="fas fa-check-circle"></i> Lokasi dipilih</span>';
            
            const addressDisplay = document.getElementById('addressDisplay');
            const addressText = document.getElementById('addressText');
            const locationInput = document.getElementById('locationInput');
            
            addressText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari alamat...';
            addressDisplay.style.display = 'block';
            
            const address = await getAddressFromCoords(lat, lng);
            if (address) {
                addressText.textContent = address;
                locationInput.value = address;
            } else {
                addressText.textContent = 'Alamat tidak ditemukan';
                locationInput.value = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            }
            
            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updateLocation(position.lat, position.lng);
            });
        }
        
        // Click on map to set location
        map.on('click', function(e) {
            updateLocation(e.latlng.lat, e.latlng.lng);
        });
        
        // Get My Location button
        document.getElementById('getMyLocationBtn').addEventListener('click', function() {
            const btn = this;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil lokasi...';
            btn.disabled = true;
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        map.setView([lat, lng], 16);
                        updateLocation(lat, lng);
                        
                        btn.innerHTML = '<i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya';
                        btn.disabled = false;
                    },
                    function(error) {
                        alert('Gagal mengambil lokasi. Pastikan GPS aktif dan izin lokasi diberikan.');
                        btn.innerHTML = '<i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya';
                        btn.disabled = false;
                    }
                );
            } else {
                alert('Browser Anda tidak mendukung Geolocation.');
                btn.innerHTML = '<i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya';
                btn.disabled = false;
            }
        });
    </script>
@endsection
