<?php
$email = "aluno@email.com";
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["la"];
    $b = $_POST["lb"];
    $c = $_POST["lc"];

    if ($a <= 0 || $b <= 0 || $c <= 0) {
        $resultado = "Erro: O valor inserido não pode ser 0.";
    } elseif (!(($a + $b > $c) && ($a + $c > $b) && ($b + $c > $a))) {
        $resultado = "Erro: lados inválidos, não forma um triângulo.";
    } else {
        if ($a == $b && $b == $c) {
            $tipoLado = "Equilátero";
        } elseif ($a == $b || $a == $c || $b == $c) {
            $tipoLado = "Isósceles";
        } else {
            $tipoLado = "Escaleno";
        }

        $lados = [$a, $b, $c];
        rsort($lados);

        $maior = $lados[0];
        $lado1 = $lados[1];
        $lado2 = $lados[2];

        if (($maior * $maior) == (($lado1 * $lado1) + ($lado2 * $lado2))) {
            $tipoAngulo = "Retângulo";
        } elseif (($maior * $maior) > (($lado1 * $lado1) + ($lado2 * $lado2))) {
            $tipoAngulo = "Obtusângulo";
        } else {
            $tipoAngulo = "Acutângulo";
        }

        $resultado = "Triângulo válido.<br>Classificação: $tipoLado e $tipoAngulo.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4</title>
    <style>
        *{
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f4f4;
        }

        header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #5a189a;
            color: white;
            padding: 20px;
        }

        a{
            font-size: 17px;
            text-decoration: none;
            color: white;
        }

        .btn:hover{
            color: red;
        }

        nav{
            background-color: #240046;
            padding: 10px;
            display: flex;
            justify-content: space-around;
            border: 1px solid black;
        }

        nav a:hover{
            color: #e0aaff;
        }

        main{
            text-align:center;
            margin-top:30px;
        }

        form{
            margin-top: 20px;
        }

        input{
            padding: 8px;
            width: 250px;
            border-radius:5px;
        }

        .resultado{
            margin-top: 20px;
            font-size: 20px;
            color: #10002b;
        }
        input[type=submit]{
            background-color: #5a189a;
            color:white;
        }
        input[type=submit]:hover {
            background-color:#240046;
        }
    </style>
</head>
<body>
    <header>
        <h1>Menu</h1>
        <div>
            <a href="#"><?php echo $email; ?></a> |
            <a href="index.php" class="btn">Sair</a>
        </div>
    </header>

    <nav>
        <a href="menu.php">Exercício 1</a>
        <a href="exercicio2.php">Exercício 2</a>
        <a href="exercicio3.php">Exercício 3</a>
        <a href="exercicio4.php">Exercício 4</a>
    </nav>

    <main>
        <h1>Classificação Completa do Triângulo</h1>
        <form method="POST">
            <label>Lado A:</label><br>
            <input type="number" name="la" step="0.1" required><br><br>

            <label>Lado B:</label><br>
            <input type="number" name="lb" step="0.1" required><br><br>

            <label>Lado C:</label><br>
            <input type="number" name="lc" step="0.1" required><br><br>

            <input type="submit" value="Verificar"><br>
        </form> 

        <div class="resultado">
            <?php echo $resultado; ?>
        </div>
    </main>
</body>
</html>