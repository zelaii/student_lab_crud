<?php require_once 'db_connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Add Student</h2>
<form method="POST">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control" required>
    </div>
    <button type="submit" name="save" class="btn btn-primary">Save</button>
    <a href="select.php" class="btn btn-secondary">View Students</a>
</form>

<?php
if (isset($_POST['save'])) {
    $stmt = $pdo->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
    if ($stmt->execute([$_POST['name'], $_POST['email'], $_POST['course']])) {
        echo "<div class='alert alert-success mt-3'>Student added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error adding student.</div>";
    }
}
?>

</body>
</html>
