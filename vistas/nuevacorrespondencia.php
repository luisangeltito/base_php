<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';
function actual_date()  
{  
    $week_days = array ("Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado");  
    $months = array ("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");  
    $year_now = date ("Y");  
    $month_now = date ("n");  
    $day_now = date ("j");  
    $week_day_now = date ("w");  
    $date = $week_days[$week_day_now] . ", " . $day_now . " de " . $months[$month_now] . " de " . $year_now;   
    return $date;    
} 

if ($_SESSION['correspondencia']==1) {

 ?>
 
 
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border" id="titulofecha"> 
	<h4><i class="fa fa-envelope-o" aria-hidden="true"></i> Correspondencia: <?php echo actual_date();?></h4>
	<div class="box-tools pull-right">
   </div>
</div>
     
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
     <button class="btn btn-primary" onclick="mostrarform(true,'R')"><i class="fa fa-envelope" aria-hidden="true"></i> Registrar </button>
	 <button class="btn btn-primary" onclick="codigousuario()"><i class="fa fa-envelope" aria-hidden="true"></i> Registrar </button>
  </div>
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th style="width:15px">N°Registro</th>
      <th>Procedencia</th>
	  <th>Referencia</th>
	  <th>Tipo Documento</th>
	  <th>Acción</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      
      <th>N°Registro</th>
      <th>Procedencia</th>
	  <th>Referencia</th>
	  <th>Tipo Documento</th>
	  <th>Acción</th>
      
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body table-responsive" id="listadoinformes">
   <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
   <label for=""style="margin-top: 7px !important;"><i class="fa fa-eye" aria-hidden="true"></i> Seguimiento de Correspondencia:</label>
	<table id="tablaseguimiento" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
	  <th>De:</th>
      <th>Para: Usuario</th>
	  <th>Fecha</th>
	  <th>Estado</th>
	  <th>Accion</th>
	  <th>Fecha Aceptacion</th>
	  <th>Observacion</th>
	</thead>
    <tbody>
    </tbody>
    
  </table>
  </div>
  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
  </div>
</div>

<div class="panel-body" style="height: 500px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
     <center> <label for="">Actualizar Correspondencia</label> </center>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">N° Registro</label>
      <input class="form-control" type="hidden" name="Codigoregistro" id="Codigoregistro">
	  <input class="form-control" type="hidden" name="Idusuario" id="Idusuario" value=<?php echo $_SESSION['idusuario'];?>>
	  <input type="hidden" id="Fecha" name="Fecha" value=<?php echo date("Y/m/d");?>>
	  <input type="hidden" id="Horafecha" name="Horafecha" value=<?php echo date("G:i:s");?>>
      <input type="text" id="Correlativo" name="Correlativo"class="form-control"readonly=”readonly”>
	  
    </div>
	
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""><i class="fa fa-user" aria-hidden="true"></i> Remitente(*):</label>
      
	   <input type="text" id="Remitente" name="Remitente" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-bookmark" aria-hidden="true"></i> Referencia(*):</label>
        
	   <input type="text" id="Referencia" name="Referencia" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Tipo Documento(*):</label>
    <select name="Documento" id="Documento" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Hora(*):</label>
     <input type="time" name="Hora" id="Hora" class="form-control is-valid" required id="Hora" >
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">N° Fojas(*):</label>
      <input type="text" name="Fojas" id="Fojas" class="form-control is-valid" required id="Fojas" >
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar </button>
	  <button class="btn btn-primary" type="submit" id="btnActualizar"><i class="fa fa-save"></i>  Actualizar </button>
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
</div>

<div class="panel-body" style="height: 500px;" id="formularioderivar">
 <form action="" name="formulariod" id="formulariod" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
    <i class="fa fa-share" aria-hidden="true"></i><label for=""> Derivar a Unidad o Responsable</label>
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">N° Registro</label>
      <input class="form-control" type="hidden" name="Codigoregistro2" id="Codigoregistro2">
	  <input class="form-control" type="hidden" name="Idusuario2" id="Idusuario2" value=<?php echo $_SESSION['idusuario'];?>>
      <input type="text" id="Registro" name="Registro"class="form-control"readonly=”readonly”>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Elegir Gestion:</label>  
		<select name="ResponsableD" id="ResponsableD" class="form-control selectpicker" required>
		<option value="1">KARDEX</option>
		<option value="6">DIRECCION</option>
		<option value="7">OMAR - DIRECCION</option>
		<option value="4">SECRETARIA</option>
		<option value="10">NUEVO USU</option>
		</select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""> <i class="fa fa-bookmark" aria-hidden="true"></i> Observacion:</label>
	   <input type="text" id="ObservacionD" name="ObservacionD" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Fecha(*):</label>
     <input type="date" name="FechaD" id="FechaD" class="form-control is-valid" required id="Hora" >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Estado Documento(*):</label>
       <select name="EstadoD" id="EstadoD" class="form-control selectpicker" required>
	    <option value="">Seleccione el estado del documento</option>
		<option value="0">En proceso</option>
		<option value="1">Finalizado</option>
		</select>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      
      <button class="btn btn-primary" type="submit" id="btnDerivar"><i class="fa fa-save"></i>  Derivar </button>
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
</div>
<!--fin centro-->
      </div>
      </div>
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
<?php 
}else{
 require 'noacceso.php'; 
}

require 'footer.php';
 ?>
 

 <script src="scripts/nuevacorrespondencia.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>