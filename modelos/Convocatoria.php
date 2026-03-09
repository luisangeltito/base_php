<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Convocatoria{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$fecha){
	$sql="INSERT INTO convocatoria (nombre,fecha,condicion) VALUES ('$nombre','$fecha','1')";
	return ejecutarConsulta($sql);
}

public function editar($idconvocatoria,$nombre,$fecha){
	$sql="UPDATE convocatoria SET nombre='$nombre',fecha='$fecha' 
	WHERE idconvocatoria='$idconvocatoria'";
	return ejecutarConsulta($sql);
}
public function desactivar($idconvocatoria){
	$sql="UPDATE convocatoria SET condicion='0' WHERE idconvocatoria='$idconvocatoria'";
	return ejecutarConsulta($sql);
}
public function activar($idconvocatoria){
	$sql="UPDATE convocatoria SET condicion='1' WHERE idconvocatoria='$idconvocatoria'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idconvocatoria){
	$sql="SELECT * FROM convocatoria WHERE idconvocatoria='$idconvocatoria'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM convocatoria
	      order by fecha desc";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsulta($sql);
}
}

 ?>
