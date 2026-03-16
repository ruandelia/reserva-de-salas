<?php

/**
 * Procura a classe em Controller e Models pelo nome da classe
*/


// Registrar um função de autoload que o PHP chama automaticamente 
// quando um classe é usada (ex: new MeuController) mas ainda não foi carregada

spl_autoload_register(function ($className) {
    // Monta o caminho base onde ficam as pastas de classes 
    $basePath = APP_PATH . DIRECTORY_SEPARATOR;

    // Pasta onde o autoload vai procurar as aquivos das classes 
    $folders = ['Controllers', 'Models'];

    // Percorrer cada pasta ( controller e Models)
    foreach( $folders as $folder) {
        //Montar o caminho completo de Aquivo : basePath + pasta+ nomeClasse.php
        // ex: app/controllers/LoginController.php
        $path = $basePath . $folder . DIRECTORY_SEPARATOR . $className . '.php';

        // se o arquivo existir nessa pasta, carrega e encerra a busca
        if(file_exists($path)){
            require_once $path;
            return;
        }
    }
});