<?php
session_start();
// 1. ระบบป้องกัน: ต้องเป็น Shipper เท่านั้น
if (!isset($_SESSION['user_id']) || $_SESSION['status'] != 'shipper') {
    header("Location: login.php");
    exit();
}

include_once 'connect.php';
$fullname = $_SESSION['fullname'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipper Panel - Warp Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* ธีมหลัก */
        body {
            background-color: #1a1a1a; 
            color: #f0f0f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
        }

        /* สีประจำตำแหน่ง Shipper (Cyan/Turquoise) */
        .color-accent { color: #00e5ff !important; }
        .text-warning-custom { color: #ffc107 !important; }
        
        /* Navbar */
        .navbar-glass {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 229, 255, 0.3);
        }

        /* Stat Cards */
        .stat-card {
            background: #2c2c2c;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            transition: transform 0.2s;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); border-color: #00e5ff; }
        .stat-card h3 { font-size: 2.5rem; font-weight: bold; margin: 0; color: #fff; }
        .stat-card p { color: #aaa; margin: 0; text-transform: uppercase; font-size: 0.85rem; }
        .stat-icon {
            font-size: 3rem; color: #00e5ff; opacity: 0.1;
            position: absolute; right: 15px; top: 15px;
        }

        /* Table */
        .table-dark-custom { background-color: #2c2c2c; border-radius: 10px; overflow: hidden; }
        .table-dark-custom th { background-color: #333; color: #00e5ff; border-bottom: 2px solid #444; }
        .table-dark-custom td { border-bottom: 1px solid #444; color: #ddd; vertical-align: middle; }

        /* Button */
        .btn-action {
            background: linear-gradient(45deg, #00e5ff, #0097a7);
            color: #000; font-weight: bold; border: none;
        }
        .btn-action:hover { background: linear-gradient(45deg, #0097a7, #006064); color: #fff; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-truck-fast color-accent"></i> Warp<span class="color-accent">Shipper</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#"><i class="fas fa-clipboard-list"></i> งานวันนี้</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-history"></i> ประวัติการส่ง</a></li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <span class="text-white-50 me-3 d-none d-sm-block">
                        ผู้ส่ง: <span class="text-white"><?php echo htmlspecialchars($fullname); ?></span>
                    </span>
                    <a href="logout.php" class="btn btn-outline-info btn-sm">ออกจากระบบ</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <div class="row mb-4 align-items-end">
            <div class="col-md-8">
                <h2 class="fw-bold text-white">แผงควบคุมการจัดส่ง</h2>
                <p class="text-white-50">จัดการงานส่งของและอัปเดตสถานะ Real-time</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="badge bg-dark border border-info p-2">
                    <i class="fas fa-calendar-day color-accent"></i> วันนี้: <?php echo date('d/m/Y'); ?>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <p>งานทั้งหมด</p>
                    <h3>0</h3>
                    <i class="fas fa-boxes stat-icon"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card" style="border-left: 4px solid #ffc107;">
                    <p class="text-warning-custom">ค้างส่ง (Pending)</p>
                    <h3 class="text-warning-custom">0</h3>
                    <i class="fas fa-clock stat-icon text-warning-custom" style="opacity: 0.2;"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card" style="border-left: 4px solid #28a745;">
                    <p class="text-success">สำเร็จแล้ว</p>
                    <h3 class="text-success">0</h3>
                    <i class="fas fa-check-circle stat-icon text-success" style="opacity: 0.2;"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <p>ค่าเที่ยววิ่ง</p>
                    <h3>฿0</h3>
                    <i class="fas fa-wallet stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white"><i class="fas fa-map-marker-alt color-accent me-2"></i> รายการที่ต้องจัดส่ง</h5>
                <button class="btn btn-sm btn-outline-info">รีเฟรช</button>
            </div>
            <div class="table-responsive">
                <table class="table table-dark table-hover table-dark-custom mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Job ID</th>
                            <th>ผู้รับปลายทาง</th>
                            <th>ที่อยู่ / เบอร์โทร</th>
                            <th>สถานะ</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i><br>
                                ยังไม่มีงานจัดส่งในขณะนี้
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>