<?php 
require_once "../modelos/Correspondenciasegui.php";

$correspondencia=new correspondencia();

$codigoregistro=isset($_POST["Codigoregistro"])? limpiarCadena($_POST["Codigoregistro"]):"";
$correlativo=isset($_POST["Correlativo"])? limpiarCadena($_POST["Correlativo"]):"";
$remitente=isset($_POST["Remitente"])? limpiarCadena($_POST["Remitente"]):"";
$referencia=isset($_POST["Referencia"])? limpiarCadena($_POST["Referencia"]):"";
$documento=isset($_POST["Documento"])? limpiarCadena($_POST["Documento"]):"";
$hora=isset($_POST["Hora"])? limpiarCadena($_POST["Hora"]):"";
$fojas=isset($_POST["Fojas"])? limpiarCadena($_POST["Fojas"]):"";
$usuario=isset($_POST["Idusuario"])? limpiarCadena($_POST["Idusuario"]):"";
$fecha=isset($_POST["Fecha"])? limpiarCadena($_POST["Fecha"]):"";
$horafecha=isset($_POST["Horafecha"])? limpiarCadena($_POST["Horafecha"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	
	if (empty($codigoregistro)) 
	{		
            $val = $correspondencia->validar($referencia,$remitente,'2021');
            if($val>=1){
		      echo "1"; 	
			}
			else{
			$rspta=$correspondencia->insertar($documento,$usuario,$correlativo,$fecha,$horafecha,$remitente,$referencia,$hora,$fojas);
			  echo "2"; 
			}
			                    

	}else{
            $rspta=$correspondencia->editar($codigoregistro,$documento,$remitente,$referencia,$hora,$fojas);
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
    case 'listarusuario':
        $idusuario=$_REQUEST["idusuario"];
		//$idusuario="6";
        $rspta=$correspondencia->listarusuario($idusuario);
        $data=Array();

        while ($reg=$rspta->fetch_object()) {
            $data[]=array(
            "0"=>$reg->Nregistro,
            "1"=>$reg->Remitente,
            "2"=>$reg->Referencia,
			"3"=>$reg->Fojas,
			"4"=>$reg->Fecha,
			"5"=>$reg->estado,
			"6"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigoregistro.')"><i class="fa fa-pencil"></i> Editar</button>'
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
	    $fechaActual = date('Y-m-d'); 
	
		$rspta = $correspondencia->listar($fechaActual);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->Nregistro,
            "1"=>$reg->Remitente,
			"2"=>$reg->Referencia,
			"3"=>$reg->Hora,
            "4"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigoregistro.')"><i class="fa fa-pencil"></i> Editar</button>'
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
		
	    case 'listarusu':
	    $fechaActual = date('Y-m-d'); 
	
		$rspta = $correspondencia->listar($fechaActual);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->Nregistro,
            "1"=>$reg->Remitente,
			"2"=>$reg->Referencia,
			"3"=>$reg->Hora,
            "4"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigoregistro.')"><i class="fa fa-pencil"></i> Editar</button>'
           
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
	case 'mostrarcorrelativo':
	    //$gestion = date("Y");
		$gestion = '2021';
		$rspta=$correspondencia->correlativo($gestion);
		echo json_encode($rspta);
	break;
}
 ?>