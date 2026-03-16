<?php

/**
 * confiuração de caminho do projeto
*/

// Raiz do pejeto: pasta onde esta o index.php
define('BASE_PATH',dirname(__DIR__));

// Psta da Aplicação : Controllers, Modelm Views
define('APP_PATH', BASE_PATH .'/app');

// pasta de cofiguração
define('CONFIG_PATH', BASE_PATH .'/config');
// pasta de assets
define('ASSETS_PATH', BASE_PATH .'/assets');
// pagina de includes 
define('INCLUDES_PATH', BASE_PATH .'/includes');

// Nome do script em execução (
$script = $_SERVER['SCRIPT_NAME'] ?? '';

if(strpos($script,'/app/') !== false) {
    $baseUrl = substr($script, 0, strpos($script, '/app/'));
}else{
    $baseUrl = dirname($script);
}

// Normaliza as barras invetidas para barras normais e remove a barra final 
$baseUrl = rtrim(str_replace('\\', '/', $baseUrl),'/');

// BASE_URL raiz do navegador
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

// URL de pastas de assets 
define('ASSETS_URL', BASE_URL . '/assets');
