<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';
$conn = require_once __DIR__ . '/data/db.php'; //require_once = file included ONCE; prevents defining functions twice
require_once __DIR__ . '/functions.php';

//USER INPUT===========================================================================
$search = trim_value('name');                       //defines user input
$categories = trim_value('category');               //php reads top to bottom so this has to be first
$errors = search_error($search);                     //array for errors
//=========================================================================

//CATEGORY=========================================================================

    //AI to troubleshoot all buttons being active with one click
    //AI Answer: Since you want to use if/else statements, give each category its own variables


    //Click button again -> remove value -> click again -> add value
    if ($categories === '1'){
        $chicken_value = ''; //next click action
        $chicken_class = 'active'; //currently happening
    } else{
        $chicken_value = '1';
        $chicken_class = '';

    }

    if ($categories === '2'){
        $beef_value = '';
        $beef_class = 'active';
    } else{
        $beef_value = '2';
        $beef_class = '';

    }

    if ($categories === '3'){
        $veg_value = '';
        $veg_class = 'active';
    } else{
        $veg_value = '3';
        $veg_class = '';
    }

    if ($categories === '4'){
        $sea_value = '';
        $sea_class = 'active';
    } else{
        $sea_value = '4';
        $sea_class = '';

    }


    if ($categories === '5'){
        $pork_value = '';
        $pork_class = 'active';
    } else{
        $pork_value = '5';
        $pork_class = '';

    }


    if ($categories === '6'){
        $turkey_value = '';
        $turkey_class = 'active';
    } else{
        $turkey_value = '6';
        $turkey_class = '';

    }
//=========================================================================




//elseif b/c only want one SQL query to determine which recipes are displayed

    if ($search !== ''){                            //if the search is not empty...

                //SEARCH
                $like = '%' . $search . '%'; //W4 Lecture -- user input ex %chicken% -- tells SQL to find titles containing 'chicken'
                
                //sql = WHAT I want my db to do
                $sql = 'SELECT * FROM recipes
                        WHERE title LIKE ?'; // ? = placeholder 

                $result = mysqli_execute_query($conn, $sql, [$like]);
                    //conn = use my db | sql = execute this sql statement | [$like] = put this value into ? 
                    //prepared statement = MYSQL treats input as data ! (more safer)

                //CATEGORY
            } elseif ($categories !== ''){ //if category is not empty..
                    $sql = 'SELECT * FROM recipes
                                WHERE categories_id = ?';
                    $result = mysqli_execute_query($conn, $sql, [$categories]);

            } else{ //if search is empty and no category is clicked
                    $sql = 'SELECT * FROM recipes ORDER by title asc';
                    $result = mysqli_execute_query($conn, $sql);
            }
    
            $recipes = mysqli_fetch_all($result, MYSQLI_ASSOC); //organize into associative array(organized by columns in my db ) 
//=====================================================================================
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    
    <link rel="stylesheet" href="styles/normalize.css">
    <link rel="stylesheet" href="styles/main.css"> <!--renamed to main bc xxamp wasn't loading it when it was called styles???-->
</head>
 
<body>
    <header>
     
        <?php
            $root = '';
            include __DIR__  . '/includes/header.php'; //DIR = folder for THIS SPECIFIC PAGE + '(instructions on where to go from there)'
        ?>

        <div class="hero">

            <picture>
                <source media="(max-width: 1024px)" srcset="assets/hero_mobile.png">
                <img class="hero-image" src="assets/hero_2x.png" alt="image of someone in the kitchen cooking">

            </picture>
                <img class="logo-image" src="assets/logo_2x.png" alt="logo for YUM!">
        </div>


    </header>    

<main>
    <div class="search-bar">
        <form id="search-bar-style" action='index.php' method="get">
            <input id="search-input" placeholder="Search for a yummy recipe!" type="text" name="name"/>
            <button type="submit" aria-label="Search">
                
            </button>
        </form>
    </div>

     <!-- ERROR DISPLAY==============================================  -->
    <?php foreach($errors as $error): ?> 
       <p class="error"><?= e($error) ?></p>  <!-- '?=' shortcut for echo -->
    <?php endforeach;?>
    <!--=============================================================  -->

    <div class="filter">
        <p>Filters:</p>
    <!--AI to help fix my button formatting...was missing a form! without the form(how _GET gets the info) the "submit" means nothing-->
    <!--Originally had AI here that helped determine toggling button; replaced it with an if statement(something I actually understand) -->    <div>
            <form action="index.php" method="get" class="filter-choices"> 
                <button type="submit" name="category" value="<?= e($chicken_value) ?>" class="filter-choices-button <?= e($chicken_class) ?>"> 
                 Chicken
                </button>

                <button type="submit" name="category" value="<?= e($beef_value) ?>" class="filter-choices-button <?= e($beef_class) ?>">
                    Beef
                </button>

                
                <button type="submit" name="category" value="<?= e($veg_value) ?>" class="filter-choices-button <?= e($veg_class) ?>">
                    Vegetarian
                </button>
                
                
                <button type="submit" name="category" value="<?= e($sea_value) ?>" class="filter-choices-button <?= e($sea_class) ?>">
                    Seafood
                </button>
                
                
               <button type="submit" name="category" value="<?= e($pork_value) ?>" class="filter-choices-button <?= e($pork_class) ?>">
                    Pork
                </button>
                
                
                <button type="submit" name="category" value="<?= e($turkey_value) ?>" class="filter-choices-button <?= e($turkey_class)?>">
                    Turkey
                </button>

            </form>
    
        </div>
    </div>

    <!-- NO MATCH====================================================  -->
    <?php if ( $search !== '' && empty($recipes)): ?> <!--if the input has no match with anything in the array-->
        <p>Sorry we don't have <?= e($search)?>!</p> <!--display this-->
    <?php endif; ?>
    <!--=============================================================  -->

    <!-- Used ai to troubleshoot foreach loop, was using ';' rather than : -->
    <div class="recipe-board">
    <!-- RECIPE CARD DISPLAY====================================================  -->
        <?php  
           foreach ($recipes as $recipe){
                echo recipe_card($recipe);
           }
        
        ?>
    <!--=============================================================  -->

    </div>


    
</main>

     <script src="scripts/main.js"></script>   

</body>
</html>