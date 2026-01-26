<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pt5-U4</title>
</head>
<body>
    <?php 
    if(isset($_COOKIE['idioma'])){
        if($_COOKIE['idioma']=='Valenciano'){
            echo '<a href="../index.php">Inici</a>';
            echo '<a href="valenciano.php">Contingut</a><br>';
        }else if($_COOKIE['idioma']=='Castellano'){
            echo '<a href="../index.php">Inicio</a>';
            echo '<a href="castellano.php">Contenido</a><br>';
        }else if($_COOKIE['idioma']=='Inglés'){
            echo '<a href="../index.php">Start</a>';
            echo '<a href="ingles.php">Content</a><br>';
        }
    }else {
        echo '<a href="../index.php">Inici</a><br>';
    }
    ?>