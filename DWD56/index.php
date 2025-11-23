<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMW Showcase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .hero {
            background-image: url('2010s-2020.gif');
            background-size: cover;
            background-position: center;
            height: 100ah;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
        }
        .hero h1 {
            font-size: 4rem;
        }
        .card img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- Navbar -->
    <?php
    include 'header.php';
    ?>

<!-- Hero Section -->
<section class="hero text-center">
    <h1>Welcome to BMW</h1>
    <p class="lead">The Ultimate Driving Machine</p>
    <a href="product.php" class="btn btn-primary mt-3">Explore Models</a>
</section>

<!-- Car Models -->
<section id="models" class="container py-5">
    <h2 class="text-center mb-4">Featured BMW Models</h2>
    <div class="row g-4">

        <!-- BMW M4 -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <img src="2025-bmw-m4.avif" class="card-img-top" alt="BMW M4">
                <div class="card-body">
                    <h5 class="card-title">BMW M4</h5>
                    <p class="card-text">Unleash performance with the sleek and powerful BMW M4.</p>
                    <a href="m4.php" class="btn btn-primary">View M4 Details</a>
                </div>
            </div>
        </div>

        <!-- BMW X5 -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <img src="2026_bmw_x5_4dr-suv_xdrive40i_fq_oem_1_1280.avif" class="card-img-top" alt="BMW X5">
                <div class="card-body">
                    <h5 class="card-title">BMW X5</h5>
                    <p class="card-text">Luxury meets versatility in the all-new BMW X5.</p>
                    <a href="x5.php" class="btn btn-success">Service Options</a>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- Services Section -->
<section class="container py-5" id="services">
    <h2 class="text-center mb-4">Our BMW Services</h2>
    <div class="row g-4">
        <?php
        $services = [
            [
                "title" => "Scheduled Maintenance",
                "icon" => "🛠️",
                "desc" => "Keep your BMW in top condition with regular servicing.",
                "link" => "scheduled-maintenance.php"
            ],
            [
                "title" => "Diagnostics & Repairs",
                "icon" => "🔧",
                "desc" => "Advanced tools and expert technicians for all repairs.",
                "link" => "diagnostics-repairs.php"
            ],
            [
                "title" => "Car Customization",
                "icon" => "🎨",
                "desc" => "Tailor your BMW's appearance and performance to your style.",
                "link" => "customization.php"
            ],
            [
                "title" => "Tire & Wheel Service",
                "icon" => "🚗",
                "desc" => "Professional tire changes, alignment, and wheel checks.",
                "link" => "tire-wheel.php"
            ]
        ];

        foreach ($services as $service) {
            echo '
            <div class="col-md-6 col-lg-3">
                <div class="card text-center border-0 shadow-sm h-100 p-4">
                    <div style="font-size: 2.5rem;">' . $service["icon"] . '</div>
                    <h5 class="mt-3">' . $service["title"] . '</h5>
                    <p class="text-muted">' . $service["desc"] . '</p>
                    <a href="' . $service["link"] . '" class="btn btn-outline-primary btn-sm">View Details</a>
                </div>
            </div>';
        }
        ?>
    </div>
</section>



<!-- Footer -->
<footer class="bg-dark text-white text-center p-4 mt-5">
    <p>&copy; <?= date("Y") ?> BMW Showcase. School Project Only.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
