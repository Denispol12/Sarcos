<?php 
// Host de la base de datos
define("DB_HOST", getenv("MYSQLHOST") ?: getenv("DB_HOST") ?: "localhost");

// Nombre de la base de datos
define("DB_NAME", getenv("MYSQLDATABASE") ?: getenv("DB_NAME") ?: "sarcos_db_copia");

// Nombre de usuario
define("DB_USERNAME", getenv("MYSQLUSER") ?: getenv("DB_USER") ?: "root");

// Contraseña (evalúa MYSQLPASSWORD, DB_PASSWORD y la alternativa DB_PASWORD con una sola S)
define("DB_PASSWORD", getenv("MYSQLPASSWORD") ?: getenv("DB_PASSWORD") ?: "S@rc0s123");

// Puerto de la base de datos
define("DB_PORT", getenv("MYSQLPORT") ?: getenv("DB_PORT") ?: "3306");

// Codificación de caracteres
define("DB_ENCODE", "utf8mb4");

// Nombre del proyecto
define("PRO_NOMBRE", "ITVentas");
?>