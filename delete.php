<?php require_once 'core/dbConfig.php'; require_once 'core/models.php'; 
$user = getApplicantByID($pdo, $_GET['id']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Applicant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container text-center card p-5" style="max-width: 500px; border: 2px solid red;">
        <h2 class="text-danger">Confirm Deletion</h2>
        <p>Are you sure you want to delete <strong><?php echo $user['first_name'] . " " . $user['last_name']; ?></strong>?</p>
        <form action="core/handleForms.php?id=<?php echo $_GET['id']; ?>" method="POST">
            <button type="submit" name="deleteBtn" class="btn btn-danger px-4">Yes, Delete</button>
            <a href="index.php" class="btn btn-secondary px-4">Cancel</a>
        </form>
    </div>
</body>
</html>