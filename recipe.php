<?php

declare(strict_types=1);

session_start();


$conn = require_once __DIR__ . '/data/db.php';
require_once __DIR__ . '/functions.php';


//get id through url
$id = (int) $_GET ['recipe_id']; //getting id from URL..

$sql = 'SELECT * FROM recipes WHERE recipe_id = ?'; //was missing the ? smh
$results = mysqli_execute_query(
    $conn,
    $sql,
    [$id]
);

$recipe_id = mysqli_fetch_assoc($results); //fetches ONE row

//AI generated code for if recipe-id does not exist -> error page
if ($recipe_id === null) {
    http_response_code(404);
    exit('Recipe does not exist!');
}

//used AI to help figure out how to explode with line breaks (so i don't need to reupload my db)
$ingredients = explode("\n", $recipe_id["ingredients"]);
$steps = explode("*", $recipe_id["steps"]);
$steps_image = explode("*", $recipe_id["steps_image"]);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Page</title>
    
    <link rel="stylesheet" href="styles/normalize.css">
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

    <header>

        <?php
            $root = '';
            include __DIR__  . '/includes/header.php';
             //DIR = folder for THIS SPECIFIC PAGE + '(instructions on where to go from there)'
        ?>

          

    </header>    


    <main class="recipe-main">
        <div class="recipe-overview">
            
            <a href="index.php" class="recipe-nav">
                <img src="assets/arrow-left.svg" alt="back arrow">
                <p>All Recipes</p>
            </a>

            <div class="recipe-info">
                <div class="recipe-photo">
                    <img src="<?=e($recipe_id["main_image"])?>" alt="Completed dish image">
                </div>

                <div class="recipe-intro">
                    <div class="title-sub">
                        <h1 class="title"><?=e($recipe_id["title"])?></h1>
                        <h3 class="subtitle"><?=e($recipe_id["subtitle"])?></h3>

                    </div>
                    
                    <p class="description"><?=e($recipe_id["description"])?></p>
                </div>

            </div>

            <!---box that holds both-->
            <div class="ingredients-and-instructions"><!--LEFT SIDE-->
                <div class="ingredients">
                    
                    <div class="servings-and-timing">
                        <div id="hr-line" class="servings">
                            <p class="label">Servings</p>
                            <p class="value"><?=e((string)$recipe_id["servings"])?></p> 
                            <!--AI help troubleshoot line above: need to add (string) since this is a integer not text-->
                        </div>
                        
                        <div class="servings">
                            <p class="label">Timing</p>
                            <p class="value"><?=e((string)$recipe_id["total_time"])?></p>
                        </div>

                    </div>

                    <hr>

                                        
                    <div class="ingredients-list-box">
                        <h2>ingredients</h2>
                        <ul class="ingredients-list">
                            <?php foreach ($ingredients as $ingredient) :?>
                                <li><?= e($ingredient)?></li>
                            <?php endforeach?>
                            
                        </ul>
                    <hr>

                        <img src="<?= e($recipe_id["ingredients_image"]) ?>" alt="images of ingredients for recipe">
                    </div>


        
                </div>


                <div class="instructions"> <!--RIGHT SIDE-->
                    <h3 class="instructions-title">instructions</h3>


                    <div class="step-format">
                        <!-- <div class="step-number-left">
                            <p>1</p>
                        </div> -->

                        <div class="step-desc-right">
                            <!--AI helped figured out how to double explode...split into more parts-->
                            <?php foreach ($steps as $key => $step) :
                                ?>  <!--Loop through the array[steps] and keep track of the position[key] and the text for that step is kept in [step]-->
                                    <?php               //creates array from string
                                        $step_parts = explode(":", $step, 2); // split the string even further into TWO parts (so its everything before ':' and after)
                                                                              //$step = the text of the specific array line being  user...so for ex step 1 text only
                                    ?>

                                    <h3><?= e($step_parts[0]) ?></h3>
                                    <p><?= e($step_parts[1]) ?? '' ?></p> 
                                    <!-- //AI recommended ?? '' for safety -->

                                    <img src="<?= e($steps_image[$key]) ?? '' ?>" alt="step image">
                               
                                 <hr>
                            <?php endforeach?> 


                        </div>
                            <!-- the key = what position i'm on, the step is whats in the position...so steps_image[key] works better than having to write [1]...[2]...-->
                       

                    </div>
                </div>
            
            </div>


    </main>

    <footer>
      
            <a class="next-recipe" href="index.php" class="recipe-nav">
                <img src="assets/arrow-right.svg" alt="arrow pointing right">
                <p>lets look at another recipe</p>
            </a>
        
    </footer>

</body>

     <script src="scripts/main.js"></script>   


</html>


