<?php

function estadofecha($fecha_limite, $estadopase, $estadoentrega)
{   $fecha_actual=date("Y-m-d");
    if($estadopase == '1'){
	   return $dato='<span class="label bg-green"><i class="fa fa-thumbs-up" aria-hidden="true"></i> DOCUMENTO CON PASE</span>';
	}
	else{
		if($estadoentrega == '1'){
			return $dato='<span class="label bg-blue"><i class="fa fa-thumbs-up" aria-hidden="true"></i> INFORME ENTREGADO</span>';
		}
		else{
		    if($fecha_actual<=$fecha_limite){
			return $dato='<span class="label bg-yellow">INFORME PENDIENTE</span>';
			}
			else{
			   return $dato='<span class="label bg-red">Informe fuera de Fecha</span>';	
			}	
		}
		
	}
    
}
function estadoentrega($estadoentrega)
{   
    if($estadoentrega=="1"){
			return $dato='<span class="label bg-green">PASE</span>';
			}
			else{
			   return $dato='<span class="label bg-red">NO PASE</span>';	
			}
    
}

function estadopase($estadopase)
{   
    if($estadopase=="0"){
			return $dato='<span class="label bg-red">SIN NINGUN PASE</span>';
			}
			else{
				if($estadopase=="1"){
					  return $dato='<span class="label bg-yellow">FALTA UN PASE</span>';	
				}
				else{
					  return $dato='<span class="label bg-green">TIENE AMBOS PASES</span>';	
				}
			 
			}
	
}

function estadodoc($estadopase)
{   
    if($estadopase=="1"){
			return $dato='<span class="status-badge badge-completed"><i class="fas fa-check-circle"></i> COMPLETADO</span>';
			}
			else{
			   return $dato='<span class="status-badge badge-processed"><i class="fas fa-spinner"></i> EN PROCESO</spa';	
			}
}


function obtenerFechaHoraBolivia() {
    date_default_timezone_set('America/La_Paz');
    return date('Y-m-d H:i:s');
}

/*

$fecha_actual = date("Y-m-d");
//sumo 1 día
echo date("Y-m-d",strtotime($fecha_actual."+ 1 days")); 



echo "<br>";
$fecha_actual = date("Y/m/d");
$fecha_limite="2022/05/08";
 
// Primero sumas un día
if($fecha_actual<=$fecha_limite)
{
	echo "pendiente_naranja";
}else{
	echo "no presento_rojo";
}
 echo "<br>";
*/

?>

