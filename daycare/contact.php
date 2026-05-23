<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - KidsCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">🏫 KidsCare</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="programs.php">Programs</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="hero">
        <h1>Get in Touch</h1>
        <p>We'd Love to Hear from You!</p>
    </div>

    <!-- Contact Content -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <!-- Contact Info -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;">📍</div>
                            <h5 class="card-title">Address</h5>
                            <p>123 Kids Street<br>Learning City<br>India - 100001</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; color: var(--secondary); margin-bottom: 15px;">📞</div>
                            <h5 class="card-title">Phone</h5>
                            <p><a href="tel:+919876543210" style="text-decoration: none; color: inherit;">+91-9876-543-210</a></p>
                            <p><a href="tel:+919876543211" style="text-decoration: none; color: inherit;">+91-9876-543-211</a></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div style="font-size: 3rem; color: var(--accent); margin-bottom: 15px;">✉️</div>
                            <h5 class="card-title">Email</h5>
                            <p><a href="mailto:info@kidscare.com" style="text-decoration: none; color: inherit;">info@kidscare.com</a></p>
                            <p><a href="mailto:enroll@kidscare.com" style="text-decoration: none; color: inherit;">enroll@kidscare.com</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-5">

            <!-- Contact Form -->
            <div class="row">
                <div class="col-md-6">
                    <h3 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">📝 Send us a Message</h3>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="your@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" placeholder="9876543210" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" required>
                                <option selected>Select subject...</option>
                                <option>Admission Inquiry</option>
                                <option>Program Information</option>
                                <option>Feedback</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>

                <!-- Google Maps Placeholder -->
                <div class="col-md-6">
                    <h3 style="color: var(--primary); font-weight: 700; margin-bottom: 30px;">📍 Location</h3>
                    <div style="background: #E8F4F8; border-radius: 15px; height: 400px; display: flex; align-items: center; justify-content: center;">
                        <div style="text-align: center;">
                            <div style="font-size: 3rem; margin-bottom: 10px;">🗺️</div>
                            <p>Google Maps will be embedded here</p>
                            <p style="font-size: 0.9rem; color: #555;">123 Kids Street, Learning City</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office Hours -->
            <div class="row mt-5">
                <div class="col-md-6 offset-md-3">
                    <div class="card">
                        <div class="card-header" style="background: linear-gradient(90deg, var(--primary) 0%, #7FC3E8 100%);">
                            ⏰ Office Hours
                        </div>
                        <div class="card-body">
                            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #E0E0E0;">
                                <span><strong>Monday - Friday</strong></span>
                                <span>8:00 AM - 6:00 PM</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #E0E0E0;">
                                <span><strong>Saturday</strong></span>
                                <span>9:00 AM - 1:00 PM</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 8px 0;">
                                <span><strong>Sunday</strong></span>
                                <span>Closed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: var(--dark); color: white; padding: 30px 0; text-align: center; margin-top: 60px;">
        <div class="container">
            <p>&copy; 2025 KidsCare Daycare Management. All rights reserved. 🏫</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
