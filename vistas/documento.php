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
  <div class="box-header with-border">
  </center><h2 class="box-title"><i class="fa fa-file-text-o" aria-hidden="true"></i> Tipos de Documentos para Correspondencia </h2></center>
   <div class="form-group col-lg-9 col-md-9 col-sm-6 col-xs-12">
  
   </div>
 
  
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <div class="form-group col-lg-9 col-md-9 col-sm-6 col-xs-12">
  <button class="btn btn-primary" id="btnNuevo" onclick="mostrarform(true)"><i class="fa fa-calendar-plus-o" aria-hidden="true"></i> Nueva Documento</button>
  </div>
    
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>Documento</th>
      <th>Descripcion</th>
      <th>Estado</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>Documento</th>
      <th>Descripcion</th>
      <th>Estado</th>
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 400px;" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Nombre del Documento</label>
      <input class="form-control" type="hidden" name="iddocumento" id="iddocumento">
	  <input class="form-control" type="text" name="Nombre" id="Nombre" required>
	</div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Descripcion del Documento</label>
	  <textarea class="form-control" name="Descripcion" id="Descripcion" placeholder="" required rows="3"></textarea>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar</button>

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
 

 <script src="scripts/documento.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

