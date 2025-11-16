@extends('layouts.app')

@section('title','Test widoków Twig')

@section('content')
<h1>Test widoków Twig</h1>
<p>Poniżej znajdują się linki do wszystkich widoków Twig z przykładowymi danymi:</p>

<div style="display: grid; gap: 20px; margin-top: 30px;">
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #4F46E5;">
        <h2 style="margin-top: 0;">Autentykacja</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="margin: 10px 0;">
                <a href="{{ $views['login'] }}" style="color: #4F46E5; text-decoration: none; font-weight: 500;">
                    → Formularz logowania (z linkami: zarejestruj, resetuj hasło)
                </a>
            </li>
            <li style="margin: 10px 0;">
                <a href="{{ $views['logout'] }}" style="color: #4F46E5; text-decoration: none; font-weight: 500;">
                    → Wylogowanie (z nazwą użytkownika)
                </a>
            </li>
        </ul>
    </div>

    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #10B981;">
        <h2 style="margin-top: 0;">Wiadomości</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="margin: 10px 0;">
                <a href="{{ $views['notification'] }}" target="_blank" style="color: #10B981; text-decoration: none; font-weight: 500;">
                    → Wiadomość #1 - Powiadomienie pocztowe (wydarzenie, data, miejsce, imię, nazwisko)
                </a>
            </li>
            <li style="margin: 10px 0;">
                <a href="{{ $views['access_link'] }}" target="_blank" style="color: #10B981; text-decoration: none; font-weight: 500;">
                    → Wiadomość #2 - Odnośnik dostępowy (dostęp, odnośnik, imię, nazwisko)
                </a>
            </li>
        </ul>
    </div>

    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #F59E0B;">
        <h2 style="margin-top: 0;">Katalog</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="margin: 10px 0;">
                <a href="{{ $views['directory'] }}" style="color: #F59E0B; text-decoration: none; font-weight: 500;">
                    → Widok zawartości katalogu (ścieżka, ilość katalogów/plików, rozmiar, uprawnienia, typ MIME)
                </a>
            </li>
        </ul>
    </div>
</div>

<div style="margin-top: 30px; padding: 20px; background: #EFF6FF; border-radius: 8px;">
    <h3 style="margin-top: 0;">Główne funkcjonalności:</h3>
    <ul>
        <li><a href="{{ route('home') }}">Strona główna</a> - Przewijane banery (NivoSlider)</li>
        <li><a href="{{ route('gallery') }}">Galeria</a> - Galeria zdjęć z przesyłaniem (Lightbox)</li>
        <li><a href="{{ route('schedule') }}">Plan zajęć</a> - Wyświetlanie planu zajęć</li>
        <li><a href="{{ route('editor') }}">Edytor</a> - Dodawanie plików podstron (CKEditor)</li>
        <li><a href="{{ route('contact') }}">Kontakt</a> - Formularz wysłania wiadomości + mapa (PHPMailer, Leaflet)</li>
    </ul>
</div>
@endsection

