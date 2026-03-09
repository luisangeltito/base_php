<?php 
require_once "../modelos/Buscart.php";
require_once "../funciones/funciones.php";
if (strlen(session_id())<1) 
	session_start();

$buscar = new Buscart();

$codigoregistro=isset($_POST["codigoregistro"])? limpiarCadena($_POST["codigoregistro"]):"";
$idcliente=isset($_POST["idcliente"])? limpiarCadena($_POST["idcliente"]):"";
$idusuario=$_SESSION["idusuario"];
$tipo_comprobante=isset($_POST["tipo_comprobante"])? limpiarCadena($_POST["tipo_comprobante"]):"";
$serie_comprobante=isset($_POST["serie_comprobante"])? limpiarCadena($_POST["serie_comprobante"]):"";
$num_comprobante=isset($_POST["num_comprobante"])? limpiarCadena($_POST["num_comprobante"]):"";
$fecha_hora=isset($_POST["fecha_hora"])? limpiarCadena($_POST["fecha_hora"]):"";
$impuesto=isset($_POST["impuesto"])? limpiarCadena($_POST["impuesto"]):"";
$total_venta=isset($_POST["total_venta"])? limpiarCadena($_POST["total_venta"]):"";
$gestion=isset($_POST["gestion"])? limpiarCadena($_POST["gestion"]):"";
$codigoinformed=isset($_POST["codigoinformed"])? limpiarCadena($_POST["codigoinformed"]):"";

$iddocumento=isset($_POST["iddocumento"])? limpiarCadena($_POST["iddocumento"]):"";
$nombre=isset($_POST["Nota"])? limpiarCadena($_POST["Nota"]):"";
$codigoborrador=isset($_POST["codigoborrador"])? limpiarCadena($_POST["codigoborrador"]):"";
$docente=isset($_POST["Docente"])? limpiarCadena($_POST["Docente"]):"";
$fecha1=isset($_POST["Fecha1"])? limpiarCadena($_POST["Fecha1"]):"";
$fecha2=isset($_POST["Fecha2"])? limpiarCadena($_POST["Fecha2"]):"";





switch ($_GET["op"]) {
	case 'guardaryeditar':
	
	if (empty($iddocumento)) {
		$rspta=$buscar->insertar($nombre,$docente,$fecha1,$fecha2,$codigoborrador);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
        $rspta=$buscar->insertar($nombre,$docente,$fecha1,$fecha2,$codigoborrador);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;
	

	case 'anular':
		$rspta=$venta->anular($idventa);
		echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
		break;
	
	case 'mostrar':
		$rspta=$buscar->mostrar($codigoregistro);
		echo json_encode($rspta);
		break;
		
    case 'convocatorias':
			
            $rspta=$buscar->selectdesignacion();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodesignacion.'>'.$reg->nombres.'</option>';
			}
	break;
	case 'desactivar':
	    $fechaentrega=date("Y/m/d");
	    $usuario1=$_REQUEST["usuario"];
		$rspta=$buscar->desactivar($codigoinformed,$usuario1,$fechaentrega);
		
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	
	case 'verificarentrega':
		$rspta=$buscar->validar($codigoinformed);
		echo json_encode($rspta);
		break;
	case 'listartribunal':
	    $codigodesignacion=$_REQUEST["gestion"];
        $rspta=$buscar->listartribunal($codigodesignacion);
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
	
	case 'listarhistorial':
	    $codigodocente=$_REQUEST["codigodocente"];
		$codigodesignacion=$_REQUEST["codigodesignacion"];
        $rspta=$buscar->listarhistorial($codigodesignacion,$codigodocente);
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
	
	case 'listarnotas':
	    $codigoborrador=$_REQUEST["codigoborrador"];
        $rspta=$buscar->listarnotas($codigoborrador);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
			"0"=>$reg->nota."<br> Fecha:".$reg->fechaelaboracion,
			"1"=>$reg->docente,
			"2"=>$reg->fechaentrega,
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
	break;

	case 'listarDetalle':
		//recibimos el idventa
		$id=$_GET['id'];

		$rspta=$venta->listarDetalle($id);
		$total=0;
		echo ' <thead style="background-color:#A9D0F5">
        <th>Opciones</th>
        <th>Articulo</th>
        <th>Cantidad</th>
        <th>Precio Venta</th>
        <th>Descuento</th>
        <th>Subtotal</th>
       </thead>';
		while ($reg=$rspta->fetch_object()) {
			echo '<tr class="filas">
			<td></td>
			<td>'.$reg->nombre.'</td>
			<td>'.$reg->cantidad.'</td>
			<td>'.$reg->precio_venta.'</td>
			<td>'.$reg->descuento.'</td>
			<td>'.$reg->subtotal.'</td></tr>';
			$total=$total+($reg->precio_venta*$reg->cantidad-$reg->descuento);
		}
		echo '<tfoot>
         <th>TOTAL</th>
         <th></th>
         <th></th>
         <th></th>
         <th></th>
         <th><h4 id="total">S/. '.$total.'</h4><input type="hidden" name="total_venta" id="total_venta"></th>
       </tfoot>';
		break;

    case 'listardocumento':
		$gestion=$_REQUEST["gestion"];
        $rspta=$buscar->listardocumento($gestion);
        $data=Array();

        while ($reg=$rspta->fetch_object()) {
            $data[]=array(
            "0"=>$reg->codigodocumento,
            "1"=>$reg->tipo,
            "2"=>$reg->descripcion,
            "3"=>$reg->condicion,
            "4"=>$reg->tipo,
			"5"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigodocumento.')"><i class="fa fa-eye" aria-hidden="true"></i> Ver</button>'
      
              );
        }
        $results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
        echo json_encode($results);
        break;
		break;

		case 'selectCliente':
			require_once "../modelos/Persona.php";
			$persona = new Persona();

			$rspta = $persona->listarc();

			while ($reg = $rspta->fetch_object()) {
				echo '<option value='.$reg->idpersona.'>'.$reg->nombre.'</option>';
			}
			break;

			case 'listarArticulos':
			require_once "../modelos/Articulo.php";
			$articulo=new Articulo();

				$rspta=$articulo->listarActivosVenta();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>'<button class="btn btn-warning" onclick="agregarDetalle('.$reg->idarticulo.',\''.$reg->nombre.'\','.$reg->precio_venta.')"><span class="fa fa-plus"></span></button>',
            "1"=>$reg->nombre,
            "2"=>$reg->categoria,
            "3"=>$reg->codigo,
            "4"=>$reg->stock,
            "5"=>$reg->precio_venta,
            "6"=>"<img src='../files/articulos/".$reg->imagen."' height='50px' width='50px'>"
          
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
			
            $rspta=$buscar->select();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->codigodocumento.'>'.$reg->tipo.'</option>';
			}
	    break;
		
		case 'borradores':
	    $codigoestudiante=$_REQUEST["codigoestudiante"];
        $rspta=$buscar->listarborradores($codigoestudiante);
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>$reg->referencia,
			"1"=>$reg->fojas,
			"2"=>$reg->fecharecepcion,
			"3"=>'<button class="btn btn-primary btn-xs" onclick="mostrarformulario('.$reg->codigoborrador.')"><i class="fa fa-pencil"></i> Registrar Nota</button> <button class="btn btn-success btn-xs" onclick="listarnotas('.$reg->codigoborrador.')"><i class="fa fa-eye"></i> Ver Notas</button>'
           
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