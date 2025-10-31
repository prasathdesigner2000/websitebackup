     <?php

include 'db_connection.php';
 ?>
     
     <?php
     
        $name = $_POST["name"];
        $email = $_POST["email"];
        $number = $_POST["number"];
        $subject = $_POST["subject"];
        $msg = $_POST["msg"];
        
        //$name = "raj";
        
       $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
       if ($conn->connect_error) 
       {
          die("Connection failed: " . $conn->connect_error);
       }
     
        if($name == "" || $email == "" || $number == "" || $number == "" || $msg == "")
        
        {   
            echo "<div class='error'>Please Fill all Fields</div>";
            return false;
            }
            else
            {
            //echo "respone:".$name."";
            $sql = "insert into contact_form (Name,Email,Number,Subject,Msg) values ('$name','$email','$number','$subject','$msg')";
            $result = $conn->query($sql);
            if ($result) 
            {
                echo "<div class='success'>Form was successfully submitted...</div>";
                return true;
            }
            else
            {
                echo "Form was not submitted....";
            }
        }
  ?>      