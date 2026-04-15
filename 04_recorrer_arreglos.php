<?php
$course = "Curso profesional de PHP y laravel";
$tags=[
    "PHP", //0
    "Laravel", //1
    "JavaScript", //2
    "Html",//3
    "Css"//3
];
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
        <hi> Bienvenido al <?= $course ?> </hi>
        <p> Este es el curso de plazi</p>
        <p>
            <strong>Etiquetas:</strong>
            <ul>
                <li><?= $tags[0] ?></li>
                <li><?= $tags[1] ?></li>
                <li><?= $tags[4] ?></li>
            </ul>
        </p>
</body>
</html>   