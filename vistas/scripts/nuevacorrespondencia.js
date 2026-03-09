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
    $.post("../ajax/nuevacorrespondencia.php?op=convocatorias", function(r){
   	$("#Documento").html(r);
   	$('#Documento').selectpicker('refresh');
   });
  
   //cargamos las alternativas segunda area
   
   
}

//funcion limpiar
function limpiar(){
	
	$("#Codigoregistro").val("");
	$("#Correlativo").val("");
	$("#Remitente").val("");
	$("#Referencia").val("");
	$("#Documento").val("");
	$("#Hora").val("");
	$("#Fojas").val("");

	

}

//funcion mostrar formulario
function mostrarform(flag,dato){
	
	if(flag)
	{ if(dato=="R"){
		CargarCorrelativo();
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
		$("#formularioderivar").hide();
		$("#buscador").show();
		$("#listadoinformes").hide();
		//$("#btnagregar").hid();
	}
}

function mostrardereivar(){
	   $("#formularioderivar").show();
	   $("#listadoregistros").hide();
		$("#formularioregistros").hide();
		$("#btnGuardar").prop("disabled",false);
		$("#titulofecha").hide();
		$("#listadoinformes").hide();
	
}

function mostrarseguimiento(){
	    $("#listadoinformes").show();
	    $("#listadoregistros").hide();
		$("#formularioregistros").hide();
		$("#btnGuardar").prop("disabled",false);
		$("#titulofecha").hide();
		$("#formularioderivar").hide();
	
}

//cancelar form
function cancelarform(){
	limpiar();
	mostrarform(false);
}
//revisar codigo usuario
function codigousuario(){
	var usuario = $("#Idusuario2").val();
	alert (usuario);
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
	var usuario = $("#Idusuario2").val();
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
			url:'../ajax/nuevacorrespondencia.php?op=listar',
			data:{usuario:usuario},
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

function listarseguimiento(codigoregistro){
	mostrarseguimiento()
	tabla1=$('#tablaseguimiento').dataTable({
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
			url:'../ajax/nuevacorrespondencia.php?op=listarseguimiento',
			data:{codigoregistro:codigoregistro},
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
     	url: "../ajax/nuevacorrespondencia.php?op=guardaryeditar",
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

function guardarDerivar(e){
	  
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnDerivar").prop("disabled",true);
     var formData1=new FormData($("#formulariod")[0]);
     
     $.ajax({
     	url: "../ajax/nuevacorrespondencia.php?op=guardarDerivar",
     	type: "POST",
     	data: formData1,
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
//esta funcion mostrar nos devuelve los datos deacuerdo al id de la tabla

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



 // esta funcion permite llamar el siguiente correlativo deacuerdo a la gestion
 function CargarCorrelativo() {
        $.ajax({
          type: 'GET',
          url: '../ajax/nuevacorrespondencia.php?op=mostrarcorrelativo',
          success: function (respuesta) {
            $('#Correlativo').val(respuesta);
			$('#Correctamente').selectpicker('refresh');
          },
          error: function () {
            alert("Hay un error ..");
          }
        });
      }
	  


   
//funcion para desactivar

function firmar(codigoseguimiento){
	
	Swal.fire({
	  title: 'Entregara el informe?',
	  text: "Una vez entregado no se habilitara el informe",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, ENTREGAR INFORME!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/nuevacorrespondencia.php?op=firmar", {codigoseguimiento : codigoseguimiento}, function(e){
		tabla1.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}

function verificarentrega(codigoseguimiento){
	
	alert(codigoseguimiento);
}




function MostrarAlerta(titulo, descripcion, tipoAlerta) {
      Swal.fire(
        titulo,
        descripcion,
        tipoAlerta
      );
 }

init();