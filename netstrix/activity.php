<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h1 class="text-center mb-4">Company Activities</h1>
  <p class="text-center mb-5">Explore our latest events, projects, and company moments.</p>

  <?php
  // Define activities and their folders
  $activities = [
    "Annual Tech Conference 2024" => "assets/images/activities/conference",
    "CSR Program - IT for Schools" => "assets/images/activities/csr",
    "Team Building Workshop" => "assets/images/activities/teambuilding"
  ];

  foreach ($activities as $title => $folder): ?>
    <div class="mb-5">
      <h2 class="mb-3"><?= $title ?></h2>
      <div class="row">
        <?php
        // Get all jpg, png, jpeg files in folder
        $images = glob($folder . "/*.{jpg,jpeg,png,JPG,JPEG,PNG}", GLOB_BRACE);

        if (!empty($images)) {
          foreach ($images as $img) {
            echo '<div class="col-md-3 col-sm-6 mb-3">';
            echo '<img src="' . $img . '" class="img-fluid rounded shadow-sm" alt="Activity Photo">';
            echo '</div>';
          }
        } else {
          echo "<p>No photos uploaded yet.</p>";
        }
        ?>
      </div>
    </div>
  <?php endforeach; ?>

</div>

<?php include 'includes/footer.php'; ?>
