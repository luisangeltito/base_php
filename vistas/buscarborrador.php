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
<div class="box-header with-border"> 
	<h4><i class="fa fa-search" aria-hidden="true"></i> Busqueda Borradores</h4>
	 <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
    <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Elegir Gestion:</label>  
    <select name="gestion" id="gestion" class="form-control selectpicker" required>
	<option value="2020">2020</option>
	<option value="2021">2021</option>
	<option value="2022">2022</option>
	</select>
   </div>
    <div class="form-inline col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 24px !important;">
    <button class="btn btn-primary" onclick="listar()"  >
    <i class="fa fa-search" aria-hidden="true"></i> Buscar</button>
	
	
   </div>
    
</div>
     
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
 
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th >Carnet</th>
      <th>Estudiante</th>
	  <th>Referencia</th>
	  <th>Fecha de recepcion</th>
	  <th>modalidad</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      
     <th >Carnet</th>
      <th>Estudiante</th>
	  <th>Referencia</th>
	  <th>Fecha de recepcion</th>
	  <th>modalidad</th>
      
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 500px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
     <center> <label for="">Actualizar Inscripcion</label> </center>
    </div>
   
	
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
	  <?php
	  $fecha_actual=date("Y/m/d");
	  
	  ?>
      <label for=""><i class="fa fa-user" aria-hidden="true"></i> Remitente(*):</label>
	  <input class="form-control" type="hidden" name="codigoborrador" id="codigoborrador">
	  <input class="form-control" type="hidden" name="Idusuario" id="Idusuario" value=<?php echo $_SESSION['idusuario'];?>>
	  <input type="hidden" id="Fecha" name="Fecha" value=<?php echo date("Y/m/d");?>>
	  <input type="hidden" id="Fecha" name="Fechalimite" value=<?php echo date("Y/m/d",strtotime($fecha_actual."+ 10 days"));?>>
	  <input type="hidden" id="Horafecha" name="Horafecha" value=<?php echo date("G:i:s");?>>
	  <select name="codigotitulado" id="codigotitulado" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-bookmark" aria-hidden="true"></i> Referencia(*):</label>
	   <input type="text" id="Referencia" name="Referencia" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Hora(*):</label>
     <input type="time" name="Hora" id="Hora" class="form-control is-valid" required id="Hora" >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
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
 

 <script src="scripts/buscarborrador.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

