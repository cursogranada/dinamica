<?php include "contenidos/header.php"; ?>

<div class="contenido-principal">
    <h2>Bienvenido a la Página Principal</h2>
    <p>
        Esta es la página de inicio. El código ha sido modularizado con PHP, 
        lo que significa que la cabecera y el pie de página se comparten entre todas las páginas.
    </p>
    <p>
        El contenido de la derecha es la barra lateral (nav_lateral.php), que solo incluimos 
        en las páginas que lo necesitan.
    </p>
</div>

<div class="barra-lateral">
    <?php include "contenidos/nav_lateral.php"; ?>
</div>

<?php include "contenidos/footer.php"; ?>