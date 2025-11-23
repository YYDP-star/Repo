<?php include '../includes/db.php'; ?>

<?php
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $desc     = $_POST['description'];
    $alphabet = strtoupper($_POST['alphabet']);

    // Handle file upload
    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photo = $fileName;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, alphabet, photo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $desc, $alphabet, $photo);
    $stmt->execute();
    $stmt->close();

    header("Location: products.php"); // refresh to show new entry
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="mb-4">Add New Product</h2>
  <form method="post" enctype="multipart/form-data" class="mb-5">
    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Alphabet (A-Z)</label>
      <input type="text" name="alphabet" class="form-control" maxlength="1" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Photo</label>
      <input type="file" name="photo" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Add Product</button>
  </form>

  <h2 class="mb-4">Product List</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Description</th>
        <th>Alphabet</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM products ORDER BY alphabet ASC, name ASC");
      while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>";
          if ($row['photo']) {
              echo "<img src='../uploads/{$row['photo']}' width='80'>";
          } else {
              echo "<span class='text-muted'>No Photo</span>";
          }
          echo "</td>";
          echo "<td>" . htmlspecialchars($row['name']) . "</td>";
          echo "<td>" . htmlspecialchars($row['description']) . "</td>";
          echo "<td>" . htmlspecialchars($row['alphabet']) . "</td>";
          echo "</tr>";
      }
      ?>
    </tbody>
  </table>

</body>
</html>
