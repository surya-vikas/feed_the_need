<?php
session_start();
include "../connection.php";

// Check if admin is logged in
if(!isset($_SESSION['name']) || $_SESSION['name']==''){
    header("location:signin.php");
    exit();
}

// Check database connection
if (mysqli_connect_errno()) {
    $_SESSION['error'] = "Database connection failed!";
    header("location: donate.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['donation_id']) && isset($_POST['partner_id'])) {
    $donation_id = mysqli_real_escape_string($connection, $_POST['donation_id']);
    $partner_id = mysqli_real_escape_string($connection, $_POST['partner_id']);
    
    // Validate inputs
    if(empty($donation_id) || empty($partner_id)) {
        $_SESSION['error'] = "Invalid donation or partner ID!";
        header("location: donate.php");
        exit();
    }
    
    // First check if this donation exists and is not already assigned
    $check_sql = "SELECT assigned_to, name FROM food_donations WHERE Fid = ?";
    $check_stmt = mysqli_prepare($connection, $check_sql);
    
    if(!$check_stmt) {
        $_SESSION['error'] = "Database error: " . mysqli_error($connection);
        header("location: donate.php");
        exit();
    }
    
    mysqli_stmt_bind_param($check_stmt, 's', $donation_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $check_row = mysqli_fetch_assoc($check_result);
    
    if(!$check_row) {
        $_SESSION['error'] = "Donation not found!";
        header("location: donate.php");
        exit();
    }
    
    if($check_row['assigned_to'] != NULL && $check_row['assigned_to'] != '') {
        $_SESSION['error'] = "This donation is already assigned!";
        header("location: donate.php");
        exit();
    }
    
    mysqli_stmt_close($check_stmt);
    
    // Check if assigned_date column exists, if not add it
    $checkColumn = mysqli_query($connection, "SHOW COLUMNS FROM food_donations LIKE 'assigned_date'");
    $hasAssignedDate = ($checkColumn && mysqli_num_rows($checkColumn) > 0);
    
    if(!$hasAssignedDate) {
        // Add the column if it doesn't exist
        mysqli_query($connection, "ALTER TABLE food_donations ADD COLUMN assigned_date DATETIME NULL");
    }
    
    // Check if delivery_by column exists
    $checkDeliveryBy = mysqli_query($connection, "SHOW COLUMNS FROM food_donations LIKE 'delivery_by'");
    $hasDeliveryBy = ($checkDeliveryBy && mysqli_num_rows($checkDeliveryBy) > 0);
    
    if(!$hasDeliveryBy) {
        // Add the column if it doesn't exist
        mysqli_query($connection, "ALTER TABLE food_donations ADD COLUMN delivery_by VARCHAR(50) NULL");
    }
    
    // Update the food_donations table with assigned delivery partner
    // Use both assigned_to and delivery_by for compatibility
    if($hasAssignedDate) {
        $sql = "UPDATE food_donations SET assigned_to = ?, delivery_by = ?, assigned_date = NOW() WHERE Fid = ?";
    } else {
        $sql = "UPDATE food_donations SET assigned_to = ?, delivery_by = ? WHERE Fid = ?";
    }
    
    $stmt = mysqli_prepare($connection, $sql);
    
    if(!$stmt) {
        $_SESSION['error'] = "Failed to prepare statement: " . mysqli_error($connection);
        header("location: donate.php");
        exit();
    }
    
    mysqli_stmt_bind_param($stmt, 'sss', $partner_id, $partner_id, $donation_id);
    
    if(mysqli_stmt_execute($stmt)) {
        // Get partner name for success message
        $partner_sql = "SELECT name FROM delivery_persons WHERE Did = ?";
        $partner_stmt = mysqli_prepare($connection, $partner_sql);
        mysqli_stmt_bind_param($partner_stmt, 's', $partner_id);
        mysqli_stmt_execute($partner_stmt);
        $partner_result = mysqli_stmt_get_result($partner_stmt);
        $partner_row = mysqli_fetch_assoc($partner_result);
        
        $partner_name = $partner_row ? $partner_row['name'] : "Delivery Partner";
        
        $_SESSION['success'] = "Donation #" . $donation_id . " assigned to " . $partner_name . " successfully!";
        mysqli_stmt_close($partner_stmt);
    } else {
        $_SESSION['error'] = "Failed to assign delivery partner: " . mysqli_error($connection);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($connection);
} else {
    $_SESSION['error'] = "Invalid request! Missing required parameters.";
}

// Redirect back to donate page
header("location: donate.php");
exit();
?>