<?php
// Puse esto en el archivo test2.php
echo "Paso 1: OK<br>";
include 'db.php';
echo "Paso 2: db.php incluido<br>";
include '/includes/funciones.php';
echo "Paso 3: funciones.php incluido<br>";
include '/includes/header.php';
echo "Paso 4: header.php incluido<br>";
// Y esto es lo que obtuve: