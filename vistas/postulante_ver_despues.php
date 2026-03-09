
<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';

if ($_SESSION['consultav']==1) {

 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
  <h1 class="box-title">Buscar Postulantes</h1>
  <div class="box-tools pull-right">
    
  </div>
</div>
<!--box-header-->
<!--centro-->
<div class="box-header with-border" id="buscadorPostulante">
	<div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  <input type="text" class="form-control" name="carnet" id="carnet" placeholder="Buscar por el CI">
	</div>

     <button class="btn btn-success" onclick="listar()"><i class="fa fa-search-plus" aria-hidden="true"></i> Buscar</button>
	 <button class="btn btn-success" onclick="mostrarform(true,'N')"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Inscribir Postulante Nuevo</button>
  
</div>

<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
	  <th>Carnet</th>
      <th>Postulante</th>
      <th>Celular</th>
	  <th>Inscribir</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Carnet</th>
      <th>Postulante</th>
      <th>Celular</th>
	  <th>Inscribir</th>
    </tfoot>   
  </table>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->
<div class="panel-body" style="height: 500px;" id="formularioregistros">
<center><h3 id="titulo">Incribir Estudiante Nuevo</h3></center>
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for="">Postulante</label>
      <input class="form-control" type="hidden" name="idcarnet" id="idcarnet">
      <input class="form-control" type="text" name="apellidonombre" id="apellidonombre" maxlength="50" placeholder="Nombre" required>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Carnet</label>
      <input class="form-control" type="text" name="datocarnet" id="datocarnet" maxlength="50" placeholder="Nombre" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12" id="ciudaddesactivado">
      <label for="">Ciudad</label>
      <input class="form-control" type="text" name="ciudad" id="ciudad" maxlength="50" placeholder="Nombre" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12" id="ciudadactivo">
      <label for="">Ciudad</label> 
	  <select name="nciudad" id="nciudad" class="form-control selectpicker" required>
       <option value="La Paz">La Paz</option>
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
      <label for="">Telefono / Celular</label>
      <input class="form-control" type="text" name="telefono" id="telefono" maxlength="50" placeholder="Telefono o celular" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12" id="generodesactivado">
      <label for="">Genero</label>
      <input class="form-control" type="text" name="genero" id="genero" maxlength="50" placeholder="Telefono o celular" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12" id="generoactivo">
      <label for="">Genero</label> 
	  <select name="ngenero" id="ngenero" class="form-control selectpicker" required>
       <option value="Masculino">Masculino</option>
       <option value="Femenino">Femenino</option>
     </select>
     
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
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Inscribir </button>

      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
</div>
<!--para medir el tamaño del modal style 400 es el alto-->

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
 <?php 
}

ob_end_flush();
  ?>

