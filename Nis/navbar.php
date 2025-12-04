<nav class="navbar navbar-expand-lg navbar-glass sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="dashboard.php">
            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center"
                style="width: 40px; height: 40px; box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);">
                <i class="bi bi-hdd-network"></i>
            </div>
            <span
                style="background: linear-gradient(to right, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">NIS
                Premium</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto ms-lg-5">
                <li class="nav-item">
                    <a class="nav-link active px-3" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="#">Reports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="#">Settings</a>
                </li>
            </ul>
            <ul class="navbar-nav align-items-center gap-3">
                <li class="nav-item">
                    <a href="#" class="btn btn-light rounded-circle shadow-sm position-relative"
                        style="width: 40px; height: 40px; padding: 0; display: grid; place-items: center;">
                        <i class="bi bi-bell text-secondary"></i>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 p-0" href="#"
                        data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['fullname']); ?>&background=random"
                            class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
                        <div class="d-none d-lg-block text-start lh-1">
                            <div class="fw-bold text-dark small"><?php echo htmlspecialchars($_SESSION['fullname']); ?>
                            </div>
                            <small class="text-muted"
                                style="font-size: 0.7rem;"><?php echo strtoupper(htmlspecialchars($_SESSION['role'])); ?></small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 rounded-4 overflow-hidden p-0">
                        <li><a class="dropdown-item py-2 px-4" href="#"><i class="bi bi-person me-2"></i> Profile</a>
                        </li>
                        <li><a class="dropdown-item py-2 px-4" href="#"><i class="bi bi-gear me-2"></i> Preferences</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider m-0">
                        </li>
                        <li><a class="dropdown-item py-2 px-4 text-danger bg-light" href="logout.php"><i
                                    class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>