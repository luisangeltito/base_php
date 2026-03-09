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
	<h4><i class="fa fa-envelope-o" aria-hidden="true"></i> Correspondencia: <?php echo actual_date();?></h4>
	<div class="box-tools pull-right">
    
   </div>
</div>
     
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">

<div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
    <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Elegir Gestion:</label>  
    <select name="gestion" id="gestion" class="form-control selectpicker" required>
	<option value="2017">2017</option>
	<option value="2018">2018</option>
	<option value="2019">2019</option>
	<option value="2020">2020</option>
	<option value="2021">2021</option>
	<option value="2020">2022</option>
	<option value="2023">2023</option>
	<option value="2023">2024</option>
	</select>
   </div>
   <div class="form-inline col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 24px !important;">
    <button class="btn btn-primary" onclick="listar()"  >
    <i class="fa fa-search" aria-hidden="true"></i> Buscar</button>
	
	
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
<div class="panel-body" style="height: 600px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
  
    <div class="form-group col-lg-12 col-md-12 col-xs-12">
      <input class="form-control" type="hidden" name="Codigoregistro" id="Codigoregistro">
	  <input class="form-control" type="hidden" name="Idusuario" id="Idusuario" value=<?php echo $_SESSION['idusuario'];?>>
	  <input type="hidden" id="Fecha" name="Fecha" value=<?php echo date("Y/m/d");?>>
	  <input type="hidden" id="Horafecha" name="Horafecha" value=<?php echo date("G:i:s");?>>
    </div>
	
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-user" aria-hidden="true"></i> Registrado por :</label>
      
	   <input type="text" id="Usuario" name="Usuario" class="form-control is-valid" readonly="readonly"  >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-calendar-check-o" aria-hidden="true"></i></i> Fecha de Recepcion :</label>
      
	   <input type="text" id="FechaRecepcion" name="FechaRecepcion" class="form-control is-valid"  readonly="readonly">
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">N°Registro:</label>
     <input type="text" name="Nregistro" id="Nregistro" class="form-control is-valid"  id="Hora" readonly="readonly" >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Hora de Ingreso:</label>
     <input type="time" name="Hora" id="Hora" class="form-control is-valid" id="Hora" readonly="readonly" >
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""><i class="fa fa-share" aria-hidden="true"></i> Remitente(*):</label>
      
	   <input type="text" id="Remitente" name="Remitente" class="form-control is-valid">
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-envelope-o" aria-hidden="true"></i> Referencia(*):</label>
        <textarea id="Referencia" name="Referencia" class="form-control is-valid" > </textarea>
	   
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Tipo Documento(*):</label>
    <select name="Documento" id="Documento" class="form-control selectpicker" data-Live-search="true" ></select>
    </div>
	
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">N° Fojas(*):</label>
      <input type="text" name="Fojas" id="Fojas" class="form-control is-valid" id="Fojas" >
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
 

 <script src="scripts/buscaredit.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

