<?php

     $books = [
        
        [
            'name' => "Do Androids dream of electric sheep?",
            'author' => "Philip K. Dick",
            'purchase_link' => "https://www.amazon.com/Androids-Dream-Electric-Sheep-Philip/dp/0345404475",
            'releaseYear' => 2021
            ],
        [
            'name' => "The Langoliers",
            'author' => "Andy Weir",
            'purchase_link' => "https://www.amazon.com/Langoliers-Stephen-King/dp/0307744431",
            'releaseYear' => 2021
        ],
        [
            'name' => "Project Hail Mary",
            'author' => "Andy Weir",
            'purchase_link' => "https://www.amazon.com/Hail-Mary-Andy-Weir/dp/0593135202",
            'releaseYear' => 2021
        ]
     ];


    //  this is called lambda function, anonymous function, closure function

     function filterByKeyValue($items, $key, $value) {
        $filteredItems = [];

        foreach ($items as $item) {
            if ($item[$key] === $value) {
                $filteredItems[] = $item;
            }
        }
        return $filteredItems;
     }
    
    //    replace with year aurthor name etc 
     $filteredBooks = filterByKeyValue($books, 'releaseYear', 2021); 
   include 'index.view.php';
