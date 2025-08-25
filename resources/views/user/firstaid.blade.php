@extends('layouts.app') {{-- or your main layout --}}

@section('title', 'First Aid Guide')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced First Aid Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #dc3545;
            --primary-light: #ff6675;
            --secondary: #198754;
            --warning: #fd7e14;
            --warning-light: #ffa357;
            --info: #0dcaf0;
            --info-light: #5cd8f0;
            --success: #198754;
            --success-light: #24b96d;
            --light: #f8f9fa;
            --dark: #212529;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-800: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--gray-800);
            line-height: 1.6;
            padding-bottom: 2rem;
        }
        
        .header-container {
            background: linear-gradient(135deg, var(--primary) 0%, #b02a37 100%);
            color: white;
            border-radius: 0 0 20px 20px;
            padding: 2rem 1rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .page-title {
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            font-weight: 400;
            opacity: 0.9;
        }
        
        .guide-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .guide-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }
        
        .card-header {
            font-weight: 700;
            padding: 1.2rem 1.5rem;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .card-header i {
            margin-right: 12px;
            font-size: 1.4rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-body ul {
            padding-left: 1.5rem;
            margin-bottom: 0;
        }
        
        .card-body li {
            margin-bottom: 0.8rem;
            position: relative;
        }
        
        .card-body li:before {
            content: "•";
            color: var(--primary);
            font-weight: bold;
            display: inline-block;
            width: 1em;
            margin-left: -1em;
        }
        
        .card-body li:last-child {
            margin-bottom: 0;
        }
        
        .bleeding-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }
        
        .burns-header {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-light) 100%);
            color: white;
        }
        
        .cardiac-header {
            background: linear-gradient(135deg, var(--info) 0%, var(--info-light) 100%);
            color: white;
        }
        
        .snake-header {
            background: linear-gradient(135deg, var(--success) 0%, var(--success-light) 100%);
            color: white;
        }
        
        .emergency-call-section {
            background: linear-gradient(135deg, #ff8a8a 0%, #dc3545 100%);
            color: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin: 2rem 0;
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.2);
            text-align: center;
        }
        
        .emergency-call-btn {
            background: white;
            color: var(--primary);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            margin-top: 1rem;
        }
        
        .emergency-call-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            background: var(--gray-100);
        }
        
        .emergency-call-btn i {
            margin-right: 8px;
        }
        
        .quick-tips {
            background-color: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            margin: 2rem 0;
            border-left: 5px solid var(--info);
        }
        
        .tip-title {
            color: var(--info);
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .tip-title i {
            margin-right: 10px;
        }
        
        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            margin-right: 12px;
            font-size: 0.9rem;
            font-weight: 700;
        }
        
        .footer {
            text-align: center;
            margin-top: 3rem;
            padding: 1.5rem;
            color: var(--gray-800);
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .header-container {
                border-radius: 0 0 15px 15px;
                padding: 1.5rem 1rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .card-header {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="header-container text-center">
        <h1 class="page-title"><i class="fas fa-first-aid me-2"></i>First Aid Guide</h1>
        <p class="page-subtitle">Essential emergency procedures until professional help arrives</p>
    </div>
    
    <div class="container">
        <div class="quick-tips">
            <h4 class="tip-title"><i class="fas fa-lightbulb"></i> First Aid Golden Rules</h4>
            <p class="mb-2"><span class="step-number">1</span> Ensure your own safety first</p>
            <p class="mb-2"><span class="step-number">2</span> Call for emergency help immediately</p>
            <p class="mb-2"><span class="step-number">3</span> Check the person's responsiveness</p>
            <p class="mb-0"><span class="step-number">4</span> Provide appropriate care without causing further harm</p>
        </div>
        
        <div class="row">
            <div class="col-lg-6">
                <div class="guide-card card">
                    <div class="card-header bleeding-header">
                        <i class="fas fa-tint"></i> Severe Bleeding
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Apply direct pressure with a clean cloth or bandage</li>
                            <li>Elevate the injured area above heart level if possible</li>
                            <li>Do not remove deeply embedded objects</li>
                            <li>Apply additional dressing if blood soaks through</li>
                            <li>Keep the victim calm and still</li>
                        </ul>
                    </div>
                </div>
                
                <div class="guide-card card">
                    <div class="card-header burns-header">
                        <i class="fas fa-fire"></i> Burns
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Cool the burn under cool running water for at least 10 minutes</li>
                            <li>Remove jewelry or tight clothing before swelling occurs</li>
                            <li>Cover with a sterile, non-stick bandage or clean cloth</li>
                            <li>Do not apply ice, butter, or ointments</li>
                            <li>Do not break blisters</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="guide-card card">
                    <div class="card-header cardiac-header">
                        <i class="fas fa-heart"></i> Heart Attack
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Call emergency services immediately</li>
                            <li>Help the person sit in a comfortable position</li>
                            <li>Loosen tight clothing</li>
                            <li>Ask if they take chest pain medication</li>
                            <li>If unconscious, begin CPR if trained to do so</li>
                        </ul>
                    </div>
                </div>
                
                <div class="guide-card card">
                    <div class="card-header snake-header">
                        <i class="fas fa-sticky-note"></i> Snake Bite
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Keep the person calm and still</li>
                            <li>Position the bite below heart level if possible</li>
                            <li>Remove tight clothing or jewelry near the bite</li>
                            <li>Do not cut the wound or attempt to suck out venom</li>
                            <li>Do not apply ice or a tourniquet</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="emergency-call-section">
            <h3 class="mb-3">In case of emergency</h3>
            <p class="mb-0">Call for professional medical help immediately</p>
            <button class="btn emergency-call-btn">
                <i class="fas fa-phone-alt"></i> Call Emergency Services
            </button>
        </div>
        
        <div class="footer">
            <p class="mb-0">© 2023 First Aid Guide. This information is for educational purposes only and not a substitute for professional medical advice.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add interactive effect to emergency button
        document.addEventListener('DOMContentLoaded', function() {
            const emergencyBtn = document.querySelector('.emergency-call-btn');
            
            emergencyBtn.addEventListener('click', function() {
                alert('Please call your local emergency number (e.g., 911, 112, 999) for immediate assistance.');
            });
            
            // Add subtle animation to cards when page loads
            const cards = document.querySelectorAll('.guide-card');
            cards.forEach((card, index) => {
                card.style.opacity = "0";
                card.style.transform = "translateY(20px)";
                
                setTimeout(() => {
                    card.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                    card.style.opacity = "1";
                    card.style.transform = "translateY(0)";
                }, 100 + (index * 100));
            });
        });
    </script>
</body>
</html>
@endsection
