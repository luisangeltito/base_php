<?php 
require_once "../modelos/Postulante.php";
require_once "../funciones/funciones.php";
$postulante=new Postulante();

$idpostulante=isset($_POST["idpostulante"])? limpiarCadena($_POST["idpostulante"]):"";
$carnet=isset($_POST["carnet"])? limpiarCadena($_POST["carnet"]):"";
$apellidonombre=isset($_POST["apellidonombre"])? limpiarCadena($_POST["apellidonombre"]):"";
$genero=isset($_POST["genero"])? limpiarCadena($_POST["genero"]):"";
$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$ciudad=isset($_POST["ciudad"])? limpiarCadena($_POST["ciudad"]):"";
$correo=isset($_POST["correo"])? limpiarCadena($_POST["correo"]):"";
$egreso=isset($_POST["egreso"])? limpiarCadena($_POST["egreso"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($idpostulante)) {
		$dato=$postulante->validar($carnet);
		if($dato==1){
			echo "1";
		}
		else{
			$rspta=$postulante->insertar($carnet,$apellidonombre,$ciudad,$telefono,$correo,$egreso,$genero);
		    echo "0";
			
		}
		
	}else{
         $rspta=$postulante->editar($idpostulante,$carnet,$apellidonombre,$ciudad,$telefono,$genero,$correo,$egreso);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;
	

	case 'desactivar':
		$rspta=$postulante->desactivar($idpostulante);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$postulante->activar($idpostulante);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	
	case 'mostrar':
		$rspta=$postulante->mostrar($idpostulante);
		echo json_encode($rspta);
		break;
		
	case 'buscarpostulante':
        $carnet=$_REQUEST["buscarcarnet"];
        $rspta=$postulante->buscarpostulante($carnet);
        $data=Array();

        while ($reg=$rspta->fetch_object()) {
            $data[]=array(
            "0"=>$reg->carnet,
            "1"=>$reg->apellidonombre,
            "2"=>$reg->telefono,
			"3"=>'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->carnet.')"><i class="fa fa-pencil"></i> Inscribir a Convocatoria</button>'
              );
        }
        $results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
        echo json_encode($results);
        break;

    case 'listar':
		$rspta=$postulante->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->estado)?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idpostulante.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->idpostulante.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idpostulante.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('.$reg->idpostulante.')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->carnet,
			"2"=>$reg->idpostulante,
            "3"=>$reg->apellidonombre,
            "4"=>$reg->estado
           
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