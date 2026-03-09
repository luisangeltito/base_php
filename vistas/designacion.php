<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';

if ($_SESSION['correspondencia']==1) {

 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border" id="buscador">
    <!--
    <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  <input type="text" class="form-control" name="buscarcarnet" id="buscarcarnet" placeholder="Buscar por el CI">
	</div>
   
     <button class="btn btn-success" onclick="listarCarnet()"><i class="fa fa-search-plus" aria-hidden="true"></i> Buscar</button> -->
<div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12"><h4>Designar Tutores y Tribunales a Postulantes </h4> </div>
	  <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
	   <button class="btn btn-primary" onclick="mostrarform(true,'R')"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Crear Nueva Designacion</button>
	  </div>
	   <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
	   </div>

</div>

<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th>CI</th>
      <th>Postulante</th>
	  <th>Celular</th>
	  <th>Tutor Designado</th>
	  <th>Tema</th>
	  <th>Estado</th>
	  <th>Acciones</th>
	  <th>Acciones</th>
	  
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      
      <th>CI</th>
      <th>Postulante</th>
	  <th>Celular</th>
	  <th>Tutor</th>
	  <th>Tema</th>
	  <th>Estado</th>
	  <th>Acciones</th>
	  <th>Acciones</th>
      
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 600px;" id="formularioregistros">
 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" id=reg><h4><i class="fa fa-pencil-square" aria-hidden="true"></i> Formulario de Registro - Designar Tutores y Tribunales a Postulantes</h4> </div>
 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" id=titulos><h4><i class="fa fa-pencil-square" aria-hidden="true"></i> Editar - Formulario de Registro - Designar Tutores y Tribunales a Postulantes</h4> </div>
 <form action="" name="formulario" id="formulario" method="POST">
    
    <div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">Postulante</label>
      <input class="form-control" type="hidden" name="codigodesignacion" id="codigodesignacion">
	  <input class="form-control" type="hidden" name="codigotutorpas1" id="codigotutorpas1">
	  <input class="form-control" type="hidden" name="codigotutorpas2" id="codigotutorpas2">
	   <input class="form-control" type="hidden" name="fecha" id="fecha" value="<?php echo date("F j, Y, g:i a");?>">
	   
     <select name="codigotitulado" id="codigotitulado" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Tutor(*):</label>
      <select name="codigodocente" id="codigodocente" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Modalidad(*):</label>
      <select name="modalidad" id="modalidad" class="form-control selectpicker" required>
       <option value="TESIS DE GRADO">Tesis de Grado</option>
	   <option value="TRABAJO DIRIGIDO">Trabajo Dirigido</option>
       <option value="PROYECTO DE GRADO">Proyecto de Grado</option>
	   <option value="CURSO PERITAJE">Curso Peritaje</option>
	  </select>  
	</div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">Tema(*):</label>
      <input class="form-control" type="text" name="tema" id="tema" maxlength="200" placeholder="Nombre" required> 
	</div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Tribunal 1(*)</label>
       <select name="codigotribunal1" id="codigotribunal1" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">tribunal 2(*):</label>
      <select name="codigotribunal2" id="codigotribunal2" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Fecha Designacion:</label>
      <input class="form-control" type="date" name="fechadesignacion" id="fechadesignacion" maxlength="200" placeholder="Nombre" required> 
    </div>
	<div class="form-group col-lg-12col-md-12 col-xs-12" id="obs">
      <label for="">Observacion:</label>
      <input class="form-control" type="text" name="observacion" id="observacion" maxlength="200" placeholder="Nombre">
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
 

 <script src="scripts/designacion.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

