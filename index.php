<?php
    session_start();

    if(!isset($_SESSION["tasks"])){
        $_SESSION  ["tasks"]=[];
    }
    if(isset($_POST["task"] )){
        $_SESSION["tasks"][uniqid()]=$_POST["task"];
        header("Location: index.php");
        exit();
    }
    function displayTask(){
    foreach($_SESSION["tasks"] as $id => $task){
        echo "<li> {$task}
                 <form action='edit.php' method='GET'>
                 <button type ='submit' name='edit' value = '{$id}'>edit</button>
                 </form>
                 <form action='index.php' method= 'POST'>
                 <button type='submit' name ='delete' value ='{$id}'>delete</button>
                </form>  
             </li>";
 }
    } 
    if(isset($_POST['delete'])){
        unset($_SESSION["tasks"][$_POST["delete"]]);
        header("Location: index.php");
        exit();
    }
    ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo-app</title>
    <style>
        /* Reset some default spacing */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body styling */
body{
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Main container */
.container{
    background: white;
    width: 400px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Heading */
h1{
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Form styling */
form{
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

/* Input field */
input[type="text"]{
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
}

/* Add button */
input[type="submit"]{
    padding: 10px 15px;
    border: none;
    background: #4CAF50;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover{
    background: #45a049;
}

/* Task list */
ul{
    list-style: none;
}

/* Each task item */
li{
    background: #fafafa;
    margin-bottom: 10px;
    padding: 12px;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #ddd;
}

/* Buttons inside task */
li form{
    margin: 0;
}

/* Edit button */
button[name="edit"]{
    background: #2196F3;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 5px;
    cursor: pointer;
    margin-right: 5px;
}

button[name="edit"]:hover{
    background: #1976d2;
}

/* Delete button */
button[name="delete"]{
    background: #f44336;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 5px;
    cursor: pointer;
}

button[name="delete"]:hover{
    background: #d32f2f;
}
    </style>
</head>
<body>
    <div class="container">
        <h1>Todo App</h1>

        <form action="index.php" method="POST">
            <label for="task">Enter the task:</label>
            <input type="text" name="task">
            <input type="submit" value="add">
        </form>

        <ul>
            <?php
            displayTask();
            ?>
        </ul>
    </div>
</body>
  

</html>