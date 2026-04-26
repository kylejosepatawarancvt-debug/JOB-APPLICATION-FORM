<?php require_once 'core/dbConfig.php'; require_once 'core/models.php'; 
$user = getApplicantByID($pdo, $_GET['id']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Applicant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container card p-4" style="max-width: 600px;">
        <h3>Edit Applicant Details</h3>
        <form action="core/handleForms.php?id=<?php echo $_GET['id']; ?>" method="POST">
            <div class="mb-3"><label class="form-label">First Name</label><input type="text" name="fName" class="form-control" value="<?php echo $user['first_name']; ?>"></div>
            <div class="mb-3"><label class="form-label">Last Name</label><input type="text" name="lName" class="form-control" value="<?php echo $user['last_name']; ?>"></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>"></div>
            <div class="mb-3"><label class="form-label">Specialization</label><input type="text" name="spec" class="form-control" value="<?php echo $user['specialization']; ?>"></div>
            <div class="mb-3"><label class="form-label">Experience</label><input type="number" name="exp" class="form-control" value="<?php echo $user['years_experience']; ?>"></div>
            <div class="mb-3"><label class="form-label">Portfolio</label><input type="text" name="link" class="form-control" value="<?php echo $user['portfolio_link']; ?>"></div>
            <button type="submit" name="editBtn" class="btn btn-success">Update Record</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>