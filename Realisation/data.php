<?php

function getServices() {

    $file = __DIR__ . "/data/services.json";

    if (file_exists($file)) {

        $content = file_get_contents($file);

        $services = json_decode($content, true);

        return $services;
    }

    return [];
}

$services = getServices();

?>
