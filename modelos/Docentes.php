<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Docentes{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$carnet,$departamento,$grado,$telefono,$celular,$correo,$direccion){
	$sql="INSERT INTO docente (nombreapellido,carnet,lugar,grado,telefono,celular,correoelectronico,domicilio,estadodocente) VALUES ('$nombre','$carnet','$departamento','$grado','$telefono','$celular','$correo','$direccion','1')";
	return ejecutarConsulta($sql);
}



public function editar($codigodocente,$nombre,$carnet,$departamento,$grado,$telefono,$celular,$correo,$direccion){
	$sql="UPDATE docente SET 
			nombreapellido='$nombre', 
			carnet='$carnet',
			lugar='$departamento',
			grado='$grado',
			telefono='$telefono',
			celular='$celular',
			correoelectronico='$correo',
			domicilio='$direccion'
			WHERE codigodocente='$codigodocente'";
	return ejecutarConsulta($sql);
}

//funcion para eliminar datos
public function eliminar($idpersona){
	$sql="DELETE FROM persona WHERE idpersona='$idpersona'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($codigodocente){
	$sql="SELECT * FROM docente WHERE codigodocente='$codigodocente'";
	return ejecutarConsultaSimpleFila($sql);
}

public function select(){
	$sql="select *
	      from docente";
	return ejecutarConsulta($sql);
}
//listar registros
public function listarp(){
	$sql="SELECT codigodocente, nombreapellido, grado, carnet, correoelectronico, celular
	      FROM docente
		  order by nombreapellido ASC";
	return ejecutarConsulta($sql);
}
public function listarc(){
	$sql="SELECT * 
	      FROM docente";
	return ejecutarConsulta($sql);
}
}

 ?>
