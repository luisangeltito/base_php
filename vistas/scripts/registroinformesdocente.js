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
    $.post("../ajax/registroinformesdocente.php?op=docente", function(r){
   	$("#codigodocente").html(r);
   	$('#codigodocente').selectpicker('refresh');
   });
  
   //cargamos las alternativas segunda area
   //cargamos a los titulados
   $.post("../ajax/registroinformesdocente.php?op=titulado", function(r){
   	$("#codigotitulado").html(r);
   	$('#codigotitulado').selectpicker('refresh');
   });
   
}

//funcion limpiar
function limpiar(){
	
	$("#codigoinformed").val("");
	
	$("#Remitente").val("");
	$("#Referencia").val("");
	$("#pase").val("");
	//$("#codigodesignacion").val("");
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

function listar(){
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
			url:'../ajax/registroinformesdocente.php?op=listar',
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
	  
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     
     $.ajax({
     	url: "../ajax/registroinformesdocente.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			//alert(datos);
			
			if(datos==1){
				MostrarAlerta("El estudiante tiene pase", 'El estudiantes ya cuenta con el pase de su documento!', "warning");
			}
			if(datos==2){
				MostrarAlerta("Informe Registrado Correcto!", 'Se Almaceno el informe Correctamente', "success");
			}
			if(datos==3){
				MostrarAlerta("NO CORRESPONDE A LA DESIGNACION, REVISE LA DESIGNACION DEL ESTUDIANTE", 'Revisar si la designacion del docente corresponde al estudiante!', "warning");
			}
			//MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
			
     		mostrarform(false,'W');
     		tabla.ajax.reload();
     	}
     });
   
     limpiar();
}
//esta funcion mostrar nos devuelve los datos deacuerdo al id de la tabla

function mostrar(codigoinformed){
	$.post("../ajax/nuevacorrespondencia.php?op=mostrar",{codigoinformed : codigoinformed},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');

	        //$("#Correlativo").val("");
			$("#codigoinformed").val(data.codigoinformed);
			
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