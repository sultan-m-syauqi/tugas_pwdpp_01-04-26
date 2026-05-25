<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{
            font-family: Arial;
        }
        .box{
            width: 300px;
            border: 1px solid #000;
            padding: 15px;
            margin: 80px auto;
        }
        h3{
            text-align: center;
        }
        input{
            width: 100%;
            padding: 5px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>LOGIN</h3>
    <form method="post">
        Username
        <input type="text" name="user" required>

        Password
        <input type="password" name="pass" required>

        <br><br>
        <input type="submit" name="login" value="LOGIN">
    </form>

<?php
if(isset($_POST['login'])){
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    if($user=="admin" && $pass=="123"){
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    }else{
        echo "<p style='color:red; text-align:center;'>Login gagal!</p>";
    }
}
?>

</div>

</body>
</html>