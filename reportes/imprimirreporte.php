<?php ob_start(); 

require "../config/Conexion.php";
setlocale(LC_TIME,"es_ES");
$fecha = $_REQUEST['fecha'];
$dato="hola pdf";
$gestion = date("Y", strtotime($fecha)); 
$mes = date("m", strtotime($fecha)); 
$dia = date("d", strtotime($fecha)); 

  $week_days = array ("Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado");  
  $months = array ("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"); 
  $gestion1 = date("Y", strtotime($fecha)); 
  $mes1 = date("n", strtotime($fecha)); 
  $dia1 = date("N", strtotime($fecha)); 
  $dianumero = date("j", strtotime($fecha));
  $gestion = date("Y", strtotime($fecha));
  $mes = date("m", strtotime($fecha)); 
  $dia = date("d", strtotime($fecha)); 
  
  $fechat = $week_days[$dia1] . ", " . $dianumero . " de " . $months[$mes1] . " de " . $gestion1;   
  
    $sql="SELECT r.Nregistro, r.Remitente, r.Referencia, r.Hora, s.tipo_documento, r.Fojas
								FROM registro r 
								Join  usuario s on s.idusuario=r.codigousuario
								where year(r.Fecha)='$gestion'
								and month(r.Fecha)='$mes'
								and day(r.Fecha)='$dia'";
	$dato=ejecutarConsulta($sql);

?>

<link href="style.css" rel="stylesheet" type="text/css"   media="all"/>
 <style>
 </style>  
</head>
  <body>
    <header class="clearfix">
    <div id="company">
        <h2 class="name">Correspondencia / Carrera de Trabajo Social</h2>
        <h2 class="name">Registro : <?php echo $fechat;?></h2>
      </div>
    </header>
    <main>
     <table  border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            <th width="5%"># Registro</th>
            <th width="15%">Remitente</th>
            <th width="15%">Referencia</th>
            <th width="5%">Hrs Ingreso</th>
            <th width="60%" colspan="5">Seguimiento</th>
           
          </tr>
        </thead>
        <tbody>
        <?php
        while ($reg=$dato->fetch_assoc()) {
          ?>
          <tr>
            <td class="no"><?php echo $reg['Nregistro'] ?></td>
            <td class="desc"><?php echo $reg['Remitente'] ?></td>
            <td class="desc"><?php echo $reg['Referencia'] ?></td>
            <td class="desc"><center><?php echo $reg['Hora'] ?> <hr><?php echo "Fojas: ".$reg['Fojas'] ?><hr><?php echo $reg['tipo_documento'] ?> </center></td>
            <td class="desc"> 
			
			</td>
			<td class="desc"> 
			
			</td>
			<td class="desc"> 
			
			</td>
			<td class="desc"> 
			
			</td>
			<td class="desc"> 
			
			</td>
          </tr>
        <?php
        }
        ?>
        </tfoot>
      </table>
   
    </main>
    <footer>
      UNIVERSIDAD MAYOR DE SAN ANDRÉS .
    </footer>
  </body>


<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$dompdf = new DOMPDF();
$dompdf->set_paper("legal", "landscape"); 
$dompdf->load_html(ob_get_clean());
$dompdf->render();

$pdf = $dompdf->output();
$filename = $fechat.".pdf";
file_put_contents($filename, $pdf);
$dompdf->stream($filename);
?>