@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Detail Pengaduan {{ $report->code ?? ('#'.$report->id) }}</h3>
            <div style="display:flex;gap:8px">
                <a href="{{ route('reports.print', $report->id) }}" class="btn btn-info" target="_blank"><i class="fas fa-print"></i> Cetak</a>
                @php($isPetugas = auth()->check() && auth()->user()->hasRole('petugas'))
                <a href="{{ $isPetugas ? route('admin.pengaduan.index') : route('reports.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Judul</div>
                <div><strong>{{ $report->title }}</strong></div>
                <div class="small-muted" style="margin-top:8px">Kategori</div>
                <div>
                    {{ data_get($report,'category.name','-') }}
                    @if($report->custom_category)
                        <span style="color:#666;font-size:0.9em"> → {{ $report->custom_category }}</span>
                    @endif
                </div>
                <div class="small-muted" style="margin-top:8px">Pelapor</div>
                <div>
                    @if(data_get($report, 'is_anonymous'))
                        <span style="display:flex;align-items:center;gap:6px">
                            <i class="fas fa-user-secret" style="color:#6b7280"></i> Anonim
                        </span>
                    @elseif($report->resident && $report->resident->user)
                        <div style="display:flex;align-items:center;gap:8px">
                            <x-avatar :model="$report->resident->user" size="32" />
                            <div>
                                <div style="font-weight:600">{{ $report->resident->user->name ?? $report->resident->user->username }}</div>
                                <div style="font-size:12px;color:#6b7280">{{ '@' . ($report->resident->user->username ?? 'unknown') }}</div>
                                <div style="font-size:12px;color:#9ca3af">
                                    <i class="fas fa-calendar" style="font-size:10px"></i> 
                                    Bergabung: {{ optional($report->resident->user->created_at)->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    @else
                        {{ data_get($report, 'resident.user.username') ?? data_get($report, 'user.username') ?? '—' }}
                    @endif
                </div>
                <div class="small-muted" style="margin-top:8px">Tanggal Laporan</div>
                <div>{{ optional($report->created_at)->format('Y-m-d H:i') }}</div>
            </div>
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Deskripsi</div>
                <div>{{ $report->description }}</div>
            </div>
        </div>

        {{-- Lokasi Kejadian --}}
        @if($report->address || $report->location_text || ($report->latitude && $report->longitude))
            <div class="card-app" style="padding:12px;margin-top:12px">
                <div class="small-muted" style="margin-bottom:8px">
                    <i class="fas fa-map-marker-alt"></i> Lokasi Kejadian
                </div>
                @if($report->address)
                    <div style="margin-bottom:6px">
                        <strong>Alamat:</strong> {{ $report->address }}
                    </div>
                @endif
                @if($report->location_text)
                    <div style="margin-bottom:6px">
                        <strong>Detail Lokasi:</strong> {{ $report->location_text }}
                    </div>
                @endif
                @if($report->latitude && $report->longitude)
                    <div style="margin-bottom:6px">
                        <strong>Koordinat:</strong> {{ $report->latitude }}, {{ $report->longitude }}
                        <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" 
                           target="_blank" 
                           class="btn btn-sm btn-info" 
                           style="margin-left:8px;display:inline-flex;align-items:center;gap:6px;padding:4px 10px;font-size:0.85rem">
                            <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                        </a>
                    </div>
                @endif
            </div>
        @endif

        @if(!empty($report->image))
            <div class="card-app" style="padding:12px;margin-top:12px">
                <div class="small-muted">Lampiran</div>
                @php(
                    $img =
                        \Illuminate\Support\Str::startsWith($report->image, ['http://','https://','data:'])
                            ? $report->image
                            : (\Illuminate\Support\Facades\Storage::disk('public')->exists($report->image)
                                ? route('attachments.show', ['path' => ltrim($report->image, '/\\')])
                                : null)
                )
                @if($img)
                    <a href="{{ $img }}" target="_blank" onclick="window.open('{{ $img }}','imgPreview','width=1000,height=800,noopener'); return false;">
                        <img src="{{ $img }}" alt="Lampiran" style="max-width:420px;border-radius:8px;border:1px solid #e6e6e6">
                    </a>
                @else
                    <div class="small-muted">—</div>
                @endif
            </div>
        @endif

        {{-- Informasi Penerusan ke Instansi --}}
        @if($report->forwarded_to_institution_id)
            <div class="card-app" style="padding:12px;margin-top:12px;background:#f0fdf4;border:1px solid #86efac">
                <div style="display:flex;gap:12px;align-items:start">
                    <div style="color:#16a34a;font-size:24px">
                        <i class="fas fa-share"></i>
                    </div>
                    <div style="flex:1">
                        <h4 style="margin:0 0 8px 0;color:#15803d">Laporan Telah Diteruskan</h4>
                        <div style="margin-bottom:6px">
                            <strong>Instansi:</strong> {{ $report->forwardedToInstitution->name ?? '-' }}
                        </div>
                        <div style="margin-bottom:6px">
                            <strong>Waktu Penerusan:</strong> {{ optional($report->forwarded_at)->format('d M Y H:i') ?? '-' }}
                        </div>
                        @if($report->forwarding_notes)
                            <div>
                                <strong>Catatan:</strong> {{ $report->forwarding_notes }}
                            </div>
                        @endif
                        @can('manage institutions')
                            <div style="margin-top:8px">
                                <a href="{{ route('admin.institutions.show', $report->forwarded_to_institution_id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-building"></i> Lihat Instansi
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        @endif

        {{-- Tombol Terima Laporan untuk Petugas --}}
        @php($hasAccepted = $report->statuses()->where('status', 'delivered')->exists())
        @if(auth()->check() && auth()->user()->hasAnyRole(['admin','petugas']) && !$hasAccepted)
            <div class="card-app" style="padding:12px;margin-top:12px;background:#eff6ff;border:1px solid #93c5fd">
                <div style="display:flex;gap:12px;align-items:start">
                    <div style="color:#2563eb;font-size:24px">
                        <i class="fas fa-hand-paper"></i>
                    </div>
                    <div style="flex:1">
                        <h4 style="margin:0 0 8px 0;color:#1e40af">Terima Laporan</h4>
                        <p style="margin:0 0 12px 0;color:#475569;font-size:14px">
                            Klik tombol di bawah untuk menerima laporan ini. Setelah diterima, Anda dapat meneruskan ke instansi terkait untuk ditindaklanjuti.
                        </p>
                        <form method="POST" action="{{ route('reports.claim', $report->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Terima laporan ini?')">
                                <i class="fas fa-hand-paper"></i> Terima Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        {{-- Informasi Status Diterima --}}
        @if($hasAccepted)
            @php($acceptedStatus = $report->statuses()->where('status', 'delivered')->latest()->first())
            <div class="card-app" style="padding:12px;margin-top:12px;background:#d1fae5;border:1px solid #6ee7b7">
                <div style="display:flex;gap:12px;align-items:start">
                    <div style="color:#059669;font-size:24px">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div style="flex:1">
                        <h4 style="margin:0 0 8px 0;color:#065f46">Laporan Telah Diterima</h4>
                        <div style="margin-bottom:6px">
                            <strong>Diterima pada:</strong> {{ optional($acceptedStatus->created_at)->format('d M Y H:i') ?? '-' }}
                        </div>
                        @if($acceptedStatus && $acceptedStatus->description)
                            <div>
                                {{ $acceptedStatus->description }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Teruskan ke Instansi (Admin/Petugas) --}}
        @can('manage institutions')
            @if(!$report->forwarded_to_institution_id)
                <div class="card-app" style="padding:12px;margin-top:12px">
                    <h4 style="margin:0 0 10px 0">
                        <i class="fas fa-share"></i> Teruskan Laporan ke Instansi
                    </h4>
                    <p style="color:#6b7280;margin:0 0 12px 0;font-size:0.95rem">
                        Laporan ini belum diteruskan ke instansi terkait. Pilih instansi yang tepat untuk menangani laporan ini.
                    </p>
                    <button type="button" class="btn btn-info" onclick="openForwardModal()">
                        <i class="fas fa-paper-plane"></i> Teruskan ke Instansi
                    </button>
                </div>
            @endif
        @endcan

        @php($canComplete = auth()->check() && auth()->user()->hasAnyRole(['admin', 'petugas']))
        @php($latestStatus = $report->statuses && $report->statuses->last() ? $report->statuses->last()->status : null)
        
        {{-- Tombol Setujui jika status masih pending --}}
        @if($latestStatus == 'pending' && auth()->check() && auth()->user()->hasAnyRole(['admin','petugas']))
            <div class="card-app" style="padding:12px;margin-top:12px">
                <h4 style="margin:0 0 10px 0">Persetujuan Laporan</h4>
                <p style="margin:0 0 12px 0;color:#666">Laporan ini menunggu persetujuan. Klik tombol di bawah untuk menyetujui atau menolak.</p>
                <div style="display:flex;gap:8px">
                    <form method="POST" action="{{ route('reports.approve', $report->id) }}" style="display:inline">
                        @csrf
                        <button class="btn btn-success" type="submit" onclick="return confirm('Setujui laporan ini?')">
                            <i class="fas fa-check-circle"></i> Setujui Laporan
                        </button>
                    </form>
                    @if(!in_array($latestStatus, ['completed', 'rejected']))
                        <button type="button" class="btn btn-danger" onclick="openRejectModal()">
                            <i class="fas fa-times"></i> Tolak Laporan
                        </button>
                    @endif
                </div>
            </div>
        @endif
        
        {{-- Form Tandai Selesai - hanya muncul jika laporan sudah disetujui (bukan pending/completed/rejected) --}}
        @if($canComplete && !in_array($latestStatus, ['pending', 'completed', 'rejected']))
            <div class="card-app" style="padding:12px;margin-top:12px">
                <h4 style="margin:0 0 10px 0">Tandai Laporan Selesai</h4>
                @if($errors && $errors->any())
                    <div class="small-muted" style="color:#b91c1c;margin-bottom:8px">
                        @foreach($errors->all() as $e)
                            <div>• {{ $e }}</div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('reports.complete', $report->id) }}" enctype="multipart/form-data" style="display:grid;grid-template-columns:1fr;gap:10px;max-width:520px">
                    @csrf
                    <div>
                        <label class="small-muted">Deskripsi Penyelesaian <span style="color:#ef4444">*</span></label>
                        <textarea name="description" required rows="3" class="form-control" style="width:100%;padding:8px;border-radius:8px;border:1px solid #e6e6e6">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="small-muted">Lampiran Bukti (opsional)</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div style="display:flex;gap:8px">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-check"></i> Tandai Selesai</button>
                        <button type="button" class="btn btn-danger" onclick="openRejectModal()"><i class="fas fa-times"></i> Tolak Laporan</button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Modal Tolak Laporan --}}
        <div id="rejectModal" class="modal-overlay" style="display:none">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 style="margin:0;display:flex;align-items:center;gap:10px">
                            <i class="fas fa-times-circle" style="color:#ef4444"></i>
                            Tolak Laporan
                        </h3>
                        <button type="button" class="modal-close-btn" onclick="closeRejectModal()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('reports.reject', $report->id) }}" id="rejectForm">
                        @csrf
                        <div class="modal-body">
                            <p style="margin:0 0 12px 0;font-size:15px;color:#374151">
                                Apakah Anda yakin ingin menolak laporan ini?
                            </p>
                            <div style="background:#fff1f2;border:1px solid #fecaca;padding:10px;border-radius:8px;margin-bottom:12px">
                                <p style="margin:0;font-size:13px;color:#991b1b">
                                    <strong>Perhatian:</strong> Laporan yang ditolak tidak dapat dikembalikan ke status sebelumnya.
                                </p>
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:6px;font-weight:600;color:#1f2937">
                                    Alasan Penolakan <span style="color:#ef4444">*</span>
                                </label>
                                <textarea name="reason" rows="4" required 
                                    placeholder="Jelaskan alasan penolakan laporan ini (minimal 10 karakter)..."
                                    style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;font-family:inherit;resize:vertical"></textarea>
                                <small style="color:#6b7280;font-size:12px">Alasan ini akan dilihat oleh pelapor</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">
                                <i class="fas fa-times"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times-circle"></i> Ya, Tolak Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Teruskan ke Instansi --}}
        @can('manage institutions')
            <div id="forwardModal" class="modal-overlay" style="display:none">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3 style="margin:0;display:flex;align-items:center;gap:10px">
                                <i class="fas fa-share" style="color:#3b82f6"></i>
                                Teruskan ke Instansi
                            </h3>
                            <button type="button" class="modal-close-btn" onclick="closeForwardModal()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <form method="POST" action="{{ route('reports.forward', $report->id) }}" id="forwardForm">
                            @csrf
                            <div class="modal-body">
                                <p style="margin:0 0 12px 0;font-size:15px;color:#374151">
                                    Pilih instansi yang akan menangani laporan ini
                                </p>
                                
                                <div style="margin-bottom:16px">
                                    <label style="display:block;margin-bottom:6px;font-weight:600;color:#1f2937">
                                        Pilih Instansi <span style="color:#ef4444">*</span>
                                    </label>
                                    <select name="institution_id" required class="form-control" id="institutionSelect" onchange="updateInstitutionInfo()">
                                        <option value="">-- Pilih Instansi --</option>
                                        @php($institutions = \App\Models\Institution::active()->orderBy('name')->get())
                                        @foreach($institutions as $inst)
                                            <option value="{{ $inst->id }}" 
                                                    data-type="{{ $inst->type }}" 
                                                    data-category="{{ $inst->category }}"
                                                    data-location="{{ trim(implode(', ', array_filter([$inst->city, $inst->province]))) }}"
                                                    data-phone="{{ $inst->phone }}"
                                                    data-email="{{ $inst->email }}">
                                                {{ $inst->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    
                                    <div id="institutionInfo" style="display:none;margin-top:10px;padding:10px;background:#f9fafb;border-radius:6px;font-size:13px">
                                        <div style="margin-bottom:4px">
                                            <strong>Tipe:</strong> <span id="instType"></span>
                                        </div>
                                        <div style="margin-bottom:4px" id="instCategoryDiv">
                                            <strong>Kategori:</strong> <span id="instCategory"></span>
                                        </div>
                                        <div style="margin-bottom:4px" id="instLocationDiv">
                                            <strong>Lokasi:</strong> <span id="instLocation"></span>
                                        </div>
                                        <div style="margin-bottom:4px" id="instPhoneDiv">
                                            <strong>Telepon:</strong> <span id="instPhone"></span>
                                        </div>
                                        <div id="instEmailDiv">
                                            <strong>Email:</strong> <span id="instEmail"></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label style="display:block;margin-bottom:6px;font-weight:600;color:#1f2937">
                                        Catatan Penerusan (opsional)
                                    </label>
                                    <textarea name="notes" rows="3" 
                                        placeholder="Tambahkan catatan atau informasi tambahan untuk instansi tujuan..."
                                        style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;font-family:inherit;resize:vertical"></textarea>
                                    <small style="color:#6b7280;font-size:12px">Catatan ini akan terlihat di detail laporan</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" onclick="closeForwardModal()">
                                    <i class="fas fa-times"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Teruskan Laporan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endcan

        <style>
            .modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 99999;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: fadeIn 0.2s ease;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            .modal-dialog {
                width: 90%;
                max-width: 500px;
                animation: slideIn 0.3s ease;
            }
            
            @keyframes slideIn {
                from {
                    transform: translateY(-50px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            
            .modal-content {
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                overflow: hidden;
            }
            
            .modal-header {
                padding: 20px 24px;
                border-bottom: 1px solid #e6e6e6;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            
            .modal-close-btn {
                background: none;
                border: 0;
                cursor: pointer;
                color: #6b7280;
                font-size: 20px;
                width: 32px;
                height: 32px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 6px;
                transition: all 0.2s;
            }
            
            .modal-close-btn:hover {
                background: #f3f4f6;
                color: #111;
            }
            
            .modal-body {
                padding: 24px;
            }
            
            .modal-footer {
                padding: 16px 24px;
                background: #f8fafa;
                border-top: 1px solid #e6e6e6;
                display: flex;
                gap: 10px;
                justify-content: flex-end;
            }
        </style>

        <script>
            function openRejectModal() {
                const modal = document.getElementById('rejectModal');
                if (modal) {
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            }
            
            function closeRejectModal() {
                const modal = document.getElementById('rejectModal');
                if (modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                }
            }

            function openForwardModal() {
                const modal = document.getElementById('forwardModal');
                if (modal) {
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            }
            
            function closeForwardModal() {
                const modal = document.getElementById('forwardModal');
                if (modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                }
            }

            function updateInstitutionInfo() {
                const select = document.getElementById('institutionSelect');
                const infoDiv = document.getElementById('institutionInfo');
                const selectedOption = select.options[select.selectedIndex];
                
                if (select.value) {
                    document.getElementById('instType').textContent = selectedOption.dataset.type || '-';
                    
                    const category = selectedOption.dataset.category;
                    const categoryDiv = document.getElementById('instCategoryDiv');
                    if (category) {
                        document.getElementById('instCategory').textContent = category;
                        categoryDiv.style.display = 'block';
                    } else {
                        categoryDiv.style.display = 'none';
                    }
                    
                    const location = selectedOption.dataset.location;
                    const locationDiv = document.getElementById('instLocationDiv');
                    if (location) {
                        document.getElementById('instLocation').textContent = location;
                        locationDiv.style.display = 'block';
                    } else {
                        locationDiv.style.display = 'none';
                    }
                    
                    const phone = selectedOption.dataset.phone;
                    const phoneDiv = document.getElementById('instPhoneDiv');
                    if (phone) {
                        document.getElementById('instPhone').textContent = phone;
                        phoneDiv.style.display = 'block';
                    } else {
                        phoneDiv.style.display = 'none';
                    }
                    
                    const email = selectedOption.dataset.email;
                    const emailDiv = document.getElementById('instEmailDiv');
                    if (email) {
                        document.getElementById('instEmail').textContent = email;
                        emailDiv.style.display = 'block';
                    } else {
                        emailDiv.style.display = 'none';
                    }
                    
                    infoDiv.style.display = 'block';
                } else {
                    infoDiv.style.display = 'none';
                }
            }
            
            // Close modal when clicking outside
            document.addEventListener('click', function(e) {
                const rejectModal = document.getElementById('rejectModal');
                if (rejectModal && e.target === rejectModal) {
                    closeRejectModal();
                }
                
                const forwardModal = document.getElementById('forwardModal');
                if (forwardModal && e.target === forwardModal) {
                    closeForwardModal();
                }
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const rejectModal = document.getElementById('rejectModal');
                    if (rejectModal && rejectModal.style.display === 'flex') {
                        closeRejectModal();
                    }
                    
                    const forwardModal = document.getElementById('forwardModal');
                    if (forwardModal && forwardModal.style.display === 'flex') {
                        closeForwardModal();
                    }
                }
            });
        </script>
    </div>
@endsection
