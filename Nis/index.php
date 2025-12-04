<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NIS Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="premium.css">
    <style>
        .login-bg {
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
        }

        .c1 {
            width: 300px;
            height: 300px;
            top: -50px;
            left: -50px;
        }

        .c2 {
            width: 400px;
            height: 400px;
            bottom: -100px;
            right: -100px;
        }
    </style>
</head>

<body>

    <div class="login-bg">
        <div class="circle c1"></div>
        <div class="circle c2"></div>

        <div class="glass-card p-5 shadow-lg position-relative"
            style="width: 100%; max-width: 450px; background: rgba(255,255,255,0.9);">
            <div class="text-center mb-5">
                <div class="floating-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-glow"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-hdd-network fs-1"></i>
                </div>
                <h2 class="fw-bold text-dark">Welcome Back</h2>
                <p class="text-muted">Enter your credentials to access NIS</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger rounded-4 border-0 bg-danger bg-opacity-10 text-danger mb-4">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="login_action.php" method="POST">
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary text-uppercase small"
                        style="letter-spacing: 1px;">Username</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light rounded-start-4 ps-3"><i
                                class="bi bi-person text-primary"></i></span>
                        <input type="text" name="username" class="form-control border-0 bg-light py-3 rounded-end-4"
                            placeholder="admin" required>
                    </div>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-bold text-secondary text-uppercase small"
                        style="letter-spacing: 1px;">Password</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light rounded-start-4 ps-3"><i
                                class="bi bi-lock text-primary"></i></span>
                        <input type="password" name="password" class="form-control border-0 bg-light py-3 rounded-end-4"
                            placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-premium w-100 py-3 rounded-4 shadow-lg">
                    Sign In <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>
        </div>
    </div>

</body>

</html>