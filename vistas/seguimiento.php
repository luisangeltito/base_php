<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Seguimiento de Correspondencia | TSOCIAL</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../public/css/bootstrap.min.css">
  
  <!-- Font Awesome 5 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <!-- AdminLTE -->
  <link rel="stylesheet" href="../public/css/AdminLTE.min.css">
  
  <!-- DATATABLES -->
  <link rel="stylesheet" href="../public/datatables/jquery.dataTables.min.css">
  <link rel="stylesheet" href="../public/datatables/buttons.dataTables.min.css">
  
  <!-- Bootstrap Select -->
  <link rel="stylesheet" href="../public/css/bootstrap-select.min.css">
  
  <!-- SweetAlert -->
  <link rel="stylesheet" href="SweetAlert/dist/sweetalert2.css">
  
  <!-- Custom CSS -->
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #e74c3c;
      --light-gray: #ecf0f1;
      --dark-gray: #7f8c8d;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      color: #333;
    }
    
    /* Contenedor principal */
    .main-container {
      max-width: 100%;
      margin: 0 auto;
      padding: 20px;
    }
    
    /* Encabezado institucional */
    .institutional-header {
      background-color: var(--primary-color);
      color: white;
      padding: 20px;
      border-radius: 5px 5px 0 0;
      margin-bottom: 0;
      border-bottom: 4px solid var(--secondary-color);
    }
    
    .institutional-title {
      font-size: 24px;
      font-weight: 500;
      margin: 0;
      display: flex;
      align-items: center;
    }
    
    .institutional-title i {
      margin-right: 15px;
      font-size: 28px;
      color: white;
    }
    
    /* Panel de contenido */
    .content-panel {
      background-color: white;
      border-radius: 0 0 5px 5px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      padding: 20px;
    }
    
    /* Formulario de búsqueda */
    .search-form {
      background-color: var(--light-gray);
      border-radius: 5px;
      padding: 20px;
      margin-bottom: 25px;
      border-left: 4px solid var(--secondary-color);
    }
    
    .form-label {
      font-weight: 500;
      color: var(--primary-color);
      margin-bottom: 8px;
    }
    
    .form-control {
      border-radius: 4px;
      border: 1px solid #ddd;
      padding: 10px 15px;
      transition: all 0.3s ease;
    }
    
    .form-control:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    /* Botones institucionales */
    .btn-institutional {
      border: none;
      border-radius: 4px;
      padding: 10px 20px;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .btn-search {
      background-color: var(--secondary-color);
      color: white;
    }
    
    .btn-search:hover {
      background-color: #2980b9;
      transform: translateY(-2px);
    }
    
    .btn-print {
      background-color: var(--accent-color);
      color: white;
    }
    
    .btn-print:hover {
      background-color: #c0392b;
      transform: translateY(-2px);
    }
    
    .btn-icon {
      margin-right: 8px;
    }
    
    /* Tabla de resultados */
    .results-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    
    .results-table thead th {
      background-color: var(--primary-color);
      color: white;
      padding: 12px 15px;
      text-align: left;
      font-weight: 500;
    }
    
    .results-table tbody td {
      padding: 12px 15px;
      border-bottom: 1px solid #eee;
    }
    
    .results-table tbody tr:hover {
      background-color: rgba(52, 152, 219, 0.05);
    }
    
    .status-badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 500;
    }
    
    .badge-received {
      background-color: #e8f4fc;
      color: var(--secondary-color);
    }
    
    .badge-processed {
      background-color: #fff4e6;
      color: #e67e22;
    }
    
    .badge-completed {
      background-color: #e8f8f0;
      color: #27ae60;
    }
    
    /* Footer institucional */
    .institutional-footer {
      text-align: center;
      padding: 20px;
      margin-top: 30px;
      color: var(--dark-gray);
      font-size: 14px;
      border-top: 1px solid #eee;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .btn-institutional {
        width: 100%;
        margin-bottom: 10px;
      }
      
      .search-buttons {
        display: flex;
        flex-direction: column;
      }
    }
  </style>

  <link rel="icon" href="../public/img/uno.ico" type="image/png" />
