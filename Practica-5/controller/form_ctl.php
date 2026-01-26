<?php 
    include 'crearCookie.php';
    $idioma = $_POST['idioma'];
    crearCookie('idioma',$idioma);
    if($idioma=='Valenciano'){
        header('Location: ../view/valenciano.php');
    }else if($idioma=='Castellano'){
        header('Location: ../view/castellano.php');
    }else if($idioma=='Inglés'){
        header('Location: ../view/ingles.php');
    }