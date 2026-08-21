@extends('admin.layouts.app')

@section('title', 'Edit Data Lingkungan')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header">
            <h1>Edit Data Lingkungan</h1>
            <a href="{{ route('admin.lingkungan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <form action="{{ route('admin.lingkungan.update', $lingkungan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Nama Lingkungan *</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $lingkungan->name) }}" placeholder="Contoh: Lingkungan I">
            @error('name')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Luas Wilayah</label>
            <input type="text" name="area_size" class="form-control" value="{{ old('area_size', $lingkungan->area_size) }}" placeholder="Contoh: 15 Hektar">
            @error('area_size')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Jumlah Penduduk / Populasi</label>
            <input type="text" name="population" class="form-control" value="{{ old('population', $lingkungan->population) }}" placeholder="Contoh: 1.200 Jiwa">
            @error('population')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Mata Pencaharian Utama</label>
            <input type="text" name="livelihood" class="form-control" value="{{ old('livelihood', $lingkungan->livelihood) }}" placeholder="Contoh: Petani, Pedagang">
            @error('livelihood')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Deskripsi Tambahan</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $lingkungan->description) }}</textarea>
            @error('description')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Foto Lingkungan 1 (Opsional)</label>
            @if($lingkungan->image)
                <div id="wrapper-image" style="margin-bottom: 0.5rem; position: relative; display: inline-block;">
                    <img src="{{ asset('storage/' . $lingkungan->image) }}" alt="Foto Lingkungan 1" style="width: 200px; border-radius: 4px;">
                    
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: -8px; right: 22px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;" onclick="editExistingPhoto('{{ asset('storage/' . $lingkungan->image) }}', 'image')" title="Edit Foto">✎</button>
                    
                    <button type="button" class="btn btn-danger btn-sm" style="position: absolute; top: -8px; right: -8px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;" onclick="confirmDeletePhoto('wrapper-image', 'delete_image')" title="Hapus Foto">✕</button>
                </div>
                <input type="hidden" name="delete_image" id="delete_image" value="0">
            @endif
            <input type="file" name="image" class="form-control" accept="image/*">
            <small style="color: #6b7280;">Kosongkan jika tidak ingin mengubah gambar 1.</small>
            @error('image')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Foto Lingkungan 2 (Opsional)</label>
            @if($lingkungan->image2)
                <div id="wrapper-image2" style="margin-bottom: 0.5rem; position: relative; display: inline-block;">
                    <img src="{{ asset('storage/' . $lingkungan->image2) }}" alt="Foto Lingkungan 2" style="width: 200px; border-radius: 4px;">
                    
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: -8px; right: 22px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;" onclick="editExistingPhoto('{{ asset('storage/' . $lingkungan->image2) }}', 'image2')" title="Edit Foto">✎</button>
                    
                    <button type="button" class="btn btn-danger btn-sm" style="position: absolute; top: -8px; right: -8px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;" onclick="confirmDeletePhoto('wrapper-image2', 'delete_image2')" title="Hapus Foto">✕</button>
                </div>
                <input type="hidden" name="delete_image2" id="delete_image2" value="0">
            @endif
            <input type="file" name="image2" class="form-control" accept="image/*">
            <small style="color: #6b7280;">Kosongkan jika tidak ingin mengubah gambar 2.</small>
            @error('image2')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Foto Lingkungan 3 (Opsional)</label>
            @if($lingkungan->image3)
                <div id="wrapper-image3" style="margin-bottom: 0.5rem; position: relative; display: inline-block;">
                    <img src="{{ asset('storage/' . $lingkungan->image3) }}" alt="Foto Lingkungan 3" style="width: 200px; border-radius: 4px;">
                    
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: -8px; right: 22px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;" onclick="editExistingPhoto('{{ asset('storage/' . $lingkungan->image3) }}', 'image3')" title="Edit Foto">✎</button>
                    
                    <button type="button" class="btn btn-danger btn-sm" style="position: absolute; top: -8px; right: -8px; padding: 0; font-size: 0.8rem; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;" onclick="confirmDeletePhoto('wrapper-image3', 'delete_image3')" title="Hapus Foto">✕</button>
                </div>
                <input type="hidden" name="delete_image3" id="delete_image3" value="0">
            @endif
            <input type="file" name="image3" class="form-control" accept="image/*">
            <small style="color: #6b7280;">Kosongkan jika tidak ingin mengubah gambar 3.</small>
            @error('image3')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-top: 2rem;">
            <button type="submit" class="btn">Perbarui Data</button>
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
            aspectRatio: 4 / 3,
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
                        aspectRatio: 4 / 3,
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
                maxWidth: 1200,
                maxHeight: 1200,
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
                const existingImgWrapper = document.getElementById('wrapper-' + currentInput.name); 
                
                if (existingImgWrapper) {
                    const img = existingImgWrapper.querySelector('img');
                    img.src = URL.createObjectURL(newFile);
                    existingImgWrapper.style.display = 'inline-block';
                    document.getElementById('delete_' + currentInput.name).value = '0';
                } else {
                    const existingPreview = formGroup.querySelector('img.preview-img');
                    if(existingPreview){
                        existingPreview.src = URL.createObjectURL(newFile);
                    }else{
                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(newFile);
                        img.className = 'preview-img';
                        img.style = 'width: 200px; aspect-ratio: 4/3; object-fit: cover; border-radius: 4px; margin-top: 10px; display: block; border: 1px solid #e2e8f0;';
                        currentInput.parentElement.insertBefore(img, currentInput);
                    }
                }
            }, 'image/jpeg', 0.9);
        });
    });
</script>
@endsection
