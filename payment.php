<?php

include '../../includes/config.php';

/*
========================
AMBIL DATA FORM
========================
*/

$name = $_POST['name'];

$email = $_POST['email'];

$password = $_POST['password'];

/*
========================
HASH PASSWORD
========================
*/

$hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

/*
========================
DEFAULT ROLE
========================
*/

$role = "customer";

/*
========================
CEK EMAIL SUDAH ADA
========================
*/

$cek = mysqli_query(

    $conn,

    "SELECT * FROM users
    WHERE email='$email'"

);

if(mysqli_num_rows($cek) > 0){

    echo "

    <script>

        alert('Email sudah digunakan');

        window.location='../register.php';

    </script>

    ";

    exit;
}

/*
========================
INSERT DATABASE
========================
*/

mysqli_query(

    $conn,

    "INSERT INTO users
    (name,email,password,role)

    VALUES

    ('$name','$email','$hash','$role')"

);

/*
========================
REDIRECT
========================
*/

header("Location: ../login.php");