<?php 
require_once "../modelos/Registroinformes.php";

$registro=new Registroinformes();

$codigoborrador=isset($_POST["codigoborrador"])? limpiarCadena($_POST["codigoborrador"]):"";
$codigotitulado=isset($_POST["codigotitulado"])? limpiarCadena($_POST["codigotitulado"]):"";
$referencia=isset($_POST["Referencia"])? limpiarCadena($_POST["Referencia"]):"";
$hora=isset($_POST["Hora"])? limpiarCadena($_POST["Hora"]):"";
$fojas=isset($_POST["Fojas"])? limpiarCadena($_POST["Fojas"]):"";
$usuario=isset($_POST["Idusuario"])? limpiarCadena($_POST["Idusuario"]):"";
$fecha=isset($_POST["Fecha"])? limpiarCadena($_POST["Fecha"]):"";
$fecharecepcion=isset($_POST["Fecharecepcion"])? limpiarCadena($_POST["Fecharecepcion"]):"";
$horafecha=isset($_POST["Horafecha"])? limpiarCadena($_POST["Horafecha"]):"";
$fechalimite=date("Y/m/d",strtotime($fecharecepcion."+ 10 days"));




switch ($_GET["op"]) {
	case 'guardaryeditar':
	
	if (empty($codigoborrador)) 
	     {
		   $data=$registro->validarpase($codigotitulado);
		   if($data=='2'){
		   echo "0";
		 }
		 else{
			$rspta=$registro->insertar($codigotitulado,$referencia,$fojas,$fecharecepcion,$fecha,$fechalimite,$horafecha,$usuario);
			$rspta1=$registro->editarfechadesignacion($codigotitulado,$fechalimite);
			 echo "1";	 
		 }
		 
	}else{
         $rspta=$designacion->editar($codigodesignacion,$codigodocente,$tema);
		 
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
	    $fechaActual = date('Y-m-d'); 
	
		$rspta = $registro->listar($fechaActual);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->codigoborrador,
            "1"=>$reg->codigoestudiante,
			"2"=>$reg->referencia,
			"3"=>$reg->fojas,
            "4"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigoborrador.')"><i class="fa fa-pencil"></i> Editar</button>'
           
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
			$rspta=$titulado->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodesignacion.'>'.$reg->carnet.' -> '.$reg->nombres.'</option>';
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