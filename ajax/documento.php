<?php 
require_once "../modelos/Documento.php";

$documento=new Documento();

$iddocumento=isset($_POST["iddocumento"])? limpiarCadena($_POST["iddocumento"]):"";
$nombre=isset($_POST["Nombre"])? limpiarCadena($_POST["Nombre"]):"";
$descripcion=isset($_POST["Descripcion"])? limpiarCadena($_POST["Descripcion"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($iddocumento)) {
		$rspta=$documento->insertar($nombre,$descripcion);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$documento->editar($iddocumento,$nombre,$descripcion);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;

	case 'desactivar':
		$rspta=$documento->desactivar($iddocumento);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$documento->activar($iddocumento);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	
	case 'mostrar':
		$rspta=$documento->mostrar($iddocumento);
		echo json_encode($rspta);
		break;

    case 'listar':
		$rspta=$documento->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->condicion)?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->codigodocumento.')"><i class="fa fa-pencil"></i> </button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->codigodocumento.')"><i class="fa fa-close"></i> </button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->codigodocumento.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('.$reg->codigodocumento.')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->tipo,
            "2"=>$reg->descripcion,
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