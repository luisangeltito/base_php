<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Temassorteados{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($idinscripcion, $idtema1, $idtema2){
	$sql="INSERT INTO sorteotemaprimeraarea (idinscripcion, idtema1, idtema2, notadefensa, descripcion) VALUES ('$idinscripcion','$idtema1','$idtema2','0','ninguna')";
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
	$sql="UPDATE inscripcion SET sorteo1='0' WHERE idinscripcion='$idinscripcion'";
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
	$sql="SELECT i.idinscripcion,p.carnet, p.apellidonombre, a.nombre as primeraarea,a.descripcion, a.idprimerasub1, a.idprimerasub2
			FROM postulante p, inscripcion i
			JOIN primeraarea a ON i.idalternativa = a.idalternativa
			JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
			WHERE p.idpostulante = i.idpostulante
			and i.idinscripcion='$idinscripcion'
			and c.condicion = '1'";
	return ejecutarConsultaSimpleFila($sql);
}


//listar registros
public function listarprimeraarea($idalternativa, $convocatoria){
	$sql="SELECT p.carnet, p.apellidonombre, a.nombre, b.tema as tema1,b.asignatura as asignatura1, b.numero as numero1,f.asignatura as asignatura2,f.tema as tema2, f.numero as numero2
			FROM inscripcion i 
			JOIN sorteotemaprimeraarea s ON i.idinscripcion=s.idinscripcion 
			JOIN postulante p ON p.idpostulante = i.idpostulante 
			JOIN primeraarea a ON a.idalternativa = i.idalternativa 
			JOIN bancotemas b ON b.idtema = s.idtema1 
			JOIN bancotemas f ON f.idtema = s.idtema2 
			WHERE i.idconvocatoria='$convocatoria' 
			and i.idalternativa='$idalternativa'
			ORDER by a.nombre ASC ";
	return ejecutarConsulta($sql);
}
public function listarsegundaarea($idalternativa, $convocatoria){
	$sql="SELECT p.carnet, p.apellidonombre, a.nombre, b.tema as tema1,b.asignatura as asignatura1, b.numero as numero1,f.asignatura as asignatura2,f.tema as tema2, f.numero as numero2
			FROM inscripcion i 
			JOIN sorteotemasegundaarea s ON i.idinscripcion=s.idinscripcion 
			JOIN postulante p ON p.idpostulante = i.idpostulante 
			JOIN segundaarea a ON a.idsegunda = i.idsegunda 
			JOIN bancotemas b ON b.idtema = s.idtema1 
			JOIN bancotemas f ON f.idtema = s.idtema2 
			WHERE i.idconvocatoria='$convocatoria'
			and i.idsegunda='$idalternativa'
			ORDER by p.apellidonombre ASC, s.fechasorteo ASC
			
		    
			
			";
	return ejecutarConsulta($sql);
}
public function buscaralternativa($alternativa){
	$sql="SELECT i.idinscripcion,p.idpostulante,p.carnet, p.apellidonombre, a.nombre as primeraarea, i.sorteo1
			FROM postulante p, inscripcion i
			JOIN primeraarea a ON i.idalternativa = a.idalternativa
			JOIN segundaarea s ON i.idsegunda = s.idsegunda
			JOIN convocatoria c ON i.idconvocatoria = c.idconvocatoria
			WHERE p.idpostulante = i.idpostulante
			and c.condicion = '1'
			and i.idalternativa='$alternativa'
			order by p.apellidonombre desc";
	return ejecutarConsulta($sql);
}
public function listartemas($idalternativa){
	$sql="SELECT DISTINCT b.numero,b.tema, b.asignatura, b.condicion
			FROM bancotemas b, primeraarea p 
			WHERE p.idalternativa='$idalternativa' 
			and p.idprimerasub1 = b.idprimerasub
			UNION
			SELECT DISTINCT b.numero,b.tema, b.asignatura, b.condicion
			FROM bancotemas b, primeraarea p 
			WHERE p.idalternativa='$idalternativa' 
			and p.idprimerasub2 = b.idprimerasub";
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
	$sql="SELECT * FROM convocatoria";
	return ejecutarConsulta($sql);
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
