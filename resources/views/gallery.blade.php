@extends('layouts.app')

@section('title','Galeria zdjęć')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
<style>
    .gallery-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .gallery-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    .gallery-header h1 {
        margin: 0 0 10px 0;
        color: #2d3748;
        font-size: 2rem;
    }
    .gallery-header p {
        margin: 0;
        color: #718096;
    }
    .upload-form {
        background: white;
        padding: 25px;
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }
    .upload-form h2 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #2d3748;
        font-size: 1.3rem;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    .form-group input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e0;
        border-radius: 0;
        font-size: 14px;
        background: white;
    }
    .btn-upload {
        background: #2d3748;
        color: #e2e8f0;
        padding: 12px 30px;
        border: 1px solid #4a5568;
        border-radius: 0;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-upload:hover {
        background: #1a202c;
        color: #ffffff;
    }
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .gallery-item {
        position: relative;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: white;
        transition: transform 0.2s;
    }
    .gallery-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .gallery-item a {
        display: block;
        text-decoration: none;
    }
    .gallery-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }
    .gallery-empty {
        text-align: center;
        padding: 60px 20px;
        color: #718096;
        background: white;
        border: 1px solid #e2e8f0;
    }
    .gallery-empty p {
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    @media (max-width: 768px) {
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="gallery-container">
    <div class="gallery-header">
        <h1>Galeria zdjęć</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="upload-form">
        <h2>Prześlij nowe zdjęcie</h2>
        <form method="POST" action="{{ route('gallery.upload.blade') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="image">Wybierz zdjęcie:</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <small style="color: #718096; font-size: 0.85rem; display: block; margin-top: 5px;">
                    Dozwolone formaty: JPG, PNG, GIF, WebP (max 5MB)
                </small>
            </div>
            <button type="submit" class="btn-upload">Prześlij</button>
        </form>
    </div>

    @if(isset($images) && count($images) > 0)
        <div class="gallery-grid">
            @foreach($images as $index => $image)
                <div class="gallery-item">
                    <a href="{{ $image }}" data-lightbox="gallery" data-title="Zdjęcie {{ $loop->iteration }}">
                        <img src="{{ $image }}" alt="Zdjęcie {{ $loop->iteration }}">
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="gallery-empty">
            <p>Brak zdjęć w galerii</p>
            <p style="font-size: 0.9rem;">Prześlij pierwsze zdjęcie używając formularza powyżej.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script>
    $(document).ready(function() {
        if (typeof lightbox !== 'undefined') {
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'showImageNumberLabel': true,
                'albumLabel': 'Zdjęcie %1 z %2'
            });
        }
    });
</script>
@endpush

