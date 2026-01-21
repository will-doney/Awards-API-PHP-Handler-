<?php 
spl_autoload_register(function ($class) {
    $file = 'classes/' . $class . '.php';
    if (file_exists($file)) {
        require $file;
    } else {
        throw new exception("Error: Class file for $class not found!", 500);
    }
});