<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Correspondencia{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($documento,$usuario,$correlativo,$fecha,$horafecha,$remitente,$referencia,$hora,$fojas){
	
	$sql="INSERT INTO registro (codigotipodocumento,codigousuario,Nregistro,Fecha,Horafecha,Remitente,Referencia,Hora,Fojas) VALUES ('$documento','$usuario','$correlativo','$fecha','$horafecha','$remitente','$referencia','$hora','$fojas')";
	return ejecutarConsulta($sql);
}

public function insertarderivar($codigoregistro2,$usuarioDe,$responsabled,$fechad,$estadod,$observaciond){
	
	$sql="INSERT INTO seguimiento (codigoregistro,usuarioDe,codigousuario,observacion,estado,fecha) VALUES ('$codigoregistro2',$usuarioDe,'$responsabled','$observaciond','$estadod','$fechad')";
	return ejecutarConsulta($sql);
}

public function editar($codigoregistro,$documento,$remitente,$referencia,$hora,$fojas){
	$sql="UPDATE registro SET Remitente='$remitente',referencia='$referencia',codigotipodocumento='$documento', Hora='$hora', Fojas='$fojas'
	WHERE codigoregistro='$codigoregistro'";
	return ejecutarConsulta($sql);
}
public function firmar($codigoseguimiento,$fechaHoraActual){
	$sql="UPDATE seguimiento SET estadoacepta='1',fechafirma='$fechaHoraActual' WHERE codigoseguimiento='$codigoseguimiento'";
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
//select codigoregistro, Nregistro, Remitente, Referencia, Hora
//from registro
//where fecha='$fecha'

public function listar1($usuario){
	$sql="
	SELECT DISTINCT  
		r.codigoregistro, 
		r.Nregistro,
		r.Remitente,
		r.Referencia,
		r.Hora
	FROM registro r
	JOIN seguimiento s ON r.codigoregistro = s.codigoregistro
	JOIN usuario u ON s.codigousuario = u.idusuario
	WHERE u.idusuario = '$usuario';
          
		 ";
	return ejecutarConsulta($sql);
}
public function listar2($fecha){
	$sql="
	select codigoregistro, Nregistro, Remitente, Referencia, Hora
    from registro
    where fecha='$fecha';
          
		 ";
	return ejecutarConsulta($sql);
}

public function listarseguimiento($codigoregistro){
	$sql="SELECT s.codigoseguimiento, s.usuarioDe as de,s.codigousuario as para,u1.nombre as nombrede,u2.nombre as nombrepara,s.fecha,s.estado,s.estadoacepta,s.fechafirma,s.observacion
			FROM registro r, seguimiento s, usuario u1, usuario u2 
			WHERE r.codigoregistro = s.codigoregistro 
			and u2.idusuario = s.codigousuario 
			and u1.idusuario = s.usuarioDe 
			and r.codigoregistro = '$codigoregistro';
          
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
public function mostrarconvocatoria(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsultaSimpleFila($sql);
}
public function select(){
	$sql="SELECT * FROM documento WHERE condicion=1 ORDER BY tipo ASC";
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
