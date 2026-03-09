<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Designacion{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro                                                                  
public function insertar($codigotitulado,$codigodocente,$modalidad,$tema,$Date){
	$sql="INSERT INTO designacion (codigoestudiante,codtutor,modalidad,tema,fecha,estadopase) VALUES ('$codigotitulado','$codigodocente','$modalidad','$tema','$Date','0')";
	return ejecutarConsulta($sql);
}

public function insertarobservacion($codigodesignacion, $observacion, $fecha){
	$sql="INSERT INTO modalidadobservacion (codigodesignacion,observacion,fecha) VALUES ('$codigodesignacion','$observacion','$fecha')";
	return ejecutarConsulta($sql);
}

public function insertartribunal($codigodesignacion,$codigotribunal){
	$sql="INSERT INTO designaciontribunal (codigodesignacion,codigodocente,estadopase,estadoentrega,fechalimite) VALUES ('$codigodesignacion','$codigotribunal','0','0','0000-00-00')";
	return ejecutarConsulta($sql);
}

public function editar($codigodesignacion,$codigodocente,$tema,$Date){
	$sql="UPDATE  designacion 
	SET codtutor='$codigodocente',
	tema='$tema',
	fecha='$Date'
	WHERE codigodesignacion='$codigodesignacion'";
	return ejecutarConsulta($sql);
}

public function editart($codigodesignacion,$codigodocente,$codigotutorpas){
	$sql="UPDATE designaciontribunal SET codigodocente='$codigodocente' 
	      WHERE codigodesignacion='$codigodesignacion'
		  and codigodocente='$codigotutorpas'";
	return ejecutarConsulta($sql);
}
public function desactivar($codigodesignacion){
	$sql="UPDATE designacion SET estadohabilitado='1' WHERE codigodesignacion='$codigodesignacion'";
	return ejecutarConsulta($sql);
}
public function activar($codigodesignacion){
	$sql="UPDATE designacion SET estadohabilitado='0' WHERE codigodesignacion='$codigodesignacion'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($codigodesignacion){
	$sql="SELECT * FROM designacion WHERE codigodesignacion='$codigodesignacion'";
	return ejecutarConsultaSimpleFila($sql);
}
public function mostrartema($codigodesignacion){
	$sql="SELECT tema FROM designacion WHERE codigodesignacion='$codigodesignacion'";
	return ejecutarConsultaSimpleFila($sql);
}
public function mostrartutor1($codigodesignacion){
	$sql="select d.codigodocente 
			from designaciontribunal d 
			where d.codigodesignacion= $codigodesignacion
			LIMIT 0,1";
	return ejecutarConsultaSimpleFila($sql);
}
public function mostrartutor2($codigodesignacion){
	$sql="select d.codigodocente 
			from designaciontribunal d 
			where d.codigodesignacion= $codigodesignacion
			LIMIT 1,1";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql=" SELECT d.codigodesignacion,d.codigoestudiante,o.nombres,o.carnet,o.celular,o.correo,e.nombreapellido, d.tema, d.estadohabilitado
           FROM designacion d 
           JOIN titulados o ON o.codigotitulado = d.codigoestudiante 
		   JOIN docente e ON e.codigodocente = d.codtutor
			";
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
public function obtenercodigo($codigotitulado){
	$sql="select MAX(codigodesignacion) as designacion
			from designacion d
			where d.codigoestudiante ='$codigotitulado' ";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['designacion'];
	return $resultado;
	
}
public function mostrarconvocatoria(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsultaSimpleFila($sql);
}

public function validarpostulante($codigoestudiante){
	$sql="SELECT count(codigoestudiante) as pase FROM designacion WHERE codigoestudiante='$codigoestudiante'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['pase'];
	return $resultado;
	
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
