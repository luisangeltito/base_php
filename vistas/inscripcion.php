<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';

if ($_SESSION['compras']==1) {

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
	 <div class="form-group col-lg-9 col-md-9 col-sm-6 col-xs-12">
     <input class="form-control" type="text" name="texto" id="texto"  readonly="readonly">
	    
	 </div>
	 
	 <button class="btn btn-primary" onclick="mostrarform(true,'R')"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Inscribir Postulante Nuevo</button>

</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
       <th>CI</th>
      <th>Postulante</th>
	  <th>Primera Area</th>
	  <th>Segunda Area</th>
	  <th>Acción</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      
      <th>CI</th>
      <th>Postulante</th>
	  <th>Primera Area</th>
	  <th>Segunda Area</th>
	  <th>Acción</th>
      
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 400px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
     <center> <label for="">Actualizar Inscripcion</label> </center>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">Postulante</label>
      <input class="form-control" type="hidden" name="idinscripcion" id="idinscripcion">
     <select name="idpostulante" id="idpostulante" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Primera Area(*):</label>
      <select name="idprimeraarea" id="idprimeraarea" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Segunda Area</label>
       <select name="idsegundaarea" id="idsegundaarea" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">Convocatoria(*):</label>
      <select name="idconvocatoria" id="idconvocatoria" class="form-control selectpicker" data-Live-search="true" required></select>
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
 

 <script src="scripts/inscripcion.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

