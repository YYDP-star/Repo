<?php include '../includes/db.php'; ?>

<?php
// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // remove file if exists
    $res = $conn->query("SELECT file FROM vacancies WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (!empty($row['file']) && file_exists("../uploads/" . $row['file'])) {
            unlink("../uploads/" . $row['file']);
        }
    }

    $conn->query("DELETE FROM vacancies WHERE id=$id");
    header("Location: vacancies.php");
    exit;
}

// --- Handle Edit Form ---
if (isset($_POST['edit_id'])) {
    $id   = (int) $_POST['edit_id'];
    $title = $_POST['title'];
    $desc  = $_POST['description'];

    // Handle file upload (optional update)
    $fileSql = "";
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["file"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $fileSql = ", file='" . $conn->real_escape_string($fileName) . "'";
        }
    }

    $conn->query("UPDATE vacancies SET 
        title='" . $conn->real_escape_string($title) . "',
        description='" . $conn->real_escape_string($desc) . "'
        $fileSql
        WHERE id=$id
    ");

    header("Location: vacancies.php");
    exit;
}

// --- Handle Add New Vacancy ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['edit_id'])) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];

    $file = null;
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["file"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $file = $fileName;
        }
    }

    $stmt = $conn->prepare("INSERT INTO vacancies (title, description, file) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $desc, $file);
    $stmt->execute();
    $stmt->close();

    header("Location: vacancies.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Job Vacancies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="mb-4">Post a New Vacancy</h2>
  <form method="post" enctype="multipart/form-data" class="mb-5">
    <div class="mb-3">
      <label class="form-label">Job Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Attach Job Description (PDF/DOCX)</label>
      <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
    </div>

    <button type="submit" class="btn btn-primary">Post Vacancy</button>
  </form>

  <h2 class="mb-4">Current Vacancies</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Job Title</th>
        <th>Description</th>
        <th>File</th>
        <th>Posted On</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM vacancies ORDER BY created_at DESC");
      while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($row['title']) . "</td>";
          echo "<td>" . htmlspecialchars(substr($row['description'], 0, 100)) . "...</td>";
          echo "<td>";
          if ($row['file']) {
              echo "<a href='../uploads/{$row['file']}' target='_blank'>Download</a>";
          } else {
              echo "<span class='text-muted'>No file</span>";
          }
          echo "</td>";
          echo "<td>" . $row['created_at'] . "</td>";
          echo "<td>
                  <button class='btn btn-sm btn-warning' onclick=\"fillEditForm(" . $row['id'] . ", '" . htmlspecialchars(addslashes($row['title'])) . "', '" . htmlspecialchars(addslashes($row['description'])) . "')\">Edit</button>
                  <a href='?delete=" . $row['id'] . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this vacancy?');\">Delete</a>
                </td>";
          echo "</tr>";
      }
      ?>
    </tbody>
  </table>

  <!-- Hidden Edit Form -->
  <div id="editForm" class="mt-5" style="display:none;">
    <h2>Edit Vacancy</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="edit_id" id="edit_id">
      <div class="mb-3">
        <label class="form-label">Job Title</label>
        <input type="text" name="title" id="edit_title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" id="edit_description" class="form-control" rows="4" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Replace Job Description File (optional)</label>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
      </div>
      <button type="submit" class="btn btn-success">Update Vacancy</button>
      <button type="button" class="btn btn-secondary" onclick="document.getElementById('editForm').style.display='none';">Cancel</button>
    </form>
  </div>

<script>
function fillEditForm(id, title, description) {
  document.getElementById('editForm').style.display = 'block';
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_title').value = title;
  document.getElementById('edit_description').value = description;
  window.scrollTo(0, document.getElementById('editForm').offsetTop);
}
</script>

</body>
</html>
