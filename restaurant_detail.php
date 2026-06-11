<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reset Password</title>

    <!-- BOOTSTRAP -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- ICON -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
          href="../assets/css/reset.css">

</head>

<body>

<div class="reset-page">

    <!-- LEFT -->

    <div class="reset-left">

        <div class="left-content">

            <h1>
                Create New Password
            </h1>

            <p>
                Your new password must be secure
                and easy to remember.
            </p>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="reset-right">

        <div class="reset-card">

            <!-- LOGO -->

            <div class="text-center mb-4">

                <div class="reset-logo">

                    <i class="bi bi-key"></i>

                </div>

                <h2>
                    Reset Password
                </h2>

                <p class="text-muted">
                    Enter your new password
                </p>

            </div>

            <!-- FORM -->

            <form action="process/reset_process.php"
                  method="POST">

                <!-- TOKEN -->

                <input type="hidden"
                       name="token"
                       value="<?= $_GET['token']; ?>">

                <!-- PASSWORD -->

                <div class="mb-4">

                    <label class="form-label">

                        New Password

                    </label>

                    <div class="password-box">

                        <span class="password-icon">

                            <i class="bi bi-lock"></i>

                        </span>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Enter new password"
                               required>

                        <!-- EYE -->

                        <span class="toggle-password"
                              onclick="togglePassword()">

                            <i class="bi bi-eye"
                               id="eyeIcon"></i>

                        </span>

                    </div>

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="reset-btn">

                    Reset Password

                </button>

            </form>

            <!-- LOGIN -->

            <div class="text-center mt-4">

                <p>

                    Back to

                    <a href="login.php"
                       class="login-link">

                        Login

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

<!-- JS SHOW PASSWORD -->

<script>

function togglePassword(){

    const password =
    document.getElementById("password");

    const eye =
    document.getElementById("eyeIcon");

    /*
    ====================
    SHOW PASSWORD
    ====================
    */

    if(password.type === "password"){

        password.type = "text";

        eye.classList.remove("bi-eye");

        eye.classList.add("bi-eye-slash");

    }else{

        password.type = "password";

        eye.classList.remove("bi-eye-slash");

        eye.classList.add("bi-eye");

    }

}

</script>

</body>
</html>