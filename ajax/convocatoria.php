<?php 
require_once "../modelos/Convocatoria.php";

$convocatoria=new Convocatoria();

$idconvocatoria=isset($_POST["idconvocatoria"])? limpiarCadena($_POST["idconvocatoria"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($idconvocatoria)) {
		$rspta=$convocatoria->insertar($nombre,$fecha);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$convocatoria->editar($idconvocatoria,$nombre,$fecha);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;
	

	case 'desactivar':
		$rspta=$convocatoria->desactivar($idconvocatoria);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$convocatoria->activar($idconvocatoria);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	
	case 'mostrar':
		$rspta=$convocatoria->mostrar($idconvocatoria);
		echo json_encode($rspta);
		break;

    case 'listar':
		$rspta=$convocatoria->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->condicion)?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idconvocatoria.')"><i class="fa fa-pencil"></i> </button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->idconvocatoria.')"><i class="fa fa-close"></i> </button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idconvocatoria.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('.$reg->idconvocatoria.')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->nombre,
            "2"=>$reg->fecha,
            "3"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':'<span class="label bg-red">Desactivado</span>'
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
}
 ?>