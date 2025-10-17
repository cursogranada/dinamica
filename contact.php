<?php include "contenidos/header.php"; ?>

<div class="contenido-principal">
    <h2>Contáctanos</h2>
    <p>Llena el siguiente formulario y nos pondremos en contacto contigo a la brevedad posible.</p>

    <form action="#" method="POST">
        <p>
            <label for="nombre">Nombre:</label><br>
            <input type="text" id="nombre" name="nombre" required>
        </p>
        <p>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required>
        </p>
        <p>
            <label for="mensaje">Mensaje:</label><br>
            <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
        </p>
        <p>
            <button type="submit">Enviar Mensaje</button>
        </p>
    </form>
</div>

<div class="barra-lateral">
    <?php include "contenidos/nav_lateral.php"; ?>
</div>

<?php include "contenidos/footer.php"; ?>