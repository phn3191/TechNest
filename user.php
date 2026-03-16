<?php
include_once "app/Controller/HomeController.php";
$controller = new HomeController();
include "app/Views/shop/header.php";
if (!isset($_GET['page'])) {
include "app/Views/shop/Home.php";
} else {
    $page = $_GET['page'];
    $controller -> $page();
}
include "app/Views/shop/footer.php";

?>
