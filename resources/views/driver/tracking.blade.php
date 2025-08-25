
@extends('driver.layout')

@section('title', 'Driver Tracking')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Tracking Map</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: #0f172a;
            color: #e2e8f0;
            height: 100vh;
            overflow: hidden;
        }
        
        .dashboard-main {
            display: flex;
            height: 100vh;
            position: relative;
        }
        
        /* Map container styling */
        .map-container {
            flex: 1;
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            margin: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        #map {
            height: 100%;
            width: 100%;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            position: relative;
            border-radius: 16px;
            overflow: hidden;
        }
        
        /* Map grid pattern */
        .map-grid {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        
        /* Mock map elements */
        .road {
            position: absolute;
            background-color: #475569;
            border-left: 2px dashed #94a3b8;
            border-right: 2px dashed #94a3b8;
        }
        
        .road-horizontal {
            height: 10px;
            width: 80%;
            top: 30%;
            left: 10%;
        }
        
        .road-vertical {
            height: 70%;
            width: 10px;
            top: 15%;
            left: 50%;
            transform: translateX(-50%);
        }
        
        /* Driver marker */
        .driver-marker {
            position: absolute;
            top: 45%;
            left: 45%;
            width: 50px;
            height: 50px;
            background: #4f46e5;
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            z-index: 10;
            animation: pulse 2s infinite;
        }
        
        .driver-marker i {
            font-size: 24px;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7);
            }
            70% {
                box-shadow: 0 0 0 12px rgba(79, 70, 229, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(79, 70, 229, 0);
            }
        }
        
        /* Destination marker */
        .destination-marker {
            position: absolute;
            top: 30%;
            left: 60%;
            width: 30px;
            height: 30px;
            background: #ef4444;
            border: 2px solid white;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
            z-index: 10;
        }
        
        .destination-marker::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
            width: 12px;
            height: 12px;
            background: white;
            border-radius: 50%;
        }
        
        /* Route line */
        .route-line {
            position: absolute;
            top: 40%;
            left: 48%;
            width: 15%;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5 0%, #818cf8 100%);
            transform: rotate(130deg);
            transform-origin: left;
            z-index: 1;
            border-radius: 2px;
        }
        
        .route-line::after {
            content: '';
            position: absolute;
            top: -4px;
            right: -6px;
            border: 6px solid transparent;
            border-left: 12px solid #818cf8;
        }
        
        /* Map controls styling */
        .map-controls {
            position: absolute;
            bottom: 140px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 1000;
        }
        
        .map-control-btn {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #334155;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #cbd5e1;
        }
        
        .map-control-btn:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }
        
        .map-control-btn:active {
            transform: translateY(0);
        }
        
        /* ETA Display styling */
        .eta-display {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 20px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            text-align: center;
            min-width: 240px;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }
        
        .eta-label {
            font-size: 14px;
            color: #94a3b8;
            font-weight: 500;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        
        .eta-value {
            font-size: 32px;
            font-weight: 700;
            color: #4f46e5;
            margin-bottom: 5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .distance-value {
            font-size: 14px;
            color: #94a3b8;
            font-weight: 500;
        }
        
        /* Sidebar toggle */
        .sidebar-toggle {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #334155;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            color: #cbd5e1;
            transition: all 0.2s ease;
        }
        
        .sidebar-toggle:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }
        
        /* Traffic indicators */
        .traffic-indicators {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }
        
        .traffic-indicator {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 8px 16px;
            font-size: 14px;
            color: #cbd5e1;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .traffic-indicator i {
            color: #4f46e5;
        }
        
        /* Speed indicator */
        .speed-indicator {
            position: absolute;
            top: 70px;
            right: 20px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 16px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            backdrop-filter: blur(10px);
        }
        
        .speed-value {
            font-size: 28px;
            font-weight: 700;
            color: #4f46e5;
            margin-bottom: 4px;
        }
        
        .speed-label {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Map overlays */
        .map-overlay {
            position: absolute;
            top: 50%;
            left: 20px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            backdrop-filter: blur(10px);
            max-width: 240px;
        }
        
        .overlay-title {
            font-size: 16px;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .overlay-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .overlay-detail span:first-child {
            color: #94a3b8;
        }
        
        .overlay-detail span:last-child {
            color: #e2e8f0;
            font-weight: 500;
        }
        
        /* Buildings for map realism */
        .building {
            position: absolute;
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid #334155;
            border-radius: 4px;
        }
        
        .building-1 {
            width: 60px;
            height: 100px;
            bottom: 20%;
            left: 15%;
        }
        
        .building-2 {
            width: 80px;
            height: 140px;
            bottom: 20%;
            right: 20%;
        }
        
        .building-3 {
            width: 70px;
            height: 120px;
            top: 20%;
            left: 25%;
        }
        
        .building-4 {
            width: 90px;
            height: 80px;
            top: 25%;
            right: 15%;
        }
        
        /* Car animation */
        @keyframes moveCar {
            0% {
                transform: translateX(0) translateY(0);
            }
            25% {
                transform: translateX(5px) translateY(-3px);
            }
            50% {
                transform: translateX(0) translateY(0);
            }
            75% {
                transform: translateX(-5px) translateY(3px);
            }
            100% {
                transform: translateX(0) translateY(0);
            }
        }
        
        .driver-marker {
            animation: pulse 2s infinite, moveCar 1s infinite;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .map-container {
                margin: 8px;
            }
            
            .eta-display {
                bottom: 100px;
                padding: 16px 24px;
                min-width: 200px;
            }
            
            .eta-value {
                font-size: 28px;
            }
            
            .map-controls {
                bottom: 200px;
                right: 15px;
            }
            
            .map-overlay {
                left: 15px;
                right: 15px;
                max-width: none;
            }
        }
        
        @media (max-width: 480px) {
            .eta-display {
                min-width: 180px;
                padding: 14px 20px;
                border-radius: 16px;
            }
            
            .eta-value {
                font-size: 24px;
            }
            
            .eta-label, .distance-value {
                font-size: 12px;
            }
            
            .map-control-btn, .sidebar-toggle {
                width: 48px;
                height: 48px;
            }
            
            .traffic-indicators {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <main class="dashboard-main">
        <div class="map-container">
            <div id="map">
                <!-- Map grid -->
                <div class="map-grid"></div>
                
                <!-- Mock buildings -->
                <div class="building building-1"></div>
                <div class="building building-2"></div>
                <div class="building building-3"></div>
                <div class="building building-4"></div>
                
                <!-- Mock map elements -->
                <div class="road road-horizontal"></div>
                <div class="road road-vertical"></div>

                <!-- Driver marker -->
                <div class="driver-marker">
                    <i class="material-icons-outlined">directions_car</i>
                </div>

                <!-- Destination marker -->
                <div class="destination-marker"></div>

                <!-- Route line -->
                <div class="route-line"></div>
            </div>

            <!-- Traffic Indicators -->
            <div class="traffic-indicators">
                <div class="traffic-indicator">
                    <i class="material-icons-outlined">signal_cellular_alt</i>
                    <span>Moderate Traffic</span>
                </div>
            </div>

            <!-- Speed Indicator -->
            <div class="speed-indicator">
                <div class="speed-value">42</div>
                <div class="speed-label">km/h</div>
            </div>

            <!-- Map Overlay -->
            <div class="map-overlay">
                <div class="overlay-title">
                    <i class="material-icons-outlined">local_shipping</i>
                    <span>Delivery Details</span>
                </div>
                <div class="overlay-detail">
                    <span>Order ID:</span>
                    <span>#DRV-2845</span>
                </div>
                <div class="overlay-detail">
                    <span>Customer:</span>
                    <span>Sarah Johnson</span>
                </div>
                <div class="overlay-detail">
                    <span>Est. Earnings:</span>
                    <span>$12.75</span>
                </div>
            </div>

            <!-- Map Controls -->
            <div class="map-controls">
                <button id="locate-me-btn" class="map-control-btn" title="Locate Me">
                    <i class="material-icons-outlined">my_location</i>
                </button>
                <button id="refresh-btn" class="map-control-btn" title="Refresh">
                    <i class="material-icons-outlined">refresh</i>
                </button>
                <button id="zoom-in-btn" class="map-control-btn" title="Zoom In">
                    <i class="material-icons-outlined">add</i>
                </button>
                <button id="zoom-out-btn" class="map-control-btn" title="Zoom Out">
                    <i class="material-icons-outlined">remove</i>
                </button>
            </div>

            <!-- ETA Display -->
            <div class="eta-display">
                <div class="eta-label">Estimated Arrival</div>
                <div class="eta-value" id="eta-value">5:00</div>
                <div class="distance-value" id="distance-value">0.8 km</div>
            </div>
        </div>

        <!-- Sidebar Toggle for Mobile -->
        <button class="sidebar-toggle">
            <i class="material-icons-outlined">menu</i>
        </button>
    </main>

    <script>
        let seconds = 300; // 5 minutes
        const etaElement = document.getElementById('eta-value');
        const distanceElement = document.getElementById('distance-value');

        function updateETA() {
            seconds--;
            const mins = Math.floor(seconds / 60);
            const secs = seconds % 60;

            if (seconds > 0) {
                etaElement.textContent = `${mins}:${secs < 10 ? '0' : ''}${secs}`;
                const distance = (0.8 * (seconds / 300)).toFixed(2);
                distanceElement.textContent = `${distance} km`;
                
                // Update speed randomly for realism
                const speedIndicator = document.querySelector('.speed-value');
                speedIndicator.textContent = Math.floor(38 + Math.random() * 10);
            } else {
                etaElement.textContent = "Arrived";
                distanceElement.textContent = "0.00 km";
                clearInterval(etaInterval);
            }
        }

        const etaInterval = setInterval(updateETA, 1000);

        // Button functionality
        document.getElementById('locate-me-btn').addEventListener('click', () => {
            showNotification('Locating your position...');
        });
        
        document.getElementById('refresh-btn').addEventListener('click', () => {
            showNotification('Map data refreshed');
        });
        
        document.getElementById('zoom-in-btn').addEventListener('click', () => {
            showNotification('Zooming in');
        });
        
        document.getElementById('zoom-out-btn').addEventListener('click', () => {
            showNotification('Zooming out');
        });
        
        document.querySelector('.sidebar-toggle').addEventListener('click', () => {
            showNotification('Sidebar toggled');
        });
        
        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.position = 'fixed';
            notification.style.bottom = '20px';
            notification.style.right = '20px';
            notification.style.background = '#4f46e5';
            notification.style.color = 'white';
            notification.style.padding = '12px 20px';
            notification.style.borderRadius = '8px';
            notification.style.zIndex = '10000';
            notification.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
            notification.style.fontWeight = '500';
            
            document.body.appendChild(notification);
            
            // Remove notification after 2 seconds
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 500);
            }, 2000);
        }
    </script>
</body>
</html>
@endsection
