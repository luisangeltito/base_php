<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';

if ($_SESSION['acceso']==1) {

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
	 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
	 <h4>Historial de Temas Sorteados</h4>
	 </div>
	 
</div>
<div class="box-header with-border" id="elegirarlternativa">
     <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
		 <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Elegir Area:</label>  
		 <select name="idarea" id="idarea" class="form-control selectpicker" required>
		 <option value="primera">Primera Area / Teorica</option>
		 <option value="segunda">Segunda Area / Practica</option>
		 </select>
	 </div>
	 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
		 <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Elige una alternativa:</label> 
		 <select name="idconvocatoria" id="idconvocatoria" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
		 <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12"style="margin-top: 25px !important;">
		 <button class="btn btn-primary" onclick="listarAlternativa()"><i class="fa fa-folder"></i> Listar Temas</button>
		
	 </div>
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">

  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>CI</th>
      <th>Postulante</th>
	  <th>Alternativa</th>
	  <th>Tema Sorteado 1</th>
	  <th>Tema Sorteado 2</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>CI</th>
      <th>Postulante</th>
	  <th>Alternativa</th>
	  <th>Tema Sorteado 1</th>
	  <th>Tema Sorteado 2</th>
    </tfoot>   
  </table>
  </div>
 
  
  
</div>
<!--para medir el tamaño del modal style 500 es el alto-->
<div class="panel-body" style="height: 500px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
    
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-6">
<!--datos del postulante-->	
      <label for=""><i class="fa fa-graduation-cap" aria-hidden="true"></i> Postulante:</label>
      <input class="form-control" type="hidden" name="idinscripcion" id="idinscripcion">
	  <input class="form-control" type="hidden" name="idtema1" id="idtema1">
	  <input class="form-control" type="hidden" name="idtema2" id="idtema2">
	  
      <input class="form-control" type="text" name="apellidonombre" id="apellidonombre"  readonly="readonly">
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-address-card-o" aria-hidden="true"></i> Carnet:</label>
      <input class="form-control" type="text" name="carnet" id="carnet"  readonly="readonly">
    </div>
<!--para nombre de la alternativa-->	
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-tag" aria-hidden="true"></i> Alternativa:</label>
      <input class="form-control" type="text" name="alternativa" id="alternativa"  readonly="readonly">
    </div>
	
<!--para la primera seccion-->	
    <div class="form-group col-lg-5 col-md-5 col-xs-12">
      <label for="">Tema I  :</label>
      <textarea class="form-control" name="tema1" id="tema1" readonly="readonly" rows="3"></textarea>
    </div>
	
	<div class="form-group col-lg-2 col-md-2 col-xs-12">
      <label for="">N° Tema:</label>
      <input class="form-control" type="n1" name="n1" id="n1"  readonly="readonly">
    </div>
	
	<div class="form-group col-lg-5 col-md-5 col-xs-12">
      <label for="">Asignatura I:</label>
      <textarea class="form-control" name="asignatura1" id="asignatura1" readonly="readonly" rows="3"></textarea>
    </div>
	
<!--para la segunda seccion-->
	<div class="form-group col-lg-5 col-md-5 col-xs-12">
      <label for="">Tema II:</label>
      <textarea class="form-control" name="tema2" id="tema2" readonly="readonly" rows="3"></textarea>
    </div>
	
	<div class="form-group col-lg-2 col-md-2 col-xs-12">
      <label for="">N° Tema:</label>
      <input class="form-control" type="text" name="n2" id="n2"  readonly="readonly">
    </div>
	
	<div class="form-group col-lg-5 col-md-5 col-xs-12">
      <label for="">Asignatura II :</label>
      <textarea class="form-control" name="asignatura2" id="asignatura2" readonly="readonly" rows="3"></textarea>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar Sorteo </button>
      <button class="btn btn-warning"onclick="imprimir()" type="button"><i class="fa fa-download" aria-hidden="true"></i> Generar Reporte </button>
      <!--<button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>-->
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
 

 <script src="scripts/historialsorteo.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.js"></script>
 
 <?php 
}

ob_end_flush();
  ?>

