<?php
class Index {
    public function Index() {
        include_once "config/config.php";

        if (!isset($_SESSION['usuario'])) {
            header("Location: public/login.php");
            exit();
        }

        header("location:public/index.php");
    }
}
