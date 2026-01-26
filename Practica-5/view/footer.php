<hr>
<?php 
    if(isset($_COOKIE['idioma'])){
        if($_COOKIE['idioma']=='Valenciano'){
            echo '<footer style="text-align:center">-peu de pàgina-</footer>';
        }else if($_COOKIE['idioma']=='Castellano'){
            echo '<footer style="text-align:center">-pie de página-</footer>';
        }else if($_COOKIE['idioma']=='Inglés'){
            echo '<footer style="text-align:center">-footpage-</footer>';
        }
    }else{
        echo '<footer style="text-align:center">-peu de pàgina-</footer>';
    }
?>
</body>
</html>