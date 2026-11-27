<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="css/login.css">
    <title>Login Page</title>
    <?php
    session_start();

    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $db = "rpl";

    if (!isset($_SESSION['fails'])) {
        $_SESSION['fails'] = 0;
    }
    ?>
</head>
<body data-bs-theme="dark">
    <iframe 
        src="https://backgrounds.supply/gradient-lab/embed#s=eyJtIjoiYXVyYSIsImMiOlsiIzJhMWE1ZSIsIiM1NjA2ZmYiLCIjYjA2YWIzIiwiI2ZlODk4OSIsIiNmZmQ5YzAiLCIjMDAwMDAwIiwiIzAwMDAwMCIsIiMwMDAwMDAiXSwibyI6W1swLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdLFswLDBdXSwibiI6NSwiYiI6MS4wNSwiayI6MS4wMiwicyI6MS4wNSwiZyI6MC4wMTQsInAiOnsidV9mcmVxIjoyLjQsInVfc3RyZW5ndGgiOjEuMiwidV9zaGVlbiI6MC41LCJ1X2FuZ2xlIjo0NSwidV9zcGVlZCI6MC4xOH19"
        class="position-fixed top-0 start-0 w-100 h-100 z-n1 border-0"
        loading="lazy" 
        allow="fullscreen" 
        title="Gradient by Backgrounds Supply">
    </iframe>

    <div class="vh-100 w-100 d-flex flex-column justify-content-center align-items-center p-3">
        <form method="post" class="panel col-12 col-sm-8 col-md-5 col-lg-4 p-4 p-md-5 bg-glass-dark">
            <h1 class="h1 mb-4 text-center text-white">Login</h1>
            <div class="mb-3">
                <label for="username" class="form-label fw-medium text-light">Username</label>
                <input placeholder="Enter your username" type="text" class="form-control glass-input-dark" id="username" name="username" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-medium text-light">Password</label>
                <input placeholder="Enter your password" type="password" class="form-control glass-input-dark" id="password" name="password" required>
            </div>
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                    $user = $_POST["username"];
                    $userPass = $_POST["password"];

                    $conn = new mysqli($host, $username, $password, $db);

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $sql = "SELECT * FROM account WHERE username = '$user' AND password = '$userPass';";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $_SESSION['fails'] = 0;
                        $_SESSION['username'] = $user;
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        $_SESSION['fails']++;
                        echo '<p class="text-danger">Invalid username or password</p>';
                        if ($_SESSION['fails'] >= 3) {
                            echo '<p class="text-gray">Forgot your password? <a href="forgot_password.php" class="text-decoration-underline">Click here</a></p>';
                        }
                    }

                    $conn->close();
                } else {
                    echo '<p class="text-gray">Please enter your username and password.</p>';
                }
                ?>
            <button type="submit" class="btn btn-glass w-100 py-2 rounded-3 fw-medium">Sign in</button>
        </form>
        <cite class="my-3 text-white">Does not have an account? <a href="register.php" class="text-decoration-underline text-info">Register here</a></cite>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>