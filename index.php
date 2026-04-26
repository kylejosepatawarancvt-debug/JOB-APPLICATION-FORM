<?php require_once 'core/dbConfig.php'; require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Software Engineer Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; }
        .sidebar { background: #1a1c20; min-height: 100vh; color: white; padding: 2rem 1rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 8px 24px rgba(149, 157, 165, 0.2); }
        .badge-spec { background-color: #e3e6f0; color: #4e73df; font-weight: 600; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 sidebar">
            <h3 class="mb-4 text-center"><i class="bi bi-code-slash me-2"></i>DevHire</h3>
            <form action="core/handleForms.php" method="POST">
                <div class="mb-3"><label class="form-label small">First Name</label><input type="text" name="fName" class="form-control form-control-sm" required></div>
                <div class="mb-3"><label class="form-label small">Last Name</label><input type="text" name="lName" class="form-control form-control-sm" required></div>
                <div class="mb-3"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" required></div>
                <div class="mb-3"><label class="form-label small">Specialization</label><input type="text" name="spec" class="form-control form-control-sm"></div>
                <div class="mb-3"><label class="form-label small">Experience (Years)</label><input type="number" name="exp" class="form-control form-control-sm"></div>
                <div class="mb-4"><label class="form-label small">Portfolio Link</label><input type="url" name="link" class="form-control form-control-sm"></div>
                <button type="submit" name="insertBtn" class="btn btn-primary w-100">Register Applicant</button>
            </form>
        </div>
        <div class="col-lg-9 p-5">
            <h1 class="h3 mb-4">Job Application Dashboard</h1>
            <div class="card p-4">
                <table class="table table-borderless align-middle">
                    <thead>
                        <tr>
                            <th>APPLICANT NAME</th>
                            <th>CONTACT</th>
                            <th>SPECIALIZATION</th>
                            <th>EXP</th>
                            <th>PORTFOLIO</th>
                            <th class="text-center">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $all = getAllApplicants($pdo); ?>
                        <?php if($all): foreach ($all as $row): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td><div class="fw-bold"><?php echo $row['first_name'] . " " . $row['last_name']; ?></div></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><span class="badge badge-spec"><?php echo $row['specialization']; ?></span></td>
                            <td><?php echo $row['years_experience']; ?>y</td>
                            <td><a href="<?php echo $row['portfolio_link']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm text-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm text-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>