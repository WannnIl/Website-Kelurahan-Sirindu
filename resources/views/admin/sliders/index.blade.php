@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header">
            <h1>Kelola Slide Beranda</h1>
        </div>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Slide</th>
                    <th>Gambar</th>
                    <th>Judul Utama (Title)</th>
                    <th>Sub-judul (Subtitle)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sliders as $slider)
                <tr>
                    <td>Slide {{ $slider->order_number }}</td>
                    <td>
                        @if($slider->image)
                            <img src="{{ asset('storage/' . $slider->image) }}" width="120" style="border-radius: 8px; object-fit: cover; aspect-ratio: 16/9;">
                        @else
                            <div style="width:120px; aspect-ratio: 16/9; background:#e5e7eb; border-radius:8px; display:flex; align-items:center; justify-content:center; color: #9ca3af; font-size: 0.8rem;">Belum ada</div>
                        @endif
                    </td>
                    <td>{!! $slider->title !!}</td>
                    <td>{{ $slider->subtitle }}</td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-warning">Edit Slide</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
