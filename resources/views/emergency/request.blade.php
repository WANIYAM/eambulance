@extends('layouts.app')

@section('title', 'Request Emergency Assistance')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4" data-aos="fade-up">
                <div class="card-body p-5">
                    <h2 class="mb-4 text-center text-primary">🚑 Request Emergency Assistance</h2>

                    <!-- Success and Error Alerts -->
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Emergency Request Form -->
                    <form method="POST" action="{{ route('emergency.store') }}" id="emergencyForm">
                        @csrf

                        <div class="mb-3">
                            <label for="phone" class="form-label">📞 Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="pickup_address" class="form-label">📍 Pickup Address</label>
                            <input type="text" class="form-control" id="pickup_address" name="pickup_address" required>
                        </div>

                        <div class="mb-3">
                            <label for="hospital_name" class="form-label">🏥 Nearest Hospital</label>
                            <select class="form-select" id="hospital_name" name="hospital_name" required>
                                <option value="">Detecting nearby hospitals...</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">🚨 Emergency Type</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="emergency">Emergency</option>
                                <option value="non_emergency">Non-Emergency</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">📝 Additional Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Hidden Latitude/Longitude -->
                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">

                        <button type="submit" class="btn btn-primary w-100">🚑 Submit Request</button>
                    </form>

                    <!-- Map -->
                    <div id="map" class="mt-4 rounded" style="height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS & CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        alert("Geolocation is not supported by this browser.");
    }
});

let map, userMarker;

function showPosition(position) {
    const lat = position.coords.latitude;
    const lon = position.coords.longitude;

    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lon;

    // Initialize Map
    map = L.map("map").setView([lat, lon], 14);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
    }).addTo(map);

    // User marker
    userMarker = L.marker([lat, lon]).addTo(map).bindPopup("📍 You are here").openPopup();

    // Fetch hospitals
    fetchHospitals(lat, lon);
}

function showError(error) {
    alert("Error fetching location: " + error.message);
}

function fetchHospitals(lat, lon) {
    const overpassUrl = `https://overpass-api.de/api/interpreter?data=[out:json];node(around:3000,${lat},${lon})[amenity=hospital];out;`;

    fetch(overpassUrl)
        .then(response => response.json())
        .then(data => {
            if (data.elements && data.elements.length > 0) {
                const hospitals = data.elements.map(h => ({
                    name: h.tags.name || "Unnamed Hospital",
                    lat: h.lat,
                    lon: h.lon,
                    distance: getDistanceFromLatLonInKm(lat, lon, h.lat, h.lon)
                }));

                // Sort by distance and keep only 5 nearest
                const nearestHospitals = hospitals
                    .sort((a, b) => a.distance - b.distance)
                    .slice(0, 5);

                // Fill dropdown
                const hospitalSelect = document.getElementById("hospital_name");
                hospitalSelect.innerHTML = '<option value="">Select Hospital</option>';
                nearestHospitals.forEach(h => {
                    const option = document.createElement("option");
                    option.value = h.name;
                    option.textContent = `${h.name} (${h.distance.toFixed(1)} km)`;
                    hospitalSelect.appendChild(option);

                    // Add marker
                    L.marker([h.lat, h.lon]).addTo(map).bindPopup(h.name);
                });
            } else {
                document.getElementById("hospital_name").innerHTML = '<option value="">No hospitals found nearby</option>';
            }
        })
        .catch(() => {
            document.getElementById("hospital_name").innerHTML = '<option value="">Error fetching hospitals</option>';
        });
}

// Utility: Distance calculation
function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
    const R = 6371; // km
    const dLat = deg2rad(lat2 - lat1);
    const dLon = deg2rad(lon2 - lon1);
    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
}
function deg2rad(deg) {
    return deg * (Math.PI / 180);
}
</script>
@endsection
