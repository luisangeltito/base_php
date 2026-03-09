var tabla;
var tabla1;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false,'W');
   //listar();
   listarAlternativa();
   validarconvocatoria();
   listarTemas();
  
  //mostrarconvocatoria();
  //listarCarnet();
   
   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   //cargamos la alternativas para sortear
    $.post("../ajax/sorteosegunda.php?op=segundaarea", function(r){
   	$("#idsegundaarea").html(r);
   	$('#idsegundaarea').selectpicker('refresh');
   });
   
   
   
}

//funcion limpiar
function limpiar(){
	$("#idinscripcion").val("");
	$("#idprimerasub1").val("");
	$("#idprimerasub2").val("");
	$("#apellidonombre").val("");
	$("#carnet").val("");
	$("#tema1").val("");
	$("#tema2").val("");
	$("#asignatura1").val("");
	$("#asignatura2").val("");
	$("#n1").val("");
	$("#n2").val("");
	
	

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
		
		$("#titulos").hide();
		$("#elegirarlternativa").hide();
			
	   }
	  if(dato=="A"){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#buscador").hide();
		$("#btnGuardar").show();
		
		$("#titulos").show();
		$("#elegirarlternativa").hide();
	  }	
	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#buscador").show();
		$("#elegirarlternativa").show();
		//$("#btnagregar").hid();
	}
}

