@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header">
            <h1>Profil Admin</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
    
    <form action="{{ route('admin.account.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            @error('name') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="{{ old('username', $user->username) }}" required>
            @error('username') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        
        <div class="form-group">
            <label for="password">Password Baru (Opsional)</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin mengubah password">
            @error('password') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ketik ulang password baru">
        </div>

        <div class="form-group">
            <label for="photo">Foto Profil (Opsional, 1:1)</label>
            @if($user->photo)
                <div id="wrapper-photo" style="margin-bottom: 10px; position: relative; display: inline-block;">
                    <img src="{{ asset('storage/' . $user->photo) }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 1px solid #e2e8f0;">
                    
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: -5px; right: 25px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" onclick="editExistingPhoto('{{ asset('storage/' . $user->photo) }}', 'photo')" title="Edit Foto">✎</button>
                    
                    <button type="button" class="btn btn-danger btn-sm" style="position: absolute; top: -5px; right: -5px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" onclick="confirmDeletePhoto('wrapper-photo', 'delete_photo')" title="Hapus Foto">✕</button>
                </div>
                <input type="hidden" name="delete_photo" id="delete_photo" value="0">
            @endif
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
            @error('photo') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn">Simpan Perubahan</button>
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
    let cropper;
    let currentInput;

    function confirmDeletePhoto(wrapperId, inputId) {
        Swal.fire({
            title: 'Hapus Foto?',
            text: "Foto akan dihapus dari sistem saat Anda menyimpan form ini.",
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
            aspectRatio: 1 / 1,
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
                        aspectRatio: 1 / 1,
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
            
            const canvas = cropper.getCroppedCanvas({
                maxWidth: 1000,
                maxHeight: 1000,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            
            canvas.toBlob((blob) => {
                let fileName = 'edited_image.jpg';
                let fileType = 'image/jpeg';
                
                if (currentInput && currentInput.files && currentInput.files.length > 0) {
                    const origFile = currentInput.files[0];
                    fileType = origFile.type || 'image/jpeg';
                    fileName = origFile.name;
                }
                
                const newFile = new File([blob], fileName, { type: fileType });
                
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(newFile);
                currentInput.files = dataTransfer.files;
                
                modal.style.display = 'none';
                cropper.destroy();
                cropper = null;
                
                const formGroup = currentInput.closest('.form-group');
                const existingImgWrapper = document.getElementById('wrapper-photo');
                
                if (existingImgWrapper) {
                    const img = existingImgWrapper.querySelector('img');
                    img.src = URL.createObjectURL(newFile);
                    existingImgWrapper.style.display = 'inline-block';
                    document.getElementById('delete_photo').value = '0';
                } else {
                    const existingPreview = formGroup.querySelector('img.preview-img');
                    if(existingPreview){
                        existingPreview.src = URL.createObjectURL(newFile);
                    }else{
                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(newFile);
                        img.className = 'preview-img';
                        img.style = 'width: 100px; height: 100px; object-fit: cover; border-radius: 50%; margin-bottom: 10px; display: block; border: 1px solid #e2e8f0;';
                        currentInput.parentElement.insertBefore(img, currentInput);
                    }
                }
            }, 'image/jpeg', 0.9);
        });
    });
</script>
@endsection
