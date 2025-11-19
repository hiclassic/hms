<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Hospital Management System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="Hospital Management System Login Page">
    <meta name="author" content="Your Name">

    <link href="<?php echo base_url()?>public/login/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>public/login/css/font-awesome.css" rel="stylesheet">
    <link href="<?php echo base_url()?>public/login/css/style.css" rel="stylesheet">
    <link href="<?php echo base_url()?>public/login/css/pages/signin.css" rel="stylesheet">

    <style>
        body {
            background: #FFFFFF url('<?php echo base_url()?>public/img/new/hms_login_bg.png') center center / cover no-repeat;
            min-height: 100vh;
        }

        .account-container, .login-info-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            padding: 25px 30px;
            margin-bottom: 25px;
        }

        .account-container h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .login-info-card {
            background: #ffffffdd;
        }

        .login-info-card h3 {
            text-align: center;
            color: #007bff;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .role-info {
            text-align: center;
            margin-bottom: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 10px;
            background: #f9f9f9;
            transition: transform 0.2s ease;
        }

        .role-info:hover {
            transform: translateY(-3px);
        }

        .role-info strong {
            color: #333;
            display: block;
        }

        .role-info small {
            color: #555;
        }

        @media (min-width: 992px) {
            .login-section {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                align-items: flex-start;
                margin-top: 100px;
                max-width: 900px;
                margin-left: auto;
                margin-right: auto;
            }
            .account-container, .login-info-card {
                margin-bottom: 0;
            }
        }

        @media (max-width: 991px) {
            .login-section {
                padding-top: 60px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="login-section">

        <!-- ✅ Login Form -->
        <div class="account-container">
            <div class="content clearfix">
                <form action="<?php echo base_url()?>login/validate_login" method="post" id="frmLogin">
                    <h1 class="text-center mb-4">Login</h1>

                    <div class="login-fields">
                        <p class="text-center mb-4">Please provide your details</p>

                        <?php echo validation_errors(); ?>

                        <?php 
                            $usernamelogin = isset($usernamelogin) ? $usernamelogin : '';
                            $passwordlogin = isset($passwordlogin) ? $passwordlogin : '';
                        ?>

                        <div class="field mb-3">
                            <label for="username">Username</label>
                            <?php echo form_input("username", $usernamelogin, "class='form-control' placeholder='Username' required"); ?>
                        </div>

                        <div class="field mb-4">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required value="<?php echo $passwordlogin;?>" />
                        </div>
                    </div>

                    <div class="login-actions text-center">
                        <button class="btn btn-primary btn-lg w-100">Log In</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ✅ Login Info Card -->
        <div class="login-info-card">
            <h3>Demo Login Info</h3>

            <div class="role-info">
                <strong>Administrator</strong>
                <small>Username: demo-hmsh</small><br>
                <small>Password: hospital</small><br>
                <a href="<?php echo base_url()?>login/loginNow/demo-hmsh/hospital" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Login Now</a>
            </div>

            <div class="role-info">
                <strong>Doctor</strong>
                <small>Username: doctor1</small><br>
                <small>Password: doctor1</small><br>
                <a href="<?php echo base_url()?>login/loginNow/doctor/demo-doctor" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Login Now</a>
            </div>

            <div class="role-info">
                <strong>Nurse</strong>
                <small>Username: nurse1</small><br>
                <small>Password: nurse1</small><br>
                <a href="<?php echo base_url()?>login/loginNow/nurse/demo-nurse" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Login Now</a>
            </div>

            <div class="role-info">
                <strong>Receptionist</strong>
                <small>Username: receptionist1</small><br>
                <small>Password: receptionist1</small><br>
                <a href="<?php echo base_url()?>login/loginNow/receptionist/demo-receptionist" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Login Now</a>
            </div>
        </div>

    </div>
</div>

<script src="<?php echo base_url()?>public/login/js/jquery-1.7.2.min.js"></script>
<script src="<?php echo base_url()?>public/login/js/bootstrap.min.js"></script>

</body>
</html>
