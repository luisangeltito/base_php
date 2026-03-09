var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
  listar();
  //listarCarnet();

   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
}

//funcion limpiar
function limpiar(){
	$("#idpostulante").val("");
	$("#carnet").val("");
	$("#apellidonombre").val("");
	$("#telefono").val("");
	$("#ciudad").val("");
	$("#ciudad").selectpicker('refresh');
	$("#genero").val("");
	$("#genero").selectpicker('refresh');
	$("#buscarcarnet").val("");
	$("#correo").val("");
	$("#egreso").val("");
	$("#fileContacts").val("");
	
	
	

}

//funcion mostrar formulario
function mostrarform(flag){
	limpiar();
	if(flag){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		//$("#btnagregar").hide();
	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#buscador").show();
		//$("#btnagregar").show();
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
			url:'../ajax/postulante.php?op=buscarpostulante',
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
			url:'../ajax/postulante.php?op=listar',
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
     	url: "../ajax/postulante.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			if(datos==1){
				MostrarAlerta("Existe un Problema", 'El Postulante ya fue registrado', "warning");
			}
			else{
				MostrarAlerta("Registrado!", 'El Postulante fue Registrado Correctamente', "success");
			}
			//MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
			//MostrarAlertaError();
     		mostrarform(false);
     		tabla.ajax.reload();
     	}
     });
   
     limpiar();
}
//esta funcion mostrar nos devuelve los datos deacuerdo al id de la tabla
function mostrar(idpostulante){
	$.post("../ajax/postulante.php?op=mostrar",{idpostulante : idpostulante},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);
			
			$("#idpostulante").val(data.idpostulante);
			$("#carnet").val(data.carnet);
			$("#apellidonombre").val(data.apellidonombre);
			$("#ciudad").val(data.ciudad);
			$("#ciudad").selectpicker('refresh');
			$("#genero").val(data.genero);
			$("#genero").selectpicker('refresh');
			$("#telefono").val(data.telefono);
			$("#egreso").val(data.egreso);
			$("#correo").val(data.correo)
		})
}




//funcion para desactivar
/*
function desactivar(idpostulante){
	bootbox.confirm("¿Esta seguro de desactivar este dato?" , function(result){
		if (result) {
			$.post("../ajax/postulante.php?op=desactivar" , {idpostulante : idpostulante}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}
*/

function desactivar(idpostulante){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta postulante se desactivara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, desactivar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/postulante.php?op=desactivar", {idpostulante : idpostulante}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}

function activar(idpostulante){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta postulante se Activara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, Activar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/postulante.php?op=activar", {idpostulante : idpostulante}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}
/*
function activar(idpostulante){
	bootbox.confirm("¿Esta seguro de activar este dato?" , function(result){
		if (result) {
			$.post("../ajax/postulante.php?op=activar" , {idpostulante : idpostulante}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}
*/
function MostrarAlerta(titulo, descripcion, tipoAlerta) {
      Swal.fire(
        titulo,
        descripcion,
        tipoAlerta
      );
 }
 function subirinscrito()
    {

        var Form = new FormData($('#filesForm')[0]);
        $.ajax({

            url: "../ajax/subirinscritos.php",
            type: "post",
            data : Form,
            processData: false,
            contentType: false,
            success: function(data)
            {
               Swal.fire({
				  position: 'top-end',
				  icon: 'success',
				  title: 'El archivo se subio a la base de datos',
				  showConfirmButton: false,
				  timer: 2000
				})
			   mostrarform(false);
			   limpiar();
     		   tabla.ajax.reload();
            }
        });
    }
 /*
 function MostrarAlertaError() {
      Swal.fire(
        icon: 'error',
        title: 'Existe un problema!!',
        text: 'El postulante ya esta registrado',
        footer: '<a href></a>'
      );
 }*/

init();