<?php

$nome = $_GET['nome'];
$depoimeto = $_GET['depoimeto'];
$imagem = $_GET['imagem']; 

$con = new PDO("mysql:host=localhost;dbname=site_natacao;charset=utf8", 
"root", ""); 

$sql = "INSERT INTO clientes (nome, depoimeto, imagem, data) 
        VALUES (:nome, :depoimeto, :imagem, NOW())";
$qry = $con->prepare($sql);
$qry->bindParam(":nome", $nome, PDO::PARAM_STR);
$qry->bindParam(":depoimeto", $depoimeto, PDO::PARAM_STR);
$qry->bindParam(":imagem", $imagem, PDO::PARAM_STR);
$qry->execute();

echo json_encode(['status' => 'sucesso']);