</head>
<body>
<div class="main-container">

  <div class="institutional-header">
    <h1 class="institutional-title">
      <i class="fas fa-file-contract"></i> SEGUIMIENTO DE CORRESPONDENCIA INSTITUCIONAL
    </h1>
  </div>
  
  <div class="content-panel">
    <div id="listadoregistros">
      <div class="search-form">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label class="form-label"><i class="far fa-calendar-alt"></i> FECHA DE CORRESPONDENCIA</label>
              <div class="input-group">
                <span class="input-group-addon" style="background-color: var(--primary-color); color: white;">
                  <i class="fas fa-calendar-day"></i>
                </span>
                <input type="input" class="form-control" name="correlativo" id="correlativo" required placeholder="DD/MM/AAAA">
              </div>
            </div>
          </div>
          
          <div class="col-md-8">
            <div class="form-group" style="margin-top: 25px;">
              <div class="search-buttons">
                <button class="btn-institutional btn-search" onclick="listar()">
                  <i class="fas fa-search btn-icon"></i> BUSCAR CORRESPONDENCIA
                </button>
                <button class="btn-institutional btn-print" onclick="buscar()" name="btnbuscar" id="btnbuscar">
                  <i class="fas fa-print btn-icon"></i> GENERAR REPORTE
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="table-responsive">
        <table id="tbllistado" class="results-table">
          <thead>
            <tr>
              <th><i class="fas fa-hashtag"></i> N° REGISTRO</th>
              <th><i class="fas fa-user-tie"></i> REMITENTE</th>
              <th><i class="fas fa-envelope"></i> REFERENCIA</th>
              <th><i class="far fa-clock"></i> HORA RECEPCIÓN</th>
              <th><i class="fas fa-file-alt"></i> FOJAS</th>
              <th><i class="fas fa-tasks"></i> ESTADO</th>
            </tr>
          </thead>
          <tbody>
            <!-- Ejemplo de filas (se llenarán dinámicamente) -->
            <tr>
              <td>2023-1254</td>
              <td>Ministerio de Educación</td>
              <td>Solicitud de información académica</td>
              <td>09:30</td>
              <td>5</td>
              <td><span class="status-badge badge-completed"><i class="fas fa-check-circle"></i> COMPLETADO</span></td>
            </tr>
            <tr>
              <td>2023-1255</td>
              <td>Gobernación Departamental</td>
              <td>Oficio múltiple N° 245</td>
              <td>11:45</td>
              <td>3</td>
              <td><span class="status-badge badge-processed"><i class="fas fa-spinner"></i> EN PROCESO</span></td>
            </tr>
            <tr>
              <td>2023-1256</td>
              <td>Alcaldía Municipal</td>
              <td>Nota de seguimiento</td>
              <td>14:15</td>
              <td>2</td>
              <td><span class="status-badge badge-received"><i class="fas fa-inbox"></i> RECIBIDO</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
  <footer class="institutional-footer">
    <div class="pull-right hidden-xs">
      <b>Versión</b> 3.1.0
    </div>
    <strong>Sistema de Gestión Documental &copy; 2023</strong>
  </footer>
</div>

<!-- Scripts (sin cambios) -->
<script src="../public/js/jquery.min.js"></script>
<script src="../public/js/bootstrap.min.js"></script>
<script src="../public/js/adminlte.min.js"></script>
<script src="../public/datatables/buttons.colVis.min.js"></script>
<script src="../public/datatables/buttons.html5.min.js"></script>
<script src="../public/datatables/dataTables.buttons.min.js"></script>
<script src="../public/datatables/jquery.dataTables.min.js"></script>
<script src="../public/datatables/jszip.min.js"></script>
<script src="../public/datatables/pdfmake.min.js"></script>
<script src="../public/datatables/vfs_fonts.js"></script>
<script src="../public/datatables/datatables.min.js"></script>
<script src="../public/js/bootbox.min.js"></script>
<script src="../public/js/bootstrap-select.min.js"></script>
<script src="scripts/seguimiento.js"></script>

</body>
</html>