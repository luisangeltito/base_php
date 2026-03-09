var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false,'R');
   listar();
   	$("#obs").hide();
  //validarconvocatoria();
  //mostrarconvocatoria();
  //listarCarnet();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   //cargamos las convocatorias
    $.post("../ajax/designacion.php?op=tribunal1", function(r){
   	$("#codigotribunal1").html(r);
   	$('#codigotribunal1').selectpicker('refresh');
   });
   
   //cargamos las alternativas segunda area
    $.post("../ajax/designacion.php?op=tribunal2", function(r){
   	$("#codigotribunal2").html(r);
   	$('#codigotribunal2').selectpicker('refresh');
   });
   
   //cargamos las alternativas primera area
    $.post("../ajax/designacion.php?op=tutor", function(r){
   	$("#codigodocente").html(r);
   	$('#codigodocente').selectpicker('refresh');
   });
  
   
   //cargamos a los titulados
   $.post("../ajax/designacion.php?op=titulado", function(r){
   	$("#codigotitulado").html(r);
   	$('#codigotitulado').selectpicker('refresh');
   });
   
}

//funcion limpiar
function limpiar(){
	
	$("#codigodesignacion").val("");
	$("#codigotitulado").val("");
	$("#fechadesignacion").val("");
	//$("#idprimeraarea").selectpicker('refresh');
	$("#codigodocente").val("");
	//$("#idconvocatoria").selectpicker('refresh');
	$("#modalidad").val("");
	//$("#idsegundaarea").selectpicker('refresh');
	//$("#buscarcarnet").val("");
	$("#tema").val("");
	//$("#idpostulante").selectpicker('refresh');
	$("#codigotribunal1").val("");
	$("#codigotribunal2").val("");
	//$("#observacion").val("");
	$("#observacion").val("");
	

}

//funcion mostrar formulario
function mostrarform(flag,dato){
	//limpiar();
	if(flag)
	{ if(dato=="R"){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").show();
		$("#btnActualizar").hide();
		$("#titulos").hide();
		$("#reg").show();
		$("#obs").hide();
			
	   }
	  if(dato=="A"){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").hide();
		$("#btnActualizar").show();
		$("#titulos").show();
		$("#reg").hide();
		$("#obs").show();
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
	mostrarform(false,"R");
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
			url:'../ajax/designacion.php?op=listar',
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
     	url: "../ajax/designacion.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			
			if(datos==1){
				MostrarAlerta("Inscrito!", 'El estudiante tiene una designacion', "danger");
			}
			if(datos==2){
				MostrarAlerta("Inscrito!", 'El Postulante fue designado Correctamente', "success");
			}
			if(datos==3){
				MostrarAlerta("Actualizado!", 'Los datos del postulantes fueron actualizados', "success");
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
function mostrar(codigodesignacion){

	$.post("../ajax/designacion.php?op=mostrar",{codigodesignacion : codigodesignacion},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');
			
			$("#codigodesignacion").val(data.codigodesignacion);
			//$("#observacion").val(data.codigodesignacion);
			$("#codigotitulado").val(data.codigoestudiante);
			$("#codigotitulado").selectpicker('refresh');
			
			$("#codigodocente").val(data.codtutor);
			$("#codigodocente").selectpicker('refresh');
			
			$("#modalidad").val(data.modalidad);
			$("#fechadesignacion").val(data.fecha);
			
			
			
			
			
		})
}

function mostrartutor1(codigodesignacion){
	$.post("../ajax/designacion.php?op=mostrartutor1",{codigodesignacion : codigodesignacion},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');
			$("#codigotribunal1").val(data.codigodocente);
			$("#codigotribunal1").selectpicker('refresh');
			$("#codigotutorpas1").val(data.codigodocente);

		})
}

function mostrartutor2(codigodesignacion){
	$.post("../ajax/designacion.php?op=mostrartutor2",{codigodesignacion : codigodesignacion},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');
			$("#codigotribunal2").val(data.codigodocente);
			$("#codigotribunal2").selectpicker('refresh');
			$("#codigotutorpas2").val(data.codigodocente);
			//$("#observacion").val(data.codigodocente);

		})
}
function mostrartema(codigodesignacion){
	$.post("../ajax/designacion.php?op=mostrartema",{codigodesignacion : codigodesignacion},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');
			$("#tema").val(data.tema);

		})
}   
function mostrartodo(codigodesignacion){
	        mostrar(codigodesignacion);
        	mostrartutor1(codigodesignacion);
	        mostrartutor2(codigodesignacion);	
			mostrartema(codigodesignacion);
			
}




//funcion para desactivar


function desactivar(codigodesignacion){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta designacion se desabilitara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, desactivar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/designacion.php?op=desactivar", {codigodesignacion : codigodesignacion}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}

function activar(codigodesignacion){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta designacion  se habilitara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, Activar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/designacion.php?op=activar", {codigodesignacion : codigodesignacion}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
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