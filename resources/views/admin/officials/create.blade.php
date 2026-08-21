@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header">
            <h1>Tambah Perangkat Kelurahan</h1>
            <a href="{{ route('admin.officials.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
    
    <form action="{{ route('admin.officials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            @error('name') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="position">Jabatan</label>
            <input type="text" name="position" id="position" class="form-control" value="{{ old('position') }}" required>
            @error('position') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="order_number">Urutan Tampil</label>
            <input type="number" name="order_number" id="order_number" class="form-control" value="{{ old('order_number', 0) }}">
        </div>

        <div class="form-group">
            <label for="photo">Foto (Opsional)</label>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
            @error('photo') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn">Simpan</button>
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
                        aspectRatio: 1 / 1, // 1:1 since the frontend uses circle/square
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
                maxWidth: 1000,
                maxHeight: 1000,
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
                    img.style = 'width: 100px; height: 100px; object-fit: cover; border-radius: 50%; margin-top: 10px; display: block; border: 1px solid #e2e8f0;';
                    currentInput.parentElement.appendChild(img);
                }
            }, currentInput.files[0].type || 'image/jpeg', 0.9);
        });
    });
</script>
@endsection
