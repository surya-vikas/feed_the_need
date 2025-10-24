<?php
ob_start(); 
session_start(); // Add if not in connect.php
include("connect.php"); 

// Better session check
if(!isset($_SESSION['name']) || $_SESSION['name'] == ''){
    header("location:signin.php");
    exit();
}

// Check database connection
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Admin Dashboard Panel</title>
    <style>
        .chart-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .chart-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        .chart-box h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 18px;
            font-weight: 600;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 12px;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .stat-card.green {
            background: linear-gradient(135deg, #06C167 0%, #04934e 100%);
        }
        .stat-card.blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .stat-card.orange {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        .stat-card h4 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        .stat-card .stat-value {
            font-size: 32px;
            font-weight: bold;
        }
        .error-message {
            background: #fee;
            border: 1px solid #fcc;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            color: #c33;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo-name">
            <div class="logo-image"></div>
            <span class="logo_name">ADMIN</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="admin.php">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a></li>
                <li><a href="#">
                    <i class="uil uil-chart"></i>
                    <span class="link-name">Analytics</span>
                </a></li>
                <li><a href="donate.php">
                    <i class="uil uil-heart"></i>
                    <span class="link-name">Donates</span>
                </a></li>
                <li><a href="feedback.php">
                    <i class="uil uil-comments"></i>
                    <span class="link-name">Feedbacks</span>
                </a></li>
                <li><a href="adminprofile.php">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Profile</span>
                </a></li>
            </ul>
            <ul class="logout-mode">
                <li><a href="../logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>
                <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                        <span class="link-name">Dark Mode</span>
                    </a>
                    <div class="mode-toggle">
                        <span class="switch"></span>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <p class="logo">Food <b style="color: #06C167;">Donate</b></p>
            <p class="user"></p>
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-chart"></i>
                    <span class="text">Analytics Dashboard</span>
                </div>

                <!-- Main Stats -->
                <div class="boxes">
                    <div class="box box1">
                        <i class="uil uil-user"></i>
                        <span class="text">Total users</span>
                        <?php
                           $query = "SELECT count(*) as count FROM login";
                           $result = mysqli_query($connection, $query);
                           if($result) {
                               $row = mysqli_fetch_assoc($result);
                               echo "<span class=\"number\">".$row['count']."</span>";
                           } else {
                               echo "<span class=\"number\">0</span>";
                               echo "<div class='error-message'>Error: " . mysqli_error($connection) . "</div>";
                           }
                        ?>
                    </div>
                    <div class="box box2">
                        <i class="uil uil-comments"></i>
                        <span class="text">Feedbacks</span>
                        <?php
                           $query = "SELECT count(*) as count FROM user_feedback";
                           $result = mysqli_query($connection, $query);
                           if($result) {
                               $row = mysqli_fetch_assoc($result);
                               echo "<span class=\"number\">".$row['count']."</span>";
                           } else {
                               echo "<span class=\"number\">0</span>";
                           }
                        ?>
                    </div>
                    <div class="box box3">
                        <i class="uil uil-heart"></i>
                        <span class="text">Total donations</span>
                        <?php
                           $query = "SELECT count(*) as count FROM food_donations";
                           $result = mysqli_query($connection, $query);
                           $totalDonations = 0;
                           if($result) {
                               $row = mysqli_fetch_assoc($result);
                               $totalDonations = $row['count'];
                               echo "<span class=\"number\">".$totalDonations."</span>";
                           } else {
                               echo "<span class=\"number\">0</span>";
                           }
                        ?>
                    </div>
                </div>

                <!-- Additional Stats -->
                <div class="stats-grid">
                    <div class="stat-card green">
                        <h4>Active Donors</h4>
                        <div class="stat-value">
                            <?php
                                $query = "SELECT COUNT(DISTINCT phone) as count FROM food_donations";
                                $result = mysqli_query($connection, $query);
                                if($result) {
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['count'];
                                } else {
                                    echo "0";
                                }
                            ?>
                        </div>
                    </div>
                    <div class="stat-card blue">
                        <h4>Avg Donations/User</h4>
                        <div class="stat-value">
                            <?php
                                $donorsQuery = "SELECT COUNT(DISTINCT phone) as donors FROM food_donations";
                                $donorsResult = mysqli_query($connection, $donorsQuery);
                                if($donorsResult) {
                                    $donorsRow = mysqli_fetch_assoc($donorsResult);
                                    $donors = $donorsRow['donors'];
                                    echo $donors > 0 ? round($totalDonations / $donors, 1) : 0;
                                } else {
                                    echo "0";
                                }
                            ?>
                        </div>
                    </div>
                    <div class="stat-card orange">
                        <h4>Most Active Location</h4>
                        <div class="stat-value" style="font-size: 20px;">
                            <?php
                                $query = "SELECT location, COUNT(*) as count FROM food_donations GROUP BY location ORDER BY count DESC LIMIT 1";
                                $result = mysqli_query($connection, $query);
                                if($result && mysqli_num_rows($result) > 0) {
                                    $row = mysqli_fetch_assoc($result);
                                    echo ucfirst($row['location']);
                                } else {
                                    echo 'N/A';
                                }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Charts Grid -->
                <div class="chart-container">
                    <!-- Gender Distribution Bar Chart -->
                    <div class="chart-box">
                        <h3>User Gender Distribution</h3>
                        <canvas id="genderChart"></canvas>
                    </div>

                    <!-- Gender Pie Chart -->
                    <div class="chart-box">
                        <h3>Gender Demographics</h3>
                        <canvas id="genderPieChart"></canvas>
                    </div>

                    <!-- Location Donations Bar Chart -->
                    <div class="chart-box">
                        <h3>Donations by Location</h3>
                        <canvas id="locationChart"></canvas>
                    </div>

                    <!-- Location Pie Chart -->
                    <div class="chart-box">
                        <h3>Location Distribution</h3>
                        <canvas id="locationPieChart"></canvas>
                    </div>

                    <!-- Food Category Chart -->
                    <div class="chart-box">
                        <h3>Food Category Distribution</h3>
                        <canvas id="categoryChart"></canvas>
                    </div>

                    <!-- Top Donors Chart -->
                    <div class="chart-box">
                        <h3>Top 5 Donors</h3>
                        <canvas id="topDonorsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    <?php
        // Gender data with error handling
        $maleQuery = "SELECT count(*) as count FROM login WHERE gender='male'";
        $femaleQuery = "SELECT count(*) as count FROM login WHERE gender='female'";
        
        $maleResult = mysqli_query($connection, $maleQuery);
        $femaleResult = mysqli_query($connection, $femaleQuery);
        
        $maleCount = 0;
        $femaleCount = 0;
        
        if($maleResult) {
            $maleCount = mysqli_fetch_assoc($maleResult)['count'];
        }
        if($femaleResult) {
            $femaleCount = mysqli_fetch_assoc($femaleResult)['count'];
        }

        // Location data with error handling
        $maduraiQuery = "SELECT count(*) as count FROM food_donations WHERE location='madurai'";
        $chennaiQuery = "SELECT count(*) as count FROM food_donations WHERE location='chennai'";
        $coimbatoreQuery = "SELECT count(*) as count FROM food_donations WHERE location='coimbatore'";
        
        $maduraiResult = mysqli_query($connection, $maduraiQuery);
        $chennaiResult = mysqli_query($connection, $chennaiQuery);
        $coimbatoreResult = mysqli_query($connection, $coimbatoreQuery);
        
        $maduraiCount = $maduraiResult ? mysqli_fetch_assoc($maduraiResult)['count'] : 0;
        $chennaiCount = $chennaiResult ? mysqli_fetch_assoc($chennaiResult)['count'] : 0;
        $coimbatoreCount = $coimbatoreResult ? mysqli_fetch_assoc($coimbatoreResult)['count'] : 0;

        // Check if category column exists
        $checkColumn = mysqli_query($connection, "SHOW COLUMNS FROM food_donations LIKE 'category'");
        $categories = [];
        $categoryCounts = [];
        
        if($checkColumn && mysqli_num_rows($checkColumn) > 0) {
            $categoryQuery = "SELECT category, COUNT(*) as count FROM food_donations WHERE category IS NOT NULL AND category != '' GROUP BY category ORDER BY count DESC LIMIT 5";
            $categoryResult = mysqli_query($connection, $categoryQuery);
            
            if($categoryResult && mysqli_num_rows($categoryResult) > 0) {
                while($row = mysqli_fetch_assoc($categoryResult)) {
                    $categories[] = ucfirst($row['category']);
                    $categoryCounts[] = $row['count'];
                }
            }
        }
        
        // Default if no data
        if(empty($categories)) {
            $categories = ['No Data'];
            $categoryCounts = [0];
        }

        // Top donors data
        $topDonorsQuery = "SELECT name, COUNT(*) as donation_count FROM food_donations WHERE name IS NOT NULL AND name != '' GROUP BY name ORDER BY donation_count DESC LIMIT 5";
        $topDonorsResult = mysqli_query($connection, $topDonorsQuery);
        $donorNames = [];
        $donorCounts = [];
        
        if($topDonorsResult && mysqli_num_rows($topDonorsResult) > 0) {
            while($row = mysqli_fetch_assoc($topDonorsResult)) {
                $donorNames[] = $row['name'];
                $donorCounts[] = $row['donation_count'];
            }
        } else {
            $donorNames = ['No Data'];
            $donorCounts = [0];
        }
    ?>

    // Wrap charts in try-catch for error handling
    try {
        // Gender Bar Chart
        new Chart("genderChart", {
            type: "bar",
            data: {
                labels: ["Male", "Female"],
                datasets: [{
                    backgroundColor: ["#06C167", "#4facfe"],
                    data: [<?php echo $maleCount; ?>, <?php echo $femaleCount; ?>]
                }]
            },
            options: {
                legend: {display: false},
                scales: {
                    yAxes: [{ticks: {beginAtZero: true}}]
                }
            }
        });

        // Gender Pie Chart
        new Chart("genderPieChart", {
            type: "pie",
            data: {
                labels: ["Male", "Female"],
                datasets: [{
                    backgroundColor: ["#06C167", "#4facfe"],
                    data: [<?php echo $maleCount; ?>, <?php echo $femaleCount; ?>]
                }]
            },
            options: {
                legend: {display: true, position: 'bottom'}
            }
        });

        // Location Bar Chart
        new Chart("locationChart", {
            type: "bar",
            data: {
                labels: ["Madurai", "Chennai", "Coimbatore"],
                datasets: [{
                    backgroundColor: ["#06C167", "#4facfe", "#fa709a"],
                    data: [<?php echo $maduraiCount; ?>, <?php echo $chennaiCount; ?>, <?php echo $coimbatoreCount; ?>]
                }]
            },
            options: {
                legend: {display: false},
                scales: {
                    yAxes: [{ticks: {beginAtZero: true}}]
                }
            }
        });

        // Location Pie Chart
        new Chart("locationPieChart", {
            type: "doughnut",
            data: {
                labels: ["Madurai", "Chennai", "Coimbatore"],
                datasets: [{
                    backgroundColor: ["#06C167", "#4facfe", "#fa709a"],
                    data: [<?php echo $maduraiCount; ?>, <?php echo $chennaiCount; ?>, <?php echo $coimbatoreCount; ?>]
                }]
            },
            options: {
                legend: {display: true, position: 'bottom'}
            }
        });

        // Food Category Chart
        new Chart("categoryChart", {
            type: "polarArea",
            data: {
                labels: <?php echo json_encode($categories); ?>,
                datasets: [{
                    backgroundColor: ["#06C167", "#4facfe", "#fa709a", "#ffc107", "#9c27b0"],
                    data: <?php echo json_encode($categoryCounts); ?>
                }]
            },
            options: {
                legend: {display: true, position: 'bottom'}
            }
        });

        // Top Donors Chart - Using 'horizontalBar' for Chart.js 2.9.4
        new Chart("topDonorsChart", {
            type: "horizontalBar",
            data: {
                labels: <?php echo json_encode($donorNames); ?>,
                datasets: [{
                    label: "Number of Donations",
                    backgroundColor: "#06C167",
                    data: <?php echo json_encode($donorCounts); ?>
                }]
            },
            options: {
                legend: {display: false},
                scales: {
                    xAxes: [{ticks: {beginAtZero: true}}]
                }
            }
        });
    } catch(e) {
        console.error("Chart initialization error:", e);
    }
    </script>

    <script src="admin.js"></script>
</body>
</html>