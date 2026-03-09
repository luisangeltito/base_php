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
	<h3><i class="fa fa-file-text-o" aria-hidden="true"></i> Registro Informes Docente: <?php echo actual_date();?></h3>
	<div class="box-tools pull-right">
    
   </div>

     <button class="btn btn-primary" onclick="mostrarform(true,'R')"><i class="fa fa-file-text-o" aria-hidden="true"></i> Registrar Informe </button>
     
	 <a href="buscarinformesdocentes.php" class="btn btn-success" ><i class="fa fa-search" aria-hidden="true"></i> Buscar Informes Docentes</a>
</div>
     
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Tipo</th>
      <th>Docente</th>
	  <th>estudiante</th>
	  <th>Registro</th>
	  <th>Fecha</th>
	  <th>Accion</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Tipo</th>
      <th>Docente</th>
	  <th>estudiante</th>
	  <th>Registro</th>
	  <th>Fecha</th>
	  <th>Accion</th>
      
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 500px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
     <center> <label for="">Actualizar Inscripcion</label> </center>
    </div>
   
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Tipo (Tutor o Tribunal)(*):</label>
      <select name="tipo" id="tipo" class="form-control selectpicker" required>
	   <option value=""> Elija una opcion </option>
       <option value="TUTOR">TUTOR</option>
	   <option value="TRIBUNAL">TRIBUNAL</option>
	  </select>  
	</div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Tipo (Tutor o Tribunal)(*):</label>
      <select name="modalidad" id="modalidad" class="form-control selectpicker" required>
	   <option value="TESIS"> TESIS </option>
       <option value="TRABAJO DIRIGIDO">TRABAJO DIRIGIDO</option>
	   <option value="PROYECTO DE GRADO">PROYECTO DE GRADO</option>
	   <option value="PROYECTO DE GRADO">PETAENG</option>
	  </select>  
	</div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""><i class="fa fa-user" aria-hidden="true"></i> Docente(*):</label>
	  <input class="form-control" type="hidden" name="codigo" id="codigo">
	  <input class="form-control" type="hidden" name="Idusuario" id="Idusuario" value=<?php echo $_SESSION['idusuario'];?>>
	  <input type="hidden" id="Fecha" name="Fecha" value=<?php echo date("Y/m/d");?>>
	  <input type="hidden" id="Horafecha" name="Horafecha" value=<?php echo date("G:i:s");?>>
	  <select name="codigodocente" id="codigodocente" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-bookmark" aria-hidden="true"></i> Estudiante(*):</label>
	   <input type="text" id="estudiante" name="estudiante" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for=""> <i class="fa fa-bookmark" aria-hidden="true"></i> Registro(*):</label>
	   <input type="text" id="registro" name="registro" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Fecha(*):</label>
     <input type="date" name="fecha" id="fecha" class="form-control is-valid" required id="Hora" >
    </div>
	
	
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
	
	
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
 

 <script src="scripts/RegistroTutorias.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

