@extends('layouts.app')

@section('title', 'Ambulance Tracking')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambulance Tracking</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    
    <!-- Font Awesome for cute icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Leaflet and Routing Libraries -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    
    <style>
        .emergency-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(231, 76, 60, 0.15);
        }
        
        .map-container {
            position: relative;
            height: 600px;
            width: 100%;
        }
        
        #map {
            height: 100%;
            width: 100%;
            z-index: 1;
        }
        
        .map-controls {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .map-control-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e74c3c;
            transition: all 0.3s ease;
        }
        
        .map-control-btn:hover {
            background: #e74c3c;
            color: white;
            transform: scale(1.1);
        }
        
        .tracking-panel {
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }
        
        .tracking-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
            min-width: 140px;
        }
        
        .info-value {
            color: #2c3e50;
            font-weight: 500;
        }
        
        .eta-display {
            text-align: center;
            padding: 0 15px;
        }
        
        .eta-label {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .eta-value {
            font-size: 24px;
            font-weight: 700;
            color: #e74c3c;
        }
        
        #track-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        #track-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }
        
        .live-status-badge .badge {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            font-weight: 500;
        }
        
        .ambulance-info {
            padding: 10px;
        }
        
        .ambulance-icon {
            font-size: 60px;
            color: #e74c3c;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .ambulance-status {
            font-size: 14px;
            padding: 5px 10px;
        }
        
        .detail-item {
            margin-bottom: 12px;
        }
        
        .detail-label {
            font-weight: 600;
            color: #7f8c8d;
            display: inline-block;
            min-width: 80px;
        }
        
        .detail-value {
            color: #2c3e50;
        }
        
        /* Routing line style */
        .leaflet-routing-container {
            background: white;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            max-height: 200px;
            overflow-y: auto;
        }
        
        .leaflet-routing-alt {
            display: none;
        }
        
        /* Pulse animation for user location */
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .pulse-effect {
            animation: pulse 2s infinite;
        }
        
        /* Loading spinner */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .map-container {
                height: 400px;
            }
            
            .tracking-panel .row > div {
                margin-bottom: 1rem;
            }
            
            .tracking-panel .d-flex {
                justify-content: center !important;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-label {
                min-width: auto;
                margin-bottom: 0.25rem;
            }
        }
        
        /* Toast notification */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }
        
        /* Accessibility improvements */
        .map-control-btn:focus,
        #track-btn:focus {
            outline: 2px solid #3498db;
            outline-offset: 2px;
        }
        
        /* Custom marker styles */
        .custom-marker {
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .ambulance-marker {
            background: white;
            width: 50px;
            height: 50px;
            font-size: 24px;
        }
        
        .hospital-marker {
            background: white;
            width: 40px;
            height: 40px;
            font-size: 20px;
            color: #9b59b6;
        }
        
        .user-marker {
            background: #3498db;
            width: 40px;
            height: 40px;
            font-size: 20px;
            color: white;
        }
        
        /* Legend */
        .map-legend {
            position: absolute;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
            background: white;
            padding: 10px 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            font-size: 12px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .legend-icon {
            margin-right: 8px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="main-content container-xxl">
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Emergency</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="#"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ambulance Tracking</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card emergency-card">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="material-icons-outlined me-2">emergency</i>
                    <h3 class="mb-0">Ambulance Tracking System</h3>
                </div>
                <div class="live-status-badge">
                    <span class="badge bg-success">
                        <i class="material-icons-outlined">wifi</i>
                        <span>LIVE</span>
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="map-container">
                    <div id="map"></div>
                    <div class="map-controls">
                        <button id="locate-me-btn" class="map-control-btn" title="Locate Me" aria-label="Locate my position">
                            <i class="material-icons-outlined">my_location</i>
                        </button>
                        <button id="refresh-btn" class="map-control-btn" title="Refresh" aria-label="Refresh map">
                            <i class="material-icons-outlined">refresh</i>
                        </button>
                        <button id="zoom-in-btn" class="map-control-btn" title="Zoom In" aria-label="Zoom in">
                            <i class="material-icons-outlined">add</i>
                        </button>
                        <button id="zoom-out-btn" class="map-control-btn" title="Zoom Out" aria-label="Zoom out">
                            <i class="material-icons-outlined">remove</i>
                        </button>
                    </div>
                    <div class="map-legend">
                        <h6>Map Legend</h6>
                        <div class="legend-item">
                            <span class="legend-icon"><i class="fas fa-user-circle text-primary"></i></span>
                            <span>Your Location</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-icon"><i class="fas fa-ambulance text-success"></i></span>
                            <span>Available Ambulance</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-icon"><i class="fas fa-ambulance text-danger"></i></span>
                            <span>Busy Ambulance</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-icon"><i class="fas fa-hospital text-purple"></i></span>
                            <span>Hospital</span>
                        </div>
                    </div>
                </div>
                <div class="tracking-panel p-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="tracking-info">
                                <div class="info-item">
                                    <span class="info-label">Your Location:</span>
                                    <span id="user-address" class="info-value">
                                        <span class="spinner-border spinner-border-sm" role="status"></span>
                                        Detecting...
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Nearest Ambulance:</span>
                                    <span id="ambulance-distance" class="info-value">-</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Ambulance Status:</span>
                                    <span id="ambulance-status" class="info-value">-</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Nearest Hospital:</span>
                                    <span id="hospital-distance" class="info-value">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end align-items-center h-100">
                                <div class="eta-display me-3">
                                    <div class="eta-label">Estimated Arrival:</div>
                                    <div id="eta-value" class="eta-value">--:--</div>
                                </div>
                                <button id="track-btn" class="btn btn-danger btn-lg">
                                    <i class="material-icons-outlined">emergency</i>
                                    <span>Track Ambulance</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ambulance Details Modal -->
        <div class="modal fade" id="ambulanceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Ambulance Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="ambulance-info">
                            <div class="row mb-3">
                                <div class="col-4">
                                    <div class="ambulance-icon">
                                        <i class="fas fa-ambulance fa-3x"></i>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <h4 id="ambulance-id">AMB-001</h4>
                                    <div class="ambulance-status badge bg-success">Available</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <span class="detail-label">Driver:</span>
                                        <span id="driver-name" class="detail-value">Ali Khan</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Contact:</span>
                                        <span id="driver-phone" class="detail-value">0300-1234567</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <span class="detail-label">Type:</span>
                                        <span id="ambulance-type" class="detail-value">Advanced Life Support</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">ETA:</span>
                                        <span id="modal-eta" class="detail-value">8 minutes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button id="call-driver-btn" type="button" class="btn btn-danger">
                            <i class="material-icons-outlined">call</i>
                            Call Driver
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Toast container for notifications -->
        <div class="toast-container">
            <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i class="material-icons-outlined me-2">info</i>
                    <strong class="me-auto">Ambulance Tracker</strong>
                    <small>Just now</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body" id="toast-message">
                    Hello, world! This is a toast message.
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet and Routing Libraries -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    
    <!-- Geocoding Library -->
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize toast
            const toastEl = document.getElementById('liveToast');
            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            
            // Show toast notification
            function showToast(message, type = 'info') {
                const toastMessage = document.getElementById('toast-message');
                toastMessage.textContent = message;
                
                // Set appropriate icon based on type
                const toastHeader = toastEl.querySelector('.toast-header');
                const icon = toastHeader.querySelector('.material-icons-outlined');
                
                if (type === 'error') {
                    icon.textContent = 'error';
                    icon.style.color = '#e74c3c';
                } else if (type === 'success') {
                    icon.textContent = 'check_circle';
                    icon.style.color = '#2ecc71';
                } else {
                    icon.textContent = 'info';
                    icon.style.color = '#3498db';
                }
                
                toast.show();
            }

            // Initialize the map centered at Karachi
            const map = L.map('map').setView([24.8607, 67.0011], 13);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Initialize geocoder
            const geocoder = L.Control.Geocoder.nominatim();

            // Ambulance data
const ambulances = [
    // Locations have been randomized to be more spread out across Karachi
    {id: 'AMB-001', lat: 24.9351, lng: 67.0984, driver: 'Ali Khan', phone: '0300-1234567', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-002', lat: 24.8722, lng: 67.2015, driver: 'Ahmed Raza', phone: '0300-7654321', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-003', lat: 24.9602, lng: 67.1423, driver: 'Usman Ali', phone: '0300-9876543', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-004', lat: 24.8488, lng: 67.2450, driver: 'Bilal Khan', phone: '0300-4567890', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-005', lat: 24.9011, lng: 67.0135, driver: 'Farhan Siddiqui', phone: '0300-6789012', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-006', lat: 24.9545, lng: 67.0678, driver: 'Kamran Malik', phone: '0300-3456789', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-007', lat: 24.8653, lng: 67.1702, driver: 'Noman Ahmed', phone: '0300-2345678', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-008', lat: 24.9876, lng: 67.1120, driver: 'Zubair Khan', phone: '0300-5678901', type: 'Basic Life Support', status: 'busy'},
    {id: 'AMB-009', lat: 24.8884, lng: 67.2285, driver: 'Imran Shah', phone: '0300-7890123', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-010', lat: 24.9127, lng: 67.0456, driver: 'Saeed Ahmed', phone: '0300-9012345', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-011', lat: 24.8519, lng: 67.1890, driver: 'Aamir Ali', phone: '0300-1122334', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-012', lat: 24.9782, lng: 67.0883, driver: 'Waqas Ahmed', phone: '0300-2233445', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-013', lat: 24.9915, lng: 67.2109, driver: 'Fahad Mehmood', phone: '0300-3344556', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-014', lat: 24.8950, lng: 67.1250, driver: 'Asim Khan', phone: '0300-4455667', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-015', lat: 24.8324, lng: 67.0330, driver: 'Junaid Haider', phone: '0300-5566778', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-016', lat: 24.9458, lng: 67.2651, driver: 'Hassan Raza', phone: '0300-6677889', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-017', lat: 24.8690, lng: 67.0510, driver: 'Irfan Baloch', phone: '0300-7788990', type: 'Patient Transport', status: 'busy'},
    {id: 'AMB-018', lat: 24.9811, lng: 67.1593, driver: 'Rehan Siddiqui', phone: '0300-8899001', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-019', lat: 24.8987, lng: 67.2911, driver: 'Owais Qureshi', phone: '0300-9900112', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-020', lat: 24.9205, lng: 67.0090, driver: 'Usama Tariq', phone: '0300-0011223', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-021', lat: 24.8430, lng: 67.1995, driver: 'Zeeshan Baig', phone: '0300-1122335', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-022', lat: 24.9680, lng: 67.1350, driver: 'Naveed Mughal', phone: '0300-2233446', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-023', lat: 24.8870, lng: 67.0780, driver: 'Tariq Hussain', phone: '0300-3344557', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-024', lat: 24.9080, lng: 67.2180, driver: 'Adeel Sheikh', phone: '0300-4455668', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-025', lat: 24.9425, lng: 67.0425, driver: 'Sajjad Khan', phone: '0300-5566779', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-026', lat: 24.8765, lng: 67.2340, driver: 'Kamal Shah', phone: '0300-6677880', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-027', lat: 24.9850, lng: 67.0210, driver: 'Nadeem Ali', phone: '0300-7788991', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-028', lat: 24.8555, lng: 67.1650, driver: 'Mubeen Hassan', phone: '0300-8899002', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-029', lat: 24.9190, lng: 67.2800, driver: 'Danish Khan', phone: '0300-9900113', type: 'Basic Life Support', status: 'busy'},
    {id: 'AMB-030', lat: 24.8380, lng: 67.0590, driver: 'Salman Akbar', phone: '0300-0011224', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-031', lat: 24.9500, lng: 67.1850, driver: 'Arif Khan', phone: '0300-1122336', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-032', lat: 24.8820, lng: 67.0990, driver: 'Umer Asif', phone: '0300-2233447', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-033', lat: 24.9040, lng: 67.2550, driver: 'Hamza Khan', phone: '0300-3344558', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-034', lat: 24.8620, lng: 67.0180, driver: 'Faizan Ali', phone: '0300-4455669', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-035', lat: 24.9750, lng: 67.1700, driver: 'Mustafa Tariq', phone: '0300-5566770', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-036', lat: 24.8510, lng: 67.2150, driver: 'Sarfaraz Khan', phone: '0300-6677881', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-037', lat: 24.9250, lng: 67.0330, driver: 'Raheel Ahmed', phone: '0300-7788992', type: 'Patient Transport', status: 'busy'},
    {id: 'AMB-038', lat: 24.8910, lng: 67.1190, driver: 'Shoaib Malik', phone: '0300-8899003', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-039', lat: 24.8460, lng: 67.2880, driver: 'Azhar Khan', phone: '0300-9900114', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-040', lat: 24.9690, lng: 67.0500, driver: 'Adnan Malik', phone: '0300-0011225', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-041', lat: 24.8710, lng: 67.1450, driver: 'Zeeshan Khan', phone: '0300-1122337', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-042', lat: 24.9920, lng: 67.1950, driver: 'Faheem Abbas', phone: '0300-2233448', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-043', lat: 24.8850, lng: 67.0270, driver: 'Moiz ur Rehman', phone: '0300-3344559', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-044', lat: 24.8590, lng: 67.2600, driver: 'Sajjad Haider', phone: '0300-4455660', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-045', lat: 24.9400, lng: 67.0850, driver: 'Ali Hassan', phone: '0300-5566771', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-046', lat: 24.9150, lng: 67.1680, driver: 'Saqib Imtiaz', phone: '0300-6677882', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-047', lat: 24.8300, lng: 67.0950, driver: 'Saeed Butt', phone: '0300-7788993', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-048', lat: 24.9720, lng: 67.2400, driver: 'Waseem Akram', phone: '0300-8899004', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-049', lat: 24.8520, lng: 67.0450, driver: 'Arslan Ali', phone: '0300-9900115', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-050', lat: 24.9060, lng: 67.2050, driver: 'Junaid Khan', phone: '0300-0011226', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-051', lat: 24.9580, lng: 67.1100, driver: 'Asif Nadeem', phone: '0300-1122338', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-052', lat: 24.8740, lng: 67.2750, driver: 'Farrukh Shah', phone: '0300-2233449', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-053', lat: 24.9950, lng: 67.0600, driver: 'Kamran Ali', phone: '0300-3344550', type: 'Patient Transport', status: 'busy'},
    {id: 'AMB-054', lat: 24.8930, lng: 67.1550, driver: 'Sameer Tariq', phone: '0300-4455661', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-055', lat: 24.8350, lng: 67.0800, driver: 'Hassan Mehmood', phone: '0300-5566772', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-056', lat: 24.9380, lng: 67.2990, driver: 'Naveed Zafar', phone: '0300-6677883', type: 'Patient Transport', status: 'available'},
    {id: 'AMB-057', lat: 24.8680, lng: 67.0420, driver: 'Faisal Khan', phone: '0300-7788994', type: 'Advanced Life Support', status: 'available'},
    {id: 'AMB-058', lat: 24.9800, lng: 67.1000, driver: 'Sohail Ahmed', phone: '0300-8899005', type: 'Basic Life Support', status: 'available'},
    {id: 'AMB-059', lat: 24.8820, lng: 67.2210, driver: 'Imtiaz Khan', phone: '0300-9900116', type: 'Advanced Life Support', status: 'busy'},
    {id: 'AMB-060', lat: 24.9010, lng: 67.0580, driver: 'Aamir Baig', phone: '0300-0011227', type: 'Patient Transport', status: 'available'}
];

            // Hospital data
           const hospitals = [
    // Locations have been randomized to be more spread out across Karachi
    {id: 'HOSP-001', name: 'Aga Khan Hospital', lat: 24.9654, lng: 67.2405, phone: '021-111-911-911'},
    {id: 'HOSP-002', name: 'Civil Hospital', lat: 24.8327, lng: 67.0872, phone: '021-99215700'},
    {id: 'HOSP-003', name: 'Jinnah Hospital', lat: 24.9128, lng: 67.1593, phone: '021-99261272'},
    {id: 'HOSP-004', name: 'Ziauddin Hospital', lat: 24.8876, lng: 67.0125, phone: '021-36648237'},
    {id: 'HOSP-005', name: 'Liaquat National Hospital', lat: 24.9931, lng: 66.9427, phone: '021-34412001'},
    {id: 'HOSP-006', name: 'Indus Hospital', lat: 24.9450, lng: 67.2189, phone: '021-111-111-111'},
    {id: 'HOSP-007', name: 'South City Hospital', lat: 24.8239, lng: 67.0451, phone: '021-35862309'},
    {id: 'HOSP-008', name: 'National Medical Center', lat: 24.9015, lng: 67.1102, phone: '021-34932010'},
    {id: 'HOSP-009', name: 'Omi Hospital', lat: 24.8690, lng: 67.2987, phone: '021-34933758'},
    {id: 'HOSP-010', name: 'Fatima Jinnah Hospital', lat: 24.9811, lng: 67.0049, phone: '021-32223783'},
    {id: 'HOSP-011', name: 'Siddiq Sons Hospital', lat: 24.8562, lng: 67.1731, phone: '021-36611511'},
    {id: 'HOSP-012', name: 'Tabba Heart Institute', lat: 24.9213, lng: 67.0543, phone: '021-36873302'},
    {id: 'HOSP-013', name: 'Karachi Institute of Heart Diseases', lat: 24.8974, lng: 67.2618, phone: '021-99245100'},
    {id: 'HOSP-014', name: 'Al-Khidmat Hospital', lat: 24.9702, lng: 67.1990, phone: '021-32212323'},
    {id: 'HOSP-015', name: 'Darul Sehat Hospital', lat: 24.8445, lng: 67.0916, phone: '021-34661000'},
    {id: 'HOSP-016', name: 'Dow University Hospital', lat: 24.8778, lng: 67.0229, phone: '021-99216710'},
    {id: 'HOSP-017', name: 'KPT Hospital', lat: 24.9535, lng: 67.1504, phone: '021-99201500'},
    {id: 'HOSP-018', name: 'Dr. Ruth Pfau Hospital', lat: 24.8391, lng: 67.0788, phone: '021-99216120'},
    {id: 'HOSP-019', name: 'Hussain Lakhani Hospital', lat: 24.9198, lng: 67.2834, phone: '021-32252550'},
    {id: 'HOSP-020', name: 'Shifa International Hospital', lat: 24.9304, lng: 67.0099, phone: '021-35850010'},
    {id: 'HOSP-021', name: 'Metropolitan Hospital', lat: 24.8863, lng: 67.1246, phone: '021-35812300'},
    {id: 'HOSP-022', name: 'Prime Human Services Hospital', lat: 24.8687, lng: 67.2215, phone: '021-35689000'},
    {id: 'HOSP-023', name: 'Hashmanis Hospital', lat: 24.9472, lng: 67.0673, phone: '021-32765400'},
    {id: 'HOSP-024', name: 'Lady Dufferin Hospital', lat: 24.8210, lng: 67.1852, phone: '021-32724211'},
    {id: 'HOSP-025', name: 'Zainab Memorial Hospital', lat: 24.8945, lng: 67.0898, phone: '021-34987654'}
];
            // Custom ambulance icons based on status
            function getAmbulanceIcon(status) {
                const color = status === 'available' ? '#2ecc71' : '#e74c3c';
                return L.divIcon({
                    html: `
                        <div class="custom-marker ambulance-marker" style="border: 2px solid ${color};">
                            <i class="fas fa-ambulance" style="color: ${color};"></i>
                        </div>
                    `,
                    className: '',
                    iconSize: [50, 50],
                    iconAnchor: [25, 50]
                });
            }

            // Custom hospital icon
            function getHospitalIcon() {
                return L.divIcon({
                    html: `
                        <div class="custom-marker hospital-marker">
                            <i class="fas fa-hospital"></i>
                        </div>
                    `,
                    className: '',
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                });
            }

            // Custom user location icon
            function getUserIcon() {
                return L.divIcon({
                    html: `
                        <div class="custom-marker user-marker">
                            <i class="fas fa-user"></i>
                        </div>
                    `,
                    className: '',
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                });
            }

            // Add ambulance markers with popups
            const ambulanceMarkers = ambulances.map(amb => {
                const marker = L.marker([amb.lat, amb.lng], { 
                    icon: getAmbulanceIcon(amb.status),
                    riseOnHover: true
                }).addTo(map);
                
                marker.bindPopup(`
                    <div style="text-align: center; min-width: 200px;">
                        <h5 style="margin: 5px 0; color: #e74c3c;">
                            <i class="fas fa-ambulance me-1"></i>${amb.id}
                        </h5>
                        <p style="margin: 5px 0;">Status: <span style="color: ${amb.status === 'available' ? '#2ecc71' : '#e74c3c'}">${amb.status === 'available' ? 'Available' : 'On Call'}</span></p>
                        <p style="margin: 5px 0;">Type: ${amb.type}</p>
                        <button class="btn btn-sm btn-danger mt-2" onclick="showAmbulanceDetails('${amb.id}')" 
                            style="width: 100%; padding: 5px 10px; font-size: 12px;">
                            <i class="fas fa-info-circle me-1"></i>View Details
                        </button>
                    </div>
                `);
                
                marker.ambulanceData = amb; // Attach ambulance data to marker
                
                return marker;
            });

            // Add hospital markers with popups
            const hospitalMarkers = hospitals.map(hosp => {
                const marker = L.marker([hosp.lat, hosp.lng], { 
                    icon: getHospitalIcon(),
                    riseOnHover: true
                }).addTo(map);
                
                marker.bindPopup(`
                    <div style="text-align: center; min-width: 200px;">
                        <h5 style="margin: 5px 0; color: #9b59b6;">
                            <i class="fas fa-hospital me-1"></i>${hosp.name}
                        </h5>
                        <p style="margin: 5px 0;">Phone: ${hosp.phone}</p>
                        <button class="btn btn-sm btn-purple mt-2" onclick="callHospital('${hosp.phone}')" 
                            style="width: 100%; padding: 5px 10px; font-size: 12px; background-color: #9b59b6; color: white;">
                            <i class="fas fa-phone me-1"></i>Call Hospital
                        </button>
                    </div>
                `);
                
                marker.hospitalData = hosp; // Attach hospital data to marker
                
                return marker;
            });

            // User location marker and circle
            let userMarker = null;
            let userCircle = null;
            let userLatLng = null;

            // Routing control variable
            let routingControl = null;
            let currentRoute = null;

            // Get and show user location
            function setUserLocation() {
                if (!navigator.geolocation) {
                    showToast('Geolocation not supported by your browser.', 'error');
                    setDefaultLocation();
                    return;
                }

                // Show loading state
                const userAddressEl = document.getElementById('user-address');
                userAddressEl.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Detecting...';
                
                navigator.geolocation.getCurrentPosition(position => {
                    userLatLng = [position.coords.latitude, position.coords.longitude];
                    const accuracy = position.coords.accuracy;
                    
                    // Update or create user marker
                    if (userMarker) {
                        userMarker.setLatLng(userLatLng);
                        userCircle.setLatLng(userLatLng).setRadius(accuracy);
                    } else {
                        userMarker = L.marker(userLatLng, {
                            icon: getUserIcon(),
                            title: "Your Location",
                            zIndexOffset: 1000
                        }).addTo(map);
                        
                        userCircle = L.circle(userLatLng, {
                            radius: accuracy,
                            color: '#3498db',
                            fillColor: '#3498db',
                            fillOpacity: 0.2,
                            weight: 1
                        }).addTo(map);
                        
                        // Add pulse effect
                        userMarker._icon.classList.add('pulse-effect');
                    }
                    
                    // Get address from coordinates
                    geocoder.reverse(
                        { latlng: userLatLng, language: 'en' },
                        map,
                        results => {
                            if (results && results.length > 0) {
                                const address = results[0].name || 'Your Location';
                                userAddressEl.innerHTML = `<span>${address}</span>`;
                            } else {
                                userAddressEl.innerHTML = '<span>Location detected</span>';
                            }
                            
                            // Update nearest hospital distance
                            updateNearestHospital();
                        }
                    );
                    
                    map.setView(userLatLng, 15);
                    showToast('Your location has been detected successfully.', 'success');
                }, (err) => {
                    console.error('Geolocation error:', err);
                    let errorMsg = 'Could not get your location. ';
                    
                    switch(err.code) {
                        case err.PERMISSION_DENIED:
                            errorMsg += 'Location access was denied.';
                            break;
                        case err.POSITION_UNAVAILABLE:
                            errorMsg += 'Location information is unavailable.';
                            break;
                        case err.TIMEOUT:
                            errorMsg += 'Location request timed out.';
                            break;
                        default:
                            errorMsg += 'An unknown error occurred.';
                    }
                    
                    showToast(errorMsg, 'error');
                    setDefaultLocation();
                }, {
                    enableHighAccuracy: true,
                    timeout: 15000, // Increased timeout
                    maximumAge: 300000 // 5 minutes
                });
            }

            // Set default location (Karachi)
            function setDefaultLocation() {
                userLatLng = [24.8607, 67.0011];
                userMarker = L.marker(userLatLng, {
                    icon: getUserIcon(),
                    title: "Your Location (Default)"
                }).addTo(map);
                
                document.getElementById('user-address').innerHTML = '<span>Karachi, Pakistan</span>';
                map.setView(userLatLng, 13);
                
                // Update nearest hospital distance
                updateNearestHospital();
            }

            // Find nearest available ambulance
            function findNearestAmbulance() {
                if (!userLatLng) {
                    showToast('Please wait while we determine your location...', 'info');
                    return null;
                }

                const userPos = L.latLng(userLatLng);
                let nearest = null;
                let minDist = Infinity;

                ambulanceMarkers.forEach(marker => {
                    // Only consider available ambulances
                    if (marker.ambulanceData.status !== 'available') return;
                    
                    const dist = userPos.distanceTo(marker.getLatLng());
                    if (dist < minDist) {
                        minDist = dist;
                        nearest = {
                            marker: marker,
                            latLng: marker.getLatLng(),
                            data: marker.ambulanceData
                        };
                    }
                });

                return nearest;
            }

            // Find nearest hospital
            function findNearestHospital() {
                if (!userLatLng) return null;

                const userPos = L.latLng(userLatLng);
                let nearest = null;
                let minDist = Infinity;

                hospitalMarkers.forEach(marker => {
                    const dist = userPos.distanceTo(marker.getLatLng());
                    if (dist < minDist) {
                        minDist = dist;
                        nearest = {
                            marker: marker,
                            latLng: marker.getLatLng(),
                            data: marker.hospitalData
                        };
                    }
                });

                return nearest;
            }

            // Update nearest hospital distance display
            function updateNearestHospital() {
                const nearestHospital = findNearestHospital();
                if (nearestHospital) {
                    const distance = (userLatLng.distanceTo(nearestHospital.latLng) / 1000).toFixed(1);
                    document.getElementById('hospital-distance').textContent = `${distance} km - ${nearestHospital.data.name}`;
                } else {
                    document.getElementById('hospital-distance').textContent = '-';
                }
            }

            // Draw route from user to ambulance
            function drawRouteToAmbulance(ambulanceLatLng) {
                if (!userLatLng) {
                    showToast('Your location is not available yet.', 'error');
                    return;
                }

                // Remove existing route if any
                if (routingControl) {
                    map.removeControl(routingControl);
                    routingControl = null;
                }

                // Show loading state for ETA
                document.getElementById('eta-value').textContent = '...';
                
                // Create new route
                routingControl = L.Routing.control({
                    waypoints: [
                        L.latLng(userLatLng),
                        ambulanceLatLng
                    ],
                    routeWhileDragging: false,
                    draggableWaypoints: false,
                    addWaypoints: false,
                    show: false, // Hide the instructions panel
                    fitSelectedRoutes: 'smart',
                    lineOptions: {
                        styles: [{
                            color: '#e74c3c',
                            opacity: 0.8,
                            weight: 5,
                            dashArray: '10, 10',
                            className: 'animated-route'
                        }]
                    },
                    createMarker: function(i, wp) {
                        if (i === 0) {
                            return L.marker(wp.latLng, {
                                icon: getUserIcon(),
                                title: 'Your Location',
                                zIndexOffset: 1000
                            });
                        } else {
                            return null; // We'll use our existing ambulance marker
                        }
                    }
                }).addTo(map);

                // Store route information
                routingControl.on('routesfound', function(e) {
                    const routes = e.routes;
                    currentRoute = routes[0];
                    updateRouteInfo(currentRoute);
                });
                
                routingControl.on('routingerror', function(e) {
                    console.error('Routing error:', e.error);
                    showToast('Could not calculate route. Please try again.', 'error');
                    document.getElementById('eta-value').textContent = 'Error';
                });
            }

            // Update route information display
            function updateRouteInfo(route) {
                if (!route) return;
                
                const distance = (route.summary.totalDistance / 1000).toFixed(1);
                const etaMinutes = Math.round(route.summary.totalTime / 60);
                
                document.getElementById('ambulance-distance').textContent = `${distance} km away`;
                document.getElementById('eta-value').textContent = `${etaMinutes} min`;
                document.getElementById('ambulance-status').textContent = 'In Transit';
                
                // Update modal if open
                if (document.getElementById('ambulanceModal').classList.contains('show')) {
                    document.getElementById('modal-eta').textContent = `${etaMinutes} minutes`;
                }
            }

            // Track nearest ambulance
            function trackNearestAmbulance() {
                const trackBtn = document.getElementById('track-btn');
                const originalText = trackBtn.innerHTML;
                
                // Show loading state
                trackBtn.disabled = true;
                trackBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Tracking...';
                
                setTimeout(() => {
                    const nearest = findNearestAmbulance();
                    if (!nearest) {
                        showToast('No available ambulances found nearby.', 'error');
                        trackBtn.disabled = false;
                        trackBtn.innerHTML = originalText;
                        return;
                    }

                    // Highlight the nearest ambulance
                    nearest.marker.openPopup();
                    
                    // Draw route
                    drawRouteToAmbulance(nearest.latLng);
                    
                    // Show details in modal
                    showAmbulanceDetails(nearest.data.id);
                    
                    // Reset button
                    trackBtn.disabled = false;
                    trackBtn.innerHTML = originalText;
                }, 1000);
            }

            // Show ambulance details modal
            window.showAmbulanceDetails = function(ambulanceId) {
                const ambulance = ambulances.find(a => a.id === ambulanceId);
                if (!ambulance) return;
                
                // Update modal content
                document.getElementById('ambulance-id').textContent = ambulance.id;
                document.getElementById('driver-name').textContent = ambulance.driver;
                document.getElementById('driver-phone').textContent = ambulance.phone;
                document.getElementById('ambulance-type').textContent = ambulance.type;
                
                // Set status
                const statusBadge = document.querySelector('.ambulance-status');
                statusBadge.textContent = ambulance.status === 'available' ? 'Available' : 'On Call';
                statusBadge.className = `ambulance-status badge bg-${ambulance.status === 'available' ? 'success' : 'danger'}`;
                
                // Update ETA if we have a route
                if (currentRoute) {
                    const etaMinutes = Math.round(currentRoute.summary.totalTime / 60);
                    document.getElementById('modal-eta').textContent = `${etaMinutes} minutes`;
                } else {
                    document.getElementById('modal-eta').textContent = 'Calculating...';
                }
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('ambulanceModal'));
                modal.show();
            };

            // Call driver functionality
            document.getElementById('call-driver-btn').addEventListener('click', function() {
                const phoneNumber = document.getElementById('driver-phone').textContent;
                if (phoneNumber && phoneNumber !== '-') {
                    window.open(`tel:${phoneNumber}`);
                } else {
                    showToast('Phone number not available', 'error');
                }
            });

            // Call hospital functionality
            window.callHospital = function(phoneNumber) {
                if (phoneNumber && phoneNumber !== '-') {
                    window.open(`tel:${phoneNumber}`);
                } else {
                    showToast('Hospital phone number not available', 'error');
                }
            };

            // Locate me button
            document.getElementById('locate-me-btn').addEventListener('click', setUserLocation);

            // Refresh button
            document.getElementById('refresh-btn').addEventListener('click', function() {
                if (userLatLng) {
                    map.setView(userLatLng, 15);
                    showToast('Map view refreshed', 'info');
                }
            });
            
            // Zoom in button
            document.getElementById('zoom-in-btn').addEventListener('click', function() {
                map.zoomIn();
            });
            
            // Zoom out button
            document.getElementById('zoom-out-btn').addEventListener('click', function() {
                map.zoomOut();
            });

            // Initialize user location
            setUserLocation();

            // Set up tracking button
            document.getElementById('track-btn').addEventListener('click', trackNearestAmbulance);
            
            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'r' || e.key === 'R') {
                    // Refresh with R key
                    document.getElementById('refresh-btn').click();
                } else if (e.key === 'l' || e.key === 'L') {
                    // Locate with L key
                    document.getElementById('locate-me-btn').click();
                } else if (e.key === 't' || e.key === 'T') {
                    // Track with T key
                    document.getElementById('track-btn').click();
                } else if (e.key === '+' || e.key === '=') {
                    // Zoom in with + key
                    map.zoomIn();
                } else if (e.key === '-' || e.key === '_') {
                    // Zoom out with - key
                    map.zoomOut();
                }
            });
        });
    </script>
</body>
</html>
@endsection