@extends('layouts.app')

@section('content')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eAmbulance User Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root {
            --medical-red: #e63946;
            --medical-blue: #457b9d;
            --medical-light: #f1faee;
            --medical-dark: #1d3557;
            --medical-teal: #a8dadc;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 20px;
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--medical-blue), var(--medical-dark));
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .medical-icon {
            color: var(--medical-teal);
            margin-right: 10px;
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
            height: 100%;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card.active {
            border-top: 4px solid var(--medical-red);
        }
        
        .stats-card.available {
            border-top: 4px solid var(--medical-blue);
        }
        
        .stats-card.pending {
            border-top: 4px solid #ffb74d;
        }
        
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stats-card h3 {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .stats-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .action-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }
        
        .action-card {
            background: var(--medical-light);
            border-radius: 10px;
            padding: 20px;
            height: 100%;
            text-align: center;
        }
        
        .btn-medical {
            background: var(--medical-blue);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-medical:hover {
            background: var(--medical-dark);
            transform: translateY(-2px);
        }
        
        .btn-emergency {
            background: var(--medical-red);
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.2rem;
            width: 100%;
            border: none;
            transition: all 0.3s;
            box-shadow: 0 4px 8px rgba(230, 57, 70, 0.3);
        }
        
        .btn-emergency:hover {
            background: #d90429;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(230, 57, 70, 0.4);
        }
        
        .btn-emergency:active {
            transform: translateY(0);
        }
        
        .recent-activity {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }
        
        .activity-list {
            list-style: none;
            padding: 0;
        }
        
        .activity-item {
            border-left: 3px solid var(--medical-blue);
            padding: 15px 20px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 0 8px 8px 0;
        }
        
        .activity-item.emergency {
            border-left: 3px solid var(--medical-red);
        }
        
        .activity-item strong {
            display: block;
            color: var(--medical-dark);
        }
        
        .activity-item p {
            margin: 5px 0;
            color: #6c757d;
        }
        
        .time {
            font-size: 0.85rem;
            color: #adb5bd;
        }
        
        #map {
            z-index: 1;
        }
        
        .hospital-select {
            margin-top: 15px;
        }
        
        .loading {
            color: #6c757d;
            font-style: italic;
        }
        
        .last-updated {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: right;
            margin-top: 10px;
        }
        
        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 1.8rem;
            }
            
            .stats-card .number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-ambulance medical-icon"></i> eAmbulance User Dashboard</h1>
            <p class="mb-0">Welcome to the user control panel. Manage emergency calls and coordinate ambulance dispatch.</p>
        </div>
        
        <div class="dashboard-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stats-card active">
                        <div class="card-icon text-danger">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <h3>ACTIVE CALLS</h3>
                        <div id="active-calls" class="number loading">Loading...</div>
                        <p class="text-muted">Currently ongoing emergencies</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="stats-card available">
                        <div class="card-icon text-primary">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h3>AVAILABLE UNITS</h3>
                        <div id="available-units" class="number loading">Loading...</div>
                        <p class="text-muted">Ambulances ready for dispatch</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="stats-card pending">
                        <div class="card-icon text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>PENDING ASSIGNMENTS</h3>
                        <div id="pending-assignments" class="number loading">Loading...</div>
                        <p class="text-muted">Requests awaiting action</p>
                    </div>
                </div>
            </div>
            
            <div class="last-updated">
                <i class="fas fa-sync-alt"></i> Last updated: <span id="update-time">Just now</span>
            </div>
            
            <div class="action-section">
                <h2 class="mb-4"><i class="fas fa-tasks medical-icon"></i> Quick Actions</h2>
                <div class="row g-4">
                    <div class="col-md-6">
                <div class="action-card">
    <h3><i class="fas fa-plus-circle"></i> Request Ambulance</h3>
    <p>Submit a new request for emergency medical assistance.</p>
    <a href="{{ route('emergency.request') }}" class="btn btn-medical">New Request</a>
