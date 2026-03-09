<?php 
require_once "../modelos/Titulado.php";

$titulado=new Titulado();

$codigotitulado=isset($_POST["codigotitulado"])? limpiarCadena($_POST["codigotitulado"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$carnet=isset($_POST["carnet"])? limpiarCadena($_POST["carnet"]):"";
$registro=isset($_POST["registro"])? limpiarCadena($_POST["registro"]):"";
$correo=isset($_POST["correo"])? limpiarCadena($_POST["correo"]):"";
$celular=isset($_POST["celular"])? limpiarCadena($_POST["celular"]):"";
$egreso=isset($_POST["egreso"])? limpiarCadena($_POST["egreso"]):"";
$sexo=isset($_POST["sexo"])? limpiarCadena($_POST["sexo"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($codigodocente)) {
		$rspta=$titulado->insertar($carnet,$nombre,$registro,$celular,$correo,$egreso,$sexo);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$titulado->editar($carnet,$nombre,$registro,$celular,$correo,$egreso,$sexo);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;
	

	case 'eliminar':
		$rspta=$persona->eliminar($idpersona);
		echo $rspta ? "Datos eliminados correctamente" : "No se pudo eliminar los datos";
		break;
	
	case 'mostrar':
		$rspta=$titulado->mostrar($codigotitulado);
		echo json_encode($rspta);
		break;

    case 'listarp':
		$rspta=$titulado->listarp();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
			"0"=>$reg->carnet,
            "1"=>$reg->nombres,
			"2"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigotitulado.')"><i class="fa fa-pencil"></i> Editar</button>'
            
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