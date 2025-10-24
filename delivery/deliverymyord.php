<?php
ob_start(); 
// Don't call session_start() here if connect.php already starts it
include("connect.php"); 

// Better session check
if(!isset($_SESSION['name']) || $_SESSION['name'] == ''){
    header("location:deliverylogin.php");
    exit();
}

// Check database connection
if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

$name = $_SESSION['name'];
$id = $_SESSION['Did'];

// Check if delivery_status column exists, if not add it (MUST BE BEFORE ANY QUERY)
$checkColumn = mysqli_query($connection, "SHOW COLUMNS FROM food_donations LIKE 'delivery_status'");
$hasDeliveryStatus = ($checkColumn && mysqli_num_rows($checkColumn) > 0);

if(!$hasDeliveryStatus) {
    // Add the column if it doesn't exist
    $alterQuery = "ALTER TABLE food_donations ADD COLUMN delivery_status VARCHAR(50) DEFAULT 'pending'";
    if(mysqli_query($connection, $alterQuery)) {
        $hasDeliveryStatus = true;
    }
}

// Check if completed_at column exists
$checkCompletedColumn = mysqli_query($connection, "SHOW COLUMNS FROM food_donations LIKE 'completed_at'");
if($checkCompletedColumn && mysqli_num_rows($checkCompletedColumn) == 0) {
    mysqli_query($connection, "ALTER TABLE food_donations ADD COLUMN completed_at DATETIME NULL");
}

// Handle order status update
if(isset($_POST['update_status'])) {
    $order_id = mysqli_real_escape_string($connection, $_POST['order_id']);
    $new_status = mysqli_real_escape_string($connection, $_POST['status']);
    
    $update_sql = "UPDATE food_donations SET delivery_status = '$new_status' WHERE Fid = '$order_id' AND delivery_by = '$id'";
    
    if(mysqli_query($connection, $update_sql)) {
        $success_message = "Order status updated successfully!";
    } else {
        $error_message = "Error updating status: " . mysqli_error($connection);
    }
}

// Handle order completion
if(isset($_POST['complete_order'])) {
    $order_id = mysqli_real_escape_string($connection, $_POST['order_id']);
    
    $complete_sql = "UPDATE food_donations SET delivery_status = 'completed', completed_at = NOW() WHERE Fid = '$order_id' AND delivery_by = '$id'";
    
    if(mysqli_query($connection, $complete_sql)) {
        $success_message = "Order completed successfully!";
    } else {
        $error_message = "Error completing order: " . mysqli_error($connection);
    }
}

// Fetch assigned orders - build query based on column existence
if($hasDeliveryStatus) {
    $sql = "SELECT 
        fd.Fid,
        fd.name AS donor_name,
        fd.date,
        fd.address AS pickup_address,
        fd.delivery_status,
        fd.food,
        fd.category,
        fd.quantity,
        ad.name AS recipient_name,
        ad.address AS delivery_address
    FROM food_donations fd
    LEFT JOIN admin ad ON fd.assigned_to = ad.Aid 
    WHERE fd.delivery_by = '$id'
    ORDER BY 
        CASE 
            WHEN fd.delivery_status = 'pending' THEN 1
            WHEN fd.delivery_status = 'picked_up' THEN 2
            WHEN fd.delivery_status = 'in_transit' THEN 3
            WHEN fd.delivery_status = 'completed' THEN 4
            ELSE 5
        END,
        fd.date DESC";
} else {
    // Fallback query without delivery_status
    $sql = "SELECT 
        fd.Fid,
        fd.name AS donor_name,
        fd.phoneno AS donor_phone,
        fd.date,
        fd.address AS pickup_address,
        'pending' AS delivery_status,
        fd.food,
        fd.category,
        fd.quantity,
        ad.name AS recipient_name,
        ad.phone AS recipient_phone,
        ad.address AS delivery_address
    FROM food_donations fd
    LEFT JOIN admin ad ON fd.assigned_to = ad.Aid 
    WHERE fd.delivery_by = '$id'
    ORDER BY fd.date DESC";
}

$result = mysqli_query($connection, $sql);