//cancelar form
function cancelarform(){
	limpiar();
	mostrarform(false);
	tabla1.ajax.reload();
	
}
function convocatoriavigente(){
    var con = document.getElementsByName("validarconvocatoria")[0].value;
	if(con==""){
		MostrarAlerta("No existe convocatoria activa!!!", 'Revisar el modulo de convocatorias', "warning");
	}
	else{
		listarAlternativa();
	}
	
}
//funcion listar
function listarAlternativa(){
 var  alternativa = $("#idsegundaarea").val();
 activarbancotemas();
 listarTemas();
	tabla=$('#tbllistado').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		"responsive": true,
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  
		],
		"ajax":
		{
			url:'../ajax/sorteosegunda.php?op=buscaralternativa',
			data:{alternativa:alternativa},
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
function listarTemas(){
 var  alternativa = $("#idsegundaarea").val();
 
	tabla1=$('#tbllistadotemas').dataTable({
		"ordering": false,
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		"searching": false,
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  
		],
		
		"ajax":
		{
			url:'../ajax/sorteosegunda.php?op=listartemas',
			data:{alternativa:alternativa},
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
			url:'../ajax/sorteoprimera.php?op=listar',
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
function imprimir(){ 
   var nombre=document.getElementsByName("apellidonombre")[0].value;
   var carnet=document.getElementsByName("carnet")[0].value;
   var alternativa=document.getElementsByName("alternativa")[0].value;
   var convocatoria=document.getElementsByName("texto")[0].value;
   var asignatura1=document.getElementsByName("asignatura1")[0].value;
   var n1=document.getElementsByName("n1")[0].value;
   var tema1=document.getElementsByName("tema1")[0].value;
   var asignatura2=document.getElementsByName("asignatura2")[0].value;
   var n2=document.getElementsByName("n2")[0].value;
   var tema2=document.getElementsByName("tema2")[0].value;
   window.open('http://localhost/sistemadireccion/reportes/sorteosegundaarea.php?nombre='+nombre+'&carnet='+carnet+'&alternativa='+alternativa+'&convocatoria='+convocatoria+'&asignatura1='+asignatura1+'&n1='+n1+'&tema1='+tema1+'&asignatura2='+asignatura2+'&n2='+n2+'&tema2='+tema2);
   
} 
function alerta(){
	alert('hola');
	
}

function guardaryeditar(e){
     e.preventDefault();//no se activara la accion predeterminada 
     $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     
     $.ajax({
     	url: "../ajax/sorteosegunda.php?op=guardaryeditar",
     	type: "POST",
     	data: formData,
     	contentType: false,
     	processData: false,

     	success: function(datos){
			
			MostrarAlerta("Almacenado!", 'El sorteo se guardo correctamente', "success");
			
			//MostrarAlerta("Éxito!", datos, "success");
     		//bootbox.alert(datos);
			
     		mostrarform(false,'W');
     		tabla.ajax.reload();
			tabla1.ajax.reload();
     	}
     });
   
     limpiar();
}
//esta funcion mostrar nos devuelve los datos deacuerdo al id de la tabla
function mostrar(idinscripcion){
	
	MostrarAlerta("Postulante Sorteado!", 'Los el sorteo de temas fue un exito', "success");
	$.post("../ajax/sorteosegunda.php?op=mostrar",{idinscripcion : idinscripcion},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true,'A');
			
			$("#idinscripcion").val(data.idinscripcion);
			
			//$("#idprimerasub2").val(data.idprimerasub2);
			
			$("#apellidonombre").val(data.apellidonombre);
			$("#carnet").val(data.carnet);
			$("#alternativa").val(data.segundaarea+" : "+data.descripcion);
		
			sortear1(data.idsegundasub1);
			sortear2(data.idsegundasub2);
			desactivarsorteo(data.idinscripcion);
			//$("#tema2").val(data.idprimerasub2);
			
			
		})
}
function sortear1(idprimerasub){
	$.post("../ajax/sorteosegunda.php?op=sortear",{idprimerasub : idprimerasub},
		function(data,status)
		{
			var data=JSON.parse(data);	
			$("#tema1").val(data.tema);
			$("#asignatura1").val(data.asignatura);
			$("#n1").val(data.numero);
			$("#idtema1").val(data.idtema);
			desactivar(data.idtema);
		})
}
function sortear2(idprimerasub){
	$.post("../ajax/sorteosegunda.php?op=sortear",{idprimerasub : idprimerasub},
		function(data,status)
		{
			var data=JSON.parse(data);	
			$("#tema2").val(data.tema);
			$("#asignatura2").val(data.asignatura);
			$("#n2").val(data.numero);
			$("#idtema2").val(data.idtema);
			desactivar(data.idtema);
		})
}
function desactivar(idtema){
			$.post("../ajax/sorteoprimera.php?op=desactivar", {idtema : idtema}, function(e){
				tabla.ajax.reload();
			});	
}
function activarbancotemas(){
			$.post("../ajax/sorteoprimera.php?op=activarbancotemas",
			function(e){
				//tabla.ajax.reload();
			});	
}
function desactivarsorteo(idinscripcion){
			$.post("../ajax/sorteosegunda.php?op=desactivarsorteo", {idinscripcion : idinscripcion}, function(e){
				tabla.ajax.reload();
				
			});	
}
function validarsorteo(idinscripcion){
	$.post("../ajax/sorteosegunda.php?op=validarsorteo",{idinscripcion : idinscripcion},
		function(data,status)
		{
			var data=JSON.parse(data);
			if(data.sorteo2==0){
				MostrarAlerta("El postulante ya fue sorteado", 'No puede sortear dos veces', "warning");
			}else{
			  if(data.idsegunda==4){
				MostrarAlerta("No Inscrito", 'El postulante no esta inscrito a ninguna alternativa', "warning"); 
			  }else{
				MostrarAlerta("Postulante Sorteado!", 'El Postulante fue sorteado correctamente', "success");
				mostrar(idinscripcion);
			  }
				
			}
			
		})
}



function mostrarconvocatoria(){
	$.post("../ajax/sorteosegunda.php?op=mostrarconvocatoria",
		function(data,status)
		{
			var data=JSON.parse(data);	
			$("#texto").val(data.nombre);
            $("#validarconvocatoria").val(data.nombre);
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

/*
function desactivar(idsorteoprimera){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta sorteoprimera se desactivara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, desactivar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/sorteoprimera.php?op=desactivar", {idsorteoprimera : idsorteoprimera}, function(e){
		tabla.ajax.reload();
		MostrarAlerta("Éxito!", e, "success");
		
		});
		
	  }
	})
}*/

function activar(idsorteoprimera){
	Swal.fire({
	  title: 'Esta seguro?',
	  text: "Esta sorteoprimera se Activara",
	  icon: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si, Activar!'
	}).then((result) => {
	  if (result.value) {
		$.post("../ajax/sorteoprimera.php?op=activar", {idsorteoprimera : idsorteoprimera}, function(e){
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