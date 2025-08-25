@extends('admin.layout')

@section('title', '🚑 Dispatch Control')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">🚑 Active Ambulance Dispatches</h2>

    @if($requests->isEmpty())
        <div class="alert alert-info">No active dispatches.</div>
    @else
        <div class="row">
            <div class="col-md-4">
                <ul class="list-group mb-3">
                    @foreach($requests as $req)
                        <li class="list-group-item">
                            <strong>{{ $req->name }}</strong><br>
                            📍 Pickup: {{ $req->pickup_address }} <br>
                            🏥 Hospital: {{ $req->hospital_name }} <br>
                            🚑 Ambulance: {{ $req->ambulance->plate_number ?? 'Unassigned' }} <br>
                            <span class="badge bg-warning text-dark">{{ ucfirst($req->status) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-8">
                <div id="map" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
    @endif
</div>

<script>
    let map;
    let markers = [];
    let directionsService;
    let directionsRenderer;

    function initMap() {
        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 13,
            center: { lat: 31.5497, lng: 74.3436 } // Lahore default
        });

        directionsService = new google.maps.DirectionsService();

        let ambulances = @json($ambulances);
        let requests = @json($requests);

        // Ambulance icon
        const ambulanceIcon = {
            url: "https://cdn-icons-png.flaticon.com/512/2960/2960430.png", // 🚑 icon
            scaledSize: new google.maps.Size(40, 40)
        };

        // Pickup icon
        const pickupIcon = {
            url: "https://maps.google.com/mapfiles/ms/icons/blue-dot.png",
            scaledSize: new google.maps.Size(35, 35)
        };

        // Hospital icon
        const hospitalIcon = {
            url: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
            scaledSize: new google.maps.Size(35, 35)
        };

        // Plot ambulances
        ambulances.forEach((amb) => {
            if (!amb) return;

            let marker = new google.maps.Marker({
                position: { lat: parseFloat(amb.latitude), lng: parseFloat(amb.longitude) },
                map: map,
                icon: ambulanceIcon,
                title: "Ambulance - " + amb.driver_name
            });
            markers.push(marker);
        });

        // Plot requests (pickup & hospital)
        requests.forEach((req) => {
            if (!req.pickup_lat || !req.pickup_lng || !req.hospital_lat || !req.hospital_lng) return;

            // Pickup marker
            new google.maps.Marker({
                position: { lat: parseFloat(req.pickup_lat), lng: parseFloat(req.pickup_lng) },
                map: map,
                icon: pickupIcon,
                title: "Pickup: " + req.pickup_address
            });

            // Hospital marker
            new google.maps.Marker({
                position: { lat: parseFloat(req.hospital_lat), lng: parseFloat(req.hospital_lng) },
                map: map,
                icon: hospitalIcon,
                title: "Hospital: " + req.hospital_name
            });

            // Draw route in RED
            directionsService.route({
                origin: { lat: parseFloat(req.pickup_lat), lng: parseFloat(req.pickup_lng) },
                destination: { lat: parseFloat(req.hospital_lat), lng: parseFloat(req.hospital_lng) },
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                if (status === "OK") {
                    let directionsRenderer = new google.maps.DirectionsRenderer({
                        map: map,
                        suppressMarkers: true,
                        polylineOptions: { strokeColor: "red", strokeWeight: 4 }
                    });
                    directionsRenderer.setDirections(response);
                }
            });
        });

        // Simulate ambulance movement
        setInterval(() => {
            markers.forEach((marker) => {
                let pos = marker.getPosition();
                let newLat = pos.lat() + (Math.random() - 0.5) * 0.001;
                let newLng = pos.lng() + (Math.random() - 0.5) * 0.001;
                marker.setPosition({ lat: newLat, lng: newLng });
            });
        }, 3000);
    }
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCnQ4onvJz_Kf0INeby1N1ulIOUYq1jdxU&callback=initMap">
</script>
@endsection
