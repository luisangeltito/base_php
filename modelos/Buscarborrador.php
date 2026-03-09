<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Buscarborrador{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($codigotitulado,$referencia,$fojas,$fecha,$fechalimite,$horafecha,$usuario){
	
	$sql="INSERT INTO registroborradores (codigoestudiante,referencia,fojas,fecha,fechalimite,horafecha,usuario) VALUES ('$codigotitulado','$referencia','$fojas','$fecha','$fechalimite','$horafecha','$usuario')";
	return ejecutarConsulta($sql);
}
public function editarfechadesignacion($codigotitulado, $fechalimite){
	$sql="UPDATE designaciontribunal 
	      SET fechalimite='$fechalimite', estadoentrega='0'
	      WHERE codigodesignacion='$codigotitulado'";
	return ejecutarConsulta($sql);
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
public function listar($gestion){
	$sql="
	     SELECT t.carnet, t.nombres,r.referencia, r.fecha, r.fojas,r.horafecha
			FROM registroborradores r 
			JOIN designacion d on d.codigodesignacion = r.codigoestudiante 
			JOIN titulados t on t.codigotitulado = d.codigoestudiante 
			WHERE YEAR(r.fecha) = '$gestion'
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
public function validarpase($codigodesignacion){
	$sql="
	SELECT sum(estadopase)as total
	FROM designaciontribunal
	WHERE codigodesignacion='$codigodesignacion'
	";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['total'];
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
