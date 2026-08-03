<?php
include ('db.php');
?>
<?php
 if(isset($_POST['submit'])) 
        {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $message = $_POST['message'];

            $sql = "INSERT INTO feedbacktbl(name,email,message)
            VALUES('$name','$email','$message')";

            if (mysqli_query($conn,$sql))
                {
                    echo('<script>alert("Feedback Successfully submited")</script>');
                }
            else  
                {
                    echo ("error");
                }
        }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback System</title>
</head>
<body>

<form method="post">
    Name:
    <input type="text" name="name" required><br><br>
    Email:
    <input type="text" name="email" required><br><br>
     Feedback:
    <textarea name="message" rows="5" cols="5"></textarea><br><br>

    <input type="submit" name="submit">
</form>
</body>
</html>
    