<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Sorteosegunda{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($idinscripcion, $idtema1, $idtema2){
	$fechasorteo=date("Y-m-d H:i:s");
	$sql="INSERT INTO sorteotemasegundaarea (idinscripcion, idtema1, idtema2,fechasorteo,notadefensa, descripcion) VALUES ('$idinscripcion','$idtema1','$idtema2','$fechasorteo','0','ninguna')";
	return ejecutarConsulta($sql);
}

public function editar($idinscripcion,$idprimeraarea,$idsegundaarea,$idconvocatoria){
	$sql="UPDATE inscripcion SET idalternativa='$idprimeraarea',idsegunda='$idsegundaarea',idconvocatoria='$idconvocatoria'
	WHERE idinscripcion='$idinscripcion'";
	return ejecutarConsulta($sql);
}
public function desactivar($idtema){
	$sql="UPDATE bancotemas SET condicion='0' WHERE idtema='$idtema'";
	return ejecutarConsulta($sql);
}
public function desactivarsorteo($idinscripcion){
	$sql="UPDATE inscripcion SET sorteo2='0' WHERE idinscripcion='$idinscripcion'";
	return ejecutarConsulta($sql);
}
public function validarsorteo($idinscripcion){
	$sql="SELECT *
          FROM inscripcion
          WHERE idinscripcion='$idinscripcion'";
	return ejecutarConsultaSimpleFila($sql);
}
public function activarbancotemas(){
	$sql="UPDATE bancotemas SET condicion='1'";
	return ejecutarConsulta($sql);
}
public function activar($idpostulante){
	$sql="UPDATE postulante SET condicion='1' WHERE idpostulante='$idpostulante'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idinscripcion){
	$sql="SELECT i.idinscripcion,p.carnet, p.apellidonombre, a.nombre as segundaarea,a.descripcion, a.idsegundasub1, a.idsegundasub2
			FROM postulante p, inscripcion i
			JOIN segundaarea a ON i.idsegunda = a.idsegunda
			JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
			WHERE p.idpostulante = i.idpostulante
			and i.idinscripcion='$idinscripcion'
			and c.condicion = '1'";
	return ejecutarConsultaSimpleFila($sql);
}


//listar registros
public function listar(){
	$sql="SELECT i.idinscripcion,p.idpostulante,p.carnet, p.apellidonombre, a.nombre as primeraarea, i.sorteo1
			FROM postulante p, inscripcion i
			JOIN primeraarea a ON i.idalternativa = a.idalternativa
			JOIN segundaarea s ON i.idsegunda = s.idsegunda
			JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
			WHERE p.idpostulante = i.idpostulante
			and c.condicion = '1'
			order by p.apellidonombre desc";
	return ejecutarConsulta($sql);
}
public function buscaralternativa($alternativa){
	$sql="SELECT i.idinscripcion,p.idpostulante,p.carnet, p.apellidonombre, s.nombre as segundaarea, i.sorteo2
			FROM postulante p, inscripcion i
			JOIN primeraarea a ON i.idalternativa = a.idalternativa
			JOIN segundaarea s ON i.idsegunda = s.idsegunda
			JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
			WHERE p.idpostulante = i.idpostulante
			and c.condicion = '1'
			and i.idsegunda='$alternativa'
			order by p.apellidonombre desc";
	return ejecutarConsulta($sql);
}
public function listartemas($idalternativa){
	$sql="  SELECT b.numero,b.tema, b.asignatura, b.condicion
			FROM bancotemas b, segundaarea p 
			WHERE p.idsegunda='$idalternativa' 
			and p.idsegundasub1 = b.idprimerasub
			UNION
	        SELECT b.numero,b.tema, b.asignatura, b.condicion
			FROM bancotemas b, segundaarea p 
			WHERE p.idsegunda='$idalternativa' 
			and p.idsegundasub2 = b.idprimerasub
			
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
public function mostrarconvocatoria(){
	$sql="SELECT * FROM convocatoria WHERE condicion=1";
	return ejecutarConsultaSimpleFila($sql);
}
public function sortear($idprimerasub){
	$sql="select * 
		  from bancotemas
	      WHERE idprimerasub='$idprimerasub'
	      and condicion = '1'
		  order by rand()
		  limit 1";
	return ejecutarConsultaSimpleFila($sql);
}
public function validartemas($idprimerasub){
	$sql="SELECT COUNT(idprimerasub) as numero 
		  FROM bancotemas 
		  WHERE idprimerasub='$idprimerasub' 
		  and condicion='1'";
	$dato=ejecutarConsulta($sql);
	$fila=$dato->fetch_assoc();
	$resultado=$fila['numero'];
	return $resultado;
}
public function activartemas($idprimerasub){
	$sql="update bancotemas set condicion = '1'
          WHERE idprimerasub = '$idprimerasub'";
	return ejecutarConsulta($sql);
}

}

 ?>
