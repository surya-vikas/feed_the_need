<?php
include("login.php"); 

if($_SESSION['name']==''){
    header("location: signup.php");
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Profile - Feed The Need</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 1rem 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 28px;
            font-weight: 600;
            color: white;
            letter-spacing: 1px;
        }

        .logo b {
            color: #06C167;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            z-index: 1001;
        }

        .line {
            width: 25px;
            height: 3px;
            background-color: white;
            margin: 3px 0;
            transition: 0.3s;
        }

        .nav-bar ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-bar ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            padding: 8px 16px;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .nav-bar ul li a:hover,
        .nav-bar ul li a.active {
            background-color: #06C167;
            color: white;
        }

        .profile-banner {
            margin-top: 80px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 60px 5%;
            color: white;
            text-align: center;
        }

        .profile-banner h1 {
            font-size: 42px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .profile-banner p {
            font-size: 18px;
            opacity: 0.9;
        }

        .profile-container {
            max-width: 1200px;
            margin: -40px auto 60px;
            padding: 0 5%;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            margin-top: 20px;
        }

        .profile-card {
            background: white;
            border-radius: 10px;
            padding: 40px 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .profile-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 48px;
            color: white;
            font-weight: 600;
        }

        .profile-name {
            font-size: 24px;
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 5px;
        }

        .profile-email {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        .profile-info {
            text-align: left;
            margin: 25px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #555;
        }

        .info-value {
            color: #1e3c72;
            font-weight: 500;
        }

        .logout-btn {
            display: inline-block;
            background-color: #06C167;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .logout-btn:hover {
            background-color: #05a557;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(6, 193, 103, 0.3);
        }

        .donations-card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .donations-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .donations-header h2 {
            font-size: 28px;
            color: #1e3c72;
        }

        .donate-btn {
            background-color: #06C167;
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .donate-btn:hover {
            background-color: #05a557;
            transform: translateY(-2px);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .donations-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .donations-table thead {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
        }

        .donations-table th,
        .donations-table td {
            padding: 15px;
            text-align: left;
        }

        .donations-table th {
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .donations-table tbody tr {
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s ease;
        }

        .donations-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .donations-table td {
            color: #555;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-veg {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-nonveg {
            background-color: #f8d7da;
            color: #721c24;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        @media (max-width: 968px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .nav-bar {
                position: fixed;
                top: 0;
                right: -100%;
                width: 70%;
                height: 100vh;
                background-color: #1e3c72;
                transition: 0.3s;
                padding-top: 80px;
            }

            .nav-bar.active {
                right: 0;
            }

            .nav-bar ul {
                flex-direction: column;
                padding: 20px;
            }

            .profile-banner h1 {
                font-size: 28px;
            }

            .donations-header {
                flex-direction: column;
                gap: 15px;
            }

            .donations-table {
                font-size: 14px;
            }

            .donations-table th,
            .donations-table td {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">Feed The <b>Need</b></div>
            <div class="hamburger">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
            <nav class="nav-bar">
                <ul>
                    <li><a href="home.html" class="active">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="home.html#impact">Our Impact</a></li>
                    <li><a href="home.html#how-it-works">How It Works</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="profile.php" class="active">Donor Portal</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <script>
        const hamburger = document.querySelector(".hamburger");
        hamburger.onclick = function() {
            const navBar = document.querySelector(".nav-bar");
            navBar.classList.toggle("active");
        }
    </script>

    <section class="profile-banner">
        <h1>Welcome back, <?php echo $_SESSION['name']; ?>!</h1>
        <p>Thank you for making a difference in our community</p>
    </section>

    <div class="profile-container">
        <div class="profile-grid">
            <div class="profile-card">
                <div class="profile-icon">
                    <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo $_SESSION['name']; ?></div>
                <div class="profile-email"><?php echo $_SESSION['email']; ?></div>
                
                <div class="profile-info">
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value"><?php echo $_SESSION['email']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Gender</span>
                        <span class="info-value"><?php echo $_SESSION['gender']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Member Since</span>
                        <span class="info-value">2025</span>
                    </div>
                </div>

                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

            <div class="donations-card">
                <div class="donations-header">
                    <h2>Your Donation History</h2>
                    <a href="fooddonateform.php" class="donate-btn">+ New Donation</a>
                </div>

                <div class="table-wrapper">
                    <?php
                    $email = $_SESSION['email'];
                    $query = "SELECT * FROM food_donations WHERE email='$email' ORDER BY date DESC";
                    $result = mysqli_query($connection, $query);
                    
                    if($result && mysqli_num_rows($result) > 0) {
                    ?>
                        <table class="donations-table">
                            <thead>
                                <tr>
                                    <th>Food Item</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Date & Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while($row = mysqli_fetch_assoc($result)){
                                    $typeClass = strtolower($row['type']) == 'veg' ? 'badge-veg' : 'badge-nonveg';
                                    echo "<tr>
                                            <td><strong>".$row['food']."</strong></td>
                                            <td><span class='badge ".$typeClass."'>".ucfirst($row['type'])."</span></td>
                                            <td>".$row['category']."</td>
                                            <td>".$row['date']."</td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php
                    } else {
                    ?>
                        <div class="empty-state">
                            <i class="fa fa-heart-o"></i>
                            <p>You haven't made any donations yet.</p>
                            <a href="fooddonateform.php" class="donate-btn">Make Your First Donation</a>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>