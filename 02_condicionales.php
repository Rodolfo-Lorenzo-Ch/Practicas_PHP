<?php
$course = "Curso profesional de PHP y laravel";
$archived = true;
?>
<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UFT=8">
        <meta name="viewport" content="width=device=width, initial-scale=1.0">
        <title><?= $course ?></title>
    </head>
        <body>
            <hi> Bienvenido al <?= $course?></hi>
            <p> holis crayolis</p>
            <?php
            \\condicionales
            if ($archived){
            echo "<p>El curso está archivados</p>";
            }else{
            echo "<p>El curso está activo</p>"
            }
            ?>
</body>
</html>   