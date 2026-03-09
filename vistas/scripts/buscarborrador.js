var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false,'W');
   listar();
   
  //validarconvocatoria();
  //mostrarconvocatoria();
  //listarCarnet();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   //cargamos las convocatorias
 
   //cargamos las alternativas primera area
   
  
   //cargamos las alternativas segunda area
   //cargamos a los titulados
   $.post("../ajax/Registroinformes.php?op=titulado", function(r){
   	$("#codigotitulado").html(r);
   	$('#codigotitulado').selectpicker('refresh');
   });
   
}

//funcion limpiar
function limpiar(){
	
	$("#codigoborrador").val("");
	
	$("#Remitente").val("");
	$("#Referencia").val("");
	
	$("#Hora").val("");
	$("#Fojas").val("");

	

}

//funcion mostrar formulario
function mostrarform(flag,dato){
	
	if(flag)
	{ if(dato=="R"){
		
	    limpiar();
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").show();
		$("#btnActualizar").hide();
		$("#titulos").hide();
			
	   }
	  if(dato=="A"){
		limpiar();
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").hide();
		$("#btnActualizar").show();
		$("#titulos").show();
	  }	
	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#buscador").show();
		//$("#btnagregar").hid();
	}
}

//cancelar form
function cancelarform(){
	limpiar();
	mostrarform(false);
}

//funcion listar
function listarCarnet(){
 var  buscarcarnet = $("#buscarcarnet").val();
 
	tabla=$('#tbllistado').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  'copyHtml5',
                  'excelHtml5',
                  'csvHtml5',
                  'pdf'
		],
		"ajax":
		{
			url:'../ajax/inscripcion.php?op=buscarinscripcion',
			data:{buscarcarnet:buscarcarnet},
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":5,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}

function listar(){
var  gestion = $("#gestion").val();
	tabla=$('#tbllistado').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  'copyHtml5',
                  'excelHtml5',
                  'csvHtml5',
                  'pdf'
		],
		"ajax":
		{
			url:'../ajax/buscarborrador.php?op=listar',
			data:{gestion:gestion},
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":10,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}
//funcion para guardaryeditar
function guardaryeditar(e){
     //alertam();
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     
     $.ajax({
     	url: "../ajax/registroinformes.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			
			if(datos==1){
				MostrarAlerta("Registro Correcto!", 'Se Almaceno el Registro Correctamente', "success");
			}   
			if(datos==0){
				MostrarAlerta("EL ESTUDIANTE CUENTA CON EL PASE", 'El estudiante cuenta con el pase de ambos tribunales', "warning");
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
function alertam(){
	var  cod = $("#codigotitulado").val();
	alert(cod);
}
//esta funcion mostrar nos devuelve los datos deacuerdo al id de la tabla

function mostrar(codigoborrador){
	$.post("../ajax/nuevacorrespondencia.php?op=mostrar",{codigoborrador : codigoborrador},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');

	        //$("#Correlativo").val("");
			$("#codigoborrador").val(data.codigoborrador);
			
			$("#Remitente").val(data.Remitente);
			$("#Referencia").val(data.Referencia);
		
			$("#Hora").val(data.Hora);
			$("#Fojas").val(data.Fojas)
			
		})
}


 // esta funcion permite llamar el siguiente correlativo deacuerdo a la gestion

	  


   
//funcion para desactivar






function MostrarAlerta(titulo, descripcion, tipoAlerta) {
      Swal.fire(
        titulo,
        descripcion,
        tipoAlerta
      );
 }

init();