</div>

                    </div>
                    
                    <div class="col-md-6">
                        <div class="action-card">
                            <h3><i class="fas fa-history"></i> Call History</h3>
                            <p>Review your previous emergency calls and responses.</p>
                            <button class="btn btn-medical">View History</button>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <button id="btn-emergency" class="btn btn-emergency">
                            <i class="fas fa-bell"></i> EMERGENCY ALERT
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Live Location Section -->
            <div class="mt-5">
                <h2><i class="fas fa-map-marker-alt medical-icon"></i> Your Location</h2>
                <div id="map" style="height: 300px; border-radius: 10px;"></div>
                <div class="hospital-select">
                    <label class="mt-3 fw-bold">Nearest Hospitals:</label>
                    <select id="hospital-dropdown" class="form-control">
                        <option value="">Loading hospitals...</option>
                    </select>
                </div>
            </div>

            <div class="recent-activity mt-5">
                <h2 class="mb-4"><i class="fas fa-history medical-icon"></i> Recent Activity</h2>
                <ul id="activity-list" class="activity-list">
                    <li class="activity-item">
                        <div class="loading">Loading activity...</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Global variables
        let map;
        let userMarker;
        let hospitalMarkers = [];
        let updateInterval;

        // Initialize the dashboard
        document.addEventListener('DOMContentLoaded', function() {
            initializeMap();
            updateDashboard();
            
            // Set up periodic updates every 30 seconds
            updateInterval = setInterval(updateDashboard, 30000);
            
            // Set up event listeners
            document.getElementById("btn-request").addEventListener("click", requestAmbulance);
            document.getElementById("btn-emergency").addEventListener("click", emergencyAlert);
            document.getElementById("hospital-dropdown").addEventListener("change", highlightHospital);
        });

        // Initialize the map
        function initializeMap() {
            map = L.map('map').setView([0, 0], 2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            
            // Try to get user's location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        map.setView([lat, lng], 14);
                        
                        // Add user marker
                        userMarker = L.marker([lat, lng])
                            .addTo(map)
                            .bindPopup('Your current location')
                            .openPopup();
                        
                        // Add circle to show accuracy
                        L.circle([lat, lng], {
                            color: 'blue',
                            fillColor: '#1fa9e6',
                            fillOpacity: 0.2,
                            radius: position.coords.accuracy / 2
                        }).addTo(map);
                        
                        // Find nearby hospitals
                        findNearbyHospitals(lat, lng);
                    },
                    error => {
                        console.error("Error getting location:", error);
                        // Default to a known location if geolocation fails
                        map.setView([40.7128, -74.0060], 12); // New York City
                        userMarker = L.marker([40.7128, -74.0060])
                            .addTo(map)
                            .bindPopup('Default location: New York City')
                            .openPopup();
                            
                        // Find hospitals for default location
                        findNearbyHospitals(40.7128, -74.0060);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 60000
                    }
                );
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }

        // Find nearby hospitals using Overpass API
        async function findNearbyHospitals(lat, lng) {
            try {
                const response = await fetch(`https://overpass-api.de/api/interpreter?data=[out:json];node(around:5000,${lat},${lon})[amenity=hospital];out;`);
                const data = await response.json();
                
                const hospitalDropdown = document.getElementById('hospital-dropdown');
                hospitalDropdown.innerHTML = '';
                
                if (data.elements.length === 0) {
                    hospitalDropdown.innerHTML = '<option value="">No hospitals found nearby</option>';
                    return;
                }
                
                // Add hospitals to dropdown and map
                data.elements.slice(0, 5).forEach(hospital => {
                    // Add to dropdown
                    const option = document.createElement('option');
                    option.value = `${hospital.lat},${hospital.lon}`;
                    option.textContent = hospital.tags.name || 'Unnamed Hospital';
                    hospitalDropdown.appendChild(option);
                    
                    // Add to map
                    const marker = L.marker([hospital.lat, hospital.lon])
                        .addTo(map)
                        .bindPopup(option.textContent);
                    
                    hospitalMarkers.push(marker);
                });
            } catch (error) {
                console.error("Error fetching hospitals:", error);
                // Fallback to simulated hospitals if API fails
                simulateNearbyHospitals(lat, lng);
            }
        }

        // Simulate hospitals if API fails
        function simulateNearbyHospitals(lat, lng) {
            const hospitals = [
                {name: "City General Hospital", lat: lat + 0.005, lng: lng + 0.005},
                {name: "Central Medical Center", lat: lat + 0.007, lng: lng - 0.003},
                {name: "Community Health Clinic", lat: lat - 0.006, lng: lng + 0.004},
                {name: "University Medical Center", lat: lat - 0.008, lng: lng - 0.006}
            ];
            
            const hospitalDropdown = document.getElementById('hospital-dropdown');
            hospitalDropdown.innerHTML = '';
            
            hospitals.forEach(hospital => {
                // Add to dropdown
                const option = document.createElement('option');
                option.value = `${hospital.lat},${hospital.lng}`;
                option.textContent = hospital.name;
                hospitalDropdown.appendChild(option);
                
                // Add to map
                const marker = L.marker([hospital.lat, hospital.lng])
                    .addTo(map)
                    .bindPopup(hospital.name);
                
                hospitalMarkers.push(marker);
            });
        }

        // Highlight selected hospital on map
        function highlightHospital() {
            const selected = this.value;
            if (!selected) return;
            
            const [lat, lng] = selected.split(',').map(Number);
            map.setView([lat, lng], 16);
            
            hospitalMarkers.forEach(marker => {
                const markerLatLng = marker.getLatLng();
                if (markerLatLng.lat === lat && markerLatLng.lng === lng) {
                    marker.openPopup();
                }
            });
        }

        // Update dashboard with real data
        async function updateDashboard() {
            try {
                // In a real application, you would fetch this from your backend API
                // For demonstration, we'll simulate API calls with realistic data
                
                // Simulate fetching active emergency calls
                const activeCalls = await simulateAPICall('active-calls', 1, 5);
                document.getElementById('active-calls').textContent = activeCalls;
                
                // Simulate fetching available units
                const availableUnits = await simulateAPICall('available-units', 3, 8);
                document.getElementById('available-units').textContent = availableUnits;
                
                // Simulate fetching pending assignments
                const pendingAssignments = await simulateAPICall('pending-assignments', 0, 3);
                document.getElementById('pending-assignments').textContent = pendingAssignments;
                
                // Update recent activity
                updateRecentActivity();
                
                // Update timestamp
                document.getElementById('update-time').textContent = new Date().toLocaleTimeString();
            } catch (error) {
                console.error("Error updating dashboard:", error);
                document.querySelectorAll('.number').forEach(el => {
                    el.textContent = 'Error';
                    el.classList.add('text-danger');
                });
            }
        }

        // Simulate API call with random data within a range
        function simulateAPICall(endpoint, min, max) {
            return new Promise((resolve) => {
                // Simulate network delay
                setTimeout(() => {
                    // Generate random number between min and max
                    const value = Math.floor(Math.random() * (max - min + 1)) + min;
                    resolve(value);
                }, 800 + Math.random() * 700); // Random delay between 800-1500ms
            });
        }

        // Update recent activity
        function updateRecentActivity() {
            const activities = [
                {
                    type: 'emergency',
                    title: 'Emergency call initiated',
                    description: 'You requested ambulance service at your location',
                    time: '2 hours ago'
                },
                {
                    type: 'info',
                    title: 'Profile updated',
                    description: 'You updated your contact information',
                    time: '1 day ago'
                },
                {
                    type: 'info',
                    title: 'Ambulance dispatched',
                    description: 'Unit #MED-482 was dispatched to your location',
                    time: '3 days ago'
                }
            ];
            
            const activityList = document.getElementById('activity-list');
            activityList.innerHTML = '';
            
            activities.forEach(activity => {
                const li = document.createElement('li');
                li.className = `activity-item ${activity.type === 'emergency' ? 'emergency' : ''}`;
                
                li.innerHTML = `
                    <strong>${activity.title}</strong>
                    <p>${activity.description}</p>
                    <span class="time"><i class="fas fa-clock"></i> ${activity.time}</span>
                `;
                
                activityList.appendChild(li);
            });
        }

        // Request ambulance function
        function requestAmbulance() {
            // In a real application, this would open a form or modal
            alert("Opening ambulance request form...\n\nIn a real application, this would connect to your backend API to submit a request.");
        }

        // Emergency alert function
        function emergencyAlert() {
            const emergencyBtn = document.getElementById("btn-emergency");
            const originalText = emergencyBtn.innerHTML;
            
            emergencyBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> ALERTING...';
            emergencyBtn.disabled = true;
            
            // Simulate API call to emergency services
            setTimeout(() => {
                alert("🚨 EMERGENCY ALERT TRIGGERED!\n\nYour location has been shared with emergency services. Help is on the way!");
                
                // In a real application, you would:
                // 1. Send precise location to emergency services
                // 2. Notify nearby ambulances
                // 3. Open a communication channel
                
                emergencyBtn.innerHTML = originalText;
                emergencyBtn.disabled = false;
            }, 2000);
        }
    </script>
</body>
</html>
@endsection