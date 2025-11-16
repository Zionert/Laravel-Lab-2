@extends('layouts.app')

@section('title','Strona główna')

@push('styles')
<link rel="stylesheet" href="/plugins/nivo-slider/nivo-slider.css">
<link rel="stylesheet" href="/plugins/nivo-slider/default.css">
<style>
    .slider-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
    }
    .slider-wrapper .nivoSlider {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        height: 400px; 
        overflow: hidden;
    }
    .slider-wrapper .nivoSlider img {
        width: 100%;
        height: 400px; 
        object-fit: cover; 
        display: block;
    }
    .theme-default .nivo-directionNav a {
        opacity: 0.8 !important; 
        width: 40px !important;
        height: 40px !important;
        background-color: rgba(0, 0, 0, 0.6) !important;
        border-radius: 4px;
        text-indent: 0 !important;
        line-height: 40px;
        text-align: center;
        color: white !important;
        font-size: 20px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .theme-default:hover .nivo-directionNav a {
        opacity: 1 !important; 
        background-color: rgba(0, 0, 0, 0.8) !important;
    }
    .theme-default a.nivo-prevNav {
        left: 15px !important;
    }
    .theme-default a.nivo-prevNav:before {
        content: '‹';
        display: block;
        font-size: 32px;
        line-height: 40px;
    }
    .theme-default a.nivo-nextNav {
        right: 15px !important;
    }
    .theme-default a.nivo-nextNav:before {
        content: '›';
        display: block;
        font-size: 32px;
        line-height: 40px;
    }
    .theme-default a.nivo-prevNav:hover,
    .theme-default a.nivo-nextNav:hover {
        background-color: rgba(0, 0, 0, 0.9) !important;
        transform: scale(1.1);
    }
    .banner-info {
        background: #f7fafc;
        border: 1px solid #e2e8f0;
        padding: 15px;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #718096;
    }
    .banner-info h3 {
        margin-top: 0;
        color: #2d3748;
        font-size: 1rem;
    }
    .banner-info ul {
        margin: 10px 0;
        padding-left: 20px;
    }
    .banner-info li {
        margin: 5px 0;
    }
</style>
@endpush

@section('content')
<div class="slider-wrapper theme-default">
    <div id="slider" class="nivoSlider">
        @if(count($banners) > 0)
            @foreach($banners as $b)
                <img src="{{ $b }}" alt="Banner {{ $loop->iteration }}">
            @endforeach
        @else
            <img src="https://via.placeholder.com/1200x400/2d3748/e2e8f0?text=Brak+banerów" alt="Placeholder">
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script src="/plugins/nivo-slider/jquery.nivo.slider.js"></script>
<script>
    $(window).on('load', function() { 
        $('#slider').nivoSlider({
            effect: 'slideInLeft',
            animSpeed: 0,
            pauseTime: 3000,
            directionNav: true,
            controlNav: true,
            keyboardNav: true
        }); 
    });
</script>
<style>
    .nivoSlider,
    .nivoSlider *,
    .nivo-slice,
    .nivo-box {
        transition: none !important;
        animation: none !important;
        -webkit-transition: none !important;
        -moz-transition: none !important;
        -o-transition: none !important;
    }
</style>
@endpush
