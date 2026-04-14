<?php
require_once "../utility.php";

$paginaHTML = caricaTemplate('indagini_private.html');

$breadcrumb = '<p><a href="../../index.php" lang="en">Home</a> / <a href="./tutti_i_servizi.php">Servizi</a> / <span>Indagini private</span></p>';

echo costruisciPagina($paginaHTML, $breadcrumb, 'indagini_private.php');
?>