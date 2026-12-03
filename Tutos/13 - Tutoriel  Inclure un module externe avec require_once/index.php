<?php

// Charger le module de fonctions
require_once 'fonctions.php';

// Récupérer les données
$articles = get_derniers_articles();
$categories = get_categories();

// Charger le template
require 'index-template.php';

