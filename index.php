<?php

include '../../includes/config.php';

/*
========================
AMBIL EMAIL
========================
*/

$email = $_POST['email'];

/*
========================
CEK EMAIL ADA?
========================
*/

$cek = mysqli_query(

    $conn,

    "SELECT * FROM users
    WHERE email='$email'"

);

if(mysqli_num_rows($cek) == 0){

    echo "

    <script>

        alert('Email tidak ditemukan');

        window.location='../forgot_password.php';

    </script>

    ";

    exit;
}

/*
========================
GENERATE TOKEN
========================
*/

$token = md5(
    uniqid(rand(), true)
);

/*
========================
UPDATE TOKEN
========================
*/

mysqli_query(

    $conn,

    "UPDATE users

    SET reset_token='$token'

    WHERE email='$email'"

);

/*
========================
REDIRECT RESET PASSWORD
========================
*/

header(
    "Location: ../reset_password.php?token=$token"
);