<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<!-- Custom CSS -->
<style>
  /* Remove gray background from Bootstrap carousel caption */
  .carousel-caption {
    background: none !important;
  }

  /* Add text shadow for better readability */
  .carousel-caption h1,
  .carousel-caption p {
    text-shadow: 2px 2px 6px rgba(0,0,0,0.8);
  }
</style>

<!-- Hero Section: Bootstrap Carousel -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="assets/images/slider1.png" class="d-block w-100" alt="IT Consulting">
      <div class="carousel-caption d-none d-md-block">
        <h1 class="fw-bold text-white">Welcome to Netstrix</h1>
        <p class="text-white">Your trusted partner in IT services and product solutions.</p>
        <a href="services.php" class="btn btn-primary btn-lg">Explore Services</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="assets/images/slider2.jpg" class="d-block w-100" alt="Cloud Solutions">
      <div class="carousel-caption d-none d-md-block">
        <h1 class="fw-bold text-white">Cloud Solutions</h1>
        <p class="text-white">Scalable and reliable cloud hosting for your business.</p>
        <a href="products.php" class="btn btn-outline-light btn-lg">View Products</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="assets/images/slider3.jpg" class="d-block w-100" alt="Cybersecurity">
      <div class="carousel-caption d-none d-md-block">
        <h1 class="fw-bold text-white">Advanced Cybersecurity</h1>
        <p class="text-white">Protect your business with our next-gen security services.</p>
        <a href="services.php" class="btn btn-primary btn-lg">Get Started</a>
      </div>
    </div>
  </div>
  <!-- Carousel Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Services Section -->
<div class="container py-5">
  <h2 class="text-center mb-4">Our Core Services</h2>
  <div class="row text-center">
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-4">
        <h3>IT Consulting</h3>
        <p>Expert guidance for your business IT infrastructure.</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-4">
        <h3>Cloud Solutions</h3>
        <p>Secure and scalable cloud computing services.</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-4">
        <h3>Cybersecurity</h3>
        <p>Protect your business with our security solutions.</p>
      </div>
    </div>
  </div>
</div>

<!-- Call to Action -->
<div class="bg-dark text-white py-5 text-center">
  <div class="container">
    <h2>Join Our Team</h2>
    <p>We are hiring talented professionals. Explore job vacancies now!</p>
    <a href="jobs.php" class="btn btn-light btn-lg">View Jobs</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
