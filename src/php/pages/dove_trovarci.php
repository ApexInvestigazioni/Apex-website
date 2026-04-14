<?php
require_once "../utility.php";

$paginaHTML = caricaTemplate('dove_trovarci.html');

$breadcrumb = '<p><a href="../../index.php" lang="en">Home</a> / <span>Dove trovarci</span></p>';

echo costruisciPagina($paginaHTML, $breadcrumb, 'dove_trovarci.php');
?>