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
	 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12"><h4>Postulantes Examen de Grado </h4> </div>
	  <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
	   <button class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Inscribir Postulante Nuevo</button>
	  </div>
	   <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
	   </div>
	   <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
	   
	   <form class="form-inline" action="files.php" method="post" enctype="multipart/form-data" id="filesForm">
		  <div class="form-group mb-2">
			<input class="form-control" type="file" name="fileContacts" id= "fileContacts">
		  </div>
		  <button type="button" onclick="subirinscrito()" class="btn btn-primary"><i class="fa fa-cloud-upload" aria-hidden="true"></i> Cargar</button>
		</form>
	
	   </div>
 
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>CI</th>
	   <th>id</th>
      <th>Postulante</th>
      <th>Estado</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>CI</th>
	   <th>id</th>
      <th>Postulante</th>
	  <th>Estado</th>
      
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 400px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""><i class="fa fa-graduation-cap" aria-hidden="true"></i> Postulante</label>
      <input class="form-control" type="hidden" name="idpostulante" id="idpostulante">
      <input class="form-control" type="text" name="apellidonombre" id="apellidonombre" maxlength="50" placeholder="Nombre" required>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-id-card-o" aria-hidden="true"></i> Carnet</label>
      <input class="form-control" type="text" name="carnet" id="carnet" maxlength="50" placeholder="Nombre" required>
    </div>
	
	<div class="form-group col-lg-6 col-md-6 col-xs-12" id="ciudadactivo">
      <label for=""><i class="fa fa-globe" aria-hidden="true"></i> Ciudad</label> 
	  <select name="ciudad" id="ciudad" class="form-control selectpicker" required>
       <option value="La Paz">La Paz</option>
	   <option value="El Alto">El Alto</option>
       <option value="Oruro">Oruro</option>
	    <option value="Potosi">Potosi</option>
       <option value="Cochabamba">Cochabamba</option>
	    <option value="Tarija">Tarija</option>
       <option value="Beni">Beni</option>
	    <option value="Pando">Pando</option>
       <option value="Santa Cruz">Santa Cruz</option>
	   <option value="Chuquisaca">Chuquisaca</option>
     </select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-mobile" aria-hidden="true"></i> Telefono / Celular</label>
      <input class="form-control" type="text" name="telefono" id="telefono" maxlength="50" placeholder="Telefono o celular" required>
    </div>
	
	<div class="form-group col-lg-6 col-md-6 col-xs-12" id="generoactivo">
      <label for="">Genero</label> 
	  <select name="genero" id="genero" class="form-control selectpicker" required>
       <option value="MASCULINO">Masculino</option>
       <option value="FEMENINO">Femenino</option>
     </select>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-envelope-o" aria-hidden="true"></i> Correo Electronico</label> 
	  <input class="form-control" type="text" name="correo" id="correo" maxlength="50" placeholder="correo@gmail.com" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-users" aria-hidden="true"></i> Año de egreso</label> 
	  <input class="form-control" type="text" name="egreso" id="egreso" maxlength="50" placeholder="Año de egreso" required>
    </div>
	
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Actualizar </button>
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
 

 <script src="scripts/postulante.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

