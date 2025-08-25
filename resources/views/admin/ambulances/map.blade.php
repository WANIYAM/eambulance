@extends('admin.layout')

@section('title', 'Manage Ambulances')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">🚑 Manage Ambulances on Map (Demo)</h3>

    <div id="map" style="height: 600px; border-radius:10px;"></div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<script>
    var map = L.map('map').setView([30.3753, 69.3451], 6); // Default center: Pakistan

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // 🚑 Demo ambulances
    var ambulances = [
        { id: 1, name: "Ambulance A", driver: "Ali", lat: 31.5204, lng: 74.3587, status: "available" }, // Lahore
        { id: 2, name: "Ambulance B", driver: "Ahmed", lat: 24.8607, lng: 67.0011, status: "busy" },    // Karachi
        { id: 3, name: "Ambulance C", driver: "Sara", lat: 33.6844, lng: 73.0479, status: "available" }, // Islamabad
        { id: 4, name: "Ambulance D", driver: "Usman", lat: 34.0151, lng: 71.5249, status: "maintenance" } // Peshawar
    ];

    ambulances.forEach(function(amb) {
        var marker = L.marker([amb.lat, amb.lng]).addTo(map);

        marker.bindPopup(`
            <b>${amb.name}</b><br>
            Driver: ${amb.driver}<br>
            Status: <span style="color:${amb.status === 'available' ? 'green' : (amb.status === 'busy' ? 'red' : 'orange')}">
                ${amb.status}
            </span>
        `);
    });
</script>
@endsection
