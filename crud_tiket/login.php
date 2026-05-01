<?php
session_start();
include 'koneksi.php';

$error = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM users 
         WHERE username='$username' 
         AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex justify-center items-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-96">

    <h1 class="text-2xl font-bold mb-6 text-center">
        Login RailTix
    </h1>

    <?php if($error){ ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input 
            type="text"
            name="username"
            placeholder="Username"
            required
            class="w-full border p-3 rounded mb-4"
        >

        <input 
            type="password"
            name="password"
            placeholder="Password"
            required
            class="w-full border p-3 rounded mb-4"
        >

        <button 
            type="submit"
            name="login"
            class="w-full bg-blue-600 text-white p-3 rounded"
        >
            Login
        </button>

    </form>

</div>

</body>
</html>