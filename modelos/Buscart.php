<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Buscart{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar registro
public function insertar($nombre,$docente,$fecha1,$fecha2,$codigoborrador){
	
	$sql="INSERT INTO notarespuesta (codigoborrador,nota,docente,fechaelaboracion,fechaentrega) VALUES ('$codigoborrador','$nombre','$docente','$fecha1','$fecha2')";
	return ejecutarConsulta($sql);
}

public function anular($idventa){
	$sql="UPDATE venta SET estado='Anulado' WHERE idventa='$idventa'";
	return ejecutarConsulta($sql);
}


//implementar un metodopara mostrar los datos de unregistro a modificar
public function mostrar($codigoregistro){
	$sql="
	select r.codigoregistro,d.tipo,r.Nregistro,r.Remitente,r.Referencia,r.Hora, u.nombre, r.Fojas, concat(DATE_FORMAT(r.Fecha, '%d-%m-%Y'),' / ',r.Horafecha)as Dato 
	from registro as r 
	join usuario as u on u.idusuario=r.codigousuario 
	join documento as d on d.codigodocumento=r.codigotipodocumento 
	where codigoregistro='$codigoregistro'
	";
	return ejecutarConsultaSimpleFila($sql);
}

public function listarDetalle($idventa){
	$sql="SELECT dv.idventa,dv.idarticulo,a.nombre,dv.cantidad,dv.precio_venta,dv.descuento,(dv.cantidad*dv.precio_venta-dv.descuento) as subtotal FROM detalle_venta dv INNER JOIN articulo a ON dv.idarticulo=a.idarticulo WHERE dv.idventa='$idventa'";
	return ejecutarConsulta($sql);
}

//listar registros
public function listar($gestion){
	$sql="
	    SELECT * FROM registro WHERE YEAR(Fecha) = '$gestion'
	    ";
	return ejecutarConsulta($sql);
}
public function listardocumento($gestion){
	$sql="
		SELECT * FROM documento WHERE codigodocumento='$gestion'
	    ";
	return ejecutarConsulta($sql);
}


public function ventacabecera($idventa){
	$sql= "SELECT v.idventa, v.idcliente, p.nombre AS cliente, p.direccion, p.tipo_documento, p.num_documento, p.email, p.telefono, v.idusuario, u.nombre AS usuario, v.tipo_comprobante, v.serie_comprobante, v.num_comprobante, DATE(v.fecha_hora) AS fecha, v.impuesto, v.total_venta FROM venta v INNER JOIN persona p ON v.idcliente=p.idpersona INNER JOIN usuario u ON v.idusuario=u.idusuario WHERE v.idventa='$idventa'";
	return ejecutarConsulta($sql);
}

public function ventadetalles($idventa){
	$sql="SELECT a.nombre AS articulo, a.codigo, d.cantidad, d.precio_venta, d.descuento, (d.cantidad*d.precio_venta-d.descuento) AS subtotal FROM detalle_venta d INNER JOIN articulo a ON d.idarticulo=a.idarticulo WHERE d.idventa='$idventa'";
         return ejecutarConsulta($sql);
}
public function select(){
	$sql="SELECT * FROM documento WHERE condicion=1";
	return ejecutarConsulta($sql);
}
public function selectdesignacion(){
	$sql="SELECT d.codigodesignacion, t.nombres, t.carnet
			FROM designacion d, titulados t
			WHERE d.codigoestudiante = t.codigotitulado";
	return ejecutarConsulta($sql);
}
public function listartribunal($codigodesignacion){
	$sql="SELECT e.codigodesignacion, s.nombres, l.codigodocente, d.nombreapellido 
	FROM titulados s ,designacion e, designaciontribunal l, docente d 
	WHERE s.codigotitulado= e.codigoestudiante 
	and e.codigodesignacion=l.codigodesignacion 
	and l.codigodocente=d.codigodocente 
	and e.codigodesignacion= '$codigodesignacion'
		 ";
	return ejecutarConsulta($sql);
}
public function listarhistorial($codigodesignacion, $codigodocente){
	$sql="SELECT e.codigoinformed, e.codigodesignacion,t.nombres,e.referencia, date_format(e.fecharecepcion,'%d-%m-%Y')as fecha, e.hora,e.foja,e.estadopase, estadoentrega
            FROM registroinformesdocente e 
            JOIN designacion d ON d.codigodesignacion = e.codigodesignacion
            JOIN titulados t ON t.codigotitulado = d.codigoestudiante
			WHERE e.codigodesignacion='$codigodesignacion'
			and e.codigodocente = '$codigodocente'
		 ";
	return ejecutarConsulta($sql);
}
public function validar($codigoinformed){
	$sql="select e.estadoentrega,e.usuarioentrega, u.nombre, fechaentrega
			from registroinformesdocente e
            JOIN usuario u ON e.usuarioentrega = u.idusuario
            where e.codigoinformed='$codigoinformed'";
	return ejecutarConsultaSimpleFila($sql);
}
public function desactivar($codigoinformed,$usuario,$fechaentrega){
	$sql="UPDATE registroinformesdocente 
	     SET estadoentrega='1' , usuarioentrega='$usuario', fechaentrega='$fechaentrega' 
		 WHERE codigoinformed='$codigoinformed'"; 
	return ejecutarConsulta($sql);
}
public function listarborradores($codigoestudiante){
	$sql="
	     SELECT r.codigoborrador, r.codigoestudiante, r.referencia, r.fojas, r.fecharecepcion 
		 FROM registroborradores r
		 WHERE r.codigoestudiante = '$codigoestudiante'
		 ";
	return ejecutarConsulta($sql);
}
public function listarnotas($codigoborrador){
	$sql="
	     SELECT *
		 FROM notarespuesta 
		 WHERE codigoborrador = '$codigoborrador'
		 ";
	return ejecutarConsulta($sql);
}


}

 ?>
