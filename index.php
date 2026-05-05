<?php
// Teto Schools Main Landing Page
require_once 'includes/db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teto Schools - Excellence in Education | Yenagoa, Bayelsa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0a4b33;
            --secondary: #c97e0a;
            --dark: #1e2a41;
            --light: #e9f3ef;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero {
            background: linear-gradient(135deg, var(--light) 0%, #ffffff 100%);
            padding: 100px 0;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            background: #063a27;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(10,75,51,0.2);
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
            color: var(--primary);
        }
        
        .price-badge {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 20px;
            padding: 20px;
        }
        
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 20px;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-school me-2"></i>TETO SCHOOLS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="teto_complete_system.php">Demo Portal</a></li>
                <li class="nav-item"><a class="btn btn-primary-custom ms-3" href="#contact">Apply Now</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 animate">
                <h1 class="display-3 fw-bold mb-3">Forming Future Leaders in <span style="color: var(--primary);">Knowledge & Virtue</span></h1>
                <p class="lead mb-4">Teto Schools, Yenagoa - Where academic excellence meets character development. Dual curriculum, modern facilities, and a legacy of success.</p>
                <div class="d-flex gap-3">
                    <a href="teto_complete_system.php" class="btn btn-primary-custom">
                        <i class="fas fa-play-circle"></i> Live Demo
                    </a>
                    <a href="#contact" class="btn btn-outline-success rounded-pill px-4">
                        <i class="fas fa-download"></i> Brochure
                    </a>
                </div>
                <div class="mt-5">
                    <div class="row">
                        <div class="col-4">
                            <div class="display-6 fw-bold text-success">15+</div>
                            <small>Years of Excellence</small>
                        </div>
                        <div class="col-4">
                            <div class="display-6 fw-bold text-success">500+</div>
                            <small>Students Enrolled</small>
                        </div>
                        <div class="col-4">
                            <div class="display-6 fw-bold text-success">98%</div>
                            <small>Success Rate</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 animate">
                <div class="price-badge text-center">
                    <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                    <h3>Self-Funding Model</h3>
                    <div class="display-4 fw-bold">₦1,500</div>
                    <p>per student, per term<br>School pays <strong>ZERO</strong> upfront</p>
                    <hr>
                    <small>Digital Development Fee covers complete system</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="display-4 fw-bold text-success" id="stat1">0</div>
                    <p>Students Enrolled</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="display-4 fw-bold text-success" id="stat2">0</div>
                    <p>Graduates to University</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="display-4 fw-bold text-success" id="stat3">0</div>
                    <p>Qualified Staff</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="display-4 fw-bold text-success" id="stat4">0</div>
                    <p>Academic Awards</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Why Choose Our System</h2>
            <p class="lead">Revolutionary features designed for modern Nigerian schools</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h4>Zero-Leakage Fees</h4>
                    <p>Automated result blocking until payment. 100% collection rate guaranteed.</p>
                    <span class="badge bg-success">Paystack + Flutterwave</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h4>Boarding Intelligence</h4>
                    <p>Real-time check-ins, medical logs, exit permits + instant parent alerts.</p>
                    <span class="badge bg-info">SMS + WhatsApp</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h4>Dual Curriculum</h4>
                    <p>Automatic switching between Nigerian (WAEC) and British (IGCSE) grading.</p>
                    <span class="badge bg-warning">No manual errors</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Mobile PWA App</h4>
                    <p>Install as app on any phone. Works offline. No Play Store needed.</p>
                    <span class="badge bg-primary">Install in 30 seconds</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="feature-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4>WhatsApp Bot</h4>
                    <p>Parents get updates, request permits via WhatsApp. Auto-responses.</p>
                    <span class="badge bg-success">24/7 automated</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Analytics Dashboard</h4>
                    <p>Real-time insights: collection rates, attendance, performance trends.</p>
                    <span class="badge bg-danger">For management</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">What Our Community Says</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <i class="fas fa-quote-left fa-2x text-success mb-3"></i>
                    <p>"The result blocking feature transformed our fee collection. 98% paid within first month."</p>
                    <strong>- Rev. Fr. Emmanuel</strong><br>
                    <small>Principal</small>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <i class="fas fa-quote-left fa-2x text-success mb-3"></i>
                    <p>"Parents love the boarding SMS alerts. No more 'Is my child safe?' calls."</p>
                    <strong>- Mrs. Grace Okon</strong><br>
                    <small>Boarding House Mistress</small>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <i class="fas fa-quote-left fa-2x text-success mb-3"></i>
                    <p>"The mobile app makes it so easy to check my child's progress and pay fees."</p>
                    <strong>- Mr. Okonkwo</strong><br>
                    <small>Parent</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold">Ready to Transform Your School?</h2>
                <p class="lead mb-4">Schedule a free live demonstration and see the system in action.</p>
                <div class="mb-4">
                    <p><i class="fas fa-map-marker-alt text-success me-2"></i> Yenagoa, Bayelsa State</p>
                    <p><i class="fas fa-phone text-success me-2"></i> +234 80 1234 5678</p>
                    <p><i class="fas fa-envelope text-success me-2"></i> info@tetoschools.edu.ng</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="stat-card">
                    <form id="contactForm">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="mb-3">
                            <input type="tel" class="form-control" placeholder="Phone Number" required>
                        </div>
                        <div class="mb-3">
                            <select class="form-select">
                                <option>I'm interested in...</option>
                                <option>School Management System</option>
                                <option>Parent Portal Demo</option>
                                <option>Fee Collection Solution</option>
                                <option>Boarding Management</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-paper-plane"></i> Request Demo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h4>TETO SCHOOLS</h4>
                <p>Excellence in Education<br>Yenagoa, Bayelsa State</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="teto_complete_system.php" class="text-white-50">Parent Portal</a></li>
                    <li><a href="teto_paystack_integration.php" class="text-white-50">Pay Fees Online</a></li>
                    <li><a href="teto_parent_app.html" class="text-white-50">Mobile App</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Follow Us</h5>
                <div class="d-flex gap-3">
                    <i class="fab fa-facebook fa-2x"></i>
                    <i class="fab fa-twitter fa-2x"></i>
                    <i class="fab fa-instagram fa-2x"></i>
                    <i class="fab fa-whatsapp fa-2x"></i>
                </div>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center">
            <p>&copy; 2025 Teto Schools. All rights reserved. | Powered by Smart School System</p>
            <small>Self-Funding Model: ₦1,500/student/term covers complete digital transformation</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Animate stats counter
    function animateCounter(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            element.innerText = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
    
    // Trigger when in viewport
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(document.getElementById('stat1'), 0, 487, 2000);
                animateCounter(document.getElementById('stat2'), 0, 234, 2000);
                animateCounter(document.getElementById('stat3'), 0, 45, 2000);
                animateCounter(document.getElementById('stat4'), 0, 12, 2000);
                observer.disconnect();
            }
        });
    });
    
    observer.observe(document.querySelector('.stat-card'));
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
    
    // Contact form
    document.getElementById('contactForm').addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Thank you! We will contact you within 24 hours to schedule your demo.');
        e.target.reset();
    });
</script>
</body>
</html>