<?php 
require_once "../modelos/Buscar.php";
if (strlen(session_id())<1) 
	session_start();

$buscar = new Buscar();

$codigoregistro=isset($_POST["codigoregistro"])? limpiarCadena($_POST["codigoregistro"]):"";
$idcliente=isset($_POST["idcliente"])? limpiarCadena($_POST["idcliente"]):"";
$idusuario=$_SESSION["idusuario"];
$tipo_comprobante=isset($_POST["tipo_comprobante"])? limpiarCadena($_POST["tipo_comprobante"]):"";
$serie_comprobante=isset($_POST["serie_comprobante"])? limpiarCadena($_POST["serie_comprobante"]):"";
$num_comprobante=isset($_POST["num_comprobante"])? limpiarCadena($_POST["num_comprobante"]):"";
$fecha_hora=isset($_POST["fecha_hora"])? limpiarCadena($_POST["fecha_hora"]):"";
$impuesto=isset($_POST["impuesto"])? limpiarCadena($_POST["impuesto"]):"";
$total_venta=isset($_POST["total_venta"])? limpiarCadena($_POST["total_venta"]):"";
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
	
        $rspta=$buscar->editar($codigoregistro,$documento,$remitente,$referencia,$hora,$fojas);
		echo "3";
	
	break;
	

	case 'anular':
		$rspta=$venta->anular($idventa);
		echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
		break;
	
	case 'mostrar':
	    $codigoregistro=$_REQUEST["codigoregistro"];
		$rspta=$buscar->mostrar($codigoregistro);
		echo json_encode($rspta);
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

    case 'listar':
		$gestion=$_REQUEST["gestion"];
        $rspta=$buscar->listar($gestion);
        $data=Array();

        while ($reg=$rspta->fetch_object()) {
            $data[]=array(
            "0"=>$reg->Nregistro,
            "1"=>$reg->Remitente,
            "2"=>$reg->Referencia,
            "3"=>$reg->Hora,
            "4"=>$reg->Fojas,
			"5"=>'<button class="btn btn-primary btn-xs" onclick="mostrar('.$reg->codigoregistro.')"><i class="fa fa-eye" aria-hidden="true"></i> Ver / Editar</button>'
      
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
}
 ?>