var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false,'W');
   listar();
  
  validarconvocatoria();
  //mostrarconvocatoria();
  //listarCarnet();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   //cargamos las convocatorias
    $.post("../ajax/inscripcion.php?op=convocatorias", function(r){
   	$("#idconvocatoria").html(r);
   	$('#idconvocatoria').selectpicker('refresh');
   });
   //cargamos las alternativas primera area
    $.post("../ajax/inscripcion.php?op=primeraarea", function(r){
   	$("#idprimeraarea").html(r);
   	$('#idprimeraarea').selectpicker('refresh');
   });
  
   //cargamos las alternativas segunda area
    $.post("../ajax/inscripcion.php?op=segundaarea", function(r){
   	$("#idsegundaarea").html(r);
   	$('#idsegundaarea').selectpicker('refresh');
   });
   $.post("../ajax/inscripcion.php?op=postulante", function(r){
   	$("#idpostulante").html(r);
   	$('#idpostulante').selectpicker('refresh');
   });
   
}

//funcion limpiar
function limpiar(){
	$("#idinscripcion").val("");
	$("#idprimeraarea").val("");
	//$("#idprimeraarea").selectpicker('refresh');
	$("#idconvocatoria").val("");
	//$("#idconvocatoria").selectpicker('refresh');
	$("#idsegundaarea").val("");
	//$("#idsegundaarea").selectpicker('refresh');
	//$("#buscarcarnet").val("");
	$("#idpostulante").val("");
	//$("#idpostulante").selectpicker('refresh');
	

}

//funcion mostrar formulario
function mostrarform(flag,dato){
	limpiar();
	if(flag)
	{ if(dato=="R"){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").show();
		$("#btnActualizar").hide();
		$("#titulos").hide();
			
	   }
	  if(dato=="A"){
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
			url:'../ajax/inscripcion.php?op=listar',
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
     	url: "../ajax/inscripcion.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			
			if(datos==1){
				MostrarAlerta("Existe un Problema", 'El postulante ya fue inscrito', "warning");
			}
			if(datos==2){
				MostrarAlerta("Inscrito!", 'El Postulante fue inscrito Correctamente', "success");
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
function mostrar(idinscripcion){
	$.post("../ajax/inscripcion.php?op=mostrar",{idinscripcion : idinscripcion},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');
			
			$("#idinscripcion").val(data.idinscripcion);
			$("#idpostulante").val(data.idpostulante);
			$("#idpostulante").selectpicker('refresh');
			$("#idprimeraarea").val(data.idalternativa);
			$("#idprimeraarea").selectpicker('refresh');
			$("#idsegundaarea").val(data.idsegunda);
			$("#idsegundaarea").selectpicker('refresh');
			$("#idconvocatoria").val(data.idconvocatoria);
			$("#idconvocatoria").selectpicker('refresh');
			
		})
}

function mostrarconvocatoria(){
	$.post("../ajax/inscripcion.php?op=mostrarconvocatoria",
		function(data,status)
		{
			var data=JSON.parse(data);	
			$("#texto").val(data.nombre);

		})
}
function validarconvocatoria(){
	     mostrarconvocatoria();
		 var con = document.getElementsByName("texto")[0].value;
		 if((con == "")){
			 $("#texto").val('No existe ninguna convocatoria vigente / Revisar el modulo de Convocatoria');
			
		 }else{
			 $("#texto").val(con); 
			 
		 }
}

   




//funcion para desactivar


function desactivar(idinscripcion){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta inscripcion se desactivara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, desactivar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/inscripcion.php?op=desactivar", {idinscripcion : idinscripcion}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}

function activar(idinscripcion){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta inscripcion se Activara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, Activar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/inscripcion.php?op=activar", {idinscripcion : idinscripcion}, function(e){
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