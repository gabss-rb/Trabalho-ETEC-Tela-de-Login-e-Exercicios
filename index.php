<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    //email=aluno@etec.com | senha=123
    if($email=="aluno@etec.com" && $senha=="123"){
        header('location:menu.php?email='. $email);

    }
    else{
        echo "<span>Email e/ou senha incorretos!</span>";
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
    <div>
        <h1>Área Restrita</h1>
        <form action="#" method="post">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="senha" placeholder="Senha" required><br>
            <input type="submit" value="Entrar"><br>
        </form>
    </div>
</body>
</html>     