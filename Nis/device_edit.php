<?php
require_once 'auth_check.php';
require_once 'db.php';
requireAdmin();

$error = '';
$success = '';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing data
try {
    $stmt = $pdo->prepare("SELECT * FROM network_devices WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $device = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$device) {
        $_SESSION['error'] = "Device not found.";
        header("Location: dashboard.php");
        exit();
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ... (Keep existing logic)
    $device_name = trim($_POST['device_name']);
    $ip_address = trim($_POST['ip_address']);
    $mac_address = trim($_POST['mac_address']);
    $device_type = trim($_POST['device_type']);
    $location = trim($_POST['location']);
    $status = $_POST['status'];

    if (empty($device_name) || empty($ip_address) || empty($mac_address) || empty($device_type) || empty($location)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM network_devices WHERE ip_address = :ip_address AND id != :id");
        $stmt->execute([':ip_address' => $ip_address, ':id' => $id]);

        if ($stmt->rowCount() > 0) {
            $error = "IP Address already exists.";
        } else {
            try {
                $sql = "UPDATE network_devices SET 
                        device_name = :device_name, 
                        ip_address = :ip_address, 
                        mac_address = :mac_address, 
                        device_type = :device_type, 
                        location = :location, 
                        status = :status 
                        WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':device_name' => $device_name,
                    ':ip_address' => $ip_address,
                    ':mac_address' => $mac_address,
                    ':device_type' => $device_type,
                    ':location' => $location,
                    ':status' => $status,
                    ':id' => $id
                ]);
                $_SESSION['success'] = "Device updated successfully.";
                header("Location: dashboard.php");
                exit();
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Device - NIS Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="premium.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card p-5">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <h3 class="fw-bold mb-0">Edit Device</h3>
                        <a href="dashboard.php" class="btn btn-light rounded-circle shadow-sm"><i
                                class="bi bi-x-lg"></i></a>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-4 border-0 bg-danger bg-opacity-10 text-danger mb-4">
                            <?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Device
                                    Name</label>
                                <input type="text" name="device_name"
                                    class="form-control form-control-lg border-0 bg-white shadow-sm rounded-4"
                                    value="<?php echo htmlspecialchars($device['device_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">IP Address</label>
                                <input type="text" name="ip_address"
                                    class="form-control form-control-lg border-0 bg-white shadow-sm rounded-4 font-monospace"
                                    value="<?php echo htmlspecialchars($device['ip_address']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">MAC
                                    Address</label>
                                <input type="text" name="mac_address"
                                    class="form-control form-control-lg border-0 bg-white shadow-sm rounded-4 font-monospace"
                                    value="<?php echo htmlspecialchars($device['mac_address']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Type</label>
                                <input type="text" name="device_type"
                                    class="form-control form-control-lg border-0 bg-white shadow-sm rounded-4"
                                    value="<?php echo htmlspecialchars($device['device_type']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Status</label>
                                <select name="status"
                                    class="form-select form-select-lg border-0 bg-white shadow-sm rounded-4">
                                    <option value="Online" <?php if ($device['status'] == 'Online')
                                        echo 'selected'; ?>>
                                        Online</option>
                                    <option value="Offline" <?php if ($device['status'] == 'Offline')
                                        echo 'selected'; ?>>
                                        Offline</option>
                                    <option value="Maintenance" <?php if ($device['status'] == 'Maintenance')
                                        echo 'selected'; ?>>Maintenance</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Location</label>
                                <input type="text" name="location"
                                    class="form-control form-control-lg border-0 bg-white shadow-sm rounded-4"
                                    value="<?php echo htmlspecialchars($device['location']); ?>" required>
                            </div>
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn btn-premium w-100 py-3 rounded-4 shadow-lg">
                                    <i class="bi bi-check-lg me-2"></i> Update Device
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>