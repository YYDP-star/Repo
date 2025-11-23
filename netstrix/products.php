<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>
<?php include 'includes/db.php'; // database connection ?>

<div class="container py-5">
  <h1 class="mb-4">Our Products</h1>
  <div class="row">

    <?php
    // Fetch products ordered by alphabet then name
    $result = $conn->query("SELECT * FROM products ORDER BY alphabet ASC, name ASC");

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="col-md-3 mb-3">
              <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                  <h5 class="card-title">
                    <?php echo htmlspecialchars($row['name']); ?>
                  </h5>
                  <p class="card-text">
                    <?php echo htmlspecialchars($row['description']); ?>
                  </p>
                  <span class="badge bg-primary">
                    <?php echo htmlspecialchars($row['alphabet']); ?>
                  </span>
                </div>
              </div>
            </div>
            <?php
        }
    } else {
        echo "<p class='text-muted'>No products available yet.</p>";
    }
    ?>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
