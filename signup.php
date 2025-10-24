<?php
include 'connection.php';
// $connection=mysqli_connect("localhost:3307","root","");
// $db=mysqli_select_db($connection,'demo');
if(isset($_POST['sign']))
{

    $username=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $gender=$_POST['gender'];

    $pass=password_hash($password,PASSWORD_DEFAULT);
    $sql="select * from login where email='$email'" ;
    $result= mysqli_query($connection, $sql);
    $num=mysqli_num_rows($result);
    if($num==1){

        echo "<h1><center>Account already exists</center></h1>";
    }
    else{
    
    $query="insert into login(name,email,password,gender) values('$username','$email','$pass','$gender')";
    $query_run= mysqli_query($connection, $query);
    if($query_run)
    {
      
       
        header("location:signin.php");
       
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
    <title>Sign Up - Food Donate</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%23f5f5f5" width="1200" height="600"/><g fill="%2306C167" opacity="0.05"><circle cx="100" cy="100" r="80"/><circle cx="300" cy="450" r="100"/><circle cx="900" cy="150" r="90"/><circle cx="1100" cy="500" r="70"/><circle cx="500" cy="80" r="60"/><circle cx="700" cy="520" r="85"/></g></svg>');
            background-size: cover;
            opacity: 0.6;
            z-index: 0;
        }

        .donation-icons {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .icon-float {
            position: absolute;
            font-size: 40px;
            opacity: 0.08;
            animation: float 20s infinite ease-in-out;
        }

        .icon-float:nth-child(1) { left: 10%; top: 15%; animation-delay: 0s; }
        .icon-float:nth-child(2) { left: 85%; top: 20%; animation-delay: 3s; font-size: 50px; }
        .icon-float:nth-child(3) { left: 15%; top: 75%; animation-delay: 6s; font-size: 45px; }
        .icon-float:nth-child(4) { left: 80%; top: 70%; animation-delay: 9s; }
        .icon-float:nth-child(5) { left: 50%; top: 10%; animation-delay: 12s; font-size: 55px; }
        .icon-float:nth-child(6) { left: 5%; top: 50%; animation-delay: 15s; font-size: 42px; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(5deg); }
            50% { transform: translateY(0px) rotate(0deg); }
            75% { transform: translateY(-15px) rotate(-5deg); }
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            animation: slideUp 0.5s ease;
            position: relative;
            z-index: 1;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .regform {
            padding: 40px;
        }

        .logo {
            font-size: 32px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
            color: #333;
        }

        .logo b {
            color: #06C167;
        }

        #heading {
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subheading {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .input {
            margin-bottom: 20px;
        }

        .textlabel {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #06C167;
            background: white;
            box-shadow: 0 0 0 3px rgba(6, 193, 103, 0.1);
        }

        .password {
            position: relative;
            margin-bottom: 20px;
        }

        .password input {
            width: 100%;
            padding-right: 45px;
        }

        .showHidePw {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: #999;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .showHidePw:hover {
            color: #06C167;
        }

        .radio {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .radio input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #06C167;
            cursor: pointer;
        }

        .radio label {
            font-size: 15px;
            color: #555;
            cursor: pointer;
            font-weight: 500;
        }

        .btn button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #06C167 0%, #05a354 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(6, 193, 103, 0.3);
        }

        .btn button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 193, 103, 0.4);
        }

        .btn button:active {
            transform: translateY(0);
        }

        .signin-up {
            margin-top: 25px;
            text-align: center;
        }

        .signin-up p {
            font-size: 15px;
            color: #666;
        }

        .signin-up a {
            color: #06C167;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .signin-up a:hover {
            color: #05a354;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .regform {
                padding: 30px 25px;
            }

            .logo {
                font-size: 28px;
            }

            #heading {
                font-size: 20px;
            }

            .radio {
                gap: 20px;
            }

            .icon-float {
                font-size: 30px !important;
            }
        }
    </style>
</head>
<body>
    <div class="donation-icons">
        <div class="icon-float">🍎</div>
        <div class="icon-float">🍞</div>
        <div class="icon-float">🥗</div>
        <div class="icon-float">🥘</div>
        <div class="icon-float">🤝</div>
        <div class="icon-float">❤️</div>
    </div>

    <div class="container">
        <div class="regform">
            <form action="" method="post" id="signupForm">
                <p class="logo">Food <b>Donate</b></p>
                <p id="heading">Create your account</p>
                <p class="subheading">Join us in making a difference</p>
                
                <div class="input">
                    <label class="textlabel" for="name">User name</label>
                    <input type="text" id="name" name="name" required />
                </div>

                <div class="input">
                    <label class="textlabel" for="email">Email</label>
                    <input type="email" id="email" name="email" required />
                </div>

                <label class="textlabel" for="password">Password</label>
                <div class="password">
                    <input type="password" name="password" id="password" required />
                    <i class="uil uil-eye-slash showHidePw" id="showpassword"></i>
                </div>

                <div class="radio">
                    <input type="radio" name="gender" id="male" value="male" required />
                    <label for="male">Male</label>
                    <input type="radio" name="gender" id="female" value="female" />
                    <label for="female">Female</label>
                </div>

                <div class="btn">
                    <button type="submit" name="sign">Continue</button>
                </div>

                <div class="signin-up">
                    <p>Already have an account? <a href="signin.php">Sign in</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const showPasswordIcon = document.getElementById('showpassword');

        showPasswordIcon.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                showPasswordIcon.classList.remove('uil-eye-slash');
                showPasswordIcon.classList.add('uil-eye');
            } else {
                passwordInput.type = 'password';
                showPasswordIcon.classList.remove('uil-eye');
                showPasswordIcon.classList.add('uil-eye-slash');
            }
        });

        // Form validation
        const form = document.getElementById('signupForm');
        form.addEventListener('submit', function(e) {
            const password = passwordInput.value;
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long');
                return false;
            }
        });
    </script>
</body>
</html>