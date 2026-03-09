<?php 
require_once "../modelos/Inscripcion.php";

$inscripcion=new inscripcion();

$idinscripcion=isset($_POST["idinscripcion"])? limpiarCadena($_POST["idinscripcion"]):"";
$idprimeraarea=isset($_POST["idprimeraarea"])? limpiarCadena($_POST["idprimeraarea"]):"";
$idsegundaarea=isset($_POST["idsegundaarea"])? limpiarCadena($_POST["idsegundaarea"]):"";
$idconvocatoria=isset($_POST["idconvocatoria"])? limpiarCadena($_POST["idconvocatoria"]):"";
$idpostulante=isset($_POST["idpostulante"])? limpiarCadena($_POST["idpostulante"]):"";


switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($idinscripcion)) {
		$dato=$inscripcion->validar($idpostulante);
		if($dato==1){
			echo "1";
		}
		else{
			$rspta=$inscripcion->insertar($idpostulante,$idprimeraarea,$idsegundaarea,$idconvocatoria);
		    echo "2";
			
		}	
	}else{
         $rspta=$inscripcion->editar($idinscripcion,$idprimeraarea,$idsegundaarea,$idconvocatoria);
		 echo "3";
	}
		break;
	

	case 'desactivar':
		$rspta=$inscripcion->desactivar($idpostulante);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$inscripcion->activar($idpostulante);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	
	case 'mostrar':
		$rspta=$inscripcion->mostrar($idinscripcion);
		echo json_encode($rspta);
		break;
		
	case 'buscarinscripcion':
        $carnet=$_REQUEST["buscarcarnet"];
        $rspta=$inscripcion->buscarinscripcion($carnet);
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
		$rspta=$inscripcion->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->carnet,
            "1"=>$reg->apellidonombre,
			"2"=>$reg->primeraarea,
			"3"=>$reg->segundaarea,
            "4"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->idinscripcion.')"><i class="fa fa-pencil"></i> Actualizar Inscripcion</button>'
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
	 case 'convocatorias':
			require_once "../modelos/Convocatoria.php";
			$convocatoria=new Convocatoria();

			$rspta=$convocatoria->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idconvocatoria.'>'.$reg->nombre.'</option>';
			}
	break;
	case 'primeraarea':
			require_once "../modelos/Primeraarea.php";
			$primeraarea=new Primeraarea();

			$rspta=$primeraarea->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idalternativa.'>'.$reg->nombre.' -> '.$reg->descripcion.'</option>';
			}
	break;
	case 'segundaarea':
			require_once "../modelos/Segundaarea.php";
			$segundaarea=new Segundaarea();
			$rspta=$segundaarea->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idsegunda.'>'.$reg->nombre.' -> '.$reg->descripcion.'</option>';
			}
	break;
	case 'postulante':
			require_once "../modelos/Postulante.php";
			//$segundaarea=new Segundaarea();
            $postulante=new Postulante();
			$rspta=$postulante->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idpostulante.'>'.$reg->carnet.' -> '.$reg->apellidonombre.'</option>';
			}
	break;
	case 'mostrarconvocatoria':
		$rspta=$inscripcion->mostrarconvocatoria();
		echo json_encode($rspta);
	break;
}
 ?>