<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="css/dashboard.css">
    <title>Dashboard</title>
    <?php
    session_start();
    $username = $_SESSION['username'] ?? 'User';
    ?>
</head>
<body data-bs-theme="dark" class="d-flex flex-column min-vh-100">
    <iframe
        src="https://backgrounds.supply/gradient-lab/embed#s=eyJtIjoiYXVyYSIsImMiOlsiIzJhMWE1ZSIsIiM1NjA2ZmYiLCIjYjA2YWIzIiwiI2ZlODk4OSIsIiNmZmQ5YzAiLCIjMDAwMDAwIiwiIzAwMDAwMCIsIiMwMDAwMDAiXSwibyI6W1swLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdXSwibiI6NSwiYiI6MS4wNSwiayI6MS4wMiwicyI6MS4wNSwiZyI6MC4wMTQsInAiOnsidV9mcmVxIjoyLjQsInVfc3RyZW5ndGgiOjEuMiwidV9zaGVlbiI6MC41LCJ1X2FuZ2xlIjo0NSwidV9zcGVlZCI6MC4xOH19"
        class="position-fixed top-0 start-0 w-100 h-100 z-n1 border-0"
        loading="lazy"
        allow="fullscreen"
        title="Gradient by Backgrounds Supply">
    </iframe>

    <nav class="navbar navbar-glass-dark navbar-expand-lg sticky-top border-bottom border-light border-opacity-10 px-3 px-md-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold text-white" href="dashboard.php">Dashboard</a>
            <div class="d-flex align-items-center gap-3">
                <a href="index.php" class="btn btn-sm btn-glass rounded-2">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container my-auto p-5 bg-glass-dark">
        <div class="mb-4">
            <h1 class="h2 text-white mb-1">Welcome back, <?php echo htmlspecialchars($username); ?></h1>
            <p class="text-gray mb-0">Placeholder Dashboard Content</p>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-md-4">
                <div class="p-4 bg-glass-dark h-100">
                    <div class="text-secondary small mb-1">Account Status</div>
                    <div class="h4 text-white mb-0">Active</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-4 bg-glass-dark h-100">
                    <div class="text-secondary small mb-1">Failed Login Attempts</div>
                    <div class="h4 text-white mb-0"><?php echo (int) ($_SESSION['fails'] ?? 0); ?></div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-4 bg-glass-dark h-100">
                    <div class="text-secondary small mb-1">Session State</div>
                    <div class="h4 text-white mb-0">Verified</div>
                </div>
            </div>
        </div>

        <div class="p-4 bg-glass-dark">
            <h2 class="h5 text-white mb-3">Quick Actions</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="index.php" class="btn btn-glass rounded-2">Back to Login</a>
                <a href="register.php" class="btn btn-glass rounded-2">Register Another Account</a>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>