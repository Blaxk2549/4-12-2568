<?php
require_once 'auth_check.php';
require_once 'db.php';

// Fetch devices
try {
    $stmt = $pdo->query("SELECT * FROM network_devices ORDER BY updated_at DESC");
    $devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stats = ['Online' => 0, 'Offline' => 0, 'Maintenance' => 0];
    foreach ($devices as $d) {
        if (isset($stats[$d['status']]))
            $stats[$d['status']]++;
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NIS Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="premium.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container pb-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h1 class="fw-bold mb-1">Network Overview</h1>
                <p class="text-muted mb-0">Real-time monitoring and inventory management</p>
            </div>
            <?php if (isAdmin()): ?>
                <a href="device_add.php" class="btn btn-premium">
                    <i class="bi bi-plus-lg me-2"></i> Add New Device
                </a>
            <?php endif; ?>
        </div>

        <!-- Stats & Charts -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div
                            class="glass-card p-4 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                <i class="bi bi-wifi fs-1 text-success"></i>
                            </div>
                            <div>
                                <p class="text-muted fw-medium mb-1">Online Devices</p>
                                <h2 class="fw-bold text-success mb-0"><?php echo $stats['Online']; ?></h2>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success"
                                        style="width: <?php echo count($devices) > 0 ? ($stats['Online'] / count($devices)) * 100 : 0; ?>%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div
                            class="glass-card p-4 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                <i class="bi bi-wifi-off fs-1 text-danger"></i>
                            </div>
                            <div>
                                <p class="text-muted fw-medium mb-1">Offline Devices</p>
                                <h2 class="fw-bold text-danger mb-0"><?php echo $stats['Offline']; ?></h2>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-danger"
                                        style="width: <?php echo count($devices) > 0 ? ($stats['Offline'] / count($devices)) * 100 : 0; ?>%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div
                            class="glass-card p-4 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                <i class="bi bi-tools fs-1 text-warning"></i>
                            </div>
                            <div>
                                <p class="text-muted fw-medium mb-1">Maintenance</p>
                                <h2 class="fw-bold text-warning mb-0"><?php echo $stats['Maintenance']; ?></h2>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-warning"
                                        style="width: <?php echo count($devices) > 0 ? ($stats['Maintenance'] / count($devices)) * 100 : 0; ?>%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Chart -->
                    <div class="col-12">
                        <div class="glass-card p-4">
                            <h5 class="fw-bold mb-4">Traffic Analysis (Simulated)</h5>
                            <canvas id="trafficChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Panel -->
            <div class="col-lg-4">
                <div class="glass-card p-4 h-100">
                    <h5 class="fw-bold mb-4">Device Distribution</h5>
                    <canvas id="deviceChart"></canvas>
                    <div class="mt-4">
                        <div
                            class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3 bg-white shadow-sm">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded p-2"><i
                                        class="bi bi-router"></i></div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Routers</h6>
                                    <small class="text-muted">Core Infrastructure</small>
                                </div>
                            </div>
                            <span class="fw-bold">2</span>
                        </div>
                        <div
                            class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3 bg-white shadow-sm">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 text-info rounded p-2"><i
                                        class="bi bi-hdd-network"></i></div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Switches</h6>
                                    <small class="text-muted">Distribution Layer</small>
                                </div>
                            </div>
                            <span class="fw-bold">3</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Table -->
        <h4 class="fw-bold mb-3">Device Inventory</h4>
        <div class="table-responsive">
            <table class="table table-premium w-100">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Device Name</th>
                        <th>IP Address</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Last Update</th>
                        <?php if (isAdmin()): ?>
                            <th class="text-end">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($devices as $d): ?>
                        <tr>
                            <td>
                                <?php
                                $statusClass = 'status-online';
                                if ($d['status'] == 'Offline')
                                    $statusClass = 'status-offline';
                                if ($d['status'] == 'Maintenance')
                                    $statusClass = 'status-maint';
                                ?>
                                <div class="d-flex align-items-center fw-bold" style="font-size: 0.9rem;">
                                    <span class="status-dot <?php echo $statusClass; ?>"></span>
                                    <?php echo $d['status']; ?>
                                </div>
                            </td>
                            <td class="fw-bold text-primary"><?php echo htmlspecialchars($d['device_name']); ?></td>
                            <td class="font-monospace text-muted"><?php echo htmlspecialchars($d['ip_address']); ?></td>
                            <td><span
                                    class="badge bg-light text-dark border"><?php echo htmlspecialchars($d['device_type']); ?></span>
                            </td>
                            <td class="text-muted"><i
                                    class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($d['location']); ?></td>
                            <td class="text-muted small"><?php echo date('M d, H:i', strtotime($d['updated_at'])); ?></td>
                            <?php if (isAdmin()): ?>
                                <td class="text-end">
                                    <a href="device_edit.php?id=<?php echo $d['id']; ?>"
                                        class="btn btn-sm btn-light text-primary shadow-sm rounded-circle"
                                        style="width: 32px; height: 32px;"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="device_delete.php?id=<?php echo $d['id']; ?>"
                                        class="btn btn-sm btn-light text-danger shadow-sm rounded-circle"
                                        style="width: 32px; height: 32px;" onclick="return confirm('Delete?');"><i
                                            class="bi bi-trash-fill"></i></a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Traffic Chart
        const ctx = document.getElementById('trafficChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
                datasets: [{
                    label: 'Network Traffic (Mbps)',
                    data: [120, 80, 450, 980, 850, 300],
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
            }
        });

        // Device Chart
        const ctx2 = document.getElementById('deviceChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Online', 'Offline', 'Maintenance'],
                datasets: [{
                    data: [<?php echo $stats['Online']; ?>, <?php echo $stats['Offline']; ?>, <?php echo $stats['Maintenance']; ?>],
                    backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '70%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>