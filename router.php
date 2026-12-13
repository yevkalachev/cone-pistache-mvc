<?php
//replace .htaccess(apache) into vs code
// execute  mvc> php -S localhost:8000 router.php

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$file = __DIR__ . $path;
$uploadDirectory = realpath(__DIR__ . '/public/images/uploads');
$realFile = realpath($file);

if ($uploadDirectory !== false && $realFile !== false) {

    $directory = str_replace('\\', '/', $uploadDirectory);
    $realPath = str_replace('\\', '/', $realFile);

    if (stripos($realPath, $directory . '/') === 0 ||
        strcasecmp($realPath, $directory) === 0) {

        if (!is_file($realFile) ||
            !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',
                basename($realFile))) {

            http_response_code(403);
            exit('Accès interdit.');
        }
    }
}

if($path !== '/' && is_file($file)){
    return false;
}

require __DIR__ . '/index.php';
// end .htaccess replacement
