<?php

$codigo = $_GET['codigo'];

$con = new PDO("mysql:host=localhost;dbname=banco2;charset=utf8", 
"root", ""); 

$sql = "delete from lancamento where codigo = :codigo";
$qry = $con->prepare($sql);
$qry->bindParam(":codigo", $codigo, PDO::PARAM_STR);
$qry->execute();