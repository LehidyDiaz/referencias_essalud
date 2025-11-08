
<?php 

require_once __DIR__ . '/../config/config.php';
session_start();
?>




<header class="header">
        <div class="nav-logo">
            <a href="<?php echo URL_SITE.'public/index.php'?>" class="img_logo_header">
                <img class="imglogo" src="<?php echo URL_SITE.'public/images/logoSalud.png'?>" alt="EsSalud">
            </a>
        </div>
        <h1>SISTEMA DE CONTROL DE PASAJES
        </h1>

        <div class="user_welcome">
            <h2>Bienvenido</h2>
            <p> <?php echo $_SESSION['nombre_completo'];  ?> </p>
            <p> <?php echo $_SESSION['dni'] . " - " . $_SESSION['nombre_roles']; ?></p>
        </div>

        <button id="menu-toggle" class="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
</header>