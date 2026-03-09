<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class RegistroTutorias{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($codigodocente,$tipo,$estudiante,$registro1,$fecha,$modalidad){
	//$fechaentrega="0000-00-00";
	$estado="0";
	$sql="INSERT INTO registrotutorias (codigodocente,estudiante,tipo,registro,fecha,modalidad,estado)
	VALUES ('$codigodocente','$estudiante','$tipo','$registro1','$fecha','$modalidad','$estado')";
	return ejecutarConsulta($sql);
}
public function cambiarestadopase($codigotitulado,$pase, $codigodocente){
	$sql="UPDATE designaciontribunal SET estadopase='$pase', estadoentrega='1'
	WHERE codigodesignacion='$codigotitulado'
	and codigodocente=$codigodocente";
	return ejecutarConsulta($sql);
}
public function sumarestadopase($codigotitulado,$pase){
	$sql="UPDATE designacion 
	SET estadopase='$pase'
	WHERE codigodesignacion='$codigotitulado'";
	return ejecutarConsulta($sql);
}


public function obtenerpase($codigotitulado,$codigodocente){
	$sql="SELECT d.estadopase
			FROM designaciontribunal d
			WHERE d.codigodesignacion = '$codigotitulado'
			and d.codigodocente='$codigodocente'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['estadopase'];
	return $resultado;
	
}


public function editar($codigoregistro,$documento,$remitente,$referencia,$hora,$fojas){
	$sql="UPDATE registro SET Remitente='$remitente',referencia='$referencia',codigotipodocumento='$documento', Hora='$hora', Fojas='$fojas'
	WHERE codigoregistro='$codigoregistro'";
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
public function mostrar($codigoregistro){
	$sql="SELECT * FROM registro WHERE codigoregistro='$codigoregistro'";
	return ejecutarConsultaSimpleFila($sql);
}


//listar registros
public function listar(){
	$sql="select r.codigo, d.nombreapellido, r.estudiante,r.tipo,r.registro,r.modalidad
			from registrotutorias r, docente d
			WHERE r.codigodocente = d.codigodocente
		 ";
	return ejecutarConsulta($sql);
}
public function correlativo($gestion){
	$sql="select MAX(Nregistro)as numero
                                          from registro
                                          where year(Fecha)= '$gestion'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['numero']+1;
	return $resultado;
	
}
public function buscarpostulante($carnet){
	$sql="SELECT * FROM postulante WHERE carnet = '$carnet' order by apellidonombre desc";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct

public function validar($referencia,$remitente,$gestion){
	$sql="select COUNT(Nregistro) as numero 
			from registro  
            where Remitente='$remitente' 
			and Referencia = '$referencia'
			and year(Fecha)='$gestion'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['numero'];
	return $resultado;
	
}
public function validardesignacion($codigodesignacion, $codigodocente){
	$sql="SELECT count(codigodocente) as pase
			FROM designaciontribunal
			WHERE codigodesignacion='$codigodesignacion'
			AND codigodocente='$codigodocente'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['pase'];
	return $resultado;
	
}
public function obtenerpasedesignacion($codigodesignacion){
	$sql="SELECT estadopase
			FROM designacion
			WHERE codigodesignacion='$codigodesignacion'
			";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['estadopase'];
	return $resultado;
	
}

public function mostrarconvocatoria(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsultaSimpleFila($sql);
}
public function select(){
	$sql="SELECT * FROM documento WHERE condicion=1";
	return ejecutarConsulta($sql);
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
