<?php
$submitted = false;
$color = $wheels = $interior = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $color = $_POST['color'] ?? '';
    $wheels = $_POST['wheels'] ?? '';
    $interior = $_POST['interior'] ?? '';
    $submitted = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Car Customization</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h1 class="mb-4">Customize Your Car (Text Version)</h1>

  <form method="POST" action="">
    <div class="mb-3">
      <label for="color" class="form-label">Select Car Color:</label>
      <select name="color" id="color" class="form-select" required>
        <option value="">-- Choose --</option>
        <option value="Red" <?= $color === 'Red' ? 'selected' : '' ?>>Red</option>
        <option value="Blue" <?= $color === 'Blue' ? 'selected' : '' ?>>Blue</option>
        <option value="Black" <?= $color === 'Black' ? 'selected' : '' ?>>Black</option>
        <option value="White" <?= $color === 'White' ? 'selected' : '' ?>>White</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="wheels" class="form-label">Select Wheel Type:</label>
      <select name="wheels" id="wheels" class="form-select" required>
        <option value="">-- Choose --</option>
        <option value="Standard" <?= $wheels === 'Standard' ? 'selected' : '' ?>>Standard</option>
        <option value="Sport" <?= $wheels === 'Sport' ? 'selected' : '' ?>>Sport</option>
        <option value="Chrome" <?= $wheels === 'Chrome' ? 'selected' : '' ?>>Chrome</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="interior" class="form-label">Select Interior:</label>
      <select name="interior" id="interior" class="form-select" required>
        <option value="">-- Choose --</option>
        <option value="Leather" <?= $interior === 'Leather' ? 'selected' : '' ?>>Leather</option>
        <option value="Fabric" <?= $interior === 'Fabric' ? 'selected' : '' ?>>Fabric</option>
        <option value="Suede" <?= $interior === 'Suede' ? 'selected' : '' ?>>Suede</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>

  <?php if ($submitted): ?>
    <div class="mt-4 alert alert-success">
      <h4>Your Custom Car Details:</h4>
      <ul>
        <li><strong>Color:</strong> <?= htmlspecialchars($color) ?></li>
        <li><strong>Wheels:</strong> <?= htmlspecialchars($wheels) ?></li>
        <li><strong>Interior:</strong> <?= htmlspecialchars($interior) ?></li>
      </ul>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
