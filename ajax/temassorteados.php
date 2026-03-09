<?php 
require_once "../modelos/Temassorteados.php";

$sorteo=new Temassorteados();

$idinscripcion=isset($_POST["idinscripcion"])? limpiarCadena($_POST["idinscripcion"]):"";
$idprimerasub=isset($_POST["idprimerasub"])? limpiarCadena($_POST["idprimerasub"]):"";
$idtema=isset($_POST["idtema"])? limpiarCadena($_POST["idtema"]):"";
$idtema1=isset($_POST["idtema1"])? limpiarCadena($_POST["idtema1"]):"";
$idtema2=isset($_POST["idtema2"])? limpiarCadena($_POST["idtema2"]):"";



switch ($_GET["op"]) {
	case 'guardaryeditar':
	
         $rspta=$sorteo->insertar($idinscripcion, $idtema1, $idtema2);
		 echo "3";
	
		break;
	

	case 'desactivar':
		$rspta=$sorteo->desactivar($idtema);
		break;
	case 'desactivarsorteo':
		$rspta=$sorteo->desactivarsorteo($idinscripcion);
		break;
	case 'validarsorteo':
		$rspta=$sorteo->validarsorteo($idinscripcion);
		echo json_encode($rspta);
		break;
	case 'activarbancotemas':
		$rspta=$sorteo->activarbancotemas();
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	
	case 'mostrar':
		$rspta=$sorteo->mostrar($idinscripcion);
		echo json_encode($rspta);
		break;
	case 'sortear':
	    $dato=$sorteo->validartemas($idprimerasub);
		if($dato==0){
			$dat=$sorteo->activartemas($idprimerasub);
			$rspta=$sorteo->sortear($idprimerasub);
		    echo json_encode($rspta);
		}else{
			$rspta=$sorteo->sortear($idprimerasub);
		    echo json_encode($rspta);
		}
		
		break;
	case 'listartemas':
        $alternativa=$_REQUEST["alternativa"];
        $rspta=$sorteo->listartemas($alternativa);
        $data=Array();

        while ($reg=$rspta->fetch_object()) {
            $data[]=array(
			"0"=>$reg->numero,
            "1"=>$reg->asignatura,
            "2"=>$reg->tema,
			"3"=>($reg->condicion)?'<span class="label bg-green"><i class="fa fa-check" aria-hidden="true"></i></i></span>':'<span class="label bg-red"><i class="fa fa-times" aria-hidden="true"></i></span>',
           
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
		$rspta=$sorteo->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->carnet,
            "1"=>$reg->apellidonombre,
			"2"=>$reg->primeraarea,
			"3"=>($reg->sorteo1)?'<span class="label bg-green">Sortear</span>':'<span class="label bg-red">Sorteado</span>',
            "4"=>'<button class="btn btn-success btn-xs" onclick="validarsorteo('.$reg->idinscripcion.')"><i class="fa fa-pencil"></i> Sorteo</button>'
            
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
	case 'alternativasorteo':
			//require_once "../modelos/Postulante.php";
			//$segundaarea=new Segundaarea();
            $rspta=$sorteo->alternativasorteo();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idpostulante.'>'.$reg->carnet.' -> '.$reg->apellidonombre.'</option>';
			}
	break;
	case 'mostrarconvocatoria':
		//require_once "../modelos/Postulante.php";
			//$segundaarea=new Segundaarea();
            $rspta=$sorteo->mostrarconvocatoria();
			
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idconvocatoria.'>'.$reg->nombre.' -> '.$reg->fecha.'</option>';
			}
	break;
	case 'mostrartabla':
		    //require_once "../modelos/Postulante.php";
			//$segundaarea=new Segundaarea();
			$idalternativa=$_REQUEST["idalternativa"];
			$convocatoria=$_REQUEST["convocatoria"];
            $rspta=$sorteo->listarprimeraarea($idalternativa, $convocatoria);
			while ($reg=$rspta->fetch_object()) {
				echo '<tr>';
				echo '<td rowspan="2">'. $reg->carnet.'</td>';
				echo '<td rowspan="2">'. $reg->apellidonombre.'</td>';
				echo '<td rowspan="2">'. $reg->nombre.'</td>';
				echo '<td>'. $reg->asignatura1.'</td>';
				echo '<td>'. $reg->numero1.'</td>';
				echo '<td>'. $reg->tema1.'</td>';
				echo '</tr>';
				echo '<tr>';
				echo '<td>'. $reg->asignatura2.'</td>';
				echo '<td>'. $reg->numero2.'</td>';
				echo '<td>'. $reg->tema2.'</td>';
				echo '</tr>';
			}
	break;
		case 'mostrartabla2':
		    //require_once "../modelos/Postulante.php";
			//$segundaarea=new Segundaarea();
			$idalternativa=$_REQUEST["idalternativa"];
			$convocatoria=$_REQUEST["convocatoria"];
            $rspta=$sorteo->listarsegundaarea($idalternativa, $convocatoria);
			$c=1;
			while ($reg=$rspta->fetch_object()) {
				echo '<tr>';
				
				echo '<td rowspan="2">'. $reg->carnet.'</td>';
				echo '<td rowspan="2">'. $reg->apellidonombre.'</td>';
				echo '<td rowspan="2">'. $reg->nombre.'</td>';
				echo '<td>'. $reg->asignatura1.'</td>';
				echo '<td>'. $reg->numero1.'</td>';
				echo '<td>'. $reg->tema1.'</td>';
				echo '</tr>';
				echo '<tr>';
				echo '<td>'. $reg->asignatura2.'</td>';
				echo '<td>'. $reg->numero2.'</td>';
				echo '<td>'. $reg->tema2.'</td>';
				echo '</tr>';
				$c++;
			}
	break;
	
}
 ?>