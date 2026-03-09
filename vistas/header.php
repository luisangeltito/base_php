<?php 
if (strlen(session_id()) < 1) 
  session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Administrador | TSOCIAL</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../public/css/bootstrap.min.css">
  
  <!-- Font Awesome 5 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <!-- AdminLTE -->
  <link rel="stylesheet" href="../public/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../public/css/_all-skins.min.css">
  
  <!-- Hover effects -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/hover.css/2.3.1/css/hover-min.css">
  
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
  <!-- DATATABLES -->
  <link rel="stylesheet" href="../public/datatables/jquery.dataTables.min.css">
  <link rel="stylesheet" href="../public/datatables/buttons.dataTables.min.css">
  <link rel="stylesheet" href="../public/datatables/responsive.dataTables.min.css">
  
  <!-- Bootstrap Select -->
  <link rel="stylesheet" href="../public/css/bootstrap-select.min.css">
  
  <!-- SweetAlert -->
  <link rel="stylesheet" href="SweetAlert/dist/sweetalert2.css">
  
  <!-- Custom CSS -->
  <style>
    .sidebar-menu > li > a {
      transition: all 0.3s ease;
    }
    .sidebar-menu > li:hover > a {
      background-color: rgba(255,255,255,0.1);
      transform: translateX(5px);
    }
    .treeview-menu > li > a {
      transition: all 0.2s ease;
    }
    .treeview-menu > li > a:hover {
      background-color: rgba(255,255,255,0.1);
      padding-left: 25px;
    }
    .logo-lg {
      font-weight: 300;
      letter-spacing: 1px;
    }
    .user-panel {
      transition: all 0.3s ease;
    }
    .user-panel:hover {
      background-color: rgba(255,255,255,0.1);
    }
    .navbar-nav > li > a {
      transition: all 0.2s ease;
    }
    .navbar-nav > li > a:hover {
      background-color: rgba(255,255,255,0.1);
    }
    .sidebar-menu li.header {
      color: #4b646f;
      background: #1a2226;
      font-size: 12px;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
  </style>

  <link rel="icon" href="../public/img/uno.ico" type="image/png" />
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <!-- Main Header -->
  <header class="main-header">
    <!-- Logo -->
    <a href="escritorio.php" class="logo hvr-grow">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>T</b>S</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg animate__animated animate__fadeIn">
        <i class="fas fa-graduation-cap"></i> <b>Administrador Tsocial</b>
      </span>
    </a>
    
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle hvr-grow" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      
      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav ml-auto">
          <li class="nav-item dropdown user user-menu">
            <a href="#" class="dropdown-toggle hvr-grow" data-toggle="dropdown">
              <img src='../files/usuarios/<?php echo $_SESSION['imagen'];?>' class="user-image img-circle" alt="User Image" height='30px' width='30px'>
              <span class="hidden-xs"><?php echo $_SESSION['nombre']; ?></span>
            </a>
            <ul class="dropdown-menu scale-up">
              <!-- User image -->
              <li class="user-header">
                <img src='../files/usuarios/<?php echo $_SESSION['imagen'];?>' class="img-circle" alt="User Image">
                <p>
                  <?php echo $_SESSION['nombre']; ?>
                  <small><?php echo $_SESSION['cargo']; ?></small>
                </p>
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-right">
                  <a href="../ajax/usuario.php?op=salir" class="btn btn-default btn-flat hvr-icon-wobble-horizontal">
                    <i class="fas fa-sign-out-alt hvr-icon"></i> Cerrar sesión
                  </a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src='../files/usuarios/<?php echo $_SESSION['imagen'];?>' class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo $_SESSION['nombre']; ?></p>
          <a href="#"><i class="fa fa-circle text-success"></i> En línea</a>
        </div>
      </div>
      
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">NAVEGACIÓN PRINCIPAL</li>
        
        <?php if ($_SESSION['escritorio']==1): ?>
        <li>
          <a href="nuevacorrespondencia.php" class="hvr-grow">
            <i class="fas fa-tachometer-alt"></i> <span>Escritorio</span>
            <span class="pull-right-container">
              <small class="label pull-right bg-blue">Nuevo</small>
            </span>
          </a>
        </li>
        <?php endif; ?>
        
        <?php if ($_SESSION['correspondencia']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-envelope"></i> <span>Correspondencia</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="convocatoria.php" class="hvr-icon-bounce"><i class="fas fa-bullhorn hvr-icon"></i> Convocatoria</a></li>
            <li><a href="primeraarea.php" class="hvr-icon-bounce"><i class="fas fa-map-marker-alt hvr-icon"></i> Primera Area</a></li>
            <li><a href="segundaarea.php" class="hvr-icon-bounce"><i class="fas fa-map-marker-alt hvr-icon"></i> Segunda Area</a></li>
            <li><a href="nuevacorrespondencia.php" class="hvr-icon-bounce"><i class="fas fa-envelope-open-text hvr-icon"></i> Nueva Correspondencia</a></li>
            <li><a href="documento.php" class="hvr-icon-bounce"><i class="fas fa-file-alt hvr-icon"></i> Tipo Documento</a></li>
            <li><a href="imprimir.php" class="hvr-icon-bounce"><i class="fas fa-print hvr-icon"></i> Impresión</a></li>
            <li><a href="buscar.php" class="hvr-icon-bounce"><i class="fas fa-search hvr-icon"></i> Buscar</a></li>
          </ul>
        </li>
        <?php endif; ?>
        
        <?php if ($_SESSION['correspondenciausu']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-envelope-square"></i> <span>CORRESPONDENCIA USUARIO</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="convocatoria.php" class="hvr-icon-bounce"><i class="fas fa-bullhorn hvr-icon"></i> Convocatoria</a></li>
          </ul>
        </li>
        <?php endif; ?>
        
        <?php if ($_SESSION['gestion']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-tasks"></i> <span>Gestionar Inscripción</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="titulado.php" class="hvr-icon-bounce"><i class="fas fa-user-graduate hvr-icon"></i> Titulados</a></li>
            <li><a href="docentes.php" class="hvr-icon-bounce"><i class="fas fa-chalkboard-teacher hvr-icon"></i> Docentes</a></li>
          </ul>
        </li>
        <?php endif; ?>
        
        <?php if ($_SESSION['modalidad']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-project-diagram"></i> <span>Gestión Modalidad</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="designacion.php" class="hvr-icon-bounce"><i class="fas fa-user-tag hvr-icon"></i> Designación</a></li>
            <li><a href="registroinformesdocente.php" class="hvr-icon-bounce"><i class="fas fa-file-signature hvr-icon"></i> Registro Informes</a></li>
            <li><a href="registroinformes.php" class="hvr-icon-bounce"><i class="fas fa-file-download hvr-icon"></i> Registro Borradores</a></li>
          </ul>
        </li>
        <?php endif; ?>

        <?php if ($_SESSION['correspondencia']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-chart-line"></i> <span>Informes Modalidades</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="RegistroTutorias.php" class="hvr-icon-bounce"><i class="fas fa-user-friends hvr-icon"></i> Registro Tutorías</a></li>
            <li><a href="designacion.php" class="hvr-icon-bounce"><i class="fas fa-user-tag hvr-icon"></i> Designación</a></li>
            <li><a href="postulante.php" class="hvr-icon-bounce"><i class="fas fa-user-plus hvr-icon"></i> Postulante</a></li>
            <li><a href="inscripcion.php" class="hvr-icon-bounce"><i class="fas fa-user-edit hvr-icon"></i> Inscripción 2020</a></li>
            <li><a href="titulado.php" class="hvr-icon-bounce"><i class="fas fa-user-graduate hvr-icon"></i> Titulados</a></li>
            <li><a href="docentes.php" class="hvr-icon-bounce"><i class="fas fa-chalkboard-teacher hvr-icon"></i> Docentes</a></li>
            <li><a href="designacion.php" class="hvr-icon-bounce"><i class="fas fa-user-tag hvr-icon"></i> Designación</a></li>
            <li><a href="registroinformesdocente.php" class="hvr-icon-bounce"><i class="fas fa-file-signature hvr-icon"></i> Registro Informes</a></li>
            <li><a href="registroinformes.php" class="hvr-icon-bounce"><i class="fas fa-file-download hvr-icon"></i> Registro Borradores</a></li>
            <li><a href="busquedatutores.php" class="hvr-icon-bounce"><i class="fas fa-search-plus hvr-icon"></i> Busqueda Tutores</a></li>
            <li><a href="proveedor.php" class="hvr-icon-bounce"><i class="fas fa-truck hvr-icon"></i> Proveedores</a></li>
            <li><a href="buscartitulado.php" class="hvr-icon-bounce"><i class="fas fa-search hvr-icon"></i> Buscar titulados</a></li>
            <li><a href="correspondenciasegui.php" class="hvr-icon-bounce"><i class="fas fa-envelope hvr-icon"></i> seguimiento correspondencia</a></li>
            <li><a href="usuariocor.php" class="hvr-icon-bounce"><i class="fas fa-envelope-open hvr-icon"></i> seguimiento correspondencia nuevo</a></li>
          </ul>
        </li>
        <?php endif; ?>
        
        <?php if ($_SESSION['ventas']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-random"></i> <span>Sorteo de Temas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="sorteoprimeraexa.php" class="hvr-icon-bounce"><i class="fas fa-sort-numeric-up hvr-icon"></i> Sorteo Primera Area Escrito</a></li>
            <li><a href="sorteoprimera.php" class="hvr-icon-bounce"><i class="fas fa-sort-amount-up hvr-icon"></i> Sorteo Primera Area</a></li>
            <li><a href="sorteosegunda.php" class="hvr-icon-bounce"><i class="fas fa-sort-amount-down hvr-icon"></i> Sorteo Segunda Area</a></li>
            <li><a href="venta.php" class="hvr-icon-bounce"><i class="fas fa-shopping-cart hvr-icon"></i> ventas</a></li> 
            <li><a href="cliente.php" class="hvr-icon-bounce"><i class="fas fa-users hvr-icon"></i> clientes</a></li>
          </ul>
        </li>
        <?php endif; ?>

        <?php if ($_SESSION['acceso']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-archive"></i> <span>Historial Temas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="historialsorteo.php" class="hvr-icon-bounce"><i class="fas fa-history hvr-icon"></i> Historial Temas Sorteados</a></li>
            <li><a href="temassorteados.php" class="hvr-icon-bounce"><i class="fas fa-list-ol hvr-icon"></i> Historial por Alternativa</a></li>
            <li><a href="usuario.php" class="hvr-icon-bounce"><i class="fas fa-user-cog hvr-icon"></i> Usuarios</a></li>
            <li><a href="permiso.php" class="hvr-icon-bounce"><i class="fas fa-key hvr-icon"></i> Permisos</a></li>
          </ul>
        </li>
        <?php endif; ?>  
        
        <?php if ($_SESSION['consultac']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-chart-pie"></i> <span>Reportes</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="comprasfecha.php" class="hvr-icon-bounce"><i class="fas fa-calendar-alt hvr-icon"></i> Compras por fechas</a></li>
          </ul>
        </li>
        <?php endif; ?>  
        
        <?php if ($_SESSION['consultav']==1): ?>
        <li class="treeview">
          <a href="#" class="hvr-grow">
            <i class="fas fa-chart-bar"></i> <span>Reportes II</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="ventasfechacliente.php" class="hvr-icon-bounce"><i class="fas fa-chart-line hvr-icon"></i> Consulta Ventas</a></li>
          </ul>
        </li>
        <?php endif; ?>     
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>