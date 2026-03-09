<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Titulado{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($carnet,$nombre,$registro,$celular,$correo,$egreso,$sexo){
	$sql="INSERT INTO titulados(carnet,nombres,registro,celular,correo,egreso,estado,sexo) VALUES ('$carnet','$nombre','$registro','$celular','$correo','$egreso','1','$sexo')";
	return ejecutarConsulta($sql);
}



public function editar($carnet,$nombre,$registro,$celular,$correo,$egreso,$sexo){
	$sql="UPDATE titulados SET 
			nombres='$nombre', 
			carnet='$carnet',
			registro='$registro',
			celular='$celular',
			correo='$correo',
			egreso='$egreso',
			sexo='$sexo'";
	return ejecutarConsulta($sql);
}

//funcion para eliminar datos
public function eliminar($idpersona){
	$sql="DELETE FROM persona WHERE idpersona='$idpersona'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($codigotitulado){
	$sql="SELECT * FROM titulados WHERE codigotitulado='$codigotitulado'";
	return ejecutarConsultaSimpleFila($sql);
}

public function select(){
	$sql="select *
	      from docente";
	return ejecutarConsulta($sql);
}
//listar registros
public function listarp(){
	$sql="SELECT carnet,nombres,codigotitulado
	      FROM titulados
		  order by nombres ASC";
	return ejecutarConsulta($sql);
}
public function listarc(){
	$sql="SELECT * 
	      FROM docente";
	return ejecutarConsulta($sql);
}
}

 ?>
