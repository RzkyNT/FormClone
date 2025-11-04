<?php
require_once 'includes/functions.php';
$pageTitle = 'FormBuilder - Create Beautiful Forms in Minutes';
?>

<?php include 'includes/header.php'; ?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: rgba(103, 58, 183, 0.95); backdrop-filter: blur(10px);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-file-earmark-text-fill"></i> FormBuilder
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#how-it-works">How It Works</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#pricing">Pricing</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="btn btn-light btn-sm px-4" href="dashboard.php">Get Started</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-badge mb-3">
                    <span class="badge bg-white text-primary px-3 py-2">
                        <i class="bi bi-stars"></i> Modern Form Builder
                    </span>
                </div>
                <h1 class="display-3 fw-bold mb-4 hero-title">
                    Create Beautiful Forms in <span class="gradient-text">Minutes</span>
                </h1>
                <p class="lead mb-4 text-white-50">
                    Build stunning forms, collect responses, and analyze data with our powerful form builder platform. No coding required.
                </p>
                <div class="d-flex gap-3 mb-4">
                    <a href="dashboard.php" class="btn btn-light btn-lg px-4 py-3 rounded-pill">
                        <i class="bi bi-rocket-takeoff"></i> Start Building Free
                    </a>
                    <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                        <i class="bi bi-play-circle"></i> Watch Demo
                    </a>
                </div>
                <div class="d-flex gap-4 text-white-50">
                    <div>
                        <i class="bi bi-check-circle-fill text-success"></i> No credit card required
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill text-success"></i> Unlimited forms
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-container">
                    <div class="floating-card">
                        <div class="card shadow-lg border-0">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="bi bi-person-fill text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Customer Survey</h6>
                                        <small class="text-muted">124 responses</small>
                                    </div>
                                </div>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-gradient" style="width: 75%; background: linear-gradient(90deg, #673ab7 0%, #9c27b0 100%);"></div>
                                </div>
                                <small class="text-muted">75% completion rate</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-gradient"></div>
</section>

<!-- Features Section -->
<section id="features" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-gradient px-3 py-2 mb-3">Features</span>
            <h2 class="display-5 fw-bold mb-3">Everything you need to build amazing forms</h2>
            <p class="lead text-muted">Powerful features to create, manage, and analyze your forms</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-primary bg-gradient rounded-3 d-inline-flex p-3 mb-3">
                            <i class="bi bi-magic text-white fs-3"></i>
                        </div>
                        <h4 class="mb-3">Drag & Drop Builder</h4>
                        <p class="text-muted">Intuitively build forms with our easy-to-use drag and drop interface. No technical skills required.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-success bg-gradient rounded-3 d-inline-flex p-3 mb-3">
                            <i class="bi bi-ui-checks text-white fs-3"></i>
                        </div>
                        <h4 class="mb-3">Multiple Question Types</h4>
                        <p class="text-muted">Choose from text, multiple choice, checkboxes, dropdowns, and more to create diverse forms.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-info bg-gradient rounded-3 d-inline-flex p-3 mb-3">
                            <i class="bi bi-bar-chart-fill text-white fs-3"></i>
                        </div>
                        <h4 class="mb-3">Real-time Analytics</h4>
                        <p class="text-muted">Track responses in real-time and export data to CSV for deeper analysis.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-warning bg-gradient rounded-3 d-inline-flex p-3 mb-3">
                            <i class="bi bi-shield-check text-white fs-3"></i>
                        </div>
                        <h4 class="mb-3">Secure & Private</h4>
                        <p class="text-muted">Your data is protected with industry-standard security measures and encryption.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-danger bg-gradient rounded-3 d-inline-flex p-3 mb-3">
                            <i class="bi bi-share-fill text-white fs-3"></i>
                        </div>
                        <h4 class="mb-3">Easy Sharing</h4>
                        <p class="text-muted">Share your forms via link instantly. Collect responses from anywhere, anytime.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-purple bg-gradient rounded-3 d-inline-flex p-3 mb-3">
                            <i class="bi bi-download text-white fs-3"></i>
                        </div>
                        <h4 class="mb-3">Export to CSV</h4>
                        <p class="text-muted">Download all your responses in CSV format for easy data analysis and reporting.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-gradient px-3 py-2 mb-3">How It Works</span>
            <h2 class="display-5 fw-bold mb-3">Get started in 3 simple steps</h2>
            <p class="lead text-muted">Create your first form in minutes</p>
        </div>
        
        <div class="row g-5">
            <div class="col-md-4">
                <div class="text-center">
                    <div class="step-number bg-primary bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                        1
                    </div>
                    <h4 class="mb-3">Create Your Form</h4>
                    <p class="text-muted">Use our intuitive builder to add questions, customize design, and set up validation rules.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="text-center">
                    <div class="step-number bg-success bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                        2
                    </div>
                    <h4 class="mb-3">Share Your Link</h4>
                    <p class="text-muted">Copy the unique link and share it via email, social media, or embed it on your website.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="text-center">
                    <div class="step-number bg-info bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                        3
                    </div>
                    <h4 class="mb-3">Collect & Analyze</h4>
                    <p class="text-muted">Watch responses come in real-time and export data for detailed analysis.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-gradient px-3 py-2 mb-3">Pricing</span>
            <h2 class="display-5 fw-bold mb-3">Simple, transparent pricing</h2>
            <p class="lead text-muted">Start for free, upgrade when you need more</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h5 class="text-muted mb-3">Free</h5>
                        <h2 class="display-4 fw-bold mb-4">$0<small class="fs-6 text-muted">/month</small></h2>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Unlimited forms</li>
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Unlimited responses</li>
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> All question types</li>
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> CSV export</li>
                        </ul>
                        <a href="dashboard.php" class="btn btn-outline-primary w-100 py-2">Get Started</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-lg" style="transform: scale(1.05);">
                    <div class="card-body p-5 position-relative">
                        <span class="badge bg-primary position-absolute top-0 start-50 translate-middle">Most Popular</span>
                        <h5 class="text-muted mb-3">Pro</h5>
                        <h2 class="display-4 fw-bold mb-4">$29<small class="fs-6 text-muted">/month</small></h2>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Everything in Free</li>
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Custom branding</li>
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Advanced analytics</li>
                            <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Priority support</li>
                        </ul>
                        <a href="dashboard.php" class="btn btn-primary w-100 py-2">Start Free Trial</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="display-4 fw-bold text-white mb-4">Ready to get started?</h2>
                <p class="lead text-white-50 mb-4">Join thousands of users creating beautiful forms today</p>
                <a href="dashboard.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill">
                    <i class="bi bi-rocket-takeoff"></i> Start Building Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-3"><i class="bi bi-file-earmark-text-fill"></i> FormBuilder</h5>
                <p class="text-white-50">Create beautiful forms in minutes</p>
            </div>
            <div class="col-md-3">
                <h6 class="mb-3">Product</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#features" class="text-white-50 text-decoration-none">Features</a></li>
                    <li class="mb-2"><a href="#pricing" class="text-white-50 text-decoration-none">Pricing</a></li>
                    <li class="mb-2"><a href="dashboard.php" class="text-white-50 text-decoration-none">Dashboard</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="mb-3">Company</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">About</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Contact</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Privacy</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4 bg-white opacity-25">
        <div class="text-center text-white-50">
            <small>&copy; 2025 FormBuilder. All rights reserved.</small>
        </div>
    </div>
</footer>

<?php include 'includes/footer.php'; ?>
