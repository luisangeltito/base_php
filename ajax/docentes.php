<?php 
require_once "../modelos/Docentes.php";

$docentes=new Docentes();

$codigodocente=isset($_POST["codigodocente"])? limpiarCadena($_POST["codigodocente"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$grado=isset($_POST["grado"])? limpiarCadena($_POST["grado"]):"";
$carnet=isset($_POST["carnet"])? limpiarCadena($_POST["carnet"]):"";
$departamento=isset($_POST["departamento"])? limpiarCadena($_POST["departamento"]):"";
$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$celular=isset($_POST["celular"])? limpiarCadena($_POST["celular"]):"";
$correo=isset($_POST["correo"])? limpiarCadena($_POST["correo"]):"";
$direccion=isset($_POST["direccion"])? limpiarCadena($_POST["direccion"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($codigodocente)) {
		$rspta=$docentes->insertar($nombre,$carnet,$departamento,$grado,$telefono,$celular,$correo,$direccion);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$docentes->editar($codigodocente,$nombre,$carnet,$departamento,$grado,$telefono,$celular,$correo,$direccion);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;
	

	case 'eliminar':
		$rspta=$persona->eliminar($idpersona);
		echo $rspta ? "Datos eliminados correctamente" : "No se pudo eliminar los datos";
		break;
	
	case 'mostrar':
		$rspta=$docentes->mostrar($codigodocente);
		echo json_encode($rspta);
		break;

    case 'listarp':
		$rspta=$docentes->listarp();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
			"0"=>$reg->carnet,
            "1"=>$reg->grado.". ".$reg->nombreapellido,
            "2"=>$reg->celular,
            "3"=>$reg->correoelectronico,
			"4"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigodocente.')"><i class="fa fa-pencil"></i> Editar</button>'
            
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