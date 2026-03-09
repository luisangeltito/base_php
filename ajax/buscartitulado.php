<?php 
require_once "../modelos/buscartitulado.php";
require_once "../funciones/funciones.php";
$registro=new buscartitulado();

$codigoinformed=isset($_POST["codigoinformed"])? limpiarCadena($_POST["codigoinformed"]):"";
//en condigo titualdo se encuentra el codigo de designacion no se cambio la variable para evitar problamas en la base de datos

$codigoborrador=isset($_POST["codigoborrador"])? limpiarCadena($_POST["codigoborrador"]):"";
$nota=isset($_POST["nota"])? limpiarCadena($_POST["nota"]):"";
$fechanota=isset($_POST["fechanota"])? limpiarCadena($_POST["fechanota"]):"";
$fechadocente=isset($_POST["fechadocente"])? limpiarCadena($_POST["fechadocente"]):"";

$iddocumento=isset($_POST["iddocumento"])? limpiarCadena($_POST["iddocumento"]):"";
$nombre=isset($_POST["Nota"])? limpiarCadena($_POST["Nota"]):"";
$codigoborrador=isset($_POST["codigoborrador"])? limpiarCadena($_POST["codigoborrador"]):"";
$fecha1=isset($_POST["Fecha1"])? limpiarCadena($_POST["Fecha1"]):"";
$fecha2=isset($_POST["Fecha2"])? limpiarCadena($_POST["Fecha2"]):"";



switch ($_GET["op"]) {
	case 'guardaryeditar':
	
	if (empty($iddocumento)) {
		$rspta=$registro->insertar($nombre,$fecha1,$fecha2,$codigoborrador);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$registro->editar($iddocumento,$nombre,$descripcion);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;
	

	case 'desactivar':
	    $fechaentrega=date("Y/m/d");
	    $usuario1=$_REQUEST["usuario"];
		$rspta=$registro->desactivar($codigoinformed,$usuario1,$fechaentrega);
		
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$inscripcion->activar($idpostulante);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	case 'verificarentrega':
		$rspta=$registro->validar($codigoinformed);
		echo json_encode($rspta);
		break;
	
	case 'mostrar':
	    $codigoregistro=$_REQUEST["codigoregistro"];
		$rspta=$correspondencia->mostrar($codigoregistro);
		echo json_encode($rspta);
		break;
	case 'mostrarborrador':
	    $codigoregistro=$_REQUEST["codigoregistro"];
		$rspta=$correspondencia->mostrar($codigoregistro);
		echo json_encode($rspta);
		break;
		
	case 'buscarinscripcion':
        $carnet=$_REQUEST["codigoborrador"];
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

    case 'listardocente':
	    $codigodocente=$_REQUEST["codigodocente"];
        $rspta=$registro->listardocente($codigodocente);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->carnet,
            "1"=>$reg->nombres,
			"2"=>$reg->modalidad,
			"3"=>estadofecha($reg->fechalimite, $reg->estadopase, $reg->estadoentrega),
            "4"=>'<button class="btn btn-primary btn-xs" onclick="listarhistorial('.$reg->codigodesignacion.','.$reg->codigodocente.')"><i class="fa fa-pencil"></i> VER HISTORIAL</button>'
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
		
	case 'listartribunal':
	    $codigodocente=$_REQUEST["codigodocente"];
        $rspta=$registro->listartribunal($codigodocente);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->nombreapellido,
			"1"=>'<button class="btn btn-primary btn-xs" onclick="listarhistorial('.$reg->codigodesignacion.','.$reg->codigodocente.')"><i class="fa fa-pencil"></i> VER HISTORIAL</button>'
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
		
	case 'borradores':
	    $codigoestudiante=$_REQUEST["codigoestudiante"];
        $rspta=$registro->listarborradores($codigoestudiante);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->referencia,
			"1"=>$reg->fojas,
			"2"=>$reg->fecharecepcion,
			"3"=>'<button class="btn btn-primary btn-xs" onclick="mostrarformulario('.$reg->codigoborrador.')"><i class="fa fa-pencil"></i> Registrar Nota</button>'
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
		
	case 'listarhistorial':
	    $codigodocente=$_REQUEST["codigodocente"];
		$codigodesignacion=$_REQUEST["codigodesignacion"];
        $rspta=$registro->listarhistorial($codigodesignacion,$codigodocente);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->referencia,
			"1"=>$reg->fecha." Hrs:".$reg->hora,
			"2"=>$reg->foja,
			"3"=>estadoentrega($reg->estadopase),
		    "4"=>($reg->estadoentrega)?'<button class="btn btn-danger btn-xs" onclick="verificarentrega('.$reg->codigoinformed.')"><i class="fa fa-close">Entregado</i> </button>':'<button class="btn btn-success btn-xs" onclick="desactivar('.$reg->codigoinformed.')"><i class="fa fa-check"></i> Entregar</button>',
            
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
	case 'listarhitoborradores':
		$codigodesignacion=$_REQUEST["codigodesignacion"];
        $rspta=$registro->listarhitoborradores($codigodesignacion);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->referencia,
			"1"=>$reg->fecharecepcion,
			"2"=>'<button class="btn btn-primary btn-xs" onclick="mostrarformulario()"><i class="fa fa-pencil"></i> VER HISTORIAL</button>'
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