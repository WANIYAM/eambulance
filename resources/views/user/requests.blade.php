@extends('layouts.app')

@section('title', 'My Requests')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Emergency Requests - eAmbulance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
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
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--medical-blue), var(--medical-dark));
            color: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .medical-icon {
            color: var(--medical-teal);
            margin-right: 10px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: none;
            border-radius: 8px;
            padding: 15px 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        
        .table thead th {
            background-color: var(--medical-blue);
            color: white;
            border: none;
            padding: 15px 12px;
            font-weight: 600;
        }
        
        .table tbody tr {
            transition: background-color 0.2s;
        }
        
        .table tbody tr:hover {
            background-color: rgba(168, 218, 220, 0.1);
        }
        
        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-assigned {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-picked_up {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-completed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .btn-feedback {
            background: var(--medical-blue);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .btn-feedback:hover {
            background: var(--medical-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .btn-feedback:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ced4da;
        }
        
        .request-id {
            font-weight: 600;
            color: var(--medical-dark);
        }
        
        @media (max-width: 768px) {
            .table-container {
                padding: 15px;
                overflow-x: auto;
            }
            
            .table thead {
                display: none;
            }
            
            .table tbody tr {
                display: block;
                margin-bottom: 15px;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }
            
            .table tbody td {
                display: block;
                text-align: right;
                padding: 10px 15px;
                position: relative;
                border-bottom: 1px solid #e9ecef;
            }
            
            .table tbody td:last-child {
                border-bottom: none;
            }
            
            .table tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: 600;
                color: var(--medical-dark);
            }
            
            .page-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="page-header">
            <h2><i class="fas fa-ambulance medical-icon"></i> My Emergency Requests</h2>
        </div>

        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Your request has been submitted successfully.
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="ID" class="request-id">#REQ-1025</td>
                        <td data-label="Status"><span class="status-badge status-pending">Pending</span></td>
                        <td data-label="Feedback">
                            <button class="btn-feedback" disabled>
                                <i class="fas fa-comment"></i> Give Feedback
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="ID" class="request-id">#REQ-1024</td>
                        <td data-label="Status"><span class="status-badge status-assigned">Assigned</span></td>
                        <td data-label="Feedback">
                            <button class="btn-feedback" disabled>
                                <i class="fas fa-comment"></i> Give Feedback
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="ID" class="request-id">#REQ-1023</td>
                        <td data-label="Status"><span class="status-badge status-picked_up">Picked Up</span></td>
                        <td data-label="Feedback">
                            <button class="btn-feedback" disabled>
                                <i class="fas fa-comment"></i> Give Feedback
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="ID" class="request-id">#REQ-1022</td>
                        <td data-label="Status"><span class="status-badge status-completed">Completed</span></td>
                        <td data-label="Feedback">
                            <a href="#" class="btn-feedback">
                                <i class="fas fa-comment"></i> Give Feedback
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="ID" class="request-id">#REQ-1021</td>
                        <td data-label="Status"><span class="status-badge status-cancelled">Cancelled</span></td>
                        <td data-label="Feedback">
                            <button class="btn-feedback" disabled>
                                <i class="fas fa-comment"></i> Give Feedback
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add click event to feedback buttons
            document.querySelectorAll('.btn-feedback').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (!this.disabled) {
                        e.preventDefault();
                        alert('Feedback form would open for request ' + 
                              this.closest('tr').querySelector('.request-id').textContent);
                    }
                });
            });
            
            // Add click event to table rows for details view
            document.querySelectorAll('.table tbody tr').forEach(row => {
                row.addEventListener('click', function(e) {
                    if (!e.target.closest('a, button')) {
                        const requestId = this.querySelector('.request-id').textContent;
                        alert('Details for request ' + requestId + ' would show here.');
                    }
                });
            });
        });
    </script>
</body>
</html>
@endsection
