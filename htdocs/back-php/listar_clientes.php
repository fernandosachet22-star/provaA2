<?php

$con = new PDO("mysql:host=localhost;dbname=site_natacao;charset=utf8", 
"root", ""); 

$sql = "SELECT id, nome, depoimeto, imagem, DATE_FORMAT(data, '%d/%m/%Y') as data_formatada FROM clientes ORDER BY id DESC";
$qry = $con->prepare($sql);
$qry->execute();

$registros = $qry->fetchAll(PDO::FETCH_OBJ);
echo json_encode($registros);