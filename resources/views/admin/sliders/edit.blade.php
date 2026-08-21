@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header">
            <h1>Edit Slide {{ $slider->order_number }}</h1>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
    
    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title">Judul Utama (Gunakan tag <code>&lt;br&gt;</code> untuk pindah baris)</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $slider->title) }}" required>
            <small style="color:var(--muted); display:block; margin-top:0.25rem;">Contoh: <code>Selamat Datang di&lt;br&gt;Website Resmi Kelurahan</code></small>
            @error('title') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="subtitle">Sub-judul</label>
            <input type="text" name="subtitle" id="subtitle" class="form-control" value="{{ old('subtitle', $slider->subtitle) }}" required>
            @error('subtitle') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="image">Gambar Latar Belakang (Opsional, biarkan kosong jika tidak ingin mengubah)</label>
            @if($slider->image)
                <div id="wrapper-image" style="margin-bottom: 10px; position: relative; display: inline-block;">
                    <img src="{{ asset('storage/' . $slider->image) }}" style="width: 240px; aspect-ratio: 16/9; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                    
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: -5px; right: 25px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" onclick="editExistingPhoto('{{ asset('storage/' . $slider->image) }}', 'image')" title="Edit Foto">✎</button>
                    
                    <button type="button" class="btn btn-danger btn-sm" style="position: absolute; top: -5px; right: -5px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" onclick="confirmDeletePhoto('wrapper-image', 'delete_image')" title="Hapus Foto">✕</button>
                </div>
                <input type="hidden" name="delete_image" id="delete_image" value="0">
            @endif
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
    
    <!-- Modal Cropper -->
    <div class="modal-overlay" id="cropperModal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1rem;">Sesuaikan Area Gambar</h3>
            <div class="img-container">
                <img id="cropImage" src="" alt="Crop preview">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="cancelCrop">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmCrop">Terapkan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.6);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 10000;
    }
    .modal-content {
        background: white;
        padding: 20px;
        border-radius: 12px;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }
    .img-container {
        max-height: 60vh;
        overflow: hidden;
        margin-bottom: 15px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .img-container img {
        max-width: 100%;
        max-height: 100%;
        display: block;
    }
    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    let cropper;
    let currentInput;

    function confirmDeletePhoto(wrapperId, inputId) {
        Swal.fire({
            title: 'Hapus Gambar?',
            text: "Gambar akan dihapus saat Anda menyimpan form ini.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(wrapperId).style.display = 'none';
                document.getElementById(inputId).value = '1';
            }
        });
    }

    function editExistingPhoto(imageUrl, inputId) {
        const modal = document.getElementById('cropperModal');
        const image = document.getElementById('cropImage');
        currentInput = document.getElementById(inputId);
        
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        
        image.src = imageUrl + "?t=" + new Date().getTime();
        modal.style.display = 'flex';
        
        cropper = new Cropper(image, {
            aspectRatio: 16 / 9,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            responsive: true,
            checkCrossOrigin: false
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('cropperModal');
        const image = document.getElementById('cropImage');
        
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    const file = files[0];
                    if (!file.type.startsWith('image/')) return;
                    
                    currentInput = this;
                    const url = URL.createObjectURL(file);
                    
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }
                    
                    image.src = url;
                    modal.style.display = 'flex';
                    
                    cropper = new Cropper(image, {
                        aspectRatio: 16 / 9,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 1,
                        responsive: true,
                    });
                }
            });
        });

        document.getElementById('cancelCrop').addEventListener('click', function() {
            modal.style.display = 'none';
            if(currentInput) currentInput.value = ''; 
            if(cropper) { 
                cropper.destroy(); 
                cropper = null; 
            }
        });

        document.getElementById('confirmCrop').addEventListener('click', function() {
            if (!cropper) return;
            
            cropper.getCroppedCanvas({
                width: 1920,
                height: 1080,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            }).toBlob(function(blob) {
                const dt = new DataTransfer();
                const file = new File([blob], 'slider_cropped.jpg', { type: 'image/jpeg' });
                dt.items.add(file);
                
                if (currentInput) {
                    currentInput.files = dt.files;
                    if(document.getElementById('delete_image')) {
                        document.getElementById('delete_image').value = '0';
                    }
                }
                
                modal.style.display = 'none';
                cropper.destroy();
                cropper = null;
            }, 'image/jpeg', 0.9);
        });
    });
</script>
@endsection
