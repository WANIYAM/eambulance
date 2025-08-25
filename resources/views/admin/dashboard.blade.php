@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid px-4 mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">👋 Welcome, {{ Auth::user()->name }}</h2>
        <span class="text-muted">{{ now()->format('l, F j, Y') }}</span>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-medulance-blue shadow-hover rounded-4 border-0 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title text-white opacity-75 mb-1">🚑 Ambulances</h5>
                            <h2 class="text-white mb-0">{{ $ambulanceCount }}</h2>
                            <p class="mb-0 text-white opacity-75 small">Active fleet</p>
                        </div>
                        <div class="icon-circle bg-white bg-opacity-25">
                            <i class="fas fa-ambulance text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0 py-2">
                    <a href="{{ route('admin.ambulances.index') }}" class="text-white small text-decoration-none">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-medulance-red shadow-hover rounded-4 border-0 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title text-white opacity-75 mb-1">👨‍✈️ Drivers</h5>
                            <h2 class="text-white mb-0">{{ $driverCount }}</h2>
                            <p class="mb-0 text-white opacity-75 small">On duty today</p>
                        </div>
                        <div class="icon-circle bg-white bg-opacity-25">
                            <i class="fas fa-user-md text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0 py-2">
                    <a href="{{ route('admin.drivers.index') }}" class="text-white small text-decoration-none">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-medulance-orange shadow-hover rounded-4 border-0 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title text-white opacity-75 mb-1">📢 Requests</h5>
                            <h2 class="text-white mb-0">{{ $requestCount }}</h2>
                            <p class="mb-0 text-white opacity-75 small">Pending response</p>
                        </div>
                        <div class="icon-circle bg-white bg-opacity-25">
                            <i class="fas fa-phone-alt text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0 py-2">
                    <a href="{{ route('admin.emergency.index') }}" class="text-white small text-decoration-none">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-medulance-green shadow-hover rounded-4 border-0 overflow-hidden">
                <div class="card-body position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title text-white opacity-75 mb-1">👥 Users</h5>
                            <h2 class="text-white mb-0">{{ $userCount }}</h2>
                            <p class="mb-0 text-white opacity-75 small">Registered</p>
                        </div>
                        <div class="icon-circle bg-white bg-opacity-25">
                            <i class="fas fa-users text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0 py-2">
                    <a href="#" class="text-white small text-decoration-none">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card shadow-sm rounded-4 border-0 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="text-dark">📊 Requests Overview</strong>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="requestsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                This Week
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestsDropdown">
                                <li><a class="dropdown-item" href="#">This Week</a></li>
                                <li><a class="dropdown-item" href="#">This Month</a></li>
                                <li><a class="dropdown-item" href="#">This Year</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="requestsChart" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card shadow-sm rounded-4 border-0 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <strong class="text-dark">🚑 Ambulance Status</strong>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <canvas id="ambulanceChart" height="220"></canvas>
                        </div>
                        <div class="col-md-5">
                            <div class="mt-3 mt-md-0">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="bullet bg-medulance-green me-2"></span>
                                    <div class="flex-grow-1">
                                        <span class="text-dark fw-medium">Available</span>
                                    </div>
                                    <span class="fw-bold">{{ $statusCounts['available'] }}</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="bullet bg-medulance-red me-2"></span>
                                    <div class="flex-grow-1">
                                        <span class="text-dark fw-medium">Busy</span>
                                    </div>
                                    <span class="fw-bold">{{ $statusCounts['busy'] }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="bullet bg-medulance-orange me-2"></span>
                                    <div class="flex-grow-1">
                                        <span class="text-dark fw-medium">Maintenance</span>
                                    </div>
                                    <span class="fw-bold">{{ $statusCounts['maintenance'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card shadow-sm rounded-4 border-0 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <strong class="text-dark">🕒 Recent Requests</strong>
            <a href="{{ route('admin.emergency.index') }}" class="btn btn-sm btn-medulance">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">#</th>
                            <th>User</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Requested At</th>
                            <th class="text-end px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRequests as $i => $req)
                            <tr>
                                <td class="px-4 fw-bold">{{ $i+1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle-sm bg-medulance-blue text-white me-2">
                                            {{ substr($req->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-medium">{{ $req->user->name ?? 'Guest' }}</div>
                                            <div class="text-muted small">{{ $req->user->phone ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ Str::limit($req->pickup_address, 25) ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $req->status == 'completed' ? 'medulance-green' : 
                                        ($req->status == 'pending' ? 'medulance-orange' : 
                                        ($req->status == 'cancelled' ? 'medulance-red' : 'medulance-blue')) 
                                    }}">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </td>
                                <td>{{ $req->created_at->diffForHumans() }}</td>
                                <td class="text-end px-4">
                                    <button class="btn btn-sm btn-outline-medulance">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Requests chart
        var ctx1 = document.getElementById('requestsChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
                datasets: [{
                    label: 'Emergency Requests',
                    data: [12, 19, 7, 15, 10, 14, 8],
                    borderColor: '#224abe',
                    backgroundColor: 'rgba(34, 74, 190, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#224abe',
                    pointBorderColor: '#fff',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Ambulance status chart
        var ctx2 = document.getElementById('ambulanceChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Busy', 'Maintenance'],
                datasets: [{
                    data: [{{ $statusCounts['available'] }}, {{ $statusCounts['busy'] }}, {{ $statusCounts['maintenance'] }}],
                    backgroundColor: ['#28a745', '#dc3545', '#fd7e14'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>

<style>
    /* Medulance Color Scheme */
    .bg-medulance-blue {
        background: linear-gradient(135deg, #224abe 0%, #1a3bb3 100%) !important;
    }
    .bg-medulance-red {
        background: linear-gradient(135deg, #e74a3b 0%, #d52a1a 100%) !important;
    }
    .bg-medulance-orange {
        background: linear-gradient(135deg, #fd7e14 0%, #f46500 100%) !important;
    }
    .bg-medulance-green {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
    }
    
    /* Button Styles */
    .btn-medulance {
        background-color: #224abe;
        color: white;
        border: none;
    }
    .btn-medulance:hover {
        background-color: #1a3bb3;
        color: white;
    }
    .btn-outline-medulance {
        color: #224abe;
        border-color: #224abe;
    }
    .btn-outline-medulance:hover {
        background-color: #224abe;
        color: white;
    }
    
    /* Badge Styles */
    .badge.bg-medulance-blue {
        background-color: #224abe !important;
    }
    .badge.bg-medulance-red {
        background-color: #e74a3b !important;
    }
    .badge.bg-medulance-orange {
        background-color: #fd7e14 !important;
    }
    .badge.bg-medulance-green {
        background-color: #28a745 !important;
    }
    
    /* Card Styles */
    .stats-card {
        transition: transform 0.3s;
    }
    .stats-card:hover {
        transform: translateY(-5px);
    }
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .shadow-hover {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
    }
    .avatar-circle-sm {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
    .bullet {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    .card {
        margin-bottom: 1.5rem;
        border: none;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    .table th {
        border-top: none;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        color: #6e707e;
    }
    
    /* Additional Medulance styling */
    body {
        background-color: #f8f9fa;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(34, 74, 190, 0.05);
    }
</style>
@endsection