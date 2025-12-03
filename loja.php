<?php

$login = $_POST['nome'];
$senha = $_POST['senha'];
if (($login=="bruno" ) and ($senha=="123"))
  echo "Entrou!";
else
  echo "erro no login da conta";
header("Location: principal.php")

?>
<br>
<a href="login.php">voltar</a>