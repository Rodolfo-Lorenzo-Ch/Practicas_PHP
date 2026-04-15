<?php
$course = "Curso profesional de PHP y laravel";
$archived = FALSE; //FALSE
$status = $archived ? "archivado" : "activo";
$nivel = "avanzado";
?>
<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UFT=8">
        <meta name="viewport" content="width=device=width, initial-scale=1.0">
        <title><?= $course ?></title>
    </head>
    <link rel="stylesheet" href="stylo.css"/>
    
        <body>
            <hi> Bienvenido al <?= $course /n ?> </hi>
            
            <?php 
            echo "Ingresa tu nivel de desarrollo: ";
            $nivel=fgets(STDIN);
            ?>
            <?php
            if ($nivel == "avanzado"){
                echo "<p> Eres un desarrollador avanzado</p>";
            }
            if ($nivel=="intermedio") {
                echo "<p> Eres un desarrollador intermedio</p>";
            } 
            if($nivel=="basico"){ 
                echo "<p> Eres un desarrollador basico</p>";
            }
            ?>
           <?php
            if ($archived){
                echo "<p>El curso está archivado</p>";
            }
            else{
                echo "<p>El curso está activo</p>";
            }
            ?>
            <?php if ($archived):?>
                <p>El curso está archivado</p>
            <?php else:?>
                <p>El curso está activo</p>
            <?php endif;
            ?>
            <p>El curso esta <?= $status ?>
            </p>
</body>
</html>   