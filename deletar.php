<?php

$servidor = "localhost:3307";
$usuario = "root";
$senha = "";
$banco = "login";

$conexao =    mysqli_connect($servidor, $usuario, $senha, $banco);

if(!$conexao){
  die("conexão falhou: " . mysqli_connect_error());
}
$descricao = $_GET['descricao'];

echo("conectado!");
$sql = "delete from produtos where descricao = '$descricao'";
if (mysqli_query($conexao, $sql)){
  echo "produto excluido!";
}
else{
  echo"erro: ". $sql . "<br>". mysqli_error($conexao);
}
?>