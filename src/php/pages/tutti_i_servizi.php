<?php
require_once "../utility.php";

$paginaHTML = caricaTemplate('tutti_i_servizi.html');

$breadcrumb = '<p><a href="../../index.php" lang="en">Home</a> / <span>Servizi</span></p>';

echo costruisciPagina($paginaHTML, $breadcrumb, 'tutti_i_servizi.php');
?>