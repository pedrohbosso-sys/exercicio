<?php

$host   = "localhost";
$dbname = "funcionarios";
$user   = "postgres";
$pass   = "postgres";

try {

    $conexao = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);

    $sql = "SELECT * FROM funcionariosEMP";

    $resultado = $conexao->query($sql);

} catch (PDOException $e) {

    echo "Erro: " . $e->getMessage();

}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Funcionários</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f2f2f2;
    padding: 30px;
}

table{
    width: 700px;
    margin: auto;
    border-collapse: collapse;
    background-color: white;
}

th, td{
    border: 1px solid #ccc;
    padding: 12px;
    text-align: center;
}

th{
    background-color: #333;
    color: white;
}

h1{
    text-align: center;
}

</style>

</head>
<body>

<h1>Funcionários da Empresa</h1>

<table>

<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Cargo</th>
    <th>Salário</th>
</tr>

<?php foreach($resultado as $funcionario){ ?>

<tr>
    <td><?= $funcionario['id'] ?></td>
    <td><?= $funcionario['nome'] ?></td>
    <td><?= $funcionario['cargo'] ?></td>
    <td>R$ <?= $funcionario['salario'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>