<?php 
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{

require 'header.php';
if ($_SESSION['modalidad']==1) {
 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
      <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12"><h4> Docentes Trabajo Social </h4> </div>
	  <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
	   <button class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Nuevo Docente</button>
	  </div>
	   
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>CI</th>
      <th>DOCENTE</th>
      <th>CELULAR</th>
      <th>CORREO ELECTRONICO</th>
	  <th>ACCION</th>
	  
     
    </thead>
    <tbody>
    </tbody>
       
  </table>
</div>
<div class="panel-body" style="height: 400px;" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-graduation-cap" aria-hidden="true"></i> Nombre</label>
      <input class="form-control" type="hidden" name="codigodocente" id="codigodocente">
      <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Nombre del proveedor" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Grado Academico </label>
      <select class="form-control select-picker" name="grado" id="grado" required>
       <option value="Lic">Licencitura</option>
       <option value="MSc">Maestria</option>
       <option value="PhD">Doctorado</option>
     </select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-id-card-o" aria-hidden="true"></i> Carnet de Indentidad </label>
      <input class="form-control" type="text" name="carnet" id="carnet" maxlength="100" placeholder="Nombre del proveedor" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-globe" aria-hidden="true"></i> Extencion</label>
     <select class="form-control select-picker" name="departamento" id="departamento" required>
       <option value="LP">La Paz</option>
       <option value="OR">Oruro</option>
       <option value="PT">Potosi</option>
	   <option value="CB">Cochabamba</option>
       <option value="PD">Pando</option>
       <option value="BE">Beni</option>
	   <option value="SC">Santa Cruz</option>
       <option value="TJ">Tarija</option>
       <option value="CH">Chuquisica</option>
     </select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Telefono</label>
      <input class="form-control" type="text" name="telefono" id="telefono" maxlength="100" placeholder="Nombre del proveedor" required>
    </div>
     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-mobile" aria-hidden="true"></i> Celular</label>
      <input class="form-control" type="text" name="celular" id="celular" maxlength="100" placeholder="Número de Documento">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Correo Electronico</label>
      <input class="form-control" type="text" name="correo" id="correo" maxlength="70" placeholder="Direccion">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Direccion</label>
      <input class="form-control" type="text" name="direccion" id="direccion" maxlength="20" placeholder="Número de Telefono">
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
 <script src="scripts/docentes.js"></script>
 <?php 
}

ob_end_flush();
  ?>
