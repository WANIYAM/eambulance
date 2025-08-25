@extends('layouts.app')

@section('content')
<div class="ambulance-header" data-aos="fade-down">
    <h1 class="ambulance-title">Available Ambulance Services</h1>
    <p class="ambulance-subtitle">Choose from our fleet of well-equipped ambulances for your emergency needs</p>
</div>

<div class="container">
    <div class="row">
        @foreach($ambulances as $ambulance)
        <div class="col-md-4 mb-4 ambulance-item" data-aos="zoom-in">
            <div class="ambulance-card">
                <div class="ambulance-img-container">
                    @if($ambulance->image)
                        <img src="{{ asset('storage/'.$ambulance->image) }}" alt="{{ $ambulance->type }}">
                    @else
                        <i class="fas fa-ambulance ambulance-icon"></i>
                    @endif
                </div>
                <span class="ambulance-badge">Available</span>
                <div class="ambulance-card-body">
                    <h3 class="ambulance-type">{{ $ambulance->type }}</h3>
                    
                    <div class="ambulance-info">
                        <i class="fas fa-truck"></i>
                        <div class="ambulance-info-content">Vehicle: <strong>{{ $ambulance->vehicle_number }}</strong></div>
                    </div>
                    
                    <div class="ambulance-info">
                        <i class="fas fa-tools"></i>
                        <div class="ambulance-info-content">Equipment: <strong>{{ ucfirst($ambulance->equipment_level) }}</strong></div>
                    </div>
                    
                    <div class="ambulance-features">
                        @if($ambulance->equipment_level == 'basic')
                            <span class="feature-badge">Oxygen</span>
                            <span class="feature-badge">First Aid</span>
                            <span class="feature-badge">Stretcher</span>
                        @elseif($ambulance->equipment_level == 'advanced')
                            <span class="feature-badge">Ventilator</span>
                            <span class="feature-badge">ECG Monitor</span>
                            <span class="feature-badge">Defibrillator</span>
                        @else
                            <span class="feature-badge">ICU Equipment</span>
                            <span class="feature-badge">Specialized</span>
                            <span class="feature-badge">Monitoring</span>
                        @endif
                    </div>
                    
                    <div class="ambulance-cost">
                        <div class="cost-label">Cost per km</div>
                        <div class="cost-value">Rs. {{ number_format($ambulance->cost, 2) }}</div>
                    </div>
                    
                    <div class="ambulance-action">
                        <a href="#" class="book-ambulance-btn">Book This Ambulance</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .ambulance-header {
        text-align: center;
        padding: 30px 0;
        background: linear-gradient(to right, #CDEEFA, #FFFFFF);
        border-radius: 15px;
        margin-bottom: 30px;
    }
    
    .ambulance-title {
        font-weight: 700;
        font-size: 42px;
        color: #00bfff;
        margin-bottom: 15px;
    }
    
    .ambulance-subtitle {
        color: #707070;
        font-size: 18px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .ambulance-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        position: relative;
    }
    
    .ambulance-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    
    .ambulance-img-container {
        height: 200px;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f8ff;
    }
    
    .ambulance-icon {
        font-size: 70px;
        color: #00bfff;
        opacity: 0.7;
    }
    
    .ambulance-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .ambulance-card:hover img {
        transform: scale(1.05);
    }
    
    .ambulance-card-body {
        padding: 25px;
    }
    
    .ambulance-type {
        font-weight: 700;
        font-size: 22px;
        color: #000;
        margin-bottom: 15px;
        position: relative;
        padding-bottom: 10px;
    }
    
    .ambulance-type::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: #f91c57;
        border-radius: 2px;
    }
    
    .ambulance-info {
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
    }
    
    .ambulance-info i {
        color: #00bfff;
        font-size: 18px;
        margin-right: 12px;
        margin-top: 3px;
        min-width: 20px;
    }
    
    .ambulance-info-content {
        color: #555;
        font-size: 16px;
    }
    
    .ambulance-info-content strong {
        color: #333;
    }
    
    .ambulance-cost {
        background: linear-gradient(135deg, #00bfff 0%, #f91c57 100%);
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-align: center;
        margin-top: 20px;
    }
    
    .cost-label {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    
    .cost-value {
        font-size: 24px;
        font-weight: 700;
    }
    
    .ambulance-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #4CAF50;
        color: white;
        z-index: 10;
    }
    
    .ambulance-features {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 15px 0;
    }
    
    .feature-badge {
        background: #e8f5ff;
        color: #00bfff;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .ambulance-action {
        margin-top: 20px;
    }
    
    .book-ambulance-btn {
        background: #f91c57;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: block;
        width: 100%;
        text-align: center;
        text-decoration: none;
    }
    
    .book-ambulance-btn:hover {
        background: #e1154a;
        transform: translateY(-2px);
        color: white;
    }
    
    @media (max-width: 768px) {
        .ambulance-title {
            font-size: 32px;
        }
        
        .ambulance-img-container {
            height: 180px;
        }
    }
</style>
@endsection