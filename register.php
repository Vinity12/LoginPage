<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="css/login.css">
    <title>Register Page</title>
    <?php
    session_start();
    $_SESSION['fails'] = 0;

    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $db = "rpl";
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
            <h1 class="h1 mb-4 text-center text-white">Register</h1>
            <div class="mb-3">
                <label for="name" class="form-label fw-medium text-light">Name</label>
                <input placeholder="Enter your username" type="text" class="form-control glass-input-dark" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label fw-medium text-light">Username</label>
                <input placeholder="Enter your username" type="text" class="form-control glass-input-dark" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-medium text-light">Password</label>
                <input placeholder="Enter your password" type="password" class="form-control glass-input-dark" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label fw-medium text-light">Gender</label>
                <select class="form-control glass-input-dark glass-select-dark" id="gender" name="gender" required>
                    <option selected disabled>Select your gender</option>
                    <option value="0">Male</option>
                    <option value="1">Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label fw-medium text-light">Date Of Birth</label>
                <input placeholder="Enter your date of birth" type="date" class="form-control glass-input-dark" id="date" name="date" required>
            </div>
            <div class="mb-3">
                <label for="pnumber" class="form-label fw-medium text-light">Phone Number</label>
                <input placeholder="Enter your phone number" type="text" class="form-control glass-input-dark" id="pnumber" name="pnumber" required>
            </div>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
                $name = $_POST["name"];
                $user = $_POST["username"];
                $userPass = $_POST["password"];
                $gender = $_POST["gender"];
                $dateOfBirth = $_POST["date"];
                $phoneNumber = $_POST["pnumber"];

                $conn = new mysqli($host, $username, $password, $db);

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql = "INSERT INTO account (nama, username, password, gender, date_of_birth, phone_number) VALUES ('$name', '$user', '$userPass', '$gender', '$dateOfBirth', '$phoneNumber')";
                $result = $conn->query($sql);

                if ($result === True) {
                    header("Location: index.php");
                    exit();
                } else {
                    echo "<p class='text-danger'>Unable to prepare registration query</p>";
                }

                $conn->close();
            }
            ?>
            <button type="submit" class="btn btn-glass w-100 py-2 rounded-3 fw-medium">Create Account</button>
        </form>
        <cite class="my-3 text-white">Already have an account? <a href="index.php" class="text-decoration-underline text-info">Login here</a></cite>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>