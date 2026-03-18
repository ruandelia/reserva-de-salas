<?php

error_reporting(E_ALL);
ini_set('display-errors',1);

// caregar as constantes do projeto (BASE_PATH)
require_once __DIR__ . '/config/config.php';

// Inicia a sessão para guaradar o usuario Logado
if (session_status() === PHP_SESSION_NONE){
    session_start();
}

// conexão com o banco de dados,  para garantir que exista antes de acessar os controllers 
require_once CONFIG_PATH .'/conexao.php';

//Registra o autoload para carregar Controller e molds automaticamente.
require_once APP_PATH. '/autoload.php';

// Funções Auxiliares usadas pelas controllers
require_once APP_PATH . '/helpers.php';

// Lê da URL os parametros  c=controller e Models automatiamente 
// se não for passado, ele usa o 'mapa' como controller e index como action
$controllerName = $_GET['c'] ?? 'mapa';
$actionName = $_GET['a'] ?? 'index';

$controllerName = str_replace('-', ' ',$controllerName);
$controllerName = ucwords(strtolower($controllerName));
$controllerName = str_replace(' ', '', $controllerName) . 'Controller';

if (!class_exists($controllerName)) {
    http_response_code(404);
    echo 'Pagina não encontrada';
    exit;
}

// cria uma instancia de controller ( ex: new MapaController)
$controller = new $controllerName();
$action = $actionName;

// se o metodo não existir na controller, ele retorna o erro 404
if(!method_exists($controller, $action)){
    http_response_code(404);
    echo'Ação não encontrada';
    exit;
}

// chamar o metodo do controller

$controller->$action();

