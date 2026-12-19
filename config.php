<?php
    // Caminho base do site, calculado a partir de onde o index.php está publicado
    // (funciona tanto na raiz do servidor quanto em subpastas, ex.: /myweb/).
    $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
    define('INCLUDE_PATH', $basePath);
?>
