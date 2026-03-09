<?php 
require_once "../modelos/RegistroTutorias.php";

$registro=new RegistroTutorias();

$codigo=isset($_POST["codigo"])? limpiarCadena($_POST["codigo"]):"";
$codigodocente=isset($_POST["codigodocente"])? limpiarCadena($_POST["codigodocente"]):"";
$tipo=isset($_POST["tipo"])? limpiarCadena($_POST["tipo"]):"";
$estudiante=isset($_POST["estudiante"])? limpiarCadena($_POST["estudiante"]):"";
$registro1=isset($_POST["registro"])? limpiarCadena($_POST["registro"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$modalidad=isset($_POST["modalidad"])? limpiarCadena($_POST["modalidad"]):"";



switch ($_GET["op"]) {
	case 'guardaryeditar':	
	if (empty($codigo)) {
		$rspta=$registro->insertar($codigodocente,$tipo,$estudiante,$registro1,$fecha,$modalidad);
		echo "1";
	}else{
        // $rspta=$docentes->editar($codigodocente,$nombre,$carnet,$departamento,$grado,$telefono,$celular,$correo,$direccion);
		echo "2";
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
	    $codigoregistro=$_REQUEST["codigoregistro"];
		$rspta=$correspondencia->mostrar($codigoregistro);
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
	  
		$rspta = $registro->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
			
            "0"=>$reg->tipo,
            "1"=>$reg->nombreapellido,
			"2"=>$reg->estudiante,
			"3"=>$reg->registro,
			"4"=>$reg->modalidad,
            "5"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigo.')"><i class="fa fa-pencil"></i> Editar</button>'
           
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
			
            $rspta=$correspondencia->select();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodocumento.'>'.$reg->tipo.'</option>';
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
	case 'titulado':
			require_once "../modelos/Titulados.php";
			//$segundaarea=new Segundaarea();
            $titulado=new Titulados();
			$rspta=$titulado->selectdesignacion();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodesignacion.'>'.$reg->carnet.' -> '.$reg->nombres.'</option>';
			}
	break;
	case 'docente':
			require_once "../modelos/Titulados.php";
			//$segundaarea=new Segundaarea();
            $docente=new Titulados();
			$rspta=$docente->selectdocente();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodocente.'>'.$reg->grado.'.'.$reg->nombreapellido.'</option>';
			}
	break;
	case 'mostrarcorrelativo':
	    //$gestion = date("Y");
		$gestion = '2021';
		$rspta=$correspondencia->correlativo($gestion);
		echo json_encode($rspta);
	break;
}
 ?>