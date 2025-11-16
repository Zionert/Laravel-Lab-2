@extends('layouts.app')

@section('title','Kontakt')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .contact-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    .contact-header h1 {
        margin: 0 0 10px 0;
        color: #2d3748;
        font-size: 2rem;
    }
    .contact-header p {
        margin: 0;
        color: #718096;
    }
    .contact-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }
    .contact-form {
        background: white;
        padding: 30px;
        border: 1px solid #e2e8f0;
    }
    .contact-form h2 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #2d3748;
        font-size: 1.3rem;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e0;
        border-radius: 0;
        font-size: 14px;
        font-family: inherit;
    }
    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2d3748;
        box-shadow: 0 0 0 3px rgba(45, 55, 72, 0.1);
    }
    .btn-send {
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
    .btn-send:hover {
        background: #1a202c;
        color: #ffffff;
    }
    .map-container {
        background: white;
        padding: 30px;
        border: 1px solid #e2e8f0;
    }
    .map-container h2 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #2d3748;
        font-size: 1.3rem;
    }
    #map {
        width: 100%;
        height: 400px;
        border: 1px solid #e2e8f0;
    }
    @media (max-width: 968px) {
        .contact-content {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="contact-container">
    <div class="contact-header">
        <h1>Kontakt</h1>
        <p>Skontaktuj się z nami poprzez formularz poniżej lub odwiedź nas osobiście.</p>
    </div>

    <div class="contact-content">
        <div class="contact-form">
            <h2>Wyślij wiadomość</h2>
            <form method="POST" action="{{ route('contact.send.blade') }}">
                @csrf
                
                <div class="form-group">
                    <label for="name">Twoje imię:</label>
                    <input type="text" id="name" name="name" required placeholder="Jan Kowalski">
                </div>

                <div class="form-group">
                    <label for="email">Twój email:</label>
                    <input type="email" id="email" name="email" required placeholder="jan.kowalski@example.com">
                </div>

                <div class="form-group">
                    <label for="message">Wiadomość:</label>
                    <textarea id="message" name="message" required placeholder="Wpisz tutaj swoją wiadomość..."></textarea>
                </div>

                <button type="submit" class="btn-send">Wyślij wiadomość</button>
            </form>
        </div>

        <div class="map-container">
            <h2>Lokalizacja</h2>
            <div id="map"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var universityLat = 52.2297;
        var universityLng = 21.0122;
        
        var map = L.map('map').setView([universityLat, universityLng], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        var marker = L.marker([universityLat, universityLng]).addTo(map);
        marker.bindPopup('<b>Lokalizacja uczelni</b><br>Adres uczelni').openPopup();
    });
</script>
@endpush

