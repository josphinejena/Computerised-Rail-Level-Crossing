<?php
session_start(); // VERY IMPORTANT - add to the TOP of EVERY page that needs authentication

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");  // Redirect to login if not logged in
    exit();
}

// Determine if the user is an admin
$isAdmin = false;
if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == 1) {
    $isAdmin = true;
}

// Database configuration (Replace with your actual credentials)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "railway_control_db";

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the latest train log
$trainLogQuery = "SELECT * FROM train_logs ORDER BY id DESC LIMIT 1"; // Assume 'id' is the primary key
$trainLogResult = $conn->query($trainLogQuery);
$trainLog = $trainLogResult->fetch_assoc();

// Fetch the latest gate status
$gateStatusQuery = "SELECT * FROM gate_status ORDER BY id DESC LIMIT 1";
$gateStatusResult = $conn->query($gateStatusQuery);
$gateStatus = $gateStatusResult->fetch_assoc();

// Fetch the latest LED status
$ledStatusQuery = "SELECT * FROM led_status ORDER BY id DESC LIMIT 1";
$ledStatusResult = $conn->query($ledStatusQuery);
$ledStatus = $ledStatusResult->fetch_assoc();

// Fetch the latest buzzer status
$buzzerStatusQuery = "SELECT * FROM buzzer_status ORDER BY id DESC LIMIT 1";
$buzzerStatusResult = $conn->query($buzzerStatusQuery);
$buzzerStatus = $buzzerStatusResult->fetch_assoc();

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Computerized Traffic Control At Railway Crossing Project</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg sticky-top p-0" style="background: linear-gradient(45deg, #0C2D48, #2E8BC0);">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-white">Computerized Traffic Control</h2>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto p-4 p-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'junctioncontrol.php') ? 'active' : ''; ?>" href="junctioncontrol.php">Junction Control</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'trainlog.php') ? 'active' : ''; ?>" href="trainlog.php">Train Log</a>
                </li>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" href="#">
                            <?php echo $_SESSION['username'] ?? 'User'; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="changepassword.php"><i class="fa-solid fa-lock"></i> Change Password</a></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'active' : ''; ?>" href="login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <!-- Navbar End -->




    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="mb-4">Login</h1>
            </div>
        </div>
    </div>
    <!-- Service End -->
    <?php


    // Redirect if not logged in
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }

    $change_password_error = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      require_once "changepassword_process.php";
    }
    ?>

    <head>
        <meta charset="utf-8">
        <title>Change Password - Computerized Traffic Control</title>
        <link href="css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <h2 class="mt-5 mb-3">Change Password</h2>
                    <?php if (!empty($change_password_error)): ?>
                        <div class="alert alert-danger"><?php echo $change_password_error; ?></div>
                    <?php endif; ?>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password:</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password:</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_new_password" class="form-label">Confirm New Password:</label>
                            <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    <style>
    .card:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    .card-header {
        font-size: 1.2rem;
    }
    .display-4 {
        font-size: 2.5rem;
    }

    .navbar {
    transition: background-color 0.3s ease;
}

.navbar .nav-link {
    color: #fff !important;
    transition: color 0.3s ease;
}

.navbar .nav-link:hover {
    color: #ffcc00 !important; /* Gold color on hover */
}

.navbar .active {
    font-weight: bold;
    border-bottom: 2px solid #ffcc00; /* Gold underline for active link */
}

.dropdown-menu {
    background-color: #007bff; /* Blue Color */
}

.dropdown-item {
    color: #fff; /* White for dropdown items */
}

.dropdown-item:hover {
    background-color: #0056b3; /* Darker blue on hover for dropdowns */
}

@media (max-width: 991px) {
    .navbar-collapse {
        background-color: #007bff; /* Ensure mobile background matches */
    }
}
    </style>
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-body footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <span>Copyright &copy; 2025 Computerized Traffic Control At Railway Crossing</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <script>
    // AJAX function to fetch the latest data
    function fetchLatestData() {
        fetch('fetch_latest_data.php') // API endpoint to fetch data
            .then(response => response.json())
            .then(data => {
                document.getElementById('speed').innerText = data.speed + ' m/s';
                document.getElementById('gateStatus').innerText = data.gateStatus;
                document.getElementById('redLED').innerText = data.redLED;
                document.getElementById('greenLED').innerText = data.greenLED;
                document.getElementById('buzzerStatus').innerText = data.buzzerState;
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    // Call fetch function every 2 seconds
    setInterval(fetchLatestData, 20); // Updates every 2 seconds

    // Initial call to populate the data immediately when page loads
    fetchLatestData();
    </script>

</body>
</html>
