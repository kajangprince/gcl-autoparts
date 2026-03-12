<?php

include("pdoconfig.php");

    $name = strtolower($_POST['name']);    
    $email = strtolower($_POST['email']);
    $number = strtolower($_POST['number']);
    $message = strtolower($_POST['message']);

    $error = false;
            if(!isset($name) || trim($name) == '') {
                die(header("location:./contact?formFailed=true&reason=failed_credential=true"));
                die();
            $error = true;			
			}
            if(!isset($name) || trim($name) == '') {
                die(header("location:./contact?formFailed=true&reason=failed_credential=true"));
                die();
            $error = true;			
			}
            if(!isset($number) || trim($number) == '') {
                die(header("location:./contact?formFailed=true&reason=failed_credential=true"));
                die();
            $error = true;			
			}
            if(!isset($message) || trim($message) == '') {
                die(header("location:./contact?formFailed=true&reason=failed_credential=true"));
                die();
            $error = true;			
			}


			if(!$error){
    
        $contact_query = "INSERT INTO contact(name , email , number , message) 
        VALUES(:name , :email , :number , :message)";

        $stmt = $con->prepare($contact_query);
        $stmt->bindParam(":name",$name);
        $stmt->bindParam(":email",$email);
        $stmt->bindParam(":number",$number);
        $stmt->bindParam(":message",$message);			
        $stmt->execute();

        if($contact_query){
            die(header("location:./contact.php?formSuccess=true&reason=received_credential=true"));
            die();
        }else{
            die(header("location:./contact.php?formFailed=true&reason=failed_credential=true"));
            die();
        }

    }

?>