Open phpMyAdmin 
Create a database named:csci6040_study or use the database you have by create an another table for your existing DB and work on it.
Now Create a db connection and name it as db.php
Update the following values if needed:

$host = "localhost";   // Database host
$user = "root";        // Database username
$pass = "";            // Database password
$dbname = "csci6040_study"; // Database name

create an API for the CRUD operations for creating, retriving, updating, deleting the data for the database we  have created.

place the php files in the path C:\xampp\htdocs by creating the new folder.

Start Apache and MySQL in your web server XAMPP.

Run the API

Access the API from your browser or a tool like Postman:

http://localhost/notes_api.php


Import the file notes.sql into this database.

This will create the notes table and insert sample data.

Configure database connection

Run the API

Get Notes → Open http://localhost/notes_api.php?action=read

Add Note → Send a POST request to http://localhost/notes_api.php?action=create

Update Note → Send a POST request to http://localhost/notes_api.php?action=update

Delete Note → Send a POST request to http://localhost/notes_api.php?action=delete
