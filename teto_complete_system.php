<?php
session_start();
require_once 'includes/db_config.php';

// Get statistics for dashboard
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$students_on_hold = $pdo->query("SELECT COUNT(*) FROM fee_records WHERE balance > 0 AND term='Second Term'")->fetchColumn();
$collection_rate = $total_students > 0 ? round(($total_students - $students_on_hold) / $total_students * 100, 1) : 100;
$today_checkins = $pdo->query("SELECT COUNT(*) FROM boarding_logs WHERE DATE(timestamp) = CURDATE()")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teto Schools - Complete Management System | Yenagoa, Bayelsa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --teto-primary: #0a4b33;
            --teto-secondary: #c97e0a;
            --teto-accent: #1e2a41;
            --teto-light: #e9f3ef;
            --teto-danger: #c0392b;
            --teto-success: #27ae60;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--teto-primary) 0%, var(--teto-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .btn-teto {
            background: var(--teto-primary);
            color: white;
            border-radius: 50px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-teto:hover {
            background: #063a27;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(10,75,51,0.3);
        }
        
        .stats-card {
            background: linear-gradient(135deg, var(--teto-primary) 0%, #1e6b4c 100%);
            border-radius: 20px;
            padding: 25px;
            color: white;
            transition: transform 0.3s;
        }
        .stats-card:hover { transform: translateY(-5px); }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .financial-hold {
            background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
            border-left: 5px solid var(--teto-danger);
            border-radius: 15px;
            padding: 20px;
        }
        
        .tab-active {
            background: var(--teto-primary);
            color: white;
        }
        
        .sms-simulator {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 25px;
            color: white;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .sms-simulator:hover { transform: scale(1.02); }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .notification-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            background: white;
            border-radius: 12px;
            padding: 15px 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border-left: 4px solid var(--teto-success);
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-school"></i> 
            TETO SCHOOLS
            <small class="d-block text-muted" style="font-size: 0.7rem;">Yenagoa, Bayelsa State</small>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#home"><i class="fas fa-home"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#features"><i class="fas fa-star"></i> Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#demo"><i class="fas fa-laptop"></i> Live Demo</a></li>
                <li class="nav-item"><a class="nav-link" href="teto_parent_app.html"><i class="fas fa-mobile-alt"></i> Parent App</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_portal.php"><i class="fas fa-chart-line"></i> Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="py-5" style="background: linear-gradient(135deg, var(--teto-light) 0%, #ffffff 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-3 fw-bold mb-3">Elevating <span class="text-success">Teto Schools'</span><br>Administrative Excellence</h1>
                <p class="lead mb-4">Nigeria's first integrated School Management System with <strong>zero-leakage fee collection</strong> and <strong>intelligent boarding house management</strong>.</p>
                <div class="mb-4">
                    <span class="badge bg-success me-2 p-2"><i class="fas fa-check-circle"></i> Dual Curriculum (WAEC/IGCSE)</span>
                    <span class="badge bg-info me-2 p-2"><i class="fas fa-lock"></i> Automated Fee Holds</span>
                    <span class="badge bg-warning p-2"><i class="fas fa-sms"></i> Parent SMS/WhatsApp Alerts</span>
                </div>
                <button class="btn btn-teto btn-lg me-3" onclick="startTour()">
                    <i class="fas fa-play-circle"></i> Start Live Demo Tour
                </button>
                <button class="btn btn-outline-success btn-lg" onclick="downloadProposal()">
                    <i class="fas fa-download"></i> Download Proposal
                </button>
            </div>
            <div class="col-lg-5">
                <div class="stats-card text-center">
                    <div class="display-1 fw-bold pulse-animation" id="feeCounter">0</div>
                    <p class="mb-0">Fees Collected (₦ Million)</p>
                    <hr class="my-3 bg-white">
                    <div class="row">
                        <div class="col-6">
                            <div class="h3"><?php echo $collection_rate; ?>%</div>
                            <small>Collection Rate</small>
                        </div>
                        <div class="col-6">
                            <div class="h3"><?php echo $today_checkins; ?></div>
                            <small>Today's Check-ins</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Self-Funding Banner -->
<div class="bg-dark text-white py-3">
    <div class="container text-center">
        <i class="fas fa-money-bill-wave fa-2x me-3"></i>
        <strong>SELF-FUNDING MODEL:</strong> ₦1,500 - ₦2,000 per student per term | School pays ZERO upfront
        <i class="fas fa-smile-wink ms-3"></i>
    </div>
</div>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Teto Schools Chooses Our System</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card" onclick="scrollToDemo('result-block')">
                    <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>
                    <h4>Zero-Leakage Fees</h4>
                    <p>Automated result blocking until payment confirmation. No more chasing parents for fees.</p>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-success" style="width: 100%">100% Collection Rate</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card" onclick="scrollToDemo('boarding-module')">
                    <i class="fas fa-house-user fa-3x text-info mb-3"></i>
                    <h4>Boarding Intelligence</h4>
                    <p>Real-time check-ins, medical logs, exit permits + automatic WhatsApp/SMS to parents.</p>
                    <div class="mt-3 text-success">
                        <i class="fas fa-check-circle"></i> 500+ successful check-ins
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card" onclick="scrollToDemo('dual-curriculum')">
                    <i class="fas fa-exchange-alt fa-3x text-warning mb-3"></i>
                    <h4>Dual Curriculum</h4>
                    <p>Instant conversion between Nigerian (WAEC) and British (IGCSE) grading scales.</p>
                    <div class="mt-3">
                        <span class="badge bg-primary">Automatic</span>
                        <span class="badge bg-secondary">Error-free</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Live Demo Section -->
<section id="demo" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Live Interactive Demo</h2>
        <p class="text-center mb-4">Click through to see how each feature works in real-time</p>
        
        <ul class="nav nav-tabs justify-content-center mb-4" id="demoTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#result-block" type="button" role="tab">
                    <i class="fas fa-file-invoice-dollar"></i> Result Block (The Closer)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#boarding-module" type="button" role="tab">
                    <i class="fas fa-bed"></i> Boarding House Module
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#dual-curriculum" type="button" role="tab">
                    <i class="fas fa-chart-line"></i> Dual Curriculum Demo
                </button>
            </li>
        </ul>
        
        <div class="tab-content">
            <!-- RESULT BLOCK TAB -->
            <div class="tab-pane fade show active" id="result-block" role="tabpanel">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="card-header bg-danger text-white">
                                <i class="fas fa-lock"></i> Financial Hold Active
                            </div>
                            <div class="card-body text-center">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Outstanding Balance: <strong>₦87,500</strong>
                                </div>
                                <div class="border rounded p-4 mb-3" id="resultBlockArea">
                                    <i class="fas fa-ban fa-4x text-muted mb-3"></i>
                                    <h5>Student: Chidi Okonkwo (JSS 3A)</h5>
                                    <p>Term 2, 2025 Results</p>
                                    <button class="btn btn-secondary btn-lg" id="downloadReportBtn" disabled>
                                        <i class="fas fa-download"></i> Download Report Card
                                    </button>
                                    <p class="text-muted mt-2 small">Unavailable until fees cleared</p>
                                </div>
                                <button class="btn btn-success" onclick="simulatePayment()">
                                    <i class="fas fa-credit-card"></i> Simulate Payment (₦87,500)
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-line"></i> Collection Dashboard
                            </div>
                            <div class="card-body">
                                <canvas id="feeChart" height="200"></canvas>
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between">
                                        <span>This Term Collection:</span>
                                        <strong><?php echo $collection_rate; ?>%</strong>
                                    </div>
                                    <div class="progress mb-2">
                                        <div class="progress-bar bg-success" style="width: <?php echo $collection_rate; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Students on Hold:</span>
                                        <strong class="text-danger"><?php echo $students_on_hold; ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- BOARDING MODULE TAB -->
            <div class="tab-pane fade" id="boarding-module" role="tabpanel">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="card shadow">
                            <div class="card-header bg-dark text-white">
                                <i class="fas fa-list"></i> Today's Boarding Activity
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr><th>Time</th><th>Student</th><th>House</th><th>Action</th><th>Status</th></tr>
                                        </thead>
                                        <tbody id="boardingLogs">
                                            <tr><td>07:30 AM</td><td>Chidi Okonkwo</td><td>Grace House</td><td>Check-in</td><td><span class="badge bg-success">Verified</span></td></tr>
                                            <tr><td>10:15 AM</td><td>Adaeze Nwachukwu</td><td>Mary House</td><td>Medical</td><td><span class="badge bg-info">Treated</span></td></tr>
                                            <tr><td>02:00 PM</td><td>David Ebere</td><td>Joseph House</td><td>Exit Permit</td><td><span class="badge bg-warning">Approved</span></td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="sms-simulator text-center mb-3" onclick="sendBoardingSMS()">
                            <i class="fas fa-sms fa-3x mb-2"></i>
                            <i class="fab fa-whatsapp fa-3x mb-2"></i>
                            <h5>Simulate Parent Alert</h5>
                            <p class="small mb-0">Click to send WhatsApp/SMS</p>
                        </div>
                        
                        <div class="card shadow">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-plus"></i> Quick Check-in
                            </div>
                            <div class="card-body">
                                <form id="checkinForm">
                                    <div class="mb-2">
                                        <input type="text" id="studentName" class="form-control" placeholder="Student Name" required>
                                    </div>
                                    <div class="mb-2">
                                        <select id="studentHouse" class="form-control">
                                            <option>Grace House</option>
                                            <option>Mary House</option>
                                            <option>Joseph House</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <input type="text" id="parentPhone" class="form-control" placeholder="Parent Phone (e.g., 2348123456789)" value="2348123456789">
                                    </div>
                                    <button type="submit" class="btn btn-teto w-100">
                                        <i class="fas fa-sign-in-alt"></i> Record Check-in
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- DUAL CURRICULUM TAB -->
            <div class="tab-pane fade" id="dual-curriculum" role="tabpanel">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <div class="row text-center">
                            <div class="col-md-6 border-end">
                                <h3><i class="fas fa-flag-checkered"></i> Nigerian (WAEC)</h3>
                                <div class="display-1 fw-bold text-success" id="ngGradeDisplay">A</div>
                                <p id="ngPercent">70-100% = A (Excellent)</p>
                                <div class="alert alert-info mt-2">
                                    <small>Used for: NECO, WAEC, Common Entrance</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h3><i class="fas fa-flag-checkered"></i> British (IGCSE)</h3>
                                <div class="display-1 fw-bold text-primary" id="ukGradeDisplay">A</div>
                                <p id="ukPercent">70-79% = A</p>
                                <div class="alert alert-info mt-2">
                                    <small>Used for: Cambridge, Pearson Edexcel</small>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label>Student Score: <strong id="scoreValue">76</strong>%</label>
                            <input type="range" class="form-range" id="gradeSlider" min="0" max="100" value="76">
                            <div class="row mt-3 text-center">
                                <div class="col-3"><small>Fail</small></div>
                                <div class="col-3"><small>Pass</small></div>
                                <div class="col-3"><small>Good</small></div>
                                <div class="col-3"><small>Excellent</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Calendar & FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-header bg-dark text-white">
                        <i class="far fa-calendar-alt me-2"></i> School Calendar 2025
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-bus text-success me-2"></i> Inter-house Sports</div>
                                <span class="badge bg-primary">Feb 22, 2025</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-chalkboard text-warning me-2"></i> Mid-term Break</div>
                                <span class="badge bg-primary">Mar 3-7, 2025</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-pen-fancy text-danger me-2"></i> Exams Commence</div>
                                <span class="badge bg-primary">Mar 20, 2025</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-graduation-cap text-info me-2"></i> End of Term</div>
                                <span class="badge bg-primary">Apr 12, 2025</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-church text-success me-2"></i> PTA Meeting</div>
                                <span class="badge bg-primary">Mar 15, 2025</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-header bg-dark text-white">
                        <i class="fas fa-question-circle me-2"></i> Smart FAQ (Reduces Calls by 40%)
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        💰 How do I pay school fees online?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Log into Parent Portal → Click "Pay Fees" → Select Paystack/Flutterwave → Card/Bank Transfer → Instant receipt via email/SMS/WhatsApp.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        🏠 How to request boarding exit permit?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Parent Dashboard → Boarding Section → Request Exit Permit → Or WhatsApp "PERMIT" to our school number → Approval sent within 30 minutes.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        📊 What if my child's result is blocked?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Results are automatically blocked when fees are outstanding. Pay the balance online, and results unlock instantly. No need to visit the school.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                        📱 How do I get boarding updates on WhatsApp?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Save our school WhatsApp number and send "JOIN". You'll automatically receive check-in alerts, medical updates, and fee reminders.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Trusted by Schools Across Nigeria</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card shadow text-center p-4 h-100">
                    <i class="fas fa-church fa-3x text-success mb-3"></i>
                    <p>"The result blocking feature alone transformed our fee collection. 98% paid within first month."</p>
                    <strong>Rev. Fr. Emmanuel</strong>
                    <small class="text-muted">Principal, St. Charles Seminary</small>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow text-center p-4 h-100">
                    <i class="fas fa-school fa-3x text-success mb-3"></i>
                    <p>"Parents love the boarding WhatsApp alerts. No more 'Is my child safe?' calls to the front desk."</p>
                    <strong>Mrs. Grace Okon</strong>
                    <small class="text-muted">Boarding House Mistress</small>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow text-center p-4 h-100">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <p>"Dual curriculum grading saved us 15+ hours of manual conversion weekly. Worth every kobo."</p>
                    <strong>Mr. Peter Ebi</strong>
                    <small class="text-muted">Academic Director</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h4><i class="fas fa-school"></i> TETO SCHOOLS</h4>
                <p>Yenagoa, Bayelsa State<br>
                Excellence | Integrity | Innovation</p>
            </div>
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p><i class="fas fa-phone"></i> +234 80 1234 5678<br>
                <i class="fas fa-envelope"></i> info@tetoschools.edu.ng<br>
                <i class="fas fa-map-marker-alt"></i> Along Isaac Boro Expressway</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none">Parent Portal</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Staff Login</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Admissions</a></li>
                    <li><a href="teto_parent_app.html" class="text-white text-decoration-none">Mobile App</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center">
            <p>&copy; 2025 Teto Schools. Powered by Next-Gen School Management System</p>
            <small class="text-muted">Self-Funding Model: ₦1,500/student/term | School pays ₦0 upfront</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Animate fee counter
    let count = 0;
    const targetCount = 42;
    const counter = setInterval(() => {
        if(count < targetCount) {
            count += 2;
            document.getElementById('feeCounter').innerText = count;
        } else {
            clearInterval(counter);
        }
    }, 50);
    
    // Fee Chart
    const ctx = document.getElementById('feeChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
            datasets: [{
                label: 'Fee Collection (₦ Million)',
                data: [2.5, 4.8, 7.2, 9.1, 11.5, 14.2],
                borderColor: '#27ae60',
                backgroundColor: 'rgba(39, 174, 96, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
    
    // Grade slider logic
    const slider = document.getElementById('gradeSlider');
    const scoreSpan = document.getElementById('scoreValue');
    const ngGrade = document.getElementById('ngGradeDisplay');
    const ukGrade = document.getElementById('ukGradeDisplay');
    const ngPercent = document.getElementById('ngPercent');
    const ukPercent = document.getElementById('ukPercent');
    
    function updateGrades(score) {
        // Nigerian grading (WAEC)
        if(score >= 70) {
            ngGrade.innerText = 'A';
            ngPercent.innerText = '70-100% = A (Excellent)';
            ngGrade.style.color = '#27ae60';
        } else if(score >= 60) {
            ngGrade.innerText = 'B';
            ngPercent.innerText = '60-69% = B (Very Good)';
            ngGrade.style.color = '#f39c12';
        } else if(score >= 50) {
            ngGrade.innerText = 'C';
            ngPercent.innerText = '50-59% = C (Credit)';
            ngGrade.style.color = '#f39c12';
        } else if(score >= 45) {
            ngGrade.innerText = 'D';
            ngPercent.innerText = '45-49% = D (Pass)';
            ngGrade.style.color = '#e74c3c';
        } else {
            ngGrade.innerText = 'F';
            ngPercent.innerText = '0-44% = F (Fail)';
            ngGrade.style.color = '#e74c3c';
        }
        
        // British grading (IGCSE)
        if(score >= 80) {
            ukGrade.innerText = 'A*';
            ukPercent.innerText = '80-100% = A* (Outstanding)';
            ukGrade.style.color = '#27ae60';
        } else if(score >= 70) {
            ukGrade.innerText = 'A';
            ukPercent.innerText = '70-79% = A';
            ukGrade.style.color = '#27ae60';
        } else if(score >= 60) {
            ukGrade.innerText = 'B';
            ukPercent.innerText = '60-69% = B';
            ukGrade.style.color = '#f39c12';
        } else if(score >= 50) {
            ukGrade.innerText = 'C';
            ukPercent.innerText = '50-59% = C';
            ukGrade.style.color = '#f39c12';
        } else if(score >= 40) {
            ukGrade.innerText = 'D';
            ukPercent.innerText = '40-49% = D';
            ukGrade.style.color = '#e74c3c';
        } else {
            ukGrade.innerText = 'F';
            ukPercent.innerText = '0-39% = F';
            ukGrade.style.color = '#e74c3c';
        }
    }
    
    slider.addEventListener('input', function() {
        let score = this.value;
        scoreSpan.innerText = score;
        updateGrades(score);
    });
    updateGrades(76);
    
    // Payment simulation
    function simulatePayment() {
        const btn = document.getElementById('downloadReportBtn');
        const resultArea = document.getElementById('resultBlockArea');
        
        showNotification('✅ Payment of ₦87,500 successful! Result block REMOVED.', 'success');
        
        btn.innerHTML = '<i class="fas fa-check"></i> Report Card Available';
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-success');
        btn.disabled = false;
        
        resultArea.innerHTML = `
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h5>Student: Chidi Okonkwo (JSS 3A)</h5>
            <p>Term 2, 2025 Results - NOW AVAILABLE</p>
            <button class="btn btn-success btn-lg" onclick="downloadReport()">
                <i class="fas fa-download"></i> Download Report Card
            </button>
        `;
    }
    
    function downloadReport() {
        alert('📄 Report Card PDF downloaded.\n\nSubjects:\nEnglish: 78% - A\nMath: 82% - A\nScience: 75% - B+\n\nTerm Average: 78.3%');
    }
    
    // Boarding SMS
    function sendBoardingSMS() {
        showNotification('📱 WhatsApp/SMS sent to parent: "Your child checked into boarding house safely. Health: Good. - Teto Admin"', 'info');
    }
    
    // Check-in form
    document.getElementById('checkinForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const studentName = document.getElementById('studentName').value;
        const house = document.getElementById('studentHouse').value;
        const phone = document.getElementById('parentPhone').value;
        
        if(!studentName) {
            alert('Please enter student name');
            return;
        }
        
        const tbody = document.getElementById('boardingLogs');
        const now = new Date();
        const time = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        const newRow = tbody.insertRow(0);
        newRow.innerHTML = `
            <td>${time}</td>
            <td>${studentName}</td>
            <td>${house}</td>
            <td>Check-in</td>
            <td><span class="badge bg-success">Verified</span></td>
        `;
        
        showNotification(`✅ Check-in recorded for ${studentName}. Parent alert queued.`, 'success');
        
        // Clear input
        document.getElementById('studentName').value = '';
    });
    
    // Show notification
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = 'notification-toast';
        const icon = type === 'success' ? '✅' : '📱';
        notification.innerHTML = `${icon} ${message}`;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 4000);
    }
    
    // Guided tour
    let tourStep = 0;
    function startTour() {
        const steps = [
            { tab: 'result-block', message: '🔒 FIRST: See how fees lock results until payment' },
            { tab: 'boarding-module', message: '🏠 SECOND: Boarding check-ins + automatic WhatsApp alerts' },
            { tab: 'dual-curriculum', message: '📊 THIRD: Switch between Nigerian and British grading instantly' }
        ];
        
        function nextStep() {
            if(tourStep >= steps.length) {
                alert('🎉 Tour complete! Ready to transform Teto Schools?');
                return;
            }
            
            const step = steps[tourStep];
            // Switch tab
            const tabBtn = document.querySelector(`[data-bs-target="#${step.tab}"]`);
            if(tabBtn) {
                const bsTab = new bootstrap.Tab(tabBtn);
                bsTab.show();
            }
            alert(step.message);
            tourStep++;
            setTimeout(nextStep, 2000);
        }
        
        tourStep = 0;
        nextStep();
    }
    
    function downloadProposal() {
        window.open('generate_proposal.php', '_blank');
    }
    
    function scrollToDemo(tabId) {
        const tabBtn = document.querySelector(`[data-bs-target="#${tabId}"]`);
        if(tabBtn) {
            const bsTab = new bootstrap.Tab(tabBtn);
            bsTab.show();
        }
        document.getElementById('demo').scrollIntoView({ behavior: 'smooth' });
    }
</script>
</body>
</html>