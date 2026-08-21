@extends('admin.layouts.app')

@section('title', 'Tambah Data Lingkungan')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header">
            <h1>Tambah Data Lingkungan</h1>
            <a href="{{ route('admin.lingkungan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <form action="{{ route('admin.lingkungan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama Lingkungan *</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="Contoh: Lingkungan I">
            @error('name')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Luas Wilayah</label>
            <input type="text" name="area_size" class="form-control" value="{{ old('area_size') }}" placeholder="Contoh: 15 Hektar">
            @error('area_size')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Jumlah Penduduk / Populasi</label>
            <input type="text" name="population" class="form-control" value="{{ old('population') }}" placeholder="Contoh: 1.200 Jiwa">
            @error('population')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Mata Pencaharian Utama</label>
            <input type="text" name="livelihood" class="form-control" value="{{ old('livelihood') }}" placeholder="Contoh: Petani, Pedagang">
            @error('livelihood')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Deskripsi Tambahan</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            @error('description')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Foto Lingkungan 1 (Opsional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @error('image')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Foto Lingkungan 2 (Opsional)</label>
            <input type="file" name="image2" class="form-control" accept="image/*">
            @error('image2')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Foto Lingkungan 3 (Opsional)</label>
            <input type="file" name="image3" class="form-control" accept="image/*">
            @error('image3')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-top: 2rem;">
            <button type="submit" class="btn">Simpan Data</button>
        </div>
    </form>
    <!-- Modal Cropper -->
    <div class="modal-overlay" id="cropperModal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1rem;">Sesuaikan Foto</h3>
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
        max-width: 700px;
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
    document.addEventListener('DOMContentLoaded', function() {
        let cropper;
        let currentInput;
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
                    
                    // Cleanup old cropper if exists
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }
                    
                    image.src = url;
                    modal.style.display = 'flex';
                    
                    // Init new cropper
                    cropper = new Cropper(image, {
                        aspectRatio: 4 / 3, // Changed to 4:3 to better fit the frontend styling
                        viewMode: 1,
                        dragMode: 'move', // Allow panning the image
                        autoCropArea: 1,
                        responsive: true,
                    });
                }
            });
        });

        document.getElementById('cancelCrop').addEventListener('click', function() {
            modal.style.display = 'none';
            currentInput.value = ''; // Reset input so user can select same file again if wanted
            if(cropper) { 
                cropper.destroy(); 
                cropper = null; 
            }
        });

        document.getElementById('confirmCrop').addEventListener('click', function() {
            if (!cropper) return;
            
            // Get cropped canvas
            const canvas = cropper.getCroppedCanvas({
                maxWidth: 1920,
                maxHeight: 1080,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            
            canvas.toBlob((blob) => {
                // Determine original file type and name
                const origFile = currentInput.files[0];
                const fileType = origFile.type || 'image/jpeg';
                const fileName = origFile.name;
                
                // Create new File object
                const newFile = new File([blob], fileName, { type: fileType });
                
                // Replace file in input using DataTransfer
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(newFile);
                currentInput.files = dataTransfer.files;
                
                // Hide modal and cleanup
                modal.style.display = 'none';
                cropper.destroy();
                cropper = null;
                
                // Optional: update preview if it exists
                const previewImg = currentInput.parentElement.querySelector('img.preview-img');
                if (previewImg) {
                    previewImg.src = URL.createObjectURL(newFile);
                } else {
                    // Create preview if it doesn't exist
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(newFile);
                    img.className = 'preview-img';
                    img.style = 'max-width: 200px; border-radius: 6px; margin-top: 10px; display: block; border: 1px solid #e2e8f0;';
                    currentInput.parentElement.appendChild(img);
                }
            }, currentInput.files[0].type || 'image/jpeg', 0.9);
        });
    });
</script>
@endsection
