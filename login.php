
<?php

session_start();
include "config/db.php";

if(isset($_POST['email'])){

$email = $_POST['email'];
$password = $_POST['password'];

$q = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $q->fetch_assoc();

if($user){

if(password_verify($password,$user['password'])){

$_SESSION['user'] = $user['id'];

header("Location: index.php");
exit;

}else{
$err="Şifre yanlış";
}

}else{
$err="Kullanıcı yok";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5" style="max-width:400px">

<h3 class="text-center mb-4">Giriş Yap</h3>

<?php if(isset($err)): ?>
<div class="alert alert-danger"><?= $err ?></div>
<?php endif ?>

<form method="POST">

<input class="form-control mb-3" name="email" placeholder="Email" required>

<input class="form-control mb-3" name="password" type="password" placeholder="Şifre" required>

<button class="btn btn-dark w-100">Giriş</button>

</form>

</div>

</body>
</html>
