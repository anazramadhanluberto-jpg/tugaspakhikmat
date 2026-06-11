<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <!-- BOOTSTRAP -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- LOGIN CSS -->

    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

    <div class="login-page">

        <!-- LEFT -->

        <div class="login-left">

            <div class="overlay"></div>

            <div class="left-content">

                <h1>
                    Restaurant Booking
                </h1>

                <p>
                    Modern restaurant management dashboard
                    for booking and payment system.
                </p>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="login-right">

            <div class="login-card">

                <div class="text-center mb-4">

                    <div class="login-logo">

                        <i class="bi bi-shop"></i>

                    </div>

                    <h2>
                        Welcome Back 👋
                    </h2>

                    <p class="text-muted">
                        Login to continue
                    </p>

                </div>

                <!-- FORM -->

                <form action="process/login_process.php" method="POST">

                    <!-- EMAIL -->

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-envelope"></i>

                            </span>

                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                required>

                        </div>

                    </div>

                    <!-- PASSWORD -->

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">

                            <!-- ICON LOCK -->

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <!-- INPUT PASSWORD -->

                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Enter your password" required>

                            <!-- BUTTON SHOW/HIDE -->

                            <button type="button" class="input-group-text" id="togglePassword">

                                <i class="bi bi-eye" id="toggleIcon"></i>

                            </button>

                        </div>

                    </div>

                    <!-- SCRIPT -->

                    <script>

                        const togglePassword =
                            document.getElementById("togglePassword");

                        const password =
                            document.getElementById("password");

                        const toggleIcon =
                            document.getElementById("toggleIcon");

                        togglePassword.addEventListener("click", function () {

                            // CHECK TYPE

                            const type =
                                password.getAttribute("type") === "password"
                                    ? "text"
                                    : "password";

                            password.setAttribute("type", type);

                            // CHANGE ICON

                            if (type === "text") {

                                toggleIcon.classList.remove("bi-eye");

                                toggleIcon.classList.add("bi-eye-slash");

                            }

                            else {

                                toggleIcon.classList.remove("bi-eye-slash");

                                toggleIcon.classList.add("bi-eye");

                            }

                        });

                    </script>

                    <!-- FORGOT -->

                    <div class="text-end mb-4">

                        <a href="forgot_password.php" class="forgot-link">

                            Forgot Password?

                        </a>

                    </div>

                    <!-- BUTTON -->

                    <button type="submit" name="login" class="login-btn">

                        Login

                    </button>

                </form>

                <!-- REGISTER -->

                <div class="text-center mt-4">

                    <p>

                        Don't have an account?

                        <a href="register.php" class="register-link">

                            Register

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>