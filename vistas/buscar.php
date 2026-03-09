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
  <h1 class="box-title"> <i class="fa fa-search" aria-hidden="true"></i> Buscar Correspondencia</h1>
  <div class="box-tools pull-right">
    
  </div>
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
 
  
   <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
    <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Elegir Gestion:</label>  
    <select name="gestion" id="gestion" class="form-control selectpicker" required>
	<option value="2017">2017</option>
	<option value="2018">2018</option>
	<option value="2019">2019</option>
	<option value="2020">2020</option>
	<option value="2021">2021</option>
	<option value="2020">2020</option>
	<option value="2023">2023</option>
	</select>
   </div>
   <div class="form-inline col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 24px !important;">
    <button class="btn btn-primary" onclick="listar()"  >
    <i class="fa fa-search" aria-hidden="true"></i> Buscar</button>
	
	
   </div>
  
     
  
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th style="width:15px">N°Registro</th>
      <th>Remitente</th>
      <th>Referencia</th>
      <th style="width:40px"> Recepcion</th>
      <th style="width:15px">Fojas</th>
	  <th style="width:10x">Ver</th>
     
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>N°Registro</th>
      <th>Remitente</th>
      <th>Referencia</th>
      <th>Recepcion</th>
      <th>Fojas</th>
	  <th>Ver</th>
    </tfoot>   
  </table>
</div>

<div class="panel-body" style="height: 500px;" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-12 col-md-12 col-xs-12" id="titulos">
     <center> <label for="">Informacion Registro</label> </center>
    </div>
    
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-user" aria-hidden="true"></i> Registrado por :</label>
      
	   <input type="text" id="Usuario" name="Usuario" class="form-control is-valid" readonly="readonly" required  >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for=""><i class="fa fa-calendar-check-o" aria-hidden="true"></i></i> Fecha de Recepcion :</label>
      
	   <input type="text" id="FechaRecepcion" name="FechaRecepcion" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">N°Registro:</label>
     <input type="text" name="Nregistro" id="Nregistro" class="form-control is-valid" required id="Hora" >
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Hora de Ingreso:</label>
     <input type="time" name="Hora" id="Hora" class="form-control is-valid" required id="Hora" >
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""><i class="fa fa-share" aria-hidden="true"></i> Remitente(*):</label>
      
	   <input type="text" id="Remitente" name="Remitente" class="form-control is-valid" required >
    </div>
	<div class="form-group col-lg-12 col-md-12 col-xs-12">
      <label for=""> <i class="fa fa-envelope-o" aria-hidden="true"></i> Referencia(*):</label>
        <textarea id="Referencia" name="Referencia" class="form-control is-valid" required> </textarea>
	   
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">Tipo Documento(*):</label>
    <select name="Documento" id="Documento" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
	
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for="">N° Fojas(*):</label>
      <input type="text" name="Fojas" id="Fojas" class="form-control is-valid" required id="Fojas" >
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
 <script src="scripts/buscar.js"></script>
  <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

