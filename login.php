<?php
if (session_start()) {
    session_destroy();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="assets/fonts/inter/inter.css" rel="stylesheet">

    <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/fontawesome/all.min.css" rel="stylesheet">

    <link href="assets/styles/animate.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #ff0066ff;
            /* Vibrant Blue */
            --secondary-color: #7d6c6cff;
            /* Muted Grey */
            --accent-color: #07ffb5ff;
            /* Warm Orange */
            --dark-blue: #0056b3;
            /* Darker Blue */
            --light-bg: #e9f0f9;
            /* Light Blue-Grey Background */
            --white: #ffffff;
            --text-color: #343a40;
            /* Dark Grey Text */
            --border-color: #dee2e6;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-image: url('assets/bg.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            overflow-x: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
            position: relative;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Slightly less transparent */
            z-index: 0;
        }

        .main-container {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            /* Slightly reduced max-width for a more compact look */
            background: var(--white);
            border-radius: 20px;
            /* More rounded corners */
            box-shadow: 0 15px 40px var(--shadow-medium);
            /* Deeper shadow */
            overflow: hidden;
            border: none;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            /* Smoother transition */
            animation: fadeInScale 0.8s ease-out forwards;
            /* Initial animation */
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .login-card:hover {
            transform: translateY(-8px);
            /* More pronounced lift effect */
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            /* Even deeper shadow on hover */
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-blue));
            color: var(--white);
            padding: 2.5rem 1rem 1.5rem;
            /* More vertical padding */
            text-align: center;
            border-bottom: 6px solid var(--accent-color);
            /* Thicker accent border */
            position: relative;
            overflow: hidden;
            /* For pseudo-elements */
        }

        .card-header::before,
        .card-header::after {
            content: '';
            position: absolute;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            opacity: 0.8;
            z-index: 0;
        }

        .card-header::before {
            width: 120px;
            height: 120px;
            top: -30px;
            left: -30px;
        }

        .card-header::after {
            width: 80px;
            height: 80px;
            bottom: -20px;
            right: -20px;
        }

        .logo-container {
            width: 110px;
            /* Slightly larger logo */
            height: 110px;
            margin: 0 auto 1.5rem;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px var(--shadow-medium);
            /* Stronger logo shadow */
            border: 4px solid var(--accent-color);
            /* Thicker accent border for logo */
            position: relative;
            z-index: 1;
        }

        .logo-container img {
            width: 65%;
            /* Adjusted size */
            height: auto;
            border-radius: 50%;
            /* Ensure image is circular if not already */
        }

        .login-title {
            font-size: 1.8rem;
            /* Larger and more prominent title */
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--white);
            position: relative;
            z-index: 1;
        }

        .card-body {
            padding: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.75rem;
            /* Increased spacing between form groups */
        }

        .form-label {
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.6rem;
            /* Slightly more space below label */
            display: block;
            /* Ensure label takes full width */
        }

        .form-control {
            padding: 0.9rem 1.2rem;
            /* More generous padding */
            border-radius: 10px;
            /* More rounded inputs */
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            /* Primary color shadow */
            background-color: var(--light-bg);
            /* Light background on focus */
        }

        .input-group-text {
            background-color: var(--light-bg);
            /* Light background for input group addon */
            border: 1px solid var(--border-color);
            border-right: none;
            /* Remove right border to blend with input */
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            padding: 0.9rem 1.2rem;
        }

        .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .btn-toggle-password {
            background-color: var(--light-bg);
            border: 1px solid var(--border-color);
            border-left: none;
            /* Remove left border */
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            color: var(--secondary-color);
            transition: all 0.3s ease;
            padding: 0.9rem 1.2rem;
        }

        .btn-toggle-password:hover {
            background-color: var(--accent-color);
            color: var(--white);
            border-color: var(--accent-color);
        }

        .btn-login {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.9rem 1.5rem;
            /* More padding */
            font-weight: 700;
            /* Bolder text */
            letter-spacing: 0.8px;
            /* More letter spacing */
            text-transform: uppercase;
            border-radius: 50px;
            /* Pill-shaped button */
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px var(--shadow-light);
            /* Button shadow */
        }

        .btn-login:hover {
            background-color: var(--dark-blue);
            border-color: var(--dark-blue);
            transform: translateY(-3px);
            /* Lift effect */
            box-shadow: 0 8px 20px var(--shadow-medium);
            /* Stronger shadow on hover */
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .forgot-password,
        .text-primary {
            color: var(--primary-color) !important;
            /* Ensure primary color */
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s ease, text-decoration 0.3s ease;
        }

        .forgot-password:hover,
        .text-primary:hover {
            color: var(--dark-blue) !important;
            text-decoration: underline;
        }

        .footer-wrap {
            margin-top: 2rem;
            /* More space above footer text */
            color: var(--secondary-color);
            font-size: 0.9rem;
            text-align: center;
        }

        .invalid-feedback {
            display: block;
            font-size: 0.85rem;
            color: #dc3545;
            /* Standard error color */
            margin-top: 0.5rem;
            /* More space below input */
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            body {
                padding: 1rem;
            }

            .login-card {
                margin: 0;
                border-radius: 15px;
            }

            .card-body {
                padding: 1.5rem;
            }

            .login-title {
                font-size: 1.5rem;
            }

            .logo-container {
                width: 90px;
                height: 90px;
            }

            .logo-container img {
                width: 60%;
            }

            .form-control,
            .input-group-text,
            .btn-toggle-password {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }

            .btn-login {
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>
    <div class="overlay"></div>
    <div class="main-container">
        <div class="login-card animate__animated animate__fadeIn">
            <div class="card-header">
                <h5 class="login-title animate__animated animate__fadeInDown">Payroll System</h5>
            </div>
            <div class="card-body">
                <form id="login-form" action="login_user.php" method="post">
                    <div class="form-group animate__animated animate__fadeInUp animate-delay-1">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required>
                        </div>
                        <span class="invalid-feedback" id="email-error"></span>
                    </div>

                    <div class="form-group animate__animated animate__fadeInUp animate-delay-2">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                            <button class="btn btn-outline-secondary btn-toggle-password" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span class="invalid-feedback" id="password-error"></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeInUp animate-delay-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <!-- <a href="forgot.php" class="forgot-password">Forgot Password?</a> -->
                    </div>

                    <button type="submit" class="btn btn-login btn-primary w-100 animate__animated animate__fadeInUp animate-delay-4">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script src="jquery/jquery.js"></script>
    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="sweetalert/script.js"></script>
    <script>
        $(document).ready(function() {
            $('#togglePassword').click(function() {
                const passwordField = $('#password');
                const icon = $(this).find('i');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            $('#login-form').on('submit', function(e) {
                e.preventDefault();
                $('.is-invalid').removeClass('is-invalid');

                const formData = {
                    email: $('#email').val().trim(),
                    password: $('#password').val().trim(),
                    rememberMe: $('#rememberMe').is(':checked')
                };

                let valid = true;

                // Password validation
                if (!formData.password) {
                    $('#password').addClass('is-invalid');
                    $('#password-error').text('Password is required.');
                    valid = false;
                }

                if (!valid) return;

                Swal.fire({
                    title: 'Authenticating...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: 'login_user.php',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        $('.btn-login').prop('disabled', true);
                        $('.btn-login').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');

                    },
                    complete: function() {
                        $('.btn-login').prop('disabled', false);
                        $('.btn-login').html('<i class="fas fa-sign-in-alt me-2"></i> Login');
                    },
                    success: function(response) {
                        Swal.close();

                        try {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Login Successful',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = 'middleware/gate.php';
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Login Failed',
                                    text: response.message
                                });
                            }
                        } catch (e) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred. Please try again.'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while processing your request. Please try again.'
                        });
                    }
                });
            });

            $(window).scroll(function() {
                $('.form-group').each(function() {
                    var position = $(this).offset().top;
                    var scroll = $(window).scrollTop();
                    var windowHeight = $(window).height();

                    if (scroll + windowHeight > position) {
                        $(this).addClass('animate__fadeIn');
                    }
                });
            });
        });
    </script>
</body>

</html>