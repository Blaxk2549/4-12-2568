<?php
require_once 'auth_check.php';
require_once 'db.php';

requireAdmin(); // Only admin can access

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM network_devices WHERE id = :id");
        $stmt->execute([':id' => $id]);

        $_SESSION['success'] = "Device deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting device: " . $e->getMessage();
    }
}

header("Location: dashboard.php");
exit();
?>