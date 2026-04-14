<?php
require_once "../utility.php";

$paginaHTML = caricaTemplate('indagini_difensive.html');

$breadcrumb = '<p><a href="../../index.php" lang="en">Home</a> / <a href="./tutti_i_servizi.php">Servizi</a> / <span>Indagini difensive</span></p>';

echo costruisciPagina($paginaHTML, $breadcrumb, 'indagini_difensive.php');
?>