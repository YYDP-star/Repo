<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="container py-5">
  <h1 class="mb-4">Job Vacancies</h1>
  <p>We are hiring talented individuals to join our team!</p>

  <div class="list-group">
    <?php
    $result = $conn->query("SELECT * FROM vacancies ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="list-group-item">';
            echo '<h5>' . htmlspecialchars($row['title']) . '</h5>';
            echo '<p>' . nl2br(htmlspecialchars($row['description'])) . '</p>';
            if ($row['file']) {
                echo '<a href="uploads/' . htmlspecialchars($row['file']) . '" target="_blank" class="btn btn-sm btn-outline-primary">Download Job Description</a>';
            }
            echo '</div>';
        }
    } else {
        echo '<p class="text-muted">No vacancies available at the moment.</p>';
    }
    ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
