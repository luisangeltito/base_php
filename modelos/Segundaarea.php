<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Segundaarea{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$descripcion){
	$sql="INSERT INTO segundaarea (nombre,descripcion,condicion) VALUES ('$nombre','$descripcion','1')";
	return ejecutarConsulta($sql);
}

public function editar($idsegunda,$nombre,$descripcion){
	$sql="UPDATE segundaarea SET nombre='$nombre',descripcion='$descripcion' 
	WHERE idsegunda='$idsegunda'";
	return ejecutarConsulta($sql);
}
public function desactivar($idsegunda){
	$sql="UPDATE segundaarea SET condicion='0' WHERE idsegunda='$idsegunda'";
	return ejecutarConsulta($sql);
}
public function activar($idsegunda){
	$sql="UPDATE segundaarea SET condicion='1' WHERE idsegunda='$idsegunda'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idsegunda){
	$sql="SELECT * FROM segundaarea WHERE idsegunda='$idsegunda'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM segundaarea";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM segundaarea WHERE condicion=1";
	return ejecutarConsulta($sql);
}
public function obtsegundaarea($id){
	$sql="SELECT nombre FROM primerasubarea WHERE idprimerasub='$id'";
	return ejecutarConsultaSimpleFila($sql);
}
}

 ?>
