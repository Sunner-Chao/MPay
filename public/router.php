<?php

if (is_file($_SERVER["DOCUMENT_ROOT"] . $_SERVER["SCRIPT_NAME"])) {
    if (str_ends_with($_SERVER["SCRIPT_NAME"], '.php')) {
        require $_SERVER["DOCUMENT_ROOT"] . $_SERVER["SCRIPT_NAME"];
        return true;
    }
    return false;
} else {
    $_SERVER["SCRIPT_FILENAME"] = __DIR__ . '/index.php';

    require __DIR__ . "/index.php";
}
