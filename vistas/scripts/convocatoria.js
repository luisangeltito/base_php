var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();

   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
}

//funcion limpiar
function limpiar(){
	$("#idconvocatoria").val("");
	$("#nombre").val("");
	
	var now = new Date();
	var day =("0"+now.getDate()).slice(-2);
	var month=("0"+(now.getMonth()+1)).slice(-2);
	var today=now.getFullYear()+"-"+(month)+"-"+(day);
	$("#fecha").val(today);

}

//funcion mostrar formulario
function mostrarform(flag){
	limpiar();
	if(flag){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
		$("#btnNuevo").hide();
		
	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
		$("#btnNuevo").show();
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
			url:'../ajax/convocatoria.php?op=listar',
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
     	url: "../ajax/convocatoria.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
			
     		mostrarform(false);
     		tabla.ajax.reload();
     	}
     });
   
     limpiar();
}
//esta funcion mostrar nos devuelve los datos deacuerdo al id de la tabla
function mostrar(idconvocatoria){
	$.post("../ajax/convocatoria.php?op=mostrar",{idconvocatoria : idconvocatoria},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);
			
			$("#idconvocatoria").val(data.idconvocatoria);
			$("#nombre").val(data.nombre);
			$("#fecha").val(data.fecha);
			
		})
}




//funcion para desactivar
/*
function desactivar(idconvocatoria){
	bootbox.confirm("¿Esta seguro de desactivar este dato?" , function(result){
		if (result) {
			$.post("../ajax/convocatoria.php?op=desactivar" , {idconvocatoria : idconvocatoria}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}
*/

function desactivar(idconvocatoria){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta convocatoria se desactivara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, desactivar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/convocatoria.php?op=desactivar", {idconvocatoria : idconvocatoria}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}

function activar(idconvocatoria){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta convocatoria se Activara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, Activar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/convocatoria.php?op=activar", {idconvocatoria : idconvocatoria}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}
/*
function activar(idconvocatoria){
	bootbox.confirm("¿Esta seguro de activar este dato?" , function(result){
		if (result) {
			$.post("../ajax/convocatoria.php?op=activar" , {idconvocatoria : idconvocatoria}, function(e){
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

init();