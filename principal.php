<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    *{margin:0;
    padding:0;
    }
    body{
      background: url('pastelao.jpg');
    }
    header{
       display:flex;
       width: 100%;
       align-items:center;
       justify-content:center;
       background-color: blue;
    }
    ul{
      display:flex
    }
    li{
      margin:1rem;
      display:flex;
      list-style: none;
      text-decoration:none;
      color:white;
      transition:1s;
    }
    li:hover{
     
      color: grey;
    }
    #data{
      height:auto;
      width: 100%;
      color:white;
      background-color: black;
      font-weight:700;
      font-size:140%;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:1rem;
      position:fixed;
      bottom:0;
    }
  </style>
</head>
<body>
  <header> <ul>
    <a href="produto.html"><li>cadastrar</li></a>
    <a href="consultar.php"><li>consultar</li></a>
    
    <a href="produto_modificar.html"><li>alterar</li></a>

    <a href="produto_deletar.html"><li>deletar</li></a>

  </ul></header>
  <div id="data">
    <p><?php
    date_default_timezone_set("America/Sao_Paulo");
    echo "hoje é dia: " . date('d/m/Y');
    echo "<br>";
    echo "". date("H:i:s")
    ?></p>
  </div>
</body>
</html>