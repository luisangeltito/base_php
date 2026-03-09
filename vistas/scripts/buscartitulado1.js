var tabla;
var tabla1;


//funcion que se ejecuta al inicio
function init(){
   mostrarform(false,'W');
   listar();
  // $("#formularioderivar").hide();
   
  //validarconvocatoria();
  //mostrarconvocatoria();
  //listarCarnet();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   $("#formulariod").on("submit",function(e){
   	guardarDerivar(e);
   })
   //cargamos las convocatorias
 
   //cargamos las alternativas primera area
    $.post("../ajax/buscartitulado1.php?op=convocatorias", function(r){
   	$("#Documento").html(r);
   	$('#Documento').selectpicker('refresh');
   });
  
   //cargamos las alternativas segunda area
   
   
}

//funcion limpiar


//funcion mostrar formulario


function mostrar(codigoregistro){
	$.post("../ajax/nuevacorrespondencia.php?op=mostrar",{codigoregistro : codigoregistro},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');

	        //$("#Correlativo").val("");
			$("#Codigoregistro").val(data.codigoregistro);
			$("#Correlativo").val(data.Nregistro);
			$("#Remitente").val(data.Remitente);
			$("#Referencia").val(data.Referencia);
			$("#Documento").val(data.codigotipodocumento);
			$("#Documento").selectpicker('refresh');
			$("#Hora").val(data.Hora);
			$("#Fojas").val(data.Fojas)
			
		})
}

function mostrarregistro(codigoregistro){
	$.post("../ajax/nuevacorrespondencia.php?op=mostrar",{codigoregistro : codigoregistro},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrardereivar();

	        //$("#Correlativo").val("");
			$("#Codigoregistro2").val(data.codigoregistro);
			$("#Registro").val(data.Nregistro);
			
		})
}



init();