var tabla;
var tabla1;
var tabla2;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false,'W');
   //listarhistorial();
   
   $("#listadoregistros").hide();
   $("#listadoinformes").hide();
   $("#listadoborradores").hide();
   //$("#listadoinformes").hide();
  //validarconvocatoria();
  //mostrarconvocatoria();
  //listarCarnet();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   //cargamos las convocatorias
 
   //cargamos las alternativas primera area
    $.post("../ajax/buscartitulado.php?op=titulado", function(r){
   	$("#codigodocente").html(r);
   	$('#codigodocente').selectpicker('refresh');
   });
  
   //cargamos las alternativas segunda area
   //cargamos a los titulados
   
   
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
function mostrartabla(){
	$("#listadoregistros").show();
	$("#btncerrar3").hide();

}
function mostrartablahistorial(){
	$("#listadoinformes").show();
}

function mostrarborradores(){
	$("#listadoborradores").show();
	$("#info").hide();
	$("#listadoregistros").hide();
	$("#btncerrar3").show();
	$("#btnbuscar").show();
}

function mostrarformulario(dato){
	    //alert("hola");
		$("#listadoregistros").hide();
	    $("#info").hide();
		$("#listadoinformes").hide();
		$("#listadoborradores").hide();
		$("#formularioregistros").show();
		$("#codigoborrador").val(dato);
		$("#btnGuardar").show();
		
		//alert(dato);
		
}
//funcion mostrar formulario
function mostrarform(flag,dato){
	
	if(flag)
	{ if(dato=="R"){
		
	    limpiar();
		$("#formularioregistros").show();
		$("#listadoregistros").hide();
		$("#listadoinformes").hide();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").show();
		$("#btnActualizar").hide();
		$("#titulos").hide();
		
			
	   }
	  if(dato=="A"){
		limpiar();
		$("#listadoregistros").show();
		$("#listadoinformes").hide();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").hide();
		$("#btnActualizar").show();
		$("#titulos").show();
		$("#info").show();
		$("#formularioregistros").hide();
		
	  }	
	}else{
		$("#listadoregistros").hide();
		$("#formularioregistros").hide();
		$("#listadoborradores").show();
	
		$("#buscador").show();
		//$("#btnagregar").hid();
	}
}

//cancelar form
function cancelarform(){
	limpiar();
	mostrarform(true, 'A');
}
function cancelarforminfo(){
	limpiar();
	mostrarform(false, 'W');
}

function cancelarformu2(){
	//alert("hola");
	$("#listadoinformes").show();
	$("#formularioregistros").hide();
}
function cancelarformu3(){
	//alert("hola");
    $("#listadoborradores").hide();
	$("#info").show();
	$("#listadoregistros").show();
	$("#btncerrar3").hide();
	$("#btnbuscar").show();

}

function ejemplo1(){
	var  codigoestudiante1 = $("#codigodocente").val();
	alert(codigoestudiante1);
    
}

    

function mostrare(){


	mostrarborradores();
var  codigoestudiante = $("#codigodocente").val();
	//alert(codigoestudiante);
	

	tabla1=$('#tblborrador').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  
		],
		"ajax":
		{
			url:'../ajax/buscartitulado.php?op=borradores',
			data:{codigoestudiante:codigoestudiante},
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


//funcion listar

function listar(){
var codigodocente = $("#codigodocente").val();
    //ejemplo1();
	mostrartabla();
	tabla=$('#tbllistado').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  
		],
		"ajax":
		{
			url:'../ajax/buscartitulado.php?op=listartribunal',
			data:{codigodocente:codigodocente},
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


function listarhistorial(codigodesignacion,codigodocente){
    $("#listadoregistros").hide();
	$("#info").hide();
	mostrartablahistorial();
	tabla1=$('#tbllistadoinformes').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		"searching": false,
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                 
		],
		"ajax":
		{
			url:'../ajax/buscartitulado.php?op=listarhistorial',
			data:{codigodesignacion:codigodesignacion,codigodocente:codigodocente},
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
function alertax(mensaje1,mensaje2){
	alert(mensaje1+" "+mensaje2);
}

function alertanuevo(){
	alert("hola mundo");
}
//funcion para guardaryeditar
function guardaryeditar(e){
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     
     $.ajax({
     	url: "../ajax/buscartitulado.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
			
     		mostrarform(false);
     		tabla1.ajax.reload();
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
function mostrarborrador(codigoborrador){
	$.post("../ajax/nuevacorrespondencia.php?op=mostrarborrador",{codigoborrador : codigoborrador},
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
function verificarentrega(codigoinformed){
	$.post("../ajax/buscarinformesdocentes.php?op=verificarentrega",{codigoinformed : codigoinformed},
		function(data,status)
		{
			var data=JSON.parse(data);
			var datos=data.nombre;
			var datos1=data.fechaentrega;
			if(data.estadoentrega==1){
				MostrarAlerta("El informe ya fue entregado por: "+datos+" en fecha :"+datos1, 'No puede registrar dos veces', "success");
			}else{
			    MostrarAlerta("El informe ya fue entregado", 'No puede registrar dos veces', "warning");
			}
			
		})
}

function desactivar(codigoinformed){
	var  usuario = $("#usuario").val();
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
		$.post("../ajax/buscarinformesdocentes.php?op=desactivar", {codigoinformed : codigoinformed, usuario:usuario}, function(e){
		tabla1.ajax.reload();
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