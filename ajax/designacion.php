<?php 
require_once "../modelos/Designacion.php";

$designacion=new Designacion();

$codigodesignacion=isset($_POST["codigodesignacion"])? limpiarCadena($_POST["codigodesignacion"]):"";
$codigotitulado=isset($_POST["codigotitulado"])? limpiarCadena($_POST["codigotitulado"]):"";
$codigodocente=isset($_POST["codigodocente"])? limpiarCadena($_POST["codigodocente"]):"";
$modalidad=isset($_POST["modalidad"])? limpiarCadena($_POST["modalidad"]):"";
$tema=isset($_POST["tema"])? limpiarCadena($_POST["tema"]):"";

$codigotribunal1=isset($_POST["codigotribunal1"])? limpiarCadena($_POST["codigotribunal1"]):"";
$codigotribunal2=isset($_POST["codigotribunal2"])? limpiarCadena($_POST["codigotribunal2"]):"";
$observacion=isset($_POST["observacion"])? limpiarCadena($_POST["observacion"]):"";
$codigotutorpas1=isset($_POST["codigotutorpas1"])? limpiarCadena($_POST["codigotutorpas1"]):"";
$codigotutorpas2=isset($_POST["codigotutorpas2"])? limpiarCadena($_POST["codigotutorpas2"]):"";
$observacion=isset($_POST["observacion"])? limpiarCadena($_POST["observacion"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$fechadesignacion=isset($_POST["fechadesignacion"])? limpiarCadena($_POST["fechadesignacion"]):"";
$Date = date("Y/m/d", strtotime($fechadesignacion));

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($codigodesignacion)) 
	{    $dato1=$designacion->validarpostulante($codigotitulado);
         if($dato1==1)
		 {
			 echo "1";
		 }
		 else
		 {
			 $rspta=$designacion->insertar($codigotitulado,$codigodocente,$modalidad,$tema,$Date);
			 $dato=$designacion->obtenercodigo($codigotitulado);
			 $rspta1=$designacion->insertartribunal($dato,$codigotribunal1);
			 $rspta2=$designacion->insertartribunal($dato,$codigotribunal2);
			 echo "2";	
		  }
		 
	}
	else
	{
         $rspta=$designacion->editar($codigodesignacion,$codigodocente,$tema,$fechadesignacion);
		 $rspta1=$designacion->editart($codigodesignacion,$codigotribunal1,$codigotutorpas1);
		 $rspta2=$designacion->editart($codigodesignacion,$codigotribunal2,$codigotutorpas2);
		 $rspta2=$designacion->insertarobservacion($codigodesignacion,$observacion,$fecha);
		 echo "3";
	}
		break;
	

	case 'desactivar':
		$rspta=$designacion->desactivar($codigodesignacion);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$designacion->activar($codigodesignacion);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;
	
	case 'mostrar':
		$rspta=$designacion->mostrar($codigodesignacion);
		echo json_encode($rspta);
		break;
	case 'mostrartema':
		$rspta=$designacion->mostrartema($codigodesignacion);
		echo json_encode($rspta);
		break;
	case 'mostrartutor1':
		$rspta=$designacion->mostrartutor1($codigodesignacion);
		echo json_encode($rspta);
		break;
	case 'mostrartutor2':
		$rspta=$designacion->mostrartutor2($codigodesignacion);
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
		$rspta=$designacion->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->carnet,
            "1"=>$reg->nombres,
			"2"=>$reg->celular,
			"3"=>$reg->nombreapellido,
			"4"=>$reg->tema,
			"5"=>($reg->estadohabilitado)?'<span class="label bg-red">desabilitado</span>':'<span class="label bg-green">habilitado</span>',
            "6"=>'<button class="btn btn-primary btn-xs" onclick="mostrartodo('.$reg->codigodesignacion.')"><i class="fa fa-pencil"></i> ACTUALIZAR</button>',
			"7"=>($reg->estadohabilitado)?'<button class="btn btn-success btn-xs" onclick="activar('.$reg->codigodesignacion.')"><i class="fa fa-close"></i> HABILITAR</button>':'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->codigodesignacion.')"><i class="fa fa-check"></i>DESABILITAR</button>',
       			 
           
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
	 case 'tribunal1':
			require_once "../modelos/Docentes.php";
			$docente=new Docentes();
			$rspta=$docente->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodocente.'>'.$reg->grado.'. '.$reg->nombreapellido.'</option>';
			}
	break;
	case 'tribunal2':
			require_once "../modelos/Docentes.php";
			$docente=new Docentes();
			$rspta=$docente->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodocente.'>'.$reg->grado.'. '.$reg->nombreapellido.'</option>';
			}
	break;
	case 'tutor':
			require_once "../modelos/Docentes.php";
			$docente=new Docentes();
			$rspta=$docente->select();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodocente.'>'.$reg->grado.'. '.$reg->nombreapellido.'</option>';
			}
	break;
	case 'titulado':
			require_once "../modelos/Titulados.php";
			//$segundaarea=new Segundaarea();
            $titulado=new Titulados();
			$rspta=$titulado->selecttitulado();

			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigotitulado.'>'.$reg->carnet.' -> '.$reg->nombres.'</option>';
			}
	break;
	case 'mostrarconvocatoria':
		$rspta=$inscripcion->mostrarconvocatoria();
		echo json_encode($rspta);
	break;
}
 ?>