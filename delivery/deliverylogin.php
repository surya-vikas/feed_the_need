<?php
session_start();
include '../connection.php'; 
$msg = ""; // will hold the error message text

if (isset($_POST['sign'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $sanitized_emailid = mysqli_real_escape_string($connection, $email);
  $sanitized_password = mysqli_real_escape_string($connection, $password);

  $sql = "SELECT * FROM delivery_persons WHERE email='$sanitized_emailid'";
  $result = mysqli_query($connection, $sql);
  $num = mysqli_num_rows($result);
 
  if ($num == 1) {
    $row = mysqli_fetch_assoc($result);
    if (password_verify($sanitized_password, $row['password'])) {
      $_SESSION['email'] = $email;
      $_SESSION['name'] = $row['name'];
      $_SESSION['Did'] = $row['Did'];
      $_SESSION['city'] = $row['city'];
      header("location:delivery.php");
      exit();
    } else {
      $msg = "Password does not match. Please try again.";
    }
  } else {
    $msg = "Account does not exist.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Delivery Portal</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                  url('driver.png') center/cover no-repeat fixed;
    }

    .center {
      width: 400px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      padding: 40px;
    }

    .center h1 {
      text-align: center;
      padding-bottom: 20px;
      color: #667eea;
      font-size: 32px;
    }

    .center form {
      padding: 0 20px;
    }

    .txt_field {
      position: relative;
      margin: 30px 0;
    }

    .txt_field input {
      width: 100%;
      padding: 10px 5px;
      font-size: 16px;
      color: #333;
      border: none;
      border-bottom: 2px solid #adadad;
      outline: none;
      background: transparent;
      transition: 0.3s;
    }

    .txt_field label {
      position: absolute;
      top: 50%;
      left: 5px;
      color: #adadad;
      transform: translateY(-50%);
      font-size: 16px;
      pointer-events: none;
      transition: 0.3s;
    }

    .txt_field span::before {
      content: '';
      position: absolute;
      top: 40px;
      left: 0;
      width: 0%;
      height: 2px;
      background: #667eea;
      transition: 0.3s;
    }

    .txt_field input:focus ~ label,
    .txt_field input:valid ~ label {
      top: -5px;
      color: #667eea;
      font-size: 14px;
    }

    .txt_field input:focus ~ span::before,
    .txt_field input:valid ~ span::before {
      width: 100%;
    }

    .error {
      background: #fee;
      color: #c33;
      padding: 12px 15px;
      border-radius: 8px;
      border-left: 4px solid #c33;
      font-size: 14px;
      margin: 10px 0;
      animation: shake 0.3s;
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }

    .pass {
      text-align: right;
      margin: -15px 0 20px 0;
      color: #667eea;
      cursor: pointer;
      font-size: 14px;
    }

    .pass:hover {
      text-decoration: underline;
    }

    input[type="submit"] {
      width: 100%;
      height: 50px;
      border: none;
      background: linear-gradient(135deg, #667eea, #764ba2);
      border-radius: 25px;
      font-size: 18px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      outline: none;
      transition: 0.3s;
      margin-top: 20px;
    }

    input[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }

    input[type="submit"]:active {
      transform: translateY(0);
    }

    .signup_link {
      margin-top: 25px;
      text-align: center;
      font-size: 16px;
      color: #666;
    }

    .signup_link a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
    }

    .signup_link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .center {
        width: 90%;
        padding: 30px 20px;
      }

      .center h1 {
        font-size: 28px;
      }

      .center form {
        padding: 0 10px;
      }
    }
  </style>
</head>
<body>
  <div class="center">
    <h1>Delivery Login</h1>
    <form method="post">
      <div class="txt_field">
        <input type="email" name="email" required />
        <span></span>
        <label>Email</label>
      </div>

      <div class="txt_field">
        <input type="password" name="password" required minlength="6" />
        <span></span>
        <label>Password</label>
      </div>

      <?php if (!empty($msg)) : ?>
        <p class="error"><?php echo htmlspecialchars($msg); ?></p>
      <?php endif; ?>

      <input type="submit" value="Login" name="sign">

      <div class="signup_link">
        Not a member? <a href="deliverysignup.php">Sign Up</a>
      </div>
    </form>
  </div>
</body>
</html>
