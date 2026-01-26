<?php 
include 'header.php';
?>
<form method="post" action="../controller/form_ctl.php">
    <h1>Selecció de idioma amb cookie</h1>
    <select name="idioma" require>
        <?php 
        $languages =['Valenciano','Castellano','Inglés'];
            foreach($languages as $idio){
                if(isset($_COOKIE['idoma'])&& $_COOKIE['idioma']==$idio){
                    echo '<option value="'.$idio.'" selected>'.$idio.'</option>';
                }
                echo '<option value="'.$idio.'">'.$idio.'</option>';
            }
        ?>
    </select>
    <input type="submit" value="enviar">
</form>