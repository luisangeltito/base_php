<?php
require_once "../modelos/Postulante.php";
$postulante=new Postulante();
//include('conexion.php');

$fileContacts = $_FILES['fileContacts']; 
$fileContacts = file_get_contents($fileContacts['tmp_name']); 

$fileContacts = explode("\n", $fileContacts);
$fileContacts = array_filter($fileContacts); 

// preparar contactos (convertirlos en array)
foreach ($fileContacts as $contact) 
{
	$contactList[] = explode(";", $contact);
}

// insertar contactos
foreach ($contactList as $contactData) 
{   
    $dato=$postulante->validar($contactData[0]);
	if($dato<=0){
		//$rspta=$postulante->insertar($carnet,$apellidonombre,$ciudad,$telefono,$genero,$correo,$egreso);
	$rspta=$postulante->insertar($contactData[0],$contactData[1],$contactData[2],$contactData[3],$contactData[4],$contactData[5],$contactData[6]);
	}
    
	
	
}


?>