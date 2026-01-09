<?php
include 'db.php';
session_start();

if (!isset($_SESSION['admin_name'])) {
    header('Location: adminlogin.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $application_id = intval($_POST['application_id']);
    $action = $_POST['action'];

    if ($action == 'Approved') {
        $status_id = 2; // Approved

        // Update application status
        $update = "UPDATE adoptionapplications SET status_id = $status_id WHERE application_id = $application_id";
        mysqli_query($conn, $update);

        // Get pet_id from this application
        $result = mysqli_query($conn, "SELECT pet_id FROM adoptionapplications WHERE application_id = $application_id");
        $row = mysqli_fetch_assoc($result);
        $pet_id = $row['pet_id'];

        // Set pet status to 'adopted'
        mysqli_query($conn, "UPDATE pets SET pet_status = 'adopted' WHERE pet_id = $pet_id");

        // Optional: Reject all other pending applications for the same pet
        mysqli_query($conn, "UPDATE adoptionapplications SET status_id = 3 WHERE pet_id = $pet_id AND application_id != $application_id AND status_id = 1");

        header("Location: appointment.php?application_id=$application_id");
        exit();

    } elseif ($action == 'Rejected') {
        $status_id = 3; // Rejected
        $update = "UPDATE adoptionapplications SET status_id = $status_id WHERE application_id = $application_id";
        mysqli_query($conn, $update);
        header('Location: manage_applications.php');
        exit();
    }
}
?>
