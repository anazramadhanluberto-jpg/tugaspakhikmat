<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Forgot Password</title>

    <!-- BOOTSTRAP -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- ICON -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
          href="../assets/css/forgot.css">

</head>

<body>

<div class="forgot-page">

    <!-- LEFT -->

    <div class="forgot-left">

        <div class="left-content">

            <h1>
                Forgot Password?
            </h1>

            <p>
                Don't worry, enter your email
                and reset your password easily.
            </p>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="forgot-right">

        <div class="forgot-card">

            <!-- ICON -->

            <div class="text-center mb-4">

                <div class="forgot-logo">

                    <i class="bi bi-shield-lock"></i>

                </div>

                <h2>
                    Reset Password
                </h2>

                <p class="text-muted">
                    Enter your email address
                </p>

            </div>

            <!-- FORM -->

            <form action="process/forgot_process.php"
                  method="POST">

                <!-- EMAIL -->

                <div class="mb-4">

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

                <!-- BUTTON -->

                <button type="submit"
                        class="forgot-btn">

                    Submit

                </button>

            </form>

            <!-- LOGIN -->

            <div class="text-center mt-4">

                <p>

                    Remember your password?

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