<?php
include("ticket_connect.php");
// echo"success connection of database to the db";
$insert= false;
if(isset($_POST['name'])){
$name = $_POST['name'];
$age  = $_POST['age'];
$gender= $_POST['gender'];
$email= $_POST['email'];
$phone= $_POST['phone'];
$other = $_POST['desc'];
$res="INSERT INTO `formdetails`( `name`, `age`, `gender`, `email`, `phone`, `desc`, `date`) VALUES ('$name',$age,'$gender','$email','$phone','$other',current_timestamp());";
if($conn->query($res) == true){
    // echo"Successfully inserted data";
   $insert= true;
}
else{
    echo"ERROR: $res <br> $conn->error";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>trip form</title>
    <link rel="stylesheet" href="ticketform.css">
</head>
<body>
    
    <div class="container">
        <div class="border">
        <h1>Welcome to IAMR Collge US trip</h1>
        <P>Enter your details and submit this form to confrim your participation in the trip </P>
     </div>
      <!-- highlight -->
       <?php
       if($insert == true){
    echo "<P style='text-align:center; color:green;font-size:20px;'>Thank you for submitting your form. we are happy to see you join us and for the US trip </P>";   
}
    ?> 
        <form  method="post">
            <input type="text" name="name" id="name" placeholder="Enter your Name">
            <input type="text" name="age" id="age" placeholder="Enter your age">
            <input type="text" name="gender" id="gender" placeholder="Enter your gender">
            <input type="text" name="email" id="email" placeholder="Enter your email">
            <input type="text" name="phone" id="phone" placeholder="Enter your phone">
            <textarea name="desc" id="desc" cols="30" rows="5" placeholder="Enter your any other information"></textarea>
            <button  type="submit" class="btn">submit</button>
        </form>
    </div>
    
</body>
</html>