if (!$result) {
    die("Error executing query: " . mysqli_error($connection));
}

$orders = array();
$stats = array(
    'total' => 0,
    'pending' => 0,
    'in_progress' => 0,
    'completed' => 0
);

while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
    $stats['total']++;
    
    if($row['delivery_status'] == 'completed') {
        $stats['completed']++;
    } elseif($row['delivery_status'] == 'picked_up' || $row['delivery_status'] == 'in_transit') {
        $stats['in_progress']++;
    } else {
        $stats['pending']++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Food Donate</title>
    <link rel="stylesheet" href="../home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 1.8rem;
            color: white;
        }

        .stat-icon.total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.pending {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-icon.progress {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-icon.completed {
            background: linear-gradient(135deg, #06C167 0%, #04934e 100%);
        }

        .stat-info h3 {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 5px;
        }

        .stat-info p {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, #06C167 0%, #04934e 100%);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 193, 103, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .orders-grid {
            display: grid;
            gap: 20px;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .order-id {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
        }

        .status-badge {
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-picked_up {
            background: #cce5ff;
            color: #004085;
        }

        .status-in_transit {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
        }

        .detail-section h4 {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-section p {
            color: #333;
            font-size: 1rem;
            margin: 5px 0;
        }

        .detail-section .phone {
            color: #06C167;
            font-weight: 600;
        }

        .order-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-small {
            padding: 8px 20px;
            font-size: 0.9rem;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-status {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .btn-complete {
            background: linear-gradient(135deg, #06C167 0%, #04934e 100%);
            color: white;
        }

        .btn-map {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }

        .btn-call {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-small:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .empty-state img {
            max-width: 300px;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #666;
            margin-bottom: 20px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 20px;
            max-width: 500px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .close {
            font-size: 2rem;
            cursor: pointer;
            color: #666;
        }

        .status-options {
            display: grid;
            gap: 15px;
        }

        .status-option {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .status-option:hover {
            border-color: #06C167;
            background: #f0fdf4;
        }

        .status-option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .order-details {
                grid-template-columns: 1fr;
            }

            .order-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .order-actions {
                width: 100%;
            }

            .btn-small {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Food <b style="color: #06C167;">Donate</b></div>
        <div class="hamburger">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
        <nav class="nav-bar">
            <ul>
                <li><a href="delivery.php">Home</a></li>
                <li><a href="openmap.php">Map</a></li>
                <li><a href="deliverymyord.php" class="active">My Orders</a></li>
            </ul>
        </nav>
    </header>

    <script>
        const hamburger = document.querySelector(".hamburger");
        hamburger.onclick = function(){
            const navBar = document.querySelector(".nav-bar");
            navBar.classList.toggle("active");
        }
    </script>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-clipboard-list"></i> My Orders</h1>
            <p>Manage and track your delivery orders</p>
        </div>

        <?php if(isset($success_message)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo htmlspecialchars($success_message); ?>
        </div>
        <?php endif; ?>

        <?php if(isset($error_message)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <p><?php echo $stats['total']; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>Pending</h3>
                    <p><?php echo $stats['pending']; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon progress">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div class="stat-info">
                    <h3>In Progress</h3>
                    <p><?php echo $stats['in_progress']; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon completed">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Completed</h3>
                    <p><?php echo $stats['completed']; ?></p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="delivery.php" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Take New Orders
            </a>
            <a href="openmap.php" class="btn btn-secondary">
                <i class="fas fa-map-marked-alt"></i> View Map
            </a>
        </div>

        <!-- Orders List -->
        <?php if(count($orders) > 0): ?>
        <div class="orders-grid">
            <?php foreach($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-id">
                        <i class="fas fa-hashtag"></i> Order #<?php echo htmlspecialchars($order['Fid']); ?>
                    </div>
                    <span class="status-badge status-<?php echo strtolower($order['delivery_status'] ?? 'pending'); ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $order['delivery_status'] ?? 'Pending')); ?>
                    </span>
                </div>

                <div class="order-details">
                    <!-- Pickup Details -->
                    <div class="detail-section">
                        <h4><i class="fas fa-user"></i> Donor Details</h4>
                        <p><strong><?php echo htmlspecialchars($order['donor_name']); ?></strong></p>
                        <p style="font-size: 0.9rem; color: #666; margin-top: 10px;">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($order['pickup_address']); ?>
                        </p>
                    </div>

                    <!-- Delivery Details -->
                    <div class="detail-section">
                        <h4><i class="fas fa-home"></i> Delivery Details</h4>
                        <p><strong><?php echo htmlspecialchars($order['recipient_name'] ?? 'N/A'); ?></strong></p>
                        <p class="phone"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($order['recipient_phone'] ?? 'N/A'); ?></p>
                        <p style="font-size: 0.9rem; color: #666; margin-top: 10px;">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($order['delivery_address'] ?? 'N/A'); ?>
                        </p>
                    </div>

                    <!-- Order Info -->
                    <div class="detail-section">
                        <h4><i class="fas fa-info-circle"></i> Order Info</h4>
                        <p><strong>Food:</strong> <?php echo htmlspecialchars($order['food'] ?? 'N/A'); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($order['category'] ?? 'N/A'); ?></p>
                        <p><strong>Quantity:</strong> <?php echo htmlspecialchars($order['quantity'] ?? 'N/A'); ?></p>
                        <p><strong>Date:</strong> <?php echo htmlspecialchars(date('M d, Y H:i', strtotime($order['date']))); ?></p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="order-actions">
                    <button class="btn-small btn-status" onclick="openStatusModal(<?php echo $order['Fid']; ?>)">
                        <i class="fas fa-edit"></i> Update Status
                    </button>
                    
                    <?php if($order['delivery_status'] != 'completed'): ?>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="order_id" value="<?php echo $order['Fid']; ?>">
                        <button type="submit" name="complete_order" class="btn-small btn-complete" 
                                onclick="return confirm('Mark this order as completed?')">
                            <i class="fas fa-check"></i> Complete
                        </button>
                    </form>
                    <?php endif; ?>

                    <a href="openmap.php" class="btn-small btn-map">
                        <i class="fas fa-route"></i> Navigate
                    </a>

                   
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <img src="../img/delivery.gif" alt="No orders">
            <h3>No Orders Assigned Yet</h3>
            <p>You don't have any orders assigned to you at the moment.</p>
            <a href="delivery.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Browse Available Orders
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Status Update Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Update Order Status</h2>
                <span class="close" onclick="closeStatusModal()">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" id="modal_order_id" name="order_id">
                <div class="status-options">
                    <label class="status-option">
                        <input type="radio" name="status" value="pending">
                        <div>
                            <strong>Pending</strong>
                            <p style="font-size: 0.85rem; color: #666; margin: 5px 0 0 0;">Order not yet started</p>
                        </div>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="status" value="picked_up">
                        <div>
                            <strong>Picked Up</strong>
                            <p style="font-size: 0.85rem; color: #666; margin: 5px 0 0 0;">Food collected from donor</p>
                        </div>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="status" value="in_transit">
                        <div>
                            <strong>In Transit</strong>
                            <p style="font-size: 0.85rem; color: #666; margin: 5px 0 0 0;">On the way to delivery</p>
                        </div>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="status" value="completed">
                        <div>
                            <strong>Completed</strong>
                            <p style="font-size: 0.85rem; color: #666; margin: 5px 0 0 0;">Successfully delivered</p>
                        </div>
                    </label>
                </div>
                <button type="submit" name="update_status" class="btn btn-primary" style="width: 100%; margin-top: 20px; justify-content: center;">
                    <i class="fas fa-save"></i> Update Status
                </button>
            </form>
        </div>
    </div>

    <script>
        function openStatusModal(orderId) {
            document.getElementById('modal_order_id').value = orderId;
            document.getElementById('statusModal').style.display = 'block';
        }

        function closeStatusModal() {
            document.getElementById('statusModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('statusModal');
            if (event.target == modal) {
                closeStatusModal();
            }
        }
    </script>
</body>
</html>
<?php
mysqli_close($connection);
ob_end_flush();
?>