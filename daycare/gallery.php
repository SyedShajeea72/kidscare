<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - KidsCare</title>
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
                    <li class="nav-item"><a class="nav-link active" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="hero">
        <h1>Our Gallery</h1>
        <p>Moments of Learning, Fun & Growth</p>
    </div>

    <!-- Gallery Grid -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <?php
                $gallery_items = [
                    ['title' => 'Classroom Activities', 'icon' => '🎨', 'color' => 'var(--primary)'],
                    ['title' => 'Play Time', 'icon' => '⚽', 'color' => 'var(--secondary)'],
                    ['title' => 'Group Learning', 'icon' => '📚', 'color' => 'var(--accent)'],
                    ['title' => 'Outdoor Activities', 'icon' => '🌳', 'color' => 'var(--success)'],
                    ['title' => 'Art & Craft', 'icon' => '🖌️', 'color' => 'var(--primary)'],
                    ['title' => 'Meal Time', 'icon' => '🍽️', 'color' => 'var(--secondary)'],
                    ['title' => 'Events & Celebrations', 'icon' => '🎉', 'color' => 'var(--accent)'],
                    ['title' => 'Sports Activities', 'icon' => '🏃', 'color' => 'var(--success)'],
                    ['title' => 'Music & Dance', 'icon' => '🎵', 'color' => 'var(--primary)'],
                    ['title' => 'Interactive Learning', 'icon' => '💡', 'color' => 'var(--secondary)'],
                    ['title' => 'Group Games', 'icon' => '🎮', 'color' => 'var(--accent)'],
                    ['title' => 'Storytelling', 'icon' => '📖', 'color' => 'var(--success)'],
                ];

                foreach ($gallery_items as $item) {
                    echo '
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card" style="height: 300px; display: flex; align-items: center; justify-content: center; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryModal">
                            <div style="text-align: center; font-size: 4rem; margin-bottom: 20px;">' . $item['icon'] . '</div>
                            <h5 style="color: ' . $item['color'] . '; font-weight: 700;">' . $item['title'] . '</h5>
                        </div>
                    </div>
                    ';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Gallery Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p style="padding: 40px; background: #F8F9FA; border-radius: 15px;">
                        Image Gallery - Full images will be displayed here when uploaded.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: var(--dark); color: white; padding: 30px 0; text-align: center; margin-top: 60px;">
        <div class="container">
            <p>&copy; 2025 KidsCare Daycare Management. All rights reserved. 🏫</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
