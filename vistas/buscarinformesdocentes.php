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
	<input class="form-control" type="hidden" name="usuario" id="usuario" value=<?php echo $_SESSION['idusuario'];?>>
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div id="info">
<div class="box-header with-border"> 
	<h3><i class="fa fa-search" aria-hidden="true"></i> Buscar Informe Docente </h3>
	<div class="box-tools pull-right">
    
   </div>

     <a href="registroinformesdocente.php" class="btn btn-primary" ><i class="fa fa-file-text-o" aria-hidden="true"></i> Registrar Informe</a>
     
</div>
<div class="box-header with-border" id="elegirarlternativa">
    
	 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
     <label for=""><i class="fa fa-graduation-cap" aria-hidden="true"></i> Seleccione Docente:</label> 
	 <select name="codigodocente" id="codigodocente" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
	 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12"style="margin-top: 25px !important;">
	  <button class="btn btn-success" onclick="listar()"><i class="fa fa-search" aria-hidden="true"></i> Buscar Informe</button>
	 </div>
</div>
</div>
   
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th>Carnet</th>
      <th>Postulante</th>
	  <th>Tipo Documento</th>
	  <th>Estado Documento</th>
	  <th>Acción</th>
    
	</thead>
    <tbody>
    </tbody>
    <tfoot>
      
      <th>Carnet</th>
      <th>Postulante</th>
	  <th>Tipo Documento</th>
	  <th>Estado Documento</th>
	  <th>Acción</th>
      
    </tfoot>   
  </table>
</div>
<div class="panel-body" style="height: 500px;" id="listadoinformes">
  <h3>Historial de Informes </h3>
  <table id="tbllistadoinformes" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th>Postulante</th>
      <th>Referencia</th>
	  <th>Fecha Recepcion</th>
	   <th>foja</th>
	   <th>Pase</th>
	  
	  <th>Acción</th>
    
	</thead>
    <tbody>
    </tbody>
    <tfoot>
      
       <th>Postulante</th>
      <th>Referencia</th>
	  <th>Fecha</th>
	   <th>foja</th>
	   <th>Pase</th>
	  
	  <th>Acción</th>
      
    </tfoot>   
  </table>
   <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 500px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
     <center> <label for="">Actualizar Inscripcion</label> </center>
    </div>
   
	
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""><i class="fa fa-user" aria-hidden="true"></i> Remitente(*):</label>
	  <input class="form-control" type="hidden" name="codigoinformed" id="codigoinformed">
	  <input class="form-control" type="hidden" name="Idusuario" id="Idusuario" value=<?php echo $_SESSION['idusuario'];?>>
	  <input type="hidden" id="Fecha" name="Fecha" value=<?php echo date("Y/m/d");?>>
	  <input type="hidden" id="Horafecha" name="Horafecha" value=<?php echo date("G:i:s");?>>
	 
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-graduation-cap" aria-hidden="true"></i> Dirigido a Estudiante(*):</label>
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
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">Tiene pase?(*):</label>
      <select name="pase" id="pase" class="form-control selectpicker" required>
	   <option value=""> Seleccione una opcion</option>
       <option value="1"> El estudiante tiene pase para la defensa</option>
	   <option value="0">No tiene pase</option>
	  </select>  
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
 

 <script src="scripts/buscarinformedocentes.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

