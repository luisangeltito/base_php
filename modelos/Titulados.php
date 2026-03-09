<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Titulados{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($carnet,$apellidonombre,$ciudad,$telefono,$correo,$egreso,$genero){
	$sql="INSERT INTO postulante (carnet,apellidonombre,ciudad,telefono,correo,egreso,genero,estado) VALUES ('$carnet','$apellidonombre','$ciudad','$telefono','$correo','$egreso','$genero','1')";
	return ejecutarConsulta($sql);
}

public function editar($idpostulante,$carnet,$apellidonombre,$ciudad,$telefono,$genero,$correo,$egreso){
	$sql="UPDATE postulante SET carnet='$carnet',apellidonombre='$apellidonombre',ciudad='$ciudad',telefono='$telefono',correo='$correo',egreso='$egreso',genero='$genero'
	WHERE idpostulante='$idpostulante'";
	return ejecutarConsulta($sql);
}
public function desactivar($idpostulante){
	$sql="UPDATE postulante SET estado='0' WHERE idpostulante='$idpostulante'";
	return ejecutarConsulta($sql);
}
public function activar($idpostulante){
	$sql="UPDATE postulante SET estado='1' WHERE idpostulante='$idpostulante'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idpostulante){
	$sql="SELECT * FROM postulante WHERE idpostulante='$idpostulante'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM postulante
	      order by apellidonombre desc";
	return ejecutarConsulta($sql);
}
public function buscarpostulante($carnet){
	$sql="SELECT * FROM postulante WHERE carnet = '$carnet' order by apellidonombre desc";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct

public function select(){
	$sql="SELECT d.codigodesignacion, t.codigotitulado,t.nombres, t.carnet
			FROM titulados t, designacion d
			WHERE t.codigotitulado=d.codigoestudiante";
	return ejecutarConsulta($sql);
}
public function selecttitulado(){
	$sql="SELECT t.codigotitulado,t.nombres, t.carnet
			FROM titulados t
			";
	return ejecutarConsulta($sql);
}

public function selectdesignacion(){
	$sql="SELECT d.codigodesignacion, t.nombres, t.carnet
			FROM designacion d, titulados t
			WHERE d.codigoestudiante = t.codigotitulado";
	return ejecutarConsulta($sql);
}
public function selectdocente(){
	$sql="SELECT codigodocente, nombreapellido, grado
			FROM docente
			";
	return ejecutarConsulta($sql);
}
public function validar($carnet){
	$sql="SELECT count(carnet)as numero FROM postulante WHERE carnet='$carnet'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['numero'];
	return $resultado;
	
}
}


 ?>
