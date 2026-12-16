<?php

$file = __DIR__ . "/data/projects.json";

$content = file_get_contents($file);

$projects = json_decode($content, true);

require_once "template.php";

?>