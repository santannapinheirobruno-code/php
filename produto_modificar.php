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
$preco = $_GET['preco'];

echo("conectado!");
$sql = "update produtos set descricao = '$descricao' , preco = $preco WHERE 1";
if (mysqli_query($conexao, $sql)){
  echo "produto ealterado!";
}
else{
  echo"erro: ". $sql . "<br>". mysqli_error($conexao);
}
?>