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
$sql = "insert into produtos(descricao,preco) values('$descricao', $preco)";
if (mysqli_query($conexao, $sql)){
  echo "produto cadastrado!";
}
else{
  echo"erro: ". $sql . "<br>". mysqli_error($conexao);
}
?>