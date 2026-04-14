<?php
require_once "../utility.php";

$paginaHTML = caricaTemplate('indagini_aziende.html');

$breadcrumb = '<p><a href="../../index.php" lang="en">Home</a> / <a href="./tutti_i_servizi.php">Servizi</a> / <span>Indagini aziende</span></p>';

echo costruisciPagina($paginaHTML, $breadcrumb, 'indagini_aziende.php');
?>