@extends('layouts.app')

@section('content')
<div class="drivers-header" data-aos="fade-down">
    <h1 class="drivers-title">Our Drivers</h1>
    <p class="drivers-subtitle">Meet our team of professional and experienced ambulance drivers</p>
</div>

<div class="container">
    <div class="row">
        @foreach($drivers as $driver)
        <div class="col-md-4 mb-4 driver-item" data-aos="zoom-in">
            <div class="driver-card">
                <div class="driver-img-container">
                    <i class="fas fa-user driver-icon"></i>
                </div>
                <span class="driver-status">{{ $driver->available ? 'Available' : 'Offline' }}</span>
                <div class="driver-card-body">
                    <h3 class="driver-name">{{ $driver->name }}</h3>
                    <div class="driver-info">
                        <i class="fas fa-phone"></i>
                        <div class="driver-info-content"><b>Phone:</b> {{ $driver->phone }}</div>
                    </div>
                    <div class="driver-info">
                        <i class="fas fa-id-card"></i>
                        <div class="driver-info-content"><b>License:</b> {{ $driver->license_no }}</div>
                    </div>
                    <div class="driver-info">
                        <i class="fas fa-ambulance"></i>
                        <div class="driver-info-content"><b>Vehicle:</b> {{ $driver->vehicle ?? 'N/A' }}</div>
                    </div>
                    <div class="driver-contact">
                        <a href="tel:{{ $driver->phone }}" class="driver-call-btn"><i class="fas fa-phone"></i> Call</a>
                        <button class="driver-message-btn"><i class="fas fa-comment"></i> Message</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .drivers-header {
        text-align: center;
        padding: 30px 0;
        background: linear-gradient(to right, #CDEEFA, #FFFFFF);
        border-radius: 15px;
        margin-bottom: 30px;
    }
    
    .drivers-title {
        font-weight: 700;
        font-size: 42px;
        color: #00bfff;
        margin-bottom: 15px;
    }
    
    .drivers-subtitle {
        color: #707070;
        font-size: 18px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .driver-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        position: relative;
    }
    
    .driver-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    
    .driver-img-container {
        height: 180px;
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, #00bfff 0%, #f91c57 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .driver-icon {
        font-size: 80px;
        color: white;
        opacity: 0.8;
    }
    
    .driver-card-body {
        padding: 25px;
    }
    
    .driver-name {
        font-weight: 700;
        font-size: 22px;
        color: #000;
        margin-bottom: 15px;
        position: relative;
        padding-bottom: 10px;
    }
    
    .driver-name::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: #f91c57;
        border-radius: 2px;
    }
    
    .driver-info {
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
    }
    
    .driver-info i {
        color: #00bfff;
        font-size: 18px;
        margin-right: 12px;
        margin-top: 3px;
        min-width: 20px;
    }
    
    .driver-info-content {
        color: #555;
        font-size: 16px;
    }
    
    .driver-info-content b {
        color: #333;
    }
    
    .driver-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #4CAF50;
        color: white;
    }
    
    .driver-status.offline {
        background: #9e9e9e;
    }
    
    .driver-contact {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
    }
    
    .driver-call-btn {
        background: #f91c57;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        text-decoration: none;
    }
    
    .driver-call-btn i {
        margin-right: 5px;
    }
    
    .driver-call-btn:hover {
        background: #e1154a;
        transform: translateY(-2px);
        color: white;
    }
    
    .driver-message-btn {
        background: #00bfff;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }
    
    .driver-message-btn i {
        margin-right: 5px;
    }
    
    .driver-message-btn:hover {
        background: #0099cc;
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        .drivers-title {
            font-size: 32px;
        }
        
        .driver-contact {
            flex-direction: column;
            gap: 10px;
        }
        
        .driver-call-btn, .driver-message-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection