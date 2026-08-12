@extends('admin.layouts.app')

@section('title', 'Data Demografi')

@section('content')
<div class="page-header">
    <div style="display: flex; align-items: center; gap: 1rem;">
        <h1 style="margin: 0; font-size: 1.8rem; color: var(--text-main); font-weight: 800; letter-spacing: -0.5px;">Data Demografi</h1>
    </div>
</div>

<div class="table-wrapper" style="max-width: 600px; padding: 2rem; background: #fff; border-radius: 16px;">
    <p style="color: var(--text-light); margin-bottom: 2rem; font-size: 0.95rem;">
        Perbarui data total penduduk kelurahan yang akan ditampilkan di halaman depan dan digunakan untuk perhitungan persentase profil lingkungan.
    </p>

    <form action="{{ route('admin.demographics.update') }}" method="POST">
        @csrf
        <div style="margin-bottom: 1.5rem;">
            <label for="total_population" style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-main);">Total Penduduk Keseluruhan</label>
            <input type="number" id="total_population" name="total_population" value="{{ old('total_population', $demographic->total_population) }}" 
                style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                required min="0">
            @error('total_population') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="male_population" style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-main);">Jumlah Laki-laki</label>
            <input type="number" id="male_population" name="male_population" value="{{ old('male_population', $demographic->male_population) }}" 
                style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                required min="0">
            @error('male_population') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 2rem;">
            <label for="female_population" style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-main);">Jumlah Perempuan</label>
            <input type="number" id="female_population" name="female_population" value="{{ old('female_population', $demographic->female_population) }}" 
                style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                required min="0">
            @error('female_population') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
        </div>

        <div>
            <button type="submit" class="btn">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
