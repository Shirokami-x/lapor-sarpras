@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <style>
        @media (max-width: 768px) {
            .profile-form-container {
                max-width: 100% !important;
            }
            .profile-edit-header {
                flex-direction: column !important;
                text-align: center;
            }
            .profile-avatar-large {
                margin: 0 auto 16px auto;
            }
        }
        
        /* Cropper Modal */
        .cropper-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .cropper-modal.active {
            display: flex;
        }
        
        .cropper-container-wrapper {
            background: white;
            border-radius: 12px;
            padding: 24px;
            max-width: 800px;
            width: 100%;
            max-height: 90vh;
            overflow: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .cropper-image-container {
            width: 100%;
            max-width: 600px;
            height: 400px;
            margin: 0 auto;
            background: #f3f4f6;
            border-radius: 8px;
            overflow: hidden;
        }
        
        #image-to-crop {
            max-width: 100%;
            max-height: 100%;
            display: block;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        #image-to-crop.loaded {
            opacity: 1;
        }
        
        .cropper-controls {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .cropper-controls button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .btn-crop-apply {
            background: #0ea5a4;
            color: white;
        }
        
        .btn-crop-apply:hover {
            background: #0d9594;
        }
        
        .btn-crop-cancel {
            background: #6b7280;
            color: white;
        }
        
        .btn-crop-cancel:hover {
            background: #4b5563;
        }
    </style>
    
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px">
            <h3 class="page-title" style="margin:0">Edit Profil</h3>
            <a href="{{ route('profile.show') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if($errors && $errors->any())
            <div class="alert alert-danger" style="padding:12px;background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;margin-bottom:12px">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="profile-form-container" style="max-width:600px">
            @csrf
            @method('PUT')

            <div class="profile-edit-header" style="display:flex;align-items:center;gap:20px;margin-bottom:20px">
                <div class="profile-avatar-large" style="width:100px;height:100px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2.5rem;font-weight:700;box-shadow:0 4px 6px rgba(0,0,0,0.1)">
                    <x-avatar :model="$user" size="100" />
                </div>
                <div>
                    <h4 style="margin:0 0 4px 0">{{ $user->username ?? $user->name ?? 'Pengguna' }}</h4>
                    <div class="small-muted">Ubah informasi profil Anda di bawah</div>
                </div>
            </div>

            <div style="display:grid;gap:14px">
                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">Foto Profil (avatar)</label>
                    <div class="avatar-upload" style="margin-bottom:10px">
                        <div class="avatar-preview" style="width:100px;height:100px;position:relative;margin-bottom:10px">
                            <div id="avatar-preview-container">
                                @if($user->avatar)
                                    <img id="avatar-preview" src="{{ asset('storage/' . $user->avatar) }}" 
                                        alt="Preview" style="width:100%;height:100%;object-fit:cover;border-radius:50%;border:2px solid #e5e7eb">
                                @else
                                    @php
                                        $username = $user->username ?? $user->name ?? 'User';
                                        $name = $user->name ?? $username;
                                        $words = explode(' ', trim($name));
                                        if (count($words) >= 2) {
                                            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                        } else {
                                            $initials = strtoupper(substr($username, 0, 2));
                                        }
                                        $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2', '#F8B739', '#52B788'];
                                        $colorIndex = array_sum(array_map('ord', str_split($username))) % count($colors);
                                        $bgColor = $colors[$colorIndex];
                                    @endphp
                                    <div id="avatar-initials" style="width:100%;height:100%;border-radius:50%;background:{{ $bgColor }};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:40px;border:2px solid #e5e7eb">
                                        {{ $initials }}
                                    </div>
                                    <img id="avatar-preview" src="" alt="Preview" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:50%;border:2px solid #e5e7eb">
                                @endif
                            </div>
                        </div>
                        <input type="file" id="avatar-input" name="avatar" accept="image/*" class="form-control" 
                            style="padding:6px;border-radius:8px;border:1px solid #e6e6e6">
                        <input type="hidden" name="cropped_avatar" id="cropped-avatar-input">
                        <div class="small-muted" style="margin-top:6px">
                            <i class="fas fa-info-circle"></i> Klik pilih gambar untuk crop dan sesuaikan posisi foto
                        </div>
                    </div>
                </div>
                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e6e6">
                </div>

                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e6e6">
                </div>

                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e6e6">
                </div>

                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e6e6" placeholder="Contoh: 08123456789">
                </div>

                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">Alamat</label>
                    <textarea name="address" class="form-control" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e6e6;min-height:100px" placeholder="Alamat lengkap Anda">{{ old('address', $user->address) }}</textarea>
                </div>

                <div>
                    <label class="small-muted" style="display:block;margin-bottom:4px">Password Baru <span class="small-muted">(kosongkan jika tidak ingin mengubah)</span></label>
                    <input type="password" name="password" class="form-control" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e6e6" placeholder="Minimal 6 karakter">
                </div>

                <div style="display:flex;gap:8px;margin-top:8px">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Cropper Modal -->
    <div id="cropperModal" class="cropper-modal">
        <div class="cropper-container-wrapper">
            <h3 style="margin:0 0 16px 0;text-align:center">
                <i class="fas fa-crop-alt"></i> Crop & Sesuaikan Foto Profil
            </h3>
            <div class="cropper-image-container">
                <img id="image-to-crop" src="" alt="Image to crop">
            </div>
            <div class="cropper-controls">
                <button type="button" class="btn-crop-cancel" onclick="closeCropper()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn-crop-apply" onclick="applyCrop()">
                    <i class="fas fa-check"></i> Gunakan Foto Ini
                </button>
            </div>
            <div style="margin-top:16px;text-align:center;color:#6b7280;font-size:0.9rem">
                <i class="fas fa-hand-pointer"></i> Drag untuk memindahkan, scroll untuk zoom
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <script>
        let cropper = null;
        let currentFile = null;
        
        function closeCropper() {
            document.getElementById('cropperModal').classList.remove('active');
            document.body.style.overflow = '';
            
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            
            document.getElementById('avatar-input').value = '';
            currentFile = null;
        }
        
        function applyCrop() {
            if (!cropper) {
                console.error('Cropper not initialized');
                return;
            }
            
            const canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 400,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            
            function compressAndSave(quality) {
                canvas.toBlob(function(blob) {
                    const fileSizeMB = blob.size / 1024 / 1024;
                    
                    if (fileSizeMB > 2 && quality > 0.3) {
                        console.log(`File size: ${fileSizeMB.toFixed(2)}MB, reducing quality to ${(quality - 0.1).toFixed(1)}`);
                        compressAndSave(quality - 0.1);
                        return;
                    }
                    
                    console.log(`Final file size: ${fileSizeMB.toFixed(2)}MB with quality ${quality}`);
                    
                    const reader = new FileReader();
                    reader.onloadend = function() {
                        const croppedInput = document.getElementById('cropped-avatar-input');
                        croppedInput.value = reader.result;
                        
                        console.log('Cropped avatar saved to hidden input');
                        
                        const previewImg = document.getElementById('avatar-preview');
                        const initialsDiv = document.getElementById('avatar-initials');
                        
                        if (initialsDiv) {
                            initialsDiv.style.display = 'none';
                        }
                        
                        previewImg.src = reader.result;
                        previewImg.style.display = 'block';
                        
                        const sizeInfo = document.createElement('div');
                        sizeInfo.style.cssText = 'margin-top:8px;padding:8px;background:#d1fae5;border-radius:6px;font-size:0.85rem;color:#065f46';
                        sizeInfo.innerHTML = `<i class="fas fa-check-circle"></i> Foto berhasil di-crop (${fileSizeMB.toFixed(2)}MB)`;
                        
                        const avatarUploadSection = document.querySelector('.avatar-upload');
                        const existingSizeInfo = avatarUploadSection.querySelector('.size-info');
                        if (existingSizeInfo) {
                            existingSizeInfo.remove();
                        }
                        sizeInfo.classList.add('size-info');
                        avatarUploadSection.appendChild(sizeInfo);
                        
                        closeCropper();
                    };
                    reader.readAsDataURL(blob);
                }, 'image/jpeg', quality);
            }
            
            compressAndSave(0.95);
        }
        
        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing avatar crop feature');
            
            const avatarInput = document.getElementById('avatar-input');
            if (!avatarInput) {
                console.error('Avatar input not found!');
                return;
            }
            
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                console.log('File selected:', file);
                
                if (file && file.type.startsWith('image/')) {
                    currentFile = file;
                    const reader = new FileReader();
                    
                    reader.onload = function(event) {
                        console.log('File loaded, showing modal');
                        
                        const imageToCrop = document.getElementById('image-to-crop');
                        imageToCrop.classList.remove('loaded');
                        imageToCrop.src = event.target.result;
                        
                        document.getElementById('cropperModal').classList.add('active');
                        document.body.style.overflow = 'hidden';
                        
                        imageToCrop.onload = function() {
                            console.log('Image loaded, initializing cropper');
                            imageToCrop.classList.add('loaded');
                            
                            if (cropper) {
                                cropper.destroy();
                            }
                            
                            setTimeout(function() {
                                cropper = new Cropper(imageToCrop, {
                                    aspectRatio: 1,
                                    viewMode: 1,
                                    dragMode: 'move',
                                    autoCropArea: 0.9,
                                    restore: false,
                                    guides: true,
                                    center: true,
                                    highlight: false,
                                    cropBoxMovable: true,
                                    cropBoxResizable: true,
                                    toggleDragModeOnDblclick: false,
                                    ready: function() {
                                        console.log('Cropper ready!');
                                    }
                                });
                            }, 100);
                        };
                    };
                    
                    reader.readAsDataURL(file);
                } else {
                    alert('Silakan pilih file gambar yang valid (JPG, PNG, GIF)');
                }
            });
            
            // Close modal when clicking outside
            document.getElementById('cropperModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeCropper();
                }
            });
            
            // Close on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && document.getElementById('cropperModal').classList.contains('active')) {
                    closeCropper();
                }
            });
        });
    </script>
@endsection
