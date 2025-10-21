<?php

    //Check if User Coming From Request
    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        //Assign Variables
        $user = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($_POST['cellphone'], FILTER_SANITIZE_NUMBER_INT);
        $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
        
        //Creating Array of Errors
        $FormErrors = array();

        if(strlen($user) <= 3){
            $FormErrors[] = 'Username Must be Larger Than <strong>3</strong> Characters';
        }

         if(strlen($message) < 10){
            $FormErrors[] = 'Message Can\'t be Less Than <strong>10</strong> Character';
        }

        // if no errors send email [mail(To, Subject, Message, Headers, Parameters)]

        // $headers = 'From: ' . $email . '\r\n';

        if(empty($FormErrors)){
            $user= '';
            $email = '';
            $phone = '';
            $message = '';
            $success = "<div class='alert alert-success'>We have Recieved Your Message!</div>";
            // mail('yasminaayman@gmail.com', 'Contact Form', $message, $headers);
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/contact.css">

    <!-- font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap">
</head>
<body>
    
    <!-- Start Form     -->
    <div class="container">
        <h1 class="text-center">Contact Me</h1>

        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" class="contact-form">

            <?php if(! empty($FormErrors) ) { ?>
                <div class="alert alert-danger alert-dismissible" role="start">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <?php
                        foreach($FormErrors as $error){
                            echo $error . '<br>';
                        } ?>
                </div>        
            <?php } ?>

            <?php if(isset($success)) {echo $success;} ?>    

            <div class="form-group">
                <input type="text" name="username" class="username form-control" placeholder="Type Your Username" value="<?php if(isset($user)) { echo $user; } ?>">
                <i class="fa fa-user fa-fw"></i> 
                <span class="asterisx">*</span> 
                <div class="alert alert-danger custom-alert" style="padding: 5px 10px; display: none;">
                    Username Must be Larger Than <strong>3</strong> Characters
                </div>          
            </div>            
            
            <div class="form-group">
                <input type="email" name="email" class="email form-control" placeholder="Please Type a Valid Email" value="<?php if(isset($email)) { echo $email; } ?>">
                <i class="fa fa-envelope fa-fw"></i>
                <span class="asterisx">*</span>
                <div class="alert alert-danger custom-alert" style="padding: 5px 10px; display: none;">
                    Email Can't be <strong>Empty</strong>
                </div>            
            </div>
            
            <input type="text" name="cellphone" class="form-control" placeholder="Type Your Cell Phone" value="<?php if(isset($phone)) { echo $phone; } ?>">
            <i class="fa fa-phone fa-fw"></i>
            
            <div class="form-group">
                <textarea name="message" class="message form-control" placeholder="Your Message!"><?php if(isset($message)) { echo $message; } ?></textarea>          
                <div class="alert alert-danger custom-alert" style="padding: 5px 10px; display: none;">
                    Message Can't be Less Than <strong>10</strong> Character
                </div>
            </div>            
            <input type="submit" class="btn btn-success" value="Send Message">
            <i class="fa fa-paper-plane fa-fw send-icon"></i> 
        </form>
    </div>

    <!-- End Form     -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>                    
    <script src="./js/jquery-migrate-1.4.1.min.js"></script>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="./js/custom.js"></script>

</body>
</html>