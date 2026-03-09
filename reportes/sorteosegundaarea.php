<?php ob_start(); 
$dato = $_REQUEST['nombre'];
$carnet = $_REQUEST['carnet'];
$alternativa = $_REQUEST['alternativa'];
$convocatoria = $_REQUEST['convocatoria'];
$fecha = date("F j, Y, g:i a");
$asignatura1 = $_REQUEST['asignatura1'];
$n1 = $_REQUEST['n1'];
$tema1 = $_REQUEST['tema1'];
$asignatura2 = $_REQUEST['asignatura2'];
$n2 = $_REQUEST['n2'];
$tema2 = $_REQUEST['tema2'];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte Sorteo de Temas</title>
    <link rel="stylesheet" href="src/style.css" media="all" />
  </head>
  <body>
    <header class="clearfix">
	<table>
	<tr>
	<td> <div id="logo">
        <img src="src/umsa1.png">
      </div>
	</td>
	<td><center><h2>Universidad Mayor de San Andres <br> Facultad de Ciencias Sociales <br> Carrera de Trabajo Social </h2></center></td>
	<td> <div id="logo">
        <img src="src/tsocial.jpg">
      </div>
	  </td>
	</tr>
	</table>
      
	   
      <h1>Examen de Grado / Segunda Area</h1>
     
      <div id="project">
        <div><span>Alternativa:</span> <?php echo $alternativa;?></div>
        <div><span>Postulante:</span> <?php echo $dato;?></div>
        <div><span>Carnet:</span> <?php echo $carnet;?> </div>
		<div><span>Convocatoria:</span> <?php echo $convocatoria;?></div>
        <div><span>Fecha de emision:</span> <?php echo $fecha;?></div>
        
      </div>
    </header>
    <main>
      <table>
        <thead>
          <tr>
            <th class="service">Tema</th>
            <th class="desc">Nombre del Tema</th>
            <th>N° Tema</th>
            <th>Asignatura</th>
           
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="service">Tema 1</td>
            <td class="desc"><?php echo $tema1?></td>
            <td class="desc"><?php echo $n1?></td>
            <td class="desc"><?php echo $asignatura1?></td>
           
          </tr>
          <tr>
            <td class="service">Tema 2</td>
             <td class="desc"><?php echo $tema2?></td>
            <td class="desc"><?php echo $n2?></td>
            <td class="desc"><?php echo $asignatura2?></td>
            
          </tr>
          
         
          
         
        
        </tbody>
      </table>
      <div id="notices">
        <div>NOTA:</div>
        <div class="notice">
		- Este código permite dar constancia de la legalidad del reporte generado por el sistema de sorteo de temas.<br>
        - El reporte sirve como comprobante de los temas sorteado al postulante.<br>
        - Este documento debe ser almacenado por el estudiante y por dirección de carrera<br>
		- Si el reporte sufre alguna modificacion la defensa queda anulada y se llevara al postulante a un proceso universitario.
       </div>
      </div>
	  <br>
	  <BR>
	  <div id="logo1">
        <img src="src/qr.png">
      </div>
    </main>
    <footer>
      Carrera de Trabajo Social.
    </footer>
  </body>
</html>
<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
$dompdf = new DOMPDF();
$dompdf->load_html(ob_get_clean());
$dompdf->render();
$pdf = $dompdf->output();
$filename = "area2_".$dato.".pdf";
file_put_contents($filename, $pdf);
$dompdf->stream($filename);
?>