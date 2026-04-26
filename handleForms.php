<?php 
require_once 'dbConfig.php'; 
require_once 'models.php';

if (isset($_POST['insertBtn'])) {
    if (insertNewApplicant($pdo, $_POST['fName'], $_POST['lName'], $_POST['email'], $_POST['spec'], $_POST['exp'], $_POST['link'])) {
        header("Location: ../index.php");
    }
}

if (isset($_POST['editBtn'])) {
    if (updateApplicant($pdo, $_GET['id'], $_POST['fName'], $_POST['lName'], $_POST['email'], $_POST['spec'], $_POST['exp'], $_POST['link'])) {
        header("Location: ../index.php");
    }
}

if (isset($_POST['deleteBtn'])) {
    if (deleteApplicant($pdo, $_GET['id'])) {
        header("Location: ../index.php");
    }
}
?>