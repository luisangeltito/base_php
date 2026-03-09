<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Documento{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$descripcion){
	$sql="INSERT INTO documento (tipo,descripcion,condicion) VALUES ('$nombre','$descripcion','1')";
	return ejecutarConsulta($sql);
}

public function editar($iddocumento,$nombre,$descripcion){
	$sql="UPDATE documento SET tipo='$nombre',descripcion='$descripcion' 
	WHERE codigodocumento='$iddocumento'";
	return ejecutarConsulta($sql);
}
public function desactivar($iddocumento){
	$sql="UPDATE documento SET condicion='0' WHERE codigodocumento='$iddocumento'";
	return ejecutarConsulta($sql);
}
public function activar($iddocumento){
	$sql="UPDATE documento SET condicion='1' WHERE codigodocumento='$iddocumento'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($iddocumento){
	$sql="SELECT * FROM documento WHERE codigodocumento='$iddocumento'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM documento 
	      order by tipo desc";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsulta($sql);
}
}

 ?>
