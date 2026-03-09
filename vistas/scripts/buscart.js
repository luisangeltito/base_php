var tabla;
var tabla1;
var tabla2;


//funcion que se ejecuta al inicio
function init(){
  
    mostrarform(false,'W');
    //listar();
    //cargamos los items al select cliente
   
    $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   
    $.post("../ajax/buscart.php?op=convocatorias", function(r){
   	$("#gestion").html(r);
   	$('#gestion').selectpicker('refresh');
   });

}
function limpiar(){
	
	        $("#Nota").val("");
			$("#Docente").val("");
			$("#Fecha1").val("");
			$("#Fecha2").val("");
			

	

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
		$("#elegirarlternativa").hide();
		
		//alert(dato);
		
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
		$("#listadoregistros").hide();
		$("#formularioregistros").hide();
		$("#listadoinformes").hide();
		$("#listadoborradores").hide();
		$("#listanotas").hide();
		
		
		$("#buscador").show();
		//$("#btnagregar").hid();
	}
}

function cancelarform(){
	limpiar();
	mostrarform(false);
}
function cancelarform1(){
	limpiar();
	 $("#listadoregistros").show();
	 $("#listadoinformes").hide();
	 $("#listadoborradores").hide();
	 $("#formularioregistros").hide();
	 $("#elegirarlternativa").show();
	 
}
function cancelarform2(){
	limpiar();
	
	 $("#listadoborradores").show();
	 $("#formularioregistros").hide();
	 $("#listanotas").hide();
}


function mostrardato(){
	var  gestion = $("#gestion").val();
	alert(gestion);
	
}
function mostrarborradores(){
	$("#listadoborradores").show();
	$("#info").hide();
	$("#listadoregistros").hide();
	$("#btncerrar3").show();
	$("#btnbuscar").show();
}
function mostrartablahistorial(){
	$("#listadoinformes").show();
}

function alertinfo(){
	var  codigoestudiante1 = $("#codigoborrador").val();
	alert(codigoestudiante1);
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

function verificarentrega(codigoinformed){
	$.post("../ajax/buscart.php?op=verificarentrega",{codigoinformed : codigoinformed},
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


//funcion listar TRIBUNALES
function listar(){
var  gestion = $("#gestion").val();
$("#listadoregistros").show();
	tabla=$('#tbllistado').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		"responsive": true,
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                 
		],
		"ajax":
		{
			url:'../ajax/buscart.php?op=listartribunal',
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
// LISTAR INFORMES DOCENTES 
function listarhistorial(codigodesignacion,codigodocente){
    $("#listadoregistros").hide();
	$("#info").hide();
	mostrartablahistorial();
	tabla=$('#tbllistadoinformes').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		"searching": false,
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                 
		],
		"ajax":
		{
			url:'../ajax/buscart.php?op=listarhistorial',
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

//LISTAR HISTORIAL DE BORRADORES 

function mostrare(){
   mostrarborradores();
   var  codigoestudiante = $("#gestion").val();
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
			url:'../ajax/buscart.php?op=borradores',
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
//lista notas por cada borrador 
function listarnotas(codigoborrador){
	//
	//mostrarform(false);
	    $("#listanotas").show();
		$("#listadoregistros").hide();
	    $("#info").hide();
		$("#listadoinformes").hide();
		$("#listadoborradores").hide();
		$("#elegirarlternativa").hide();
	    //alert(codigoborrador);
		
		tabla2=$('#tblnotas').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  
		],
		"ajax":
		{
			url:'../ajax/buscart.php?op=listarnotas',
			data:{codigoborrador:codigoborrador},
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

function mostrar(codigoregistro){
	$.post("../ajax/buscart.php?op=mostrar",{codigoregistro : codigoregistro},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');

	        //$("#Correlativo").val("");
			$("#Usuario").val(data.nombre);
			$("#FechaRecepcion").val(data.Dato);
			$("#Nregistro").val(data.Nregistro);
			$("#Hora").val(data.Hora);
			$("#Documento").val(data.tipo);
			$("#Fojas").val(data.Fojas);
			$("#Remitente").val(data.Remitente);
			$("#Referencia").val(data.Referencia)
			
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
		$.post("../ajax/buscart.php?op=desactivar", {codigoinformed : codigoinformed, usuario:usuario}, function(e){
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
 
 function guardaryeditar(e){
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnGuardar").prop("enabled",true);
     var formData=new FormData($("#formulario")[0]);
     
     $.ajax({
     	url: "../ajax/buscart.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
     		//mostrarform(false);
			cancelarform2();
     		tabla1.ajax.reload();
     	}
     });
   
     limpiar();
}


init();  