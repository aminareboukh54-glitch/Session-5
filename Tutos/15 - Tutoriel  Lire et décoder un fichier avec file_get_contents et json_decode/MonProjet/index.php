<?php

function getbooks() {
    $file =  __DIR__ ."/data/livres.json";
    if (file_exists($file)){
        $content = file_get_contents($file);
        $books = json_decode($content , true);
        return $books;
    }
    return[];
}
function countbooks(){
    $books = getbooks();
    return count($books);
}

function availablebooks() {
    $books = getbooks();
    $available =[];
    foreach ($books as $book){
        if ($book["disponibilite"]) {
            $available[] = $book;
        }
    }
    return $available;
}


function booksWithDateFilter($year) {
    $books = getBooks();
    $result = [];
    foreach ($books as $book) {
        if ($book["annee"] >= $year) {
            $result[] = $book;
            }

}
 return $result;
}

function booksWithCategoryFilter($category) {
    $books = getBooks();
    $count = 0;

    foreach ($books as $book) {
        if ($book["categorie"] == $category) {
            $count++;
        }
    }

    return $count;
}

?>