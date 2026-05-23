<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KidsCare - Daycare & Pre-KG Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">KidsCare</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="programs.php">Programs</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero">
        <h1>Welcome to KidsCare</h1>
        <p>Where Learning Meets Fun & Care 🎈</p>
        <a href="#programs" class="btn btn-primary me-3">Explore Programs</a>
        <a href="contact.php" class="btn btn-secondary">Enroll Now</a>
    </div>

    <!-- Admission Open Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-5">
                    <h2 style="color: var(--primary); font-weight: 700;">🎉 Admissions Open!</h2>
                    <p class="lead">Limited seats available for 2025-26 academic year</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div style="font-size: 2.5rem;">🏆</div>
                        <div class="stat-label">Expert Staff</div>
                        <div class="stat-number" style="font-size: 1.8rem;">20+</div>
                        <p>Trained Educators</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card pink">
                        <div style="font-size: 2.5rem;">👨‍👩‍👧‍👦</div>
                        <div class="stat-label">Happy Kids</div>
                        <div class="stat-number" style="font-size: 1.8rem;">500+</div>
                        <p>Enrolled Students</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card green">
                        <div style="font-size: 2.5rem;">⭐</div>
                        <div class="stat-label">Rating</div>
                        <div class="stat-number" style="font-size: 1.8rem;">4.9/5</div>
                        <p>Parent Reviews</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Overview -->
    <section class="section-padding" id="programs" style="background: #F8F9FA;">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--primary); font-weight: 700;">Our Programs</h2>

            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; text-align: center; margin-bottom: 15px;">👶</div>
                            <h5 class="card-title">Day Care</h5>
                            <p class="card-text">Ages 1-3 | 9 AM - 1 PM</p>
                            <p><strong>₹3,500/month</strong></p>
                            <p style="font-size: 0.9rem; color: #555;">Care, nutrition & basic activities</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; text-align: center; margin-bottom: 15px;">🎨</div>
                            <h5 class="card-title">Pre-KG</h5>
                            <p class="card-text">Ages 3-4 | 9 AM - 2 PM</p>
                            <p><strong>₹4,500/month</strong></p>
                            <p style="font-size: 0.9rem; color: #555;">Learning through play & activities</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; text-align: center; margin-bottom: 15px;">📚</div>
                            <h5 class="card-title">Evening Phonics</h5>
                            <p class="card-text">Ages 4-6 | 4 PM - 5:30 PM</p>
                            <p><strong>₹1,500/month</strong></p>
                            <p style="font-size: 0.9rem; color: #555;">English communication skills</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; text-align: center; margin-bottom: 15px;">⚽</div>
                            <h5 class="card-title">ECA Activities</h5>
                            <p class="card-text">Ages 3-6 | Flexible</p>
                            <p><strong>₹2,000/month</strong></p>
                            <p style="font-size: 0.9rem; color: #555;">Sports, music, art & dance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section-padding">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--primary); font-weight: 700;">What Parents Say</h2>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div style="color: var(--accent); font-size: 1.5rem;">⭐⭐⭐⭐⭐</div>
                        <div class="testimonial-text">KidsCare is fantastic! My daughter loves going every day. The staff is caring and the activities are engaging.</div>
                        <div class="testimonial-author">- Priya Sharma</div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div style="color: var(--accent); font-size: 1.5rem;">⭐⭐⭐⭐⭐</div>
                        <div class="testimonial-text">Best daycare in the city! Clean facilities, professional staff, and my son has learned so much.</div>
                        <div class="testimonial-author">- Rajesh Kumar</div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div style="color: var(--accent); font-size: 1.5rem;">⭐⭐⭐⭐⭐</div>
                        <div class="testimonial-text">Highly recommend! The communication with parents is excellent and the activities are fun & educational.</div>
                        <div class="testimonial-author">- Anjali Verma</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Contact -->
    <section class="section-padding" style="background: #F8F9FA;">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--primary); font-weight: 700;">Get in Touch</h2>

            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div style="font-size: 2.5rem; color: var(--primary);">📍</div>
                    <h5>Address</h5>
                    <p>123 Kids Street<br>Learning City, 100001</p>
                </div>

                <div class="col-md-4 text-center mb-4">
                    <div style="font-size: 2.5rem; color: var(--primary);">📞</div>
                    <h5>Phone</h5>
                    <p><a href="tel:+919876543210" style="color: inherit; text-decoration: none;">+91-9876-543-210</a></p>
                </div>

                <div class="col-md-4 text-center mb-4">
                    <div style="font-size: 2.5rem; color: var(--primary);">✉️</div>
                    <h5>Email</h5>
                    <p><a href="mailto:info@kidscare.com" style="color: inherit; text-decoration: none;">info@kidscare.com</a></p>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="contact.php" class="btn btn-primary">Send Inquiry</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: var(--dark); color: white; padding: 30px 0; text-align: center;">
        <div class="container">
            <p>&copy; 2025 KidsCare Daycare Management. All rights reserved. 🏫</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
