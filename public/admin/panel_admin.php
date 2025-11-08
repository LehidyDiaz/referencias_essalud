<?php 
session_start();
if($_SESSION['id_roles']==2){
    header("Location: ../index.php");
}

?>
<h1>
    Holo estas en el sistema de admn
</h1>