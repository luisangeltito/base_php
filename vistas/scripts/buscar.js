var tabla;

//funcion que se ejecuta al inicio
function init(){
  
    mostrarform(false,'W');
   listar();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
    //cargamos los items al select cliente
    $.post("../ajax/nuevacorrespondencia.php?op=convocatorias", function(r){
   	$("#Documento").html(r);
   	$('#Documento').selectpicker('refresh');
   });  

}
function limpiar(){
	
	        $("#Usuario").val("");
			$("#FechaRecepcion").val("");
			$("#Nregistro").val("");
			$("#Hora").val("");
			$("#documento").val("");
			$("#Fojas").val("");
			$("#Remitente").val("");
			$("#Referencia").val("")

	

}

function mostrarform(flag,dato){
    limpiar();
	$("#listadoregistros").hide();
	$("#formularioregistros").show();
	if(flag)
	{ 
      $("#listadoregistros").hide();
	  $("#formularioregistros").show();

	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#buscador").show();
		//$("#btnagregar").hid();
	}
}

function guardaryeditar(e){
	  
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     
     $.ajax({
     	url: "../ajax/buscar.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			
			if(datos==1){
				MostrarAlerta("Existe un Problema", 'Posiblemente ya existe este registro!', "warning");
			}
			if(datos==2){
				MostrarAlerta("Registro Correcto!", 'Se Almaceno el Registro Correctamente', "success");
			}
			if(datos==3){
				MostrarAlerta("Registro Actulizado!", 'Los datos del registro se actualizaron Correctamente ', "success");
			}
			//MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
			
     		mostrarform(false,'W');
     		tabla.ajax.reload();
     	}
     });
   
     limpiar();
}

function cancelarform(){
	limpiar();
	mostrarform(false);
}
//funcion para imprimire
function imprimir(){ 
   var fecha=document.getElementsByName("fecha_inicio")[0].value;
   if(fecha == ''){
	    alert('Ingrese una fecha para la impresion!!!');
   }
   else{
	  window.open('http://localhost/sistemaDireccion/reportes/imprimirreporte.php?fecha='+fecha); 
   }
  
   
   
   
} 


//funcion listar
function listar(){
var  gestion = $("#gestion").val();


	tabla=$('#tbllistado').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		"responsive": true,
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                 
		],
		"ajax":
		{
			url:'../ajax/buscar.php?op=listar',
			data:{gestion:gestion},
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":10,//paginacion
		"order":[[0,"asc"]]//ordenar (columna, orden)
	}).DataTable();
}
function mostrar(codigoregistro){
	
	
	$.post("../ajax/buscar.php?op=mostrar",{codigoregistro : codigoregistro},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');

	        //$("#Correlativo").val("");
			$("#Usuario").val(data.nombre);
			$("#FechaRecepcion").val(data.Dato);
			$("#Nregistro").val(data.Nregistro);
			$("#Hora").val(data.Hora);
			
			$("#Documento").val(data.codigodocumento);
			$("#Documento").selectpicker('refresh');
			$("#Fojas").val(data.Fojas);
			$("#Remitente").val(data.Remitente);
			$("#Referencia").val(data.Referencia)
			
		})
}

function MostrarAlerta(titulo, descripcion, tipoAlerta) {
      Swal.fire(
        titulo,
        descripcion,
        tipoAlerta
      );
 }

init();  