<?php
// session_start();
// $connection=mysqli_connect("localhost:3307","root","");
// $db=mysqli_select_db($connection,'demo');
include '../connection.php';
$msg=0;
if(isset($_POST['sign']))
{

    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $location=$_POST['district'];

    // $location=$_POST['district'];

    $pass=password_hash($password,PASSWORD_DEFAULT);
    $sql="select * from delivery_persons where email='$email'" ;
    $result= mysqli_query($connection, $sql);
    $num=mysqli_num_rows($result);
    if($num==1){
        // echo "<h1> already account is created </h1>";
        // echo '<script type="text/javascript">alert("already Account is created")</script>';
        echo "<h1><center>Account already exists</center></h1>";
    }
    else{
    
    $query="insert into delivery_persons(name,email,password,city) values('$username','$email','$pass','$location')";
    $query_run= mysqli_query($connection, $query);
    if($query_run)
    {
        // $_SESSION['email']=$email;
        // $_SESSION['name']=$row['name'];
        // $_SESSION['gender']=$row['gender'];
       
        header("location:delivery.php");
        // echo "<h1><center>Account does not exists </center></h1>";
        //  echo '<script type="text/javascript">alert("Account created successfully")</script>'; -->
    }
    else{
        echo '<script type="text/javascript">alert("data not saved")</script>';
        
    }
}


   
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Delivery Portal</title>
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

        .select_field {
            position: relative;
            margin: 30px 0;
        }

        .select_field label {
            display: block;
            margin-bottom: 8px;
            color: #667eea;
            font-size: 14px;
            font-weight: 500;
        }

        .select_field select {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            color: #333;
            border: 2px solid #adadad;
            border-radius: 8px;
            outline: none;
            background: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .select_field select:focus {
            border-color: #667eea;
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
        <h1>Register</h1>
        <form method="post" action="">
            <div class="txt_field">
                <input type="text" name="username" required minlength="3" maxlength="50"/>
                <span></span>
                <label>Username</label>
            </div>

            <div class="txt_field">
                <input type="email" name="email" required/>
                <span></span>
                <label>Email</label>
            </div>

            <div class="txt_field">
                <input type="password" name="password" required minlength="6"/>
                <span></span>
                <label>Password</label>
            </div>

            <div class="select_field">
                <label for="district">Select District</label>
                <select id="district" name="district" required>
                    <option value="">Choose a district...</option>
                    <option value="chennai">Chennai</option>
                    <option value="coimbatore">Coimbatore</option>
                    <option value="madurai" selected>Madurai</option>
                    <option value="tiruchirappalli">Tiruchirappalli</option>
                    <option value="salem">Salem</option>
                    <option value="tirunelveli">Tirunelveli</option>
                    <option value="tiruppur">Tiruppur</option>
                    <option value="vellore">Vellore</option>
                    <option value="erode">Erode</option>
                    <option value="thanjavur">Thanjavur</option>
                </select>
            </div>

            <input type="submit" name="sign" value="Register">

            <div class="signup_link">
                Already a member? <a href="deliverylogin.php">Sign In</a>
            </div>
        </form>
    </div>
</body>
</html>