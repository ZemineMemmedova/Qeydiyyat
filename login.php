<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    
    $trueUser = "rasim";
    $truePass = "12345";

    if ($username === $trueUser && $password === $truePass) {
        
        $_SESSION["user"] = $username;
        header("Location: dashboard.php"); 
        exit;
    } else {
        $error = "Yanlış istifadəçi adı və ya şifrə";
    }
}
?>

<form method="post">
    <input type="text" name="username" placeholder="İstifadəçi adı">
    <br><br>
    <input type="password" name="password" placeholder="Şifrə">
    <br><br>
    <button type="submit">Daxil ol</button>
</form>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
