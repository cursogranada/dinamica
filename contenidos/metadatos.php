<?php
// Usamos PHP para definir el título en un solo lugar y reutilizarlo si fuera necesario.
$page_title = "Mi Sitio Dinámico - " . basename($_SERVER['PHP_SELF'], '.php');
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title; ?></title>