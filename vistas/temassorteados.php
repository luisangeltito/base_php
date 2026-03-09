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
     <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
		 <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Elegir Area:</label>  
		 <select name="idarea" id="idarea" class="form-control selectpicker" onChange="mostrarformulario(this.value);">
		 <option value=""></option>
		 <option value="pri">Primera Area / Teorica</option>
		 <option value="segun">Segunda Area / Metodologíca</option>
		 
		 </select>
	 </div>
</div>
<div class="box-header with-border" id="primeraarea" style="display: none;">
	 <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
		 <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Elige una alternativa:</label> 
		 <select name="idalternativa1" id="idalternativa1" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
	 <div class="form-group col-lg-7 col-md-7 col-sm-7 col-xs-12">
		 <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Elige una Convocatoria:</label> 
		 <select name="idconvocatoria" id="idconvocatoria" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
		 <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12"style="margin-top: 25px !important;">
		 <button class="btn btn-primary" onclick="areaelegida()"><i class="fa fa-folder"></i> Listar Temas</button>
		
	 </div>
</div>
<div class="box-header with-border" id="segundaarea" style="display: none;">
	 <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
		 <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Elige una alternativa:</label> 
		 <select name="idalternativa2" id="idalternativa2" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
	 <div class="form-group col-lg-7 col-md-7 col-sm-7 col-xs-12">
		 <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Elige una Convocatoria:</label> 
		 <select name="idconvocatoria1" id="idconvocatoria1" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
		 <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12"style="margin-top: 25px !important;">
		 <button class="btn btn-primary" onclick="areaelegida()"><i class="fa fa-folder"></i> Listar Temas</button>
		
	 </div>
</div>

<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">

  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <table id="tbllistado" class="table table-bordered">
    <thead>
	  
      <th>CI</th>
      <th>Postulante</th>
	  <th>Alternativa</th>
	  <th>Asignatura</th>
	  <th>N° Tema</th>
	  <th>Tema Sorteado</th>
	 
    </thead>
    <tbody id="datostabla">
    </tbody>
    
  </table>
  </div>
 
  
  
</div>
<!--para medir el tamaño del modal style 500 es el alto-->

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
 

 <script src="scripts/temassorteados.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.js"></script>
 
 <?php 
}

ob_end_flush();
  ?>

