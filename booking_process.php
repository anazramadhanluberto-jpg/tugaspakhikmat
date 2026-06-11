<?php

include '../../includes/config.php';

/*
========================
AMBIL DATA
========================
*/

$token = $_POST['token'];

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
CEK TOKEN
========================
*/

$cek = mysqli_query(

    $conn,

    "SELECT * FROM users
    WHERE reset_token='$token'"

);

if(mysqli_num_rows($cek) == 0){

    echo "

    <script>

        alert('Token tidak valid');

        window.location='../forgot_password.php';

    </script>

    ";

    exit;
}

/*
========================
UPDATE PASSWORD
========================
*/

mysqli_query(

    $conn,

    "UPDATE users

    SET

    password='$hash',
    reset_token=''

    WHERE reset_token='$token'"

);

/*
========================
SUCCESS
========================
*/

echo "

<script>

    alert('Password berhasil direset');

    window.location='../login.php';

</script>

";