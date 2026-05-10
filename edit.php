 <?php
 session_start();
  if($_SERVER['REQUEST_METHOD']=='GET' && (!isset ($_GET['edit'])|| !isset($_SESSION['tasks'][$_GET['edit']]))){
    header("Location:index.php");
    exit();
  }

if(isset($_POST['edit'])){
    $id=$_GET['id'];
    $task =$_POST['edit'];
    $_SESSION['tasks'][$id]= $task;
    header("Location: index.php");
    exit();
}



 ?>  
   
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
    <style> 
        /* Reset default spacing */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body styling */
body{
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Edit form container */
form{
    background: white;
    padding: 30px;
    width: 350px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    display: flex;
    gap: 10px;
}

/* Input field */
input[type="text"]{
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    font-size: 16px;
}

/* Input focus effect */
input[type="text"]:focus{
    border-color: #2196F3;
    box-shadow: 0 0 5px rgba(33,150,243,0.5);
}

/* Edit button */
input[type="submit"]{
    padding: 10px 15px;
    border: none;
    background: #2196F3;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
    font-size: 15px;
}

/* Hover effect */
input[type="submit"]:hover{
    background: #1976d2;
}
    </style>
    
</head>
<body>
    <form action="edit.php?id=<?php echo htmlspecialchars ($_GET['edit'])?>" method='POST'>
        <input type="text" name="edit"  value= "<?php echo htmlspecialchars($_SESSION['tasks'][$_GET['edit']])?>" >
        <input type="submit" value = "edit">
    </form>
    
</body>
</html>