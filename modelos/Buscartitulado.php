<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Buscartitulado{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$fecha1,$fecha2,$codigoborrador){
	
	$sql="INSERT INTO notarespuesta (codigoborrador,nota,fechaelaboracion,fechaentrega) VALUES ('$codigoborrador','$nombre','$fecha1','$fecha2')";
	return ejecutarConsulta($sql);
}

public function editar($codigoregistro,$documento,$remitente,$referencia,$hora,$fojas){
	$sql="UPDATE registro SET Remitente='$remitente',referencia='$referencia',codigotipodocumento='$documento', Hora='$hora', Fojas='$fojas'
	WHERE codigoregistro='$codigoregistro'";
	return ejecutarConsulta($sql);
}
public function desactivar($codigoinformed,$usuario,$fechaentrega){
	$sql="UPDATE registroinformesdocente 
	     SET estadoentrega='1' , usuarioentrega='$usuario', fechaentrega='$fechaentrega' 
		 WHERE codigoinformed='$codigoinformed'"; 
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
public function listardocente($codigodocente){
	$sql="SELECT s.codigodesignacion,e.codigodocente ,t.carnet, t.nombres,n.grado, n.nombreapellido, s.modalidad,e.fechalimite, e.estadopase, e.estadoentrega
            FROM designaciontribunal e 
			JOIN designacion s ON s.codigodesignacion=e.codigodesignacion 
			JOIN titulados t ON t.codigotitulado = s.codigoestudiante 
            JOIN docente n ON n.codigodocente = s.codtutor 
			WHERE e.codigodocente='$codigodocente'
		 ";
	return ejecutarConsulta($sql);
}
public function listartribunal($codigodocente){
	$sql="SELECT e.codigodesignacion, s.nombres, l.codigodocente, d.nombreapellido 
	FROM titulados s ,designacion e, designaciontribunal l, docente d 
	WHERE s.codigotitulado= e.codigoestudiante 
	and e.codigodesignacion=l.codigodesignacion 
	and l.codigodocente=d.codigodocente 
	and e.codigodesignacion= '$codigodocente'
		 ";
	return ejecutarConsulta($sql);
}
public function listarborradores($codigoestudiante){
	$sql="
	     SELECT r.codigoborrador, r.codigoestudiante, r.referencia, r.fojas, r.fecharecepcion 
		 FROM registroborradores r
		 WHERE r.codigoestudiante = '$codigoestudiante'
		 ";
	return ejecutarConsulta($sql);
}
/*
public function listarhistorial($codigodesignacion){
	$sql="SELECT e.codigodesignacion,e.referencia, e.fecha, e.estadopase
            FROM registroinformesdocente e 
			WHERE e.codigodesignacion='$codigodesignacion'
		 ";
	return ejecutarConsulta($sql);
}*/
public function listarhistorial($codigodesignacion, $codigodocente){
	$sql="SELECT e.codigoinformed, e.codigodesignacion,t.nombres,e.referencia, date_format(e.fecharecepcion,'%d-%m-%Y')as fecha, e.hora,e.foja,e.estadopase, estadoentrega
            FROM registroinformesdocente e 
            JOIN designacion d ON d.codigodesignacion = e.codigodesignacion
            JOIN titulados t ON t.codigotitulado = d.codigoestudiante
			WHERE e.codigodesignacion='$codigodesignacion'
			and e.codigodocente = '$codigodocente'
		 ";
	return ejecutarConsulta($sql);
}

public function listarhitoborradores($codigodesignacion){
	$sql="SELECT t.codigotitulado, d.codigodesignacion, t.nombres, r.referencia, r.fecharecepcion
			FROM titulados t, designacion d, registroborradores r
			WHERE d.codigodesignacion =  r.codigoestudiante
			and t.codigotitulado =  d.codigoestudiante
			and d.codigodesignacion = '$codigodesignacion'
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


public function validar($codigoinformed){
	$sql="select e.estadoentrega,e.usuarioentrega, u.nombre, fechaentrega
			from registroinformesdocente e
            JOIN usuario u ON e.usuarioentrega = u.idusuario
            where e.codigoinformed='$codigoinformed'";
	return ejecutarConsultaSimpleFila($sql);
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
