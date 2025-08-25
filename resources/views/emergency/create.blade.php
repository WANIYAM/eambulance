@extends('layouts.app')

@section('title', 'Emergency Request - Medulance')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    :root {
        --primary: #2B6CB0;
        --secondary: #4299E1;
        --accent: #E53E3E;
        --light: #EBF4FF;
        --dark: #2D3748;
    }
    body { background-color: #F7FAFC; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: var(--dark);}
    .medulance-container { max-width: 800px; margin: 2rem auto; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05); overflow: hidden;}
    .medulance-header { background: linear-gradient(120deg, var(--primary), var(--secondary)); color: white; padding: 2rem; text-align: center;}
    .medulance-header h2 { margin: 0; font-weight: 700; font-size: 2.2rem;}
    .medulance-header i { margin-right: 10px; font-size: 1.8rem;}
    .medulance-body { padding: 2rem;}
    .form-label { font-weight: 600; color: var(--dark); margin-bottom: 0.5rem;}
    .form-control { padding: 0.8rem 1rem; border: 2px solid #E2E8F0; border-radius: 8px; transition: all 0.3s;}
    .form-control:focus { border-color: var(--secondary); box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);}
    .btn-medulance { background: linear-gradient(to right, var(--accent), #FC8181); color: white; padding: 0.8rem 2rem; border: none; border-radius: 8px; font-weight: 600; font-size: 1.1rem; transition: all 0.3s; width: 100%; margin-top: 1rem;}
    .btn-medulance:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(229, 62, 62, 0.3);}
    .medulance-info { background-color: var(--light); border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem;}
    .medulance-info h5 { color: var(--primary); margin-bottom: 0.8rem; font-weight: 600;}
    .medulance-info p { margin-bottom: 0.5rem; color: var(--dark);}
    #map { height: 300px; border-radius: 10px; margin-top: 15px;}
</style>
@endpush

@section('content')
<div class="medulance-container">
    <div class="medulance-header">
        <h2><i class="fas fa-ambulance"></i>Emergency Request Form</h2>
    </div>
    
    <div class="medulance-body">
        <!-- Info Section -->
        <div class="medulance-info">
            <h5><i class="fas fa-info-circle"></i> Important Information</h5>
            <p>Please provide accurate information to ensure quick response.</p>
            <p>For life-threatening emergencies, please call your local emergency number immediately.</p>
        </div>
        
        <form method="POST" action="#">
            @csrf

            <!-- Phone -->
            <div class="form-group mb-4">
                <label class="form-label">Phone Number</label>
                <div class="input-icon">
                    <i class="fas fa-phone"></i>
                    <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" required>
                </div>
            </div>

            <!-- Pickup -->
            <div class="form-group mb-4">
                <label class="form-label">Pickup Address</label>
                <div class="input-icon">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" name="pickup_address" id="pickup_address" class="form-control" placeholder="Detecting your location..." required>
                </div>
            </div>

            <!-- Hospital (dropdown auto-filled) -->
            <div class="form-group mb-4">
                <label class="form-label">Nearest Hospital</label>
                <select name="hospital_name" id="hospital_name" class="form-control" required>
                    <option value="">Detecting nearby hospitals...</option>
                </select>
            </div>

            <!-- Emergency Type -->
            <div class="form-group mb-4">
                <label class="form-label">Emergency Type</label>
                <select name="type" class="form-control" required>
                    <option value="">Select emergency type</option>
                    <option value="emergency">Emergency</option>
                    <option value="non_emergency">Non-Emergency</option>
                </select>
            </div>

            <!-- Hidden Lat/Lon -->
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <button type="submit" class="btn-medulance">
                <i class="fas fa-paper-plane"></i> Submit Request
            </button>
        </form>

        <!-- Map -->
        <div id="map"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        alert("Geolocation not supported.");
    }
});

let map, userMarker;

function showPosition(position) {
    const lat = position.coords.latitude;
    const lon = position.coords.longitude;

    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lon;

    // Map Init
    map = L.map("map").setView([lat, lon], 14);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19 }).addTo(map);

    // Marker
    userMarker = L.marker([lat, lon]).addTo(map).bindPopup("📍 You are here").openPopup();

    // Reverse geocode
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
        .then(res => res.json())
        .then(data => {
            if (data.display_name) {
                document.getElementById("pickup_address").value = data.display_name;
            }
        });

    // Fetch hospitals
    fetchHospitals(lat, lon);
}

function showError(err) {
    alert("Location error: " + err.message);
}

function fetchHospitals(lat, lon) {
    const overpassUrl = `https://overpass-api.de/api/interpreter?data=[out:json];node(around:3000,${lat},${lon})[amenity=hospital];out;`;

    fetch(overpassUrl)
        .then(res => res.json())
        .then(data => {
            if (data.elements && data.elements.length > 0) {
                const hospitals = data.elements.map(h => ({
                    name: h.tags.name || "Unnamed Hospital",
                    lat: h.lat,
                    lon: h.lon,
                    distance: getDistance(lat, lon, h.lat, h.lon)
                }));

                const nearest = hospitals.sort((a, b) => a.distance - b.distance).slice(0, 5);

                const select = document.getElementById("hospital_name");
                select.innerHTML = '<option value="">Select Hospital</option>';
                nearest.forEach(h => {
                    const opt = document.createElement("option");
                    opt.value = h.name;
                    opt.textContent = `${h.name} (${h.distance.toFixed(1)} km)`;
                    select.appendChild(opt);

                    L.marker([h.lat, h.lon]).addTo(map).bindPopup(h.name);
                });

                // Auto-select nearest
                if (nearest[0]) select.value = nearest[0].name;
            } else {
                document.getElementById("hospital_name").innerHTML = '<option value="">No hospitals nearby</option>';
            }
        });
}

function getDistance(lat1, lon1, lat2, lon2) {
    const R = 6371; 
    const dLat = deg2rad(lat2 - lat1);
    const dLon = deg2rad(lon2 - lon1);
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
              Math.sin(dLon/2) * Math.sin(dLon/2);
    return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)));
}
function deg2rad(deg) { return deg * (Math.PI/180); }
</script>
@endpush
