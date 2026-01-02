<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: #f0f2f5;
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 350px;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 20px;
            cursor: pointer;
            color: #666;
        }

        .login-title {
            color: #1a4fa3;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #444;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1.5px solid #333;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .form-group input[type="password"] {
            background-color: #ebf2ff;
            border: none;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-login {
            flex: 1;
            background: #4285f4;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-create {
            flex: 1;
            background: white;
            color: #4285f4;
            border: 2px solid #4285f4;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .forgot {
            text-align: center;
            margin-top: 15px;
        }

        .forgot a {
            color: #4285f4;
            text-decoration: none;
            font-size: 13px;
        }

        .error-msg {
            color: #d93025;
            font-size: 13px;
            margin-bottom: 10px;
            display: none;
        }

        .input-error {
            border: 1.5px solid #d93025 !important;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="close-btn" onclick="window.history.back()">&times;</div>
        <div class="login-title">Login</div>

        <div id="form-error" class="error-msg"></div>

        <form id="loginForm" action="login.php" method="POST">
            <input type="hidden" name="enroll_id" value="<?php echo $_GET['enroll_id'] ?? ''; ?>">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="email" placeholder="example@gmail.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password">
            </div>

            <div class="button-group">
                <button type="submit" class="btn-login">Login</button>
                <button type="button" class="btn-create">Create account</button>
            </div>
            <div class="forgot"><a href="#">Forgot password?</a></div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                let email = $('#email').val().trim();
                let password = $('#password').val().trim();
                let errorMessage = "";
                let isValid = true;

                // Reset styles
                $('.error-msg').hide();
                $('input').css('border', '1.5px solid #333');

                // Email Validation
                if (email === "") {
                    errorMessage = "Email is required.";
                    $('#email').css('border', '1.5px solid #d93025');
                    isValid = false;
                } else if (!/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i.test(email)) {
                    errorMessage = "Please enter a valid email address.";
                    $('#email').css('border', '1.5px solid #d93025');
                    isValid = false;
                }

                // Password Validation
                if (password === "") {
                    errorMessage = errorMessage ? errorMessage : "Password is required.";
                    $('#password').css('border', '1.5px solid #d93025');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault(); // Stop form from submitting
                    $('#form-error').text(errorMessage).fadeIn();
                }
            });
        });
    </script>
</body>

</html>