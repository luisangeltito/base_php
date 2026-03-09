<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Primeraarea{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$descripcion){
	$sql="INSERT INTO primeraarea (nombre,descripcion,condicion) VALUES ('$nombre','$descripcion','1')";
	return ejecutarConsulta($sql);
}

public function editar($idalternativa,$nombre,$descripcion){
	$sql="UPDATE primeraarea SET nombre='$nombre',descripcion='$descripcion' 
	WHERE idalternativa='$idalternativa'";
	return ejecutarConsulta($sql);
}
public function desactivar($idalternativa){
	$sql="UPDATE primeraarea SET condicion='0' WHERE idalternativa='$idalternativa'";
	return ejecutarConsulta($sql);
}
public function activar($idalternativa){
	$sql="UPDATE primeraarea SET condicion='1' WHERE idalternativa='$idalternativa'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idalternativa){
	$sql="SELECT * FROM primeraarea WHERE idalternativa='$idalternativa'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM primeraarea";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM primeraarea WHERE condicion=1";
	return ejecutarConsulta($sql);
}
public function obtprimeraarea($id){
	$sql="SELECT nombre FROM primerasubarea WHERE idprimerasub='$id'";
	return ejecutarConsultaSimpleFila($sql);
}
}

 ?>
