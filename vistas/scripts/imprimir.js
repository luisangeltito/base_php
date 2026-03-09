var tabla;

//funcion que se ejecuta al inicio
function init(){
  
  
   listar();
    //cargamos los items al select cliente
   $.post("../ajax/venta.php?op=selectCliente", function(r){
   	$("#idcliente").html(r);
   	$('#idcliente').selectpicker('refresh');
   });

}


//funcion para imprimire
function imprimir(){ 
   var fecha=document.getElementsByName("fecha_inicio")[0].value;
   if(fecha == ''){
	    alert('Ingrese una fecha para la impresion!!!');
   }
   else{
	   alert(fecha);
	  window.open('http://localhost/sistemaDireccion/reportes/imprimirreporte.php?fecha='+fecha); 
   }
  
   
   
   
} 


//funcion listar
function listar(){
var  fecha_inicio = $("#fecha_inicio").val();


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
			url:'../ajax/imprimir.php?op=listar',
			data:{fecha_inicio:fecha_inicio},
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


init();  