<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Inscripcion{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($idpostulante,$idprimeraarea,$idsegundaarea,$idconvocatoria){
	$sql="INSERT INTO inscripcion (idpostulante,idalternativa,idsegunda,idconvocatoria,sorteo1,sorteo2) VALUES ('$idpostulante','$idprimeraarea','$idsegundaarea','$idconvocatoria','1','1')";
	return ejecutarConsulta($sql);
}

public function editar($idinscripcion,$idprimeraarea,$idsegundaarea,$idconvocatoria){
	$sql="UPDATE inscripcion SET idalternativa='$idprimeraarea',idsegunda='$idsegundaarea',idconvocatoria='$idconvocatoria'
	WHERE idinscripcion='$idinscripcion'";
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
public function mostrar($idinscripcion){
	$sql="SELECT * FROM inscripcion WHERE idinscripcion='$idinscripcion'";
	return ejecutarConsultaSimpleFila($sql);
}


//listar registros
public function listar(){
	$sql="SELECT i.idinscripcion,p.idpostulante,p.carnet, p.apellidonombre, a.nombre as primeraarea,s.nombre as segundaarea,c.nombre
			FROM postulante p, inscripcion i
			JOIN primeraarea a ON i.idalternativa = a.idalternativa
			JOIN segundaarea s ON i.idsegunda = s.idsegunda
			JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
			WHERE p.idpostulante = i.idpostulante
			and c.condicion = '1'
			order by p.apellidonombre desc";
	return ejecutarConsulta($sql);
}
public function buscarpostulante($carnet){
	$sql="SELECT * FROM postulante WHERE carnet = '$carnet' order by apellidonombre desc";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM postulante WHERE condicion=1";
	return ejecutarConsulta($sql);
}
public function validar($idpostulante){
	$sql="SELECT COUNT(i.idpostulante) as numero
			FROM inscripcion i
			JOIN convocatoria c on c.idconvocatoria=i.idconvocatoria
			WHERE i.idpostulante='$idpostulante'
            and c.condicion='1'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['numero'];
	return $resultado;
	
}
public function mostrarconvocatoria(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsultaSimpleFila($sql);
}
/*
public function mostrarconvocatoria(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	$dato=ejecutarConsultaSimpleFila($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['nombre'];
	return $resultado;
}*/
}

 ?>
