<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <!-- BOOTSTRAP -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- ICON -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
          href="../assets/css/register.css">

</head>

<body>

<div class="register-page">

    <!-- LEFT -->

    <div class="register-left">

        <div class="overlay"></div>

        <div class="left-content">

            <h1>
                Join With Us
            </h1>

            <p>
                Create your account and enjoy
                restaurant booking experience easily.
            </p>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="register-right">

        <div class="register-card">

            <!-- LOGO -->

            <div class="text-center mb-4">

                <div class="register-logo">

                    <i class="bi bi-person-plus"></i>

                </div>

                <h2>
                    Create Account
                </h2>

                <p class="text-muted">
                    Register your account
                </p>

            </div>

            <!-- FORM -->

            <form action="process/register_process.php"
                  method="POST">

                <!-- NAME -->

                <div class="mb-3">

                    <label class="form-label">

                        Full Name

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-person"></i>

                        </span>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter your name"
                               required>

                    </div>

                </div>

                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="form-label">

                        Email Address

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-envelope"></i>

                        </span>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter your email"
                               required>

                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="mb-4">

                    <label class="form-label">

                        Password

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>

                    </div>

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="register-btn">

                    Register

                </button>

            </form>

            <!-- LOGIN -->

            <div class="text-center mt-4">

                <p>

                    Already have an account?

                    <a href="login.php"
                       class="login-link">

                        Login

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

</body>
</html>