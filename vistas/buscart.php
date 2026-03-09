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
<div class="box-header with-border" id="titulo1">
  <h1 class="box-title"> <i class="fa fa-search" aria-hidden="true"></i> Informes Estudiantes</h1>
  <div class="box-tools pull-right">
    
  </div>
</div>
<!--box-header-->
<!--centro-->

 
 <div class="box-header with-border" id="elegirarlternativa">
    
	 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
     <label for=""><i class="fa fa-graduation-cap" aria-hidden="true"></i> Seleccione Docente:</label> 
	 <input class="form-control" type="hidden" name="usuario" id="usuario" value=<?php echo $_SESSION['idusuario'];?>>
	 <select name="gestion" id="gestion" class="form-control selectpicker" data-Live-search="true" required></select>
	 </div>
	 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12"style="margin-top: 25px !important;">
	  <button class="btn btn-success" onclick="listar()"><i class="fa fa-search" aria-hidden="true"></i> Buscar Estudiante</button>
	  
	 </div>
</div>
     
  <div class="panel-body table-responsive" id="listadoregistros"> 
  <button class="btn btn-success" onclick="mostrare()" id="btnbuscar"><i class="fa fa-search" aria-hidden="true"></i> Buscar Borradores</button>
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>

      <th>Remitente</th>
      <th>Referencia</th>
      
     
    </thead>
    <tbody>
    </tbody>
     
  </table>
  </div>
  
 <div class="panel-body table-responsive" style="height: 500px;" id="listadoinformes">
  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
   <label for=""style="margin-top: 7px !important;"><i class="fa fa-list" aria-hidden="true"></i> Historia de Informes:</label>
	 <table id="tbllistadoinformes" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Referencia</th>
	  <th>Recepcion</th>
	  <th>Fojas</th>
	  <th>Pase</th>
	  <th>Acción</th>
	  
	</thead>
    <tbody>
    </tbody>
    
  </table>
  </div>
   
  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-danger" onclick="cancelarform1()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
     
  </div>
  
</div>
  
 <div class="panel-body table-responsive" id="listadoborradores">

  <table id="tblborrador" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th>Carnet</th>
	  <th>Acción</th>
	  <th>Carnet</th>
	  <th>Acción</th>
    
	</thead>
    <tbody>
    </tbody>
    
  </table>
  <button class="btn btn-success" onclick="cancelarform1()" id="btncerrar3" type="button"><i class="fa fa-arrow-circle-left"></i> Volver</button>
   
</div>

 <div class="panel-body table-responsive" id="listanotas">

  <table id="tblnotas" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      
      <th>Nota Correlativo</th>
	  <th>Docente</th>
	  <th>Fecha Entrega</th>
    
	</thead>
    <tbody>
    </tbody>
    
  </table>
  <button class="btn btn-success" onclick="cancelarform2()" id="btncerrar3" type="button"><i class="fa fa-arrow-circle-left"></i> Volver</button>
   
</div>

<div class="panel-body" style="height: 400px;" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for=""><i class="fa fa-tags" aria-hidden="true"></i> N° Nota</label>
      <input class="form-control" type="hidden" name="iddocumento" id="iddocumento">
	  <input class="form-control" type="hidden" name="codigoborrador" id="codigoborrador">
	  <input class="form-control" type="text" name="Nota" id="Nota" required>
	</div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for=""><i class="fa fa-tags" aria-hidden="true"></i> Docente</label>
	  <input class="form-control" type="text" name="Docente" id="Docente" required>
	</div>
    <div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Fecha Elaboracion</label>
	 <input class="form-control" type="date" name="Fecha1" id="Fecha1" required>
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-6">
      <label for=""><i class="fa fa-calendar" aria-hidden="true"></i> Fecha Entrega Docente</label>
	  <input class="form-control" type="date" name="Fecha2" id="Fecha2" required>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar</button>

      <button class="btn btn-danger" onclick="cancelarform2()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
</div>
  
  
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
 <script src="scripts/buscart.js"></script>
 <script src="SweetAlert/dist/sweetalert2.all.min.js"></script>
 <?php 
}

ob_end_flush();
  ?>

