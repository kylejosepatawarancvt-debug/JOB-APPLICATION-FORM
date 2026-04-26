<?php  
require_once 'dbConfig.php';

function insertNewApplicant($pdo, $fName, $lName, $email, $spec, $exp, $link) {
    $sql = "INSERT INTO software_engineer_applicants (first_name, last_name, email, specialization, years_experience, portfolio_link) VALUES (?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$fName, $lName, $email, $spec, $exp, $link]);
}

function getAllApplicants($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM software_engineer_applicants ORDER BY date_added DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getApplicantByID($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM software_engineer_applicants WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function updateApplicant($pdo, $id, $fName, $lName, $email, $spec, $exp, $link) {
    $sql = "UPDATE software_engineer_applicants SET first_name = ?, last_name = ?, email = ?, specialization = ?, years_experience = ?, portfolio_link = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$fName, $lName, $email, $spec, $exp, $link, $id]);
}

function deleteApplicant($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM software_engineer_applicants WHERE id = ?");
    return $stmt->execute([$id]);
}
?>