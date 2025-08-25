@extends('layouts.app')

@section('content')
<div class="gallery-header" data-aos="fade-down">
    <h1 class="gallery-title">Our Gallery</h1>
    <p class="gallery-subtitle">Explore images from our MeduLance community</p>
</div>

<div class="container gallery-container">
    <div class="row">
        @foreach($images as $img)
            <div class="col-md-4 mb-4 gallery-item" data-aos="zoom-in">
                <div class="gallery-card">
                    <div class="gallery-img-container">
                        <img src="{{ asset('storage/'.$img->image) }}" alt="{{ $img->title }}">
                        <div class="gallery-img-overlay">
                            <button class="view-btn">View Image</button>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <h5 class="gallery-card-title">{{ $img->title }}</h5>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .gallery-header {
        text-align: center;
        padding: 30px 0;
        background: linear-gradient(to right, #CDEEFA, #FFFFFF);
        border-radius: 15px;
        margin-bottom: 30px;
    }
    
    .gallery-title {
        font-weight: 700;
        font-size: 42px;
        color: #00bfff;
        margin-bottom: 15px;
    }
    
    .gallery-subtitle {
        color: #707070;
        font-size: 18px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .gallery-container {
        padding: 20px 0;
    }
    
    .gallery-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
        background: white;
    }
    
    .gallery-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    
    .gallery-img-container {
        position: relative;
        overflow: hidden;
        height: 250px;
    }
    
    .gallery-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .gallery-card:hover img {
        transform: scale(1.05);
    }
    
    .gallery-img-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gallery-card:hover .gallery-img-overlay {
        opacity: 1;
    }
    
    .view-btn {
        background: #f91c57;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        transform: translateY(20px);
        opacity: 0;
    }
    
    .gallery-card:hover .view-btn {
        transform: translateY(0);
        opacity: 1;
    }
    
    .view-btn:hover {
        background: #00bfff;
        transform: translateY(-2px);
    }
    
    .gallery-card-body {
        padding: 20px;
    }
    
    .gallery-card-title {
        font-weight: 600;
        font-size: 18px;
        color: #000;
        margin-bottom: 10px;
        text-align: center;
    }
    
    @media (max-width: 768px) {
        .gallery-title {
            font-size: 32px;
        }
        
        .gallery-img-container {
            height: 200px;
        }
    }
</style>
@endsection