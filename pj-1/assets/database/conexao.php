<?php

$local = "localhost";
$usuario = "henry";
$senha = "sua_senha";
$bd = "aplication";

$mysqli = new mysqli($local, $usuario, $senha, $bd);

if ($mysqli->error) {

    die("Falha a conectar o banco de dados " . $mysqli->error);
    echo "conexão não estabelicido";
}
?>
