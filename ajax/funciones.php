<?php
function hola($dato){
	$var="H".$dato;
	return $var;
}

function encontrarArea($dato){
	$mysql=new mysqli("localhost","root","","dbsistema");
	if ($mysql->connect_error)
	  die("Problemas con la conexión a la base de datos");
  
    $registros3=$mysql->query("select * 
	                          from  primerasubarea
							  where idprimerasub='$dato'") or
	die($mysql->error);
    $reg=$registros3->fetch_array();
	$var=$reg['nombre'];
	return $var;
}

?>
