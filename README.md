# Case Study!
[View YUM! Live Site](https://digmstudents.westphal.drexel.edu/~csm347/idm232/case-study)
<br>
[View YUM! Case Study Code](case-study.html)


# uxid241-csm347
IDM 232/UXID241 - YUM! is an online cookbook build with PHP, MySQL, HTML, and CSS. Users are able to browse recipes, search recipes through a search bar, and filter recipes by categories. Included is also a login where logged in users have access to adding, editing and even deleting recipes!

# How do I run this project locally?
First download the project code and place the folder into your local server's 'htdocs' folder. To open it, run either XAMPP or MAMP and start Apache and MySQL. Create a new database for this project and import uxid241.sql into the database to create the required tables and data. Copy config.example.php and change it to config.php. Open the config.php and enter the credentials of your local database. Finally open the project through localhost in your web browser.

# Admin Log-In 
Seeded admin account is included, go to login page and use these credentials below to access admin features such as adding, editing and deleting recipes:

Email: test@testemail.com
Password: test77

# Chosen Feature
For the Beta, both a search function AND category function is available. Users can search for recipes with a title through the search bar and/or user the category filtering to find a recipe on the homepage


## AI use
Overall: Used to help understand some of the concepts as well as using it for guidance on how to implement the concepts. Using it to walk me through the process of setting up php/ how to go about certain tasks. Also used it a lot to troubleshoot 

ChatGPT-6:
//Helped me with figuring out how to upload data into the database
<br>
//Helped develop logic for my $recipes loop and to be able to find matching recipes in an array
<br>
//Helped implement a conditional to display a message when no matching recipes are found
<br>
//Helped setting up foreach loop to correctly show recipe title and description 
<br>
//Helped connect search results to the main recipe list
<br>
//Helped understand any errors that came along the process
<br>
//Help fix my button formatting...was missing a form! to get the $_GET
<br>
//Helped figure out how to add a class when button was clicked <?= $categories === '1' ? 'active' : '' ?> | Also used this logic to figure out how to have the button be selected and unselected and used AI to verify logic was correct | (updated version no longer uses this method)
<br>
//Helped troubleshoot my categories function when I came across errors
<br>
//Help troubleshoot my recipe_card issue with the main_image; forgot to add a '.' at the end of '.e($recipe["main_image"]).' 
<br>
//Used to fix responsive CSS styling 
<br>
//Help to Verify what steps to take for building out the log in, helped troubleshoot errors and remove redundant code I had
<br>
//Help to figure out changing login to logout in the header once user was logged in
<br>
//Helped troubleshoot when I changed the search and category filtering to prepared SQL statements
<br>
//Helped troubleshooting when I continued to update the recipe_card function
<br>
//Helped to figure out how to explode with line breaks ("\n")
<br>
//Helped figure out where the value goes for a <textarea>
<br>
//Helped to figure out how to show the recipe's category on the edit page
<br>
//Help with Image uploaded logic + provided certain lines of code when troubleshooting 
<br>
//Used to build transition for closing and opening mobile navbar
<br>
//Used AI to only understand an alternative way to do my categories functions (if/else statement)
//Ai helped troubleshoot errors with the new statements 
<br>
//AI to help tighten my Case Study content
<br>
//AI to help fix image responsiveness and elements on recipe page 
<br>
//AI helped me reorganize the code in my add-recipe.php and edit-recipe.php pages. Originally, my image uploads could run even when the form had validation errors. AI showed me how to check for errors before uploading images and check again before updating the database.
<br>
//AI to help understand $_FiLES, isset(), and upload error checks when uploading images. Helped me rearagnge my code order and fix my uploading images since I was using if/else so if the title was empty but the image was filled it would be sent to the db. To avoid this AI showed me how to seperate my code and order it
<br>
//AI to help clean/reorganize up my code for edit + add recipe pages
<br>
AI helped me improve error handling for missing recipe IDs and recipes that don't exist in the database
<br>
//AI helped me review my PHP code against the project's security requirements, including SQL injection prevention, output escaping, CSRF protection, authentication, and image upload validation
<br>
//Used AI to generate responsive css for tablet viewing on recipe.php and for case-study.html mobile