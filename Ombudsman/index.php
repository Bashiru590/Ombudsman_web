<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office of the Ombudsman - Sierra Leone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #003366;
            --accent-gold: #C5A059;
            --light-gray: #f4f4f4;
            --hover-blue: #004080;
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #fff; }

        /* 1. TOP BAR */
        .top-bar {
            background-color: var(--primary-blue);
            color: white;
            padding: 10px 0;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .top-bar a { color: white; text-decoration: none; margin-left: 15px; transition: 0.3s; }
        .top-bar a:hover { color: var(--accent-gold); }

        /* 2. MAIN NAVIGATION */
        .navbar { padding: 20px 0; background-color: #ffffff; }
        .navbar-brand img { height: 90px; width: auto; transition: transform 0.3s; }
        .navbar-brand img:hover { transform: scale(1.05); }

        .nav-link { 
            color: var(--primary-blue) !important; 
            font-weight: 700; 
            text-transform: uppercase; 
            font-size: 0.95rem; 
            padding: 15px 20px !important;
            letter-spacing: 0.5px;
        }
        .nav-link:hover { color: var(--accent-gold) !important; }
        
        .dropdown-menu { 
            border: none;
            border-top: 4px solid var(--accent-gold); 
            border-radius: 0; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 0;
        }
        .dropdown-item {
            padding: 12px 25px;
            font-weight: 500;
            border-bottom: 1px solid #eee;
        }
        .dropdown-item:hover { background-color: var(--primary-blue); color: white; }

        .search-btn {
            background: var(--light-gray);
            width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%; color: var(--primary-blue); transition: 0.3s;
        }
        .search-btn:hover { background: var(--accent-gold); color: white; }

        /* 3. CAROUSEL SECTION */
        .carousel-item img { height: 600px; object-fit: cover; }
        .carousel-caption {
            background: rgba(0, 51, 102, 0.8);
            padding: 40px; border-radius: 5px;
            border-left: 5px solid var(--accent-gold);
            text-align: left; left: 10%; bottom: 20%; max-width: 600px;
        }
        .carousel-caption h2 { font-weight: 800; font-size: 2.5rem; color: #fff; }

        /* 4. CONTENT & SIDEBAR */
        .action-card {
            background: var(--primary-blue);
            color: white; padding: 25px; margin-bottom: 20px;
            border-radius: 4px; transition: 0.4s; text-decoration: none;
            display: flex; align-items: center; border-left: 0px solid var(--accent-gold);
        }
        .action-card:hover {
            background: var(--hover-blue); color: white;
            border-left: 8px solid var(--accent-gold); transform: translateX(10px);
        }
        .action-card i { font-size: 2.5rem; margin-right: 20px; color: var(--accent-gold); }

        /* 5. INVESTIGATION SECTION SPECIFIC STYLES */
        .investigation-item img {
            width: 100%; height: 200px; object-fit: cover;
            border-radius: 8px; margin-bottom: 15px;
        }
        .investigation-header {
            color: var(--primary-blue); border-bottom: 3px solid var(--accent-gold);
            display: inline-block; padding-bottom: 10px; margin-bottom: 30px;
        }
        .doc-link-item {
            padding: 10px 0; border-bottom: 1px solid #eee;
            display: block; color: #444; text-decoration: none; transition: 0.3s;
        }
        .doc-link-item:hover { color: var(--accent-gold); padding-left: 10px; }
        .doc-link-item i { color: var(--primary-blue); margin-right: 10px; }

        /* FOOTER */
        footer { background: #0b1622; color: #cbd5e0; padding: 60px 0 20px; }
        footer h5 { color: white; font-weight: 700; margin-bottom: 25px; text-transform: uppercase; font-size: 1rem; }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <span class="me-4"><i class="fas fa-phone-alt me-2 text-warning"></i> +232 XX XXX XXX</span>
                <span><i class="fas fa-envelope me-2 text-warning"></i> ombudsman@gmail.sl</span>
            </div>
            <div>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-xl navbar-light bg-white shadow-sm sticky-top">
     <div class="container">
    <a class="navbar-brand d-flex align-items-center ms-md-5" href="#" style="margin-left: 50px;">
        <img src="images/03.jpeg" alt="Ombudsman Badge" 
             style="height: 120px; 
                    width: auto; 
                    object-fit: contain; 
                    mix-blend-mode: multiply; 
                    filter: contrast(110%);
                    padding: 5px;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
    </button>
</div>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">About Us</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Our Mandate</a></li>
                            <li><a class="dropdown-item" href="#">The Ombudsman</a></li>
                            <li><a class="dropdown-item" href="#">Organizational Structure</a></li>
                            <li><a class="dropdown-item" href="#">Regional Offices</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Complaints & Investigations</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">How to Lodge a Complaint</a></li>
                            <li><a class="dropdown-item" href="#">Our Jurisdiction</a></li>
                            <li><a class="dropdown-item" href="#">Investigation Process</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Documentation</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Annual Reports</a></li>
                            <li><a class="dropdown-item" href="#">Strategic Plan</a></li>
                            <li><a class="dropdown-item" href="#">The Ombudsman Act</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Media</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Latest News</a></li>
                            <li><a class="dropdown-item" href="#">Press Releases</a></li>
                            <li><a class="dropdown-item" href="#">Photo Gallery</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="#" class="search-btn">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

   <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="6000">
            <img src="images/01.jpeg" class="d-block w-100" alt="Slider 1">
            <div class="carousel-caption d-none d-md-block" style="background: none; bottom: 5%; text-shadow: 2px 2px 10px rgba(0,0,0,0.9);">
                <h2 class="fw-bold display-4">Ensuring Administrative Justice</h2>
                <p class="fs-5">Providing a platform for citizens to seek redress against maladministration and injustice in public service.</p>
            </div>
        </div>

        <div class="carousel-item" data-bs-interval="6000">
            <img src="images/02.jpeg" class="d-block w-100" alt="Slider 2">
            <div class="carousel-caption d-none d-md-block" style="background: none; bottom: 5%; text-shadow: 2px 2px 10px rgba(0,0,0,0.9);">
                <h2 class="fw-bold display-4">Accountability & Transparency</h2>
                <p class="fs-5">We work to ensure that government ministries, departments, and agencies operate within the law.</p>
            </div>
        </div>
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" style="filter: invert(1) grayscale(100) brightness(0);"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" style="filter: invert(1) grayscale(100) brightness(0);"></span>
    </button>
</div>

    <div class="container my-5 py-4">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4" style="color: var(--primary-blue); font-size: 2.2rem;">Welcome to the Office of the Ombudsman Sierra Leone</h2>
                <p class="lead text-muted">Mandated by the 1991 Constitution and the Ombudsman Act of 1997 to protect the rights of individuals.</p>
                <p>The Office of the Ombudsman is an independent institution that investigates complaints from members of the public who believe they have been treated unfairly or have received poor service from government departments and other public organizations.</p>
                <p>Modeled after international best practices, we focus on administrative justice, ensuring that every Sierra Leonean has a voice when faced with systemic failure or official neglect.</p>
                <div class="row mt-5">
                    <div class="col-md-6 mb-4">
                        <div class="p-4 border-start border-4 border-primary bg-light">
                            <h5 class="fw-bold text-primary">Our Vision</h5>
                            <p class="mb-0 small">A Sierra Leone where administrative justice and the rule of law are upheld at all levels of governance.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="p-4 border-start border-4 border-warning bg-light">
                            <h5 class="fw-bold text-warning">Our Strategy</h5>
                            <p class="mb-0 small">To decentralize services and utilize digital tools for easier complaint lodging and monitoring.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <a href="#" class="action-card shadow-sm">
                    <i class="fas fa-file-invoice"></i>
                    <div>
                        <h5 class="mb-0 fw-bold">Access Information</h5>
                        <small>Public records and guides</small>
                    </div>
                </a>
                <a href="#" class="action-card shadow-sm">
                    <i class="fas fa-balance-scale"></i>
                    <div>
                        <h5 class="mb-0 fw-bold">Lodge Complaint</h5>
                        <small>Submit your grievance online</small>
                    </div>
                </a>
                <div class="card border-0 bg-light mt-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-primary"></i> Working Hours</h5>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>Monday - Friday</span><span class="fw-bold">8:00 - 16:30</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 text-danger">
                            <span>Weekends / Holidays</span><span class="fw-bold">Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="container my-5 py-5 border-top text-center">
    <h2 class="fw-bold investigation-header">Complaints and Investigations</h2>

    <div class="row mb-5">
        <div class="col-12">
            <div class="p-4 rounded shadow-sm border" style="background-color: #f8f9fa;">
                <h4 class="fw-bold mb-4" style="color: var(--primary-blue); font-size: 1.4rem;">
                    <i class="fas fa-folder-open me-2"></i>Documentation
                </h4>
                <div class="d-flex flex-wrap justify-content-center gap-4">
                    <a href="#" class="doc-link-item text-decoration-none px-3 py-2 bg-white rounded border shadow-sm small">
                        <i class="fas fa-file-pdf text-danger"></i> Investigation Reports
                    </a>
                    <a href="#" class="doc-link-item text-decoration-none px-3 py-2 bg-white rounded border shadow-sm small">
                        <i class="fas fa-gavel text-primary"></i> Determinations
                    </a>
                    <a href="#" class="doc-link-item text-decoration-none px-3 py-2 bg-white rounded border shadow-sm small">
                        <i class="fas fa-book-open text-success"></i> Case Books
                    </a>
                    <a href="#" class="doc-link-item text-decoration-none px-3 py-2 bg-white rounded border shadow-sm small">
                        <i class="fas fa-chart-line text-info"></i> Annual Reports
                    </a>
                    <a href="#" class="doc-link-item text-decoration-none px-3 py-2 bg-white rounded border shadow-sm small">
                        <i class="fas fa-balance-scale text-secondary"></i> Legislation
                    </a>
                    <a href="#" class="doc-link-item text-decoration-none px-3 py-2 bg-white rounded border shadow-sm small">
                        <i class="fas fa-file-alt text-warning"></i> Other Publications
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 text-start">
        <div class="col-lg-4 col-md-6">
            <div class="investigation-item h-100">
                <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=600&q=80" alt="Legal Investigation Process" class="rounded mb-3 w-100" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold" style="color: var(--primary-blue); font-size: 1.4rem;">Investigation Process</h4>
                <p class="text-muted small">Our process involves thorough evidence gathering, interviews, and impartial reviews to ensure administrative fairness for all citizens.</p>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="investigation-item h-100">
                <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=600&q=80" alt="Ethics and Public Service" class="rounded mb-3 w-100" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold" style="color: var(--primary-blue); font-size: 1.4rem;">Ethics & Sectoral Ombudsman</h4>
                <p class="text-muted small">We uphold the highest ethical standards across various sectors, ensuring specialized oversight in public service delivery.</p>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="investigation-item text-center p-4 rounded bg-light border-top border-4 border-primary shadow-sm h-100 d-flex flex-column justify-content-center">
                <i class="fas fa-clipboard-list fa-3x mb-3 text-warning"></i>
                <h4 class="fw-bold" style="color: var(--primary-blue); font-size: 1.4rem;">Lodge Complaint</h4>
                <p class="text-muted small">Start your formal grievance process. Submit your details and documents securely through our digital portal.</p>
                <a href="lodge-complaint.php" class="btn btn-sm text-white fw-bold mt-2 align-self-center px-4" style="background-color: var(--primary-blue);">Submit Online</a>
            </div>
        </div>
    </div>
</div>

    <div class="container my-5 py-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-top: 4px solid var(--primary-blue) !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <i class="fas fa-file-invoice-dollar fa-2x text-primary me-3"></i>
                        <h3 class="fw-bold mb-0" style="color: var(--primary-blue);">Investigations Reports</h3>
                    </div>
                    <p class="text-muted small mb-4">Access detailed reports on concluded administrative investigations and thematic reviews.</p>
                    
                    <ul class="list-unstyled">
                        <li class="p-3 mb-2 bg-light rounded d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">Annual Performance Review 2025</h6>
                                <small class="text-muted">PDF • 2.4 MB</small>
                            </div>
                            <a href="#" class="btn btn-outline-primary btn-sm" download><i class="fas fa-download"></i></a>
                        </li>
                        <li class="p-3 mb-2 bg-light rounded d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">Local Government Oversight Report</h6>
                                <small class="text-muted">PDF • 1.8 MB</small>
                            </div>
                            <a href="#" class="btn btn-outline-primary btn-sm" download><i class="fas fa-download"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-top: 4px solid var(--accent-gold) !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <i class="fas fa-gavel fa-2x text-warning me-3"></i>
                        <h3 class="fw-bold mb-0" style="color: var(--primary-blue);">Determinations</h3>
                    </div>
                    <p class="text-muted small mb-4">Review official rulings and final decisions issued by the Ombudsman's Office.</p>
                    
                    <ul class="list-unstyled">
                        <li class="p-3 mb-2 bg-light rounded d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">Main-Report_Temp</h6>
                                <small class="text-muted">PDF • 950 KB</small>
                            </div>
                            <a href="assets/docs/ombudsman.pdf" class="btn btn-outline-warning btn-sm text-dark" download><i class="fas fa-download"></i></a>
                        </li>
                        <li class="p-3 mb-2 bg-light rounded d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">Determination: Case Ref #SL-2024-112</h6>
                                <small class="text-muted">PDF • 1.1 MB</small>
                            </div>
                            <a href="#" class="btn btn-outline-warning btn-sm text-dark" download><i class="fas fa-download"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div> 

<section class="latest-news-section py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h6 class="text-uppercase fw-bold text-warning mb-1" style="letter-spacing: 2px;">Stay Updated</h6>
                <h2 class="fw-bold" style="color: var(--primary-blue);">Latest News & Press Releases</h2>
            </div>
            <a href="#" class="btn btn-outline-primary fw-bold px-4 mb-2">View All News</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card h-100 border-0 shadow-sm overflow-hidden news-card">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="News Image" style="height: 350px; object-fit: cover;">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-warning text-dark px-3 py-2 fw-bold">FEATURED</span>
                    </div>
                    <div class="card-body p-4">
                        <small class="text-muted"><i class="far fa-calendar-alt me-2"></i>January 28, 2026</small>
                        <h3 class="card-title fw-bold mt-2" style="color: var(--primary-blue);">Ombudsman Launches New Nationwide Administrative Justice Awareness Campaign</h3>
                        <p class="card-text text-muted">The Office of the Ombudsman has today launched its "Justice for All" initiative, aimed at reaching rural communities across Sierra Leone to educate citizens on their right to fair treatment...</p>
                        <a href="#" class="btn btn-link text-decoration-none fw-bold p-0" style="color: var(--accent-gold);">READ FULL STORY <i class="fas fa-long-arrow-alt-right ms-2"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="d-flex flex-column gap-4">
                    <div class="card border-0 shadow-sm overflow-hidden news-card h-100">
                        <div class="row g-0">
                            <div class="col-4">
<img src="https://images.unsplash.com/photo-1589216532372-1c2a367900d9?auto=format&fit=crop&w=600&q=80" class="img-fluid h-100" alt="Administrative Justice News" style="object-fit: cover;">                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <small class="text-muted">Jan 15, 2026</small>
                                    <h6 class="card-title fw-bold mb-2" style="color: var(--primary-blue);">Quarterly Report on Public Complaints Released</h6>
                                    <a href="#" class="small text-decoration-none fw-bold" style="color: var(--accent-gold);">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm overflow-hidden news-card h-100">
                        <div class="row g-0">
                            <div class="col-4">
<img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=600&q=80" class="img-fluid h-100" alt="Official Ombudsman News" style="object-fit: cover;">                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <small class="text-muted">Jan 05, 2026</small>
                                    <h6 class="card-title fw-bold mb-2">Ethics Training for Civil Servants in Bo District</h6>
                                    <a href="#" class="small text-decoration-none fw-bold" style="color: var(--accent-gold);">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm overflow-hidden news-card h-100">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1589391886645-d51941baf7fb?auto=format&fit=crop&w=400&q=80" class="img-fluid h-100" alt="News Image" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <small class="text-muted">Dec 20, 2025</small>
                                    <h6 class="card-title fw-bold mb-2">MOU Signed with Human Rights Commission</h6>
                                    <a href="#" class="small text-decoration-none fw-bold" style="color: var(--accent-gold);">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .news-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style> 
 
<div class="social-sidebar d-none d-md-flex flex-column">
    <a href="#" class="social-icon facebook" title="Facebook">
        <i class="fab fa-facebook-f"></i>
    </a>
    <a href="#" class="social-icon twitter" title="Twitter">
        <i class="fab fa-twitter"></i>
    </a>
    <a href="#" class="social-icon instagram" title="Instagram">
        <i class="fab fa-instagram"></i>
    </a>
    <a href="#" class="social-icon linkedin" title="LinkedIn">
        <i class="fab fa-linkedin-in"></i>
    </a>
    <a href="#" class="social-icon youtube" title="YouTube">
        <i class="fab fa-youtube"></i>
    </a>
</div>

<style>
    .social-sidebar {
        position: fixed;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        z-index: 9999;
    }

    .social-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1.2rem;
        margin-bottom: 2px;
    }

    /* Brand Colors */
    .facebook { background-color: #3b5998; }
    .twitter { background-color: #1da1f2; }
    .instagram { background-color: #e4405f; }
    .linkedin { background-color: #0077b5; }
    .youtube { background-color: #ff0000; }

    /* Hover Effects */
    .social-icon:hover {
        width: 60px; /* Expands slightly on hover */
        padding-left: 15px;
        color: white;
        border-top-right-radius: 5px;
        border-bottom-right-radius: 5px;
    }

    /* Hide on very small screens to avoid covering content */
    @media (max-width: 768px) {
        .social-sidebar {
            display: none !important;
        }
    }
</style>

    <footer style="background: #0b1622; color: #cbd5e0; padding: 0 0 20px;">
    <div class="container-md mb-5">
        <div class="p-4 rounded-bottom shadow-sm d-flex justify-content-between align-items-center" style="background: var(--accent-gold); color: var(--primary-blue);">
            <h4 class="mb-0 fw-bold">Have you suffered any injustice?</h4>
            <a href="lodge-complaint.php" class="btn btn-dark btn-lg fw-bold px-4 shadow">Lodge a Complaint <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>

    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-white fw-bold mb-4">Contact Information</h5>
                <p class="small mb-2"><i class="fas fa-map-marker-alt me-2 text-warning"></i> 2nd Floor, Lotto Building, Tower Hill, Freetown</p>
                <p class="small mb-2"><i class="fas fa-phone me-2 text-warning"></i> +232 76 000 000</p>
                <p class="small mb-2"><i class="fas fa-envelope me-2 text-warning"></i> info@ombudsman.gov.sl</p>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-white fw-bold mb-3">Opinion Poll</h5>
                <p class="small text-white-50 mb-3">Which Ethics and Sectoral Ombudsman should be established next?</p>
                
                <div class="poll-item mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>School Ombudsman</span>
                        <span>45%</span>
                    </div>
                    <div class="progress" style="height: 5px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                </div>

                <div class="poll-item mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Immigration Ombudsman</span>
                        <span>35%</span>
                    </div>
                    <div class="progress" style="height: 5px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-warning" style="width: 35%"></div>
                    </div>
                </div>

                <div class="poll-item mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Not Interested</span>
                        <span>20%</span>
                    </div>
                    <div class="progress" style="height: 5px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-secondary" style="width: 20%"></div>
                    </div>
                </div>
                <p class="x-small text-muted" style="font-size: 0.75rem;">Total Votes: 1,248</p>
            </div>

            <div class="col-lg-3 col-md-6 mb-4 px-lg-4">
                <h5 class="text-white fw-bold mb-4">Follow Us</h5>
                <div class="d-flex gap-3 mb-4">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i class="fab fa-instagram"></i></a>
                </div>
                <h5 class="text-white fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="#" class="text-decoration-none text-white-50">Service Charter</a></li>
                    <li class="mb-1"><a href="#" class="text-decoration-none text-white-50">Privacy Policy</a></li>
                    <li class="mb-1"><a href="#" class="text-decoration-none text-white-50">FAQs</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="d-flex flex-wrap gap-2">
               <h5 class="text-white fw-bold mb-4">Partnerships</h5>
                <div class="d-flex flex-wrap gap-2">
                    <div class="bg-white rounded p-1 d-flex flex-column align-items-center justify-content-center" style="height: 50px; width: 65px; border: 1px solid #ddd;">
                        <i class="fas fa-university text-dark" style="font-size: 1.2rem;"></i>
                        <span class="fw-bold" style="font-size: 0.55rem; color: #000;">GoSL</span>
                    </div>
                    <div class="bg-white rounded p-1 d-flex flex-column align-items-center justify-content-center" style="height: 50px; width: 65px; border: 1px solid #ddd;">
                        <i class="fas fa-globe-americas text-primary" style="font-size: 1.2rem;"></i>
                        <span class="fw-bold" style="font-size: 0.55rem; color: #006eb5;">UNDP</span>
                    </div>
                    <div class="bg-white rounded p-1 d-flex flex-column align-items-center justify-content-center" style="height: 50px; width: 65px; border: 1px solid #ddd;">
                        <i class="fas fa-users text-success" style="font-size: 1.2rem;"></i>
                        <span class="fw-bold" style="font-size: 0.55rem; color: #1e4d2b;">AOMA</span>
                </div>
                <div class="mt-4">
                    <h5 class="text-white fw-bold mb-2">Newsletter</h5>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm bg-dark text-white border-0" placeholder="Email">
                        <button class="btn btn-warning btn-sm fw-bold">JOIN</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center pt-5 border-top border-secondary mt-5">
            <p class="small mb-0 text-muted">&copy; 2026 Office of the Ombudsman Sierra Leone. All Rights Reserved.</p>
        </div>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>