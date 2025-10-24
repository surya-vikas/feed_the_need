<?php
session_start();
include "../connection.php"; // this file must create $connection
if(!isset($_SESSION['name']) || $_SESSION['name']==''){
    header("location:signin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Admin Dashboard Panel</title>
    <style>
        .filter-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 100%;
            overflow: hidden;
        }
        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            align-items: flex-end;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 14px;
        }
        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-filter {
            padding: 8px 20px;
            background: #06C167;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            white-space: nowrap;
        }
        .btn-filter:hover {
            background: #05a557;
        }
        .btn-reset {
            padding: 8px 20px;
            background: #666;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            white-space: nowrap;
        }
        .btn-reset:hover {
            background: #555;
        }
        .status-assigned {
            color: #06C167;
            font-weight: bold;
            display: inline-block;
        }
        .status-pending {
            color: #ff9800;
            font-weight: bold;
            display: inline-block;
        }
        
        /* Fixed assign form styling */
        .assign-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 180px;
        }
        .assign-form select {
            padding: 6px 8px;
            font-size: 13px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
        }
        .assign-form button {
            padding: 6px 12px;
            background: #06C167;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            white-space: nowrap;
            width: 100%;
        }
        .assign-form button:hover {
            background: #05a557;
        }
        
        /* Table responsive improvements */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        .table-wrapper {
            min-width: 100%;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        /* Make Action column wider */
        .table th:last-child,
        .table td:last-child {
            min-width: 200px;
            width: 200px;
        }
        
        /* Status column */
        .table th:nth-last-child(2),
        .table td:nth-last-child(2) {
            min-width: 150px;
        }
        
        @media (max-width: 768px) {
            .filter-row {
                grid-template-columns: 1fr;
            }
            .filter-buttons {
                width: 100%;
            }
            .btn-filter, .btn-reset {
                flex: 1;
            }
            
            /* Mobile table styling */
            .table thead {
                display: none;
            }
            
            .table tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 15px;
                background: white;
            }
            
            .table td {
                display: block;
                text-align: right;
                padding: 8px 0;
                border: none;
                position: relative;
                padding-left: 50%;
            }
            
            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                font-weight: bold;
                text-align: left;
            }
            
            .table td:last-child,
            .table td:nth-last-child(2) {
                min-width: auto;
                width: auto;
            }
            
            .assign-form {
                width: 100%;
                min-width: auto;
            }
        }
        
        .total-records {
            margin-top: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
            font-weight: 500;
        }
        
        .no-results {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 8px;
            color: #666;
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
                <li><a href="admin.php"><i class="uil uil-estate"></i><span class="link-name">Dashboard</span></a></li>
                <li><a href="analytics.php"><i class="uil uil-chart"></i><span class="link-name">Analytics</span></a></li>
                <li><a href="donate.php" class="active"><i class="uil uil-heart"></i><span class="link-name">Donates</span></a></li>
                <li><a href="feedback.php"><i class="uil uil-comments"></i><span class="link-name">Feedbacks</span></a></li>
                <li><a href="adminprofile.php"><i class="uil uil-user"></i><span class="link-name">Profile</span></a></li>
            </ul>
            
            <ul class="logout-mode">
                <li><a href="../logout.php"><i class="uil uil-signout"></i><span class="link-name">Logout</span></a></li>
                <li class="mode">
                    <a href="#"><i class="uil uil-moon"></i><span class="link-name">Dark Mode</span></a>
                    <div class="mode-toggle"><span class="switch"></span></div>
                </li>
            </ul>
        </div>
    </nav>
    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <p class="logo">Food <b style="color: #06C167;">Donate</b></p>
        </div>
        <br><br><br>
        <div class="activity">
            <div class="location">
                <?php
                // Display success/error messages
                if(isset($_SESSION['success'])) {
                    echo '<div class="alert alert-success">
                            <i class="fa fa-check-circle"></i> ' . htmlspecialchars($_SESSION['success']) . '
                          </div>';
                    unset($_SESSION['success']);
                }
                if(isset($_SESSION['error'])) {
                    echo '<div class="alert alert-error">
                            <i class="fa fa-exclamation-circle"></i> ' . htmlspecialchars($_SESSION['error']) . '
                          </div>';
                    unset($_SESSION['error']);
                }
                ?>
                <div class="filter-container">
                    <form method="post">
                        <div class="filter-row">
                            <div class="filter-group">
                                <label for="location">Location:</label>
                                <select id="location" name="location">
                                    <option value="">All Locations</option>
                                    <option value="chennai" <?php echo (isset($_POST['location']) && $_POST['location']=='chennai')?'selected':''; ?>>Chennai</option>
                                    <option value="madurai" <?php echo (isset($_POST['location']) && $_POST['location']=='madurai')?'selected':''; ?>>Madurai</option>
                                    <option value="coimbatore" <?php echo (isset($_POST['location']) && $_POST['location']=='coimbatore')?'selected':''; ?>>Coimbatore</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label for="category">Category:</label>
                                <select id="category" name="category">
                                    <option value="">All Categories</option>
                                    <option value="raw" <?php echo (isset($_POST['category']) && $_POST['category']=='raw')?'selected':''; ?>>Raw Food</option>
                                    <option value="cooked" <?php echo (isset($_POST['category']) && $_POST['category']=='cooked')?'selected':''; ?>>Cooked Food</option>
                                    <option value="packed" <?php echo (isset($_POST['category']) && $_POST['category']=='packed')?'selected':''; ?>>Packed Food</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label for="status">Status:</label>
                                <select id="status" name="status">
                                    <option value="">All Status</option>
                                    <option value="pending" <?php echo (isset($_POST['status']) && $_POST['status']=='pending')?'selected':''; ?>>Pending</option>
                                    <option value="assigned" <?php echo (isset($_POST['status']) && $_POST['status']=='assigned')?'selected':''; ?>>Assigned</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label for="date_from">Date From:</label>
                                <input type="date" id="date_from" name="date_from" value="<?php echo isset($_POST['date_from'])?$_POST['date_from']:''; ?>">
                            </div>
                            <div class="filter-group">
                                <label for="date_to">Date To:</label>
                                <input type="date" id="date_to" name="date_to" value="<?php echo isset($_POST['date_to'])?$_POST['date_to']:''; ?>">
                            </div>
                            <div class="filter-group">
                                <label>&nbsp;</label>
                                <div class="filter-buttons">
                                    <button type="submit" class="btn-filter">Apply Filters</button>
                                    <button type="button" class="btn-reset" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF']; ?>'">Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <?php
                if($_SERVER['REQUEST_METHOD'] == 'POST') {
                    // Build the query with filters
                    $conditions = [];
                    $params = [];
                    
                    if(!empty($_POST['location'])) {
                        $conditions[] = "location = ?";
                        $params[] = $_POST['location'];
                    }
                    
                    if(!empty($_POST['category'])) {
                        $conditions[] = "category = ?";
                        $params[] = $_POST['category'];
                    }
                    
                    if(!empty($_POST['status'])) {
                        if($_POST['status'] == 'pending') {
                            $conditions[] = "assigned_to IS NULL";
                        } else {
                            $conditions[] = "assigned_to IS NOT NULL";
                        }
                    }
                    
                    if(!empty($_POST['date_from'])) {
                        $conditions[] = "DATE(date) >= ?";
                        $params[] = $_POST['date_from'];
                    }
                    
                    if(!empty($_POST['date_to'])) {
                        $conditions[] = "DATE(date) <= ?";
                        $params[] = $_POST['date_to'];
                    }
                    
                    $sql = "SELECT fd.*, dp.name as partner_name 
                            FROM food_donations fd 
                            LEFT JOIN delivery_persons dp ON fd.assigned_to = dp.Did";
                    
                    if(!empty($conditions)) {
                        $sql .= " WHERE " . implode(" AND ", $conditions);
                    }
                    
                    $sql .= " ORDER BY fd.date DESC";
                    
                    // Prepare and execute
                    $stmt = mysqli_prepare($connection, $sql);
                    
                    if(!empty($params)) {
                        $types = str_repeat('s', count($params));
                        mysqli_stmt_bind_param($stmt, $types, ...$params);
                    }
                    
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    
                    if(!$result) { 
                        die("Query failed: " . mysqli_error($connection));
                    }
                    if(mysqli_num_rows($result) > 0) {
                        // Fetch delivery partners for assignment dropdown
                        $location_filter = !empty($_POST['location']) ? $_POST['location'] : '';
                        $partners_sql = "SELECT * FROM delivery_persons";
                        if($location_filter) {
                            $partners_sql .= " WHERE city = ?";
                            $partners_stmt = mysqli_prepare($connection, $partners_sql);
                            mysqli_stmt_bind_param($partners_stmt, 's', $location_filter);
                            mysqli_stmt_execute($partners_stmt);
                            $partners = mysqli_stmt_get_result($partners_stmt);
                        } else {
                            $partners = mysqli_query($connection, $partners_sql);
                        }
                        
                        $partnerList = [];
                        while($p = mysqli_fetch_assoc($partners)) {
                            $partnerList[] = $p;
                        }
                        echo "<div class=\"table-container\">";
                        echo "<div class=\"table-wrapper\">";
                        echo "<table class=\"table\"><thead>";
                        echo "<tr>
                                <th>Name</th>
                                <th>Food</th>
                                <th>Category</th>
                                <th>Phone No</th>
                                <th>Date/Time</th>
                                <th>Address</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Action</th>
                              </tr></thead><tbody>";
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td data-label=\"Name\">".$row['name']."</td>
                                    <td data-label=\"Food\">".$row['food']."</td>
                                    <td data-label=\"Category\">".$row['category']."</td>
                                    <td data-label=\"Phone No\">".$row['phoneno']."</td>
                                    <td data-label=\"Date/Time\">".$row['date']."</td>
                                    <td data-label=\"Address\">".$row['address']."</td>
                                    <td data-label=\"Quantity\">".$row['quantity']."</td>
                                    <td data-label=\"Status\">";
                            // Display status
                            if($row['assigned_to']) {
                                echo "<span class='status-assigned'>Assigned to: ".$row['partner_name']."</span>";
                            } else {
                                echo "<span class='status-pending'>Pending</span>";
                            }
                            echo "</td><td data-label=\"Action\">";
                            // Show assignment form only if not already assigned
                            if(!$row['assigned_to']) {
                                echo "<form method='POST' action='assign_delivery.php' class='assign-form'>
                                        <input type='hidden' name='donation_id' value='".$row['Fid']."'>
                                        <select name='partner_id' required>
                                            <option value=''>Select Partner</option>";
                                foreach($partnerList as $partner) {
                                    // Only show partners from same city
                                    if($partner['city'] == $row['location']) {
                                        echo "<option value='".$partner['Did']."'>".$partner['name']." (".$partner['city'].")</option>";
                                    }
                                }
                                echo "</select>
                                        <button type='submit'>Assign</button>
                                      </form>";
                            } else {
                                echo "<span style='color: #999;'>Already Assigned</span>";
                            }
                            echo "</td></tr>";
                        }
                        echo "</tbody></table></div></div>";
                        echo "<div class='total-records'>Total Records: <b>".mysqli_num_rows($result)."</b></div>";
                    } else {
                        echo "<div class='no-results'><p>No results found for the selected filters.</p></div>";
                    }
                }
                ?>
            </div>
        </div>
    </section>
    <script src="admin.js"></script>
</body>
</html>