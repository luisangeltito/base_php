<?php 
require_once "../modelos/Nuevacorrespondencia.php";
require_once "../funciones/funciones.php";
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

$codigoregistro2=isset($_POST["Codigoregistro2"])? limpiarCadena($_POST["Codigoregistro2"]):"";
$responsabled=isset($_POST["ResponsableD"])? limpiarCadena($_POST["ResponsableD"]):"";
$fechad=isset($_POST["FechaD"])? limpiarCadena($_POST["FechaD"]):"";
$estadod=isset($_POST["EstadoD"])? limpiarCadena($_POST["EstadoD"]):"";
$observaciond=isset($_POST["ObservacionD"])? limpiarCadena($_POST["ObservacionD"]):"";
$usuarioDe=isset($_POST["Idusuario2"])? limpiarCadena($_POST["Idusuario2"]):"";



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
	
    case 'guardarDerivar':
	
	if (empty($codigoregistro2)) {
		 $rspta=$correspondencia->insertarderivar($codigoregistro2,$usuarioDe,$responsabled,$fechad,$estadod,$observaciond);
		 echo "2";	
	}else{
         $rspta=$correspondencia->insertarderivar($codigoregistro2,$usuarioDe,$responsabled,$fechad,$estadod,$observaciond);
		 echo "2";
	}
	break;
		
	case 'firmar':
	    $fechaHoraActual = obtenerFechaHoraBolivia();
	    $codigoseguimiento=$_REQUEST["codigoseguimiento"];
		$rspta=$correspondencia->firmar($codigoseguimiento, $fechaHoraActual);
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
	    $fechaActual = date('Y-m-d'); 
	    $usuario=$_REQUEST["usuario"];
		if($usuario=="1"){
			$rspta = $correspondencia->listar2($fechaActual);
		    $data=Array();
		}else{
			$rspta = $correspondencia->listar1($usuario);
		    $data=Array();
		}
		

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->Nregistro,
            "1"=>$reg->Remitente,
			"2"=>$reg->Referencia,
			"3"=>$reg->Hora,
            "4"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigoregistro.')"><i class="fa fa-pencil"></i> EDITAR</button>'.' '.'<button class="btn btn-warning btn-xs" onclick="listarseguimiento('.$reg->codigoregistro.')"><i class="fa fa-eye"></i> SEGUIMIENTO</button>'.' '.'<button class="btn btn-success btn-xs" onclick="mostrarregistro('.$reg->codigoregistro.')"><i class="fa fa-share"></i> DERIVAR</button>'
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
		
	//PARA LISTAR EL SEGUIMIENTO
	case 'listarseguimiento':
	    $codigoregistro=$_REQUEST["codigoregistro"];
		$rspta = $correspondencia->listarseguimiento($codigoregistro);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->nombrede,
			"1"=>$reg->nombrepara,
            "2"=>$reg->fecha,
			"3"=>estadodoc($reg->estado),
			"5"=>($reg->estadoacepta)?' <button class="btn btn-success btn-xs" onclick="verificarentrega('.$reg->codigoseguimiento.')"><i class="fa fa-check"></i> Aceptado  </button>':'<button class="btn btn-warning btn-xs" onclick="firmar('.$reg->codigoseguimiento.')"><i class="fa fa-check"></i> Aceptar Documento</button>',
			"4"=>$reg->fechafirma,
			"6"=>$reg->observacion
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
		$gestion = '2025';
		$rspta=$correspondencia->correlativo($gestion);
		echo json_encode($rspta);
	break;
}
 ?>