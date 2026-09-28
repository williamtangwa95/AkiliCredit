<?php
            // ***************EMAIL CONFIGURATIONS*******************
              //Import PHPMailer classes into the global namespace
            // These must be at the top of your script, not inside a function
            use PHPMailer\PHPMailer\PHPMailer;
            use PHPMailer\PHPMailer\Exception;
             
            //required files
            require 'phpmailer/src/Exception.php';
            require 'phpmailer/src/PHPMailer.php';
            require 'phpmailer/src/SMTP.php';
             
            //Create an instance; passing `true` enables exceptions

            // ***************EMAIL CONFIGURATIONS END*******************

                       // ***************************
             // *******SEND AN EMAIL TO DEPT CONTROL SYSTEM FOR FUTHER FOLLOW UP******
                     //normal

session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit'])){
    $contactno= mysqli_escape_string($con ,$_POST['contactno']);
    $email= mysqli_escape_string($con ,$_POST['email']);

    $query=mysqli_query($con,"select * from tbluser where  Email='$email' and MobileNumber='$contactno' ");
    $ret=mysqli_fetch_assoc($query);
    $count=mysqli_num_rows($query);
    	//call id
    	 $_SESSION['uid']=$ret['ID'];
    	 $name=$ret['FullName'];
    if($count==1){

    	           //generate pin of 6 digits
              $pin=mt_rand(100000,999999);

                  //generate time gen and exp
                date_default_timezone_set('Africa/Nairobi');
                $gen=date('Y-m-d').' '.date('H:i:s');
                $currentdate=date('Y-m-d');
                //computer exp date after 30 min
                $duration=1800;
                $exp=date("Y-m-d H:i:s",(strtotime(date($gen)) + $duration));
                $_SESSION['exp']=$exp;

                //generate time gen and exp

                       //A MESSAGE TO MESSINA EMAIL
                        $smstodirector="
                        <p><b>Dear : $ret[FullName].</b><br> Your verification code is: $pin. Verification code will expire after 30 minutes.<br>Thank you.</p>";              

                    $mail = new PHPMailer(true);
 
                    //Server settings
                    $mail->isSMTP();                         //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';    //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;             //Enable SMTP authentication
                    $mail->Username   = 'williamtangwa95@gmail.com';   //SMTP write your email
                    $mail->Password   = 'rfykhhgeixypqzdk'; //SMTP password
                    $mail->SMTPSecure = 'ssl';       //Enable implicit SSL encryption
                    $mail->Port       = 465;                                    
                      
                    //RECIPIENT MESSINA EMAIL
                    //Recipients one
                    $mail->setFrom('williamtangwa95@gmail.com','DEBT CONTROL SYSTEM'); 
                    $mail->addAddress($email); //Add a recipient email  
                 
                    //Content recipient one
                    $mail->isHTML(true);               //Set email format to HTML
                    $mail->Subject = 'PASSWORD RESET VERIFICATION CODE';   // email subject headings
                    $mail->Body    = $smstodirector; //email message

                    //send to recipirnt one
                    $mail->send();

                     $sqlr="INSERT INTO `reset`(`pin`, `generated_time`, `expired_time`, `ID`) VALUES ('$pin','$gen','$exp','$ret[ID]')";
                     $resultr=mysqli_query($con,$sqlr);
              ?>
              <script type="text/javascript">
              	window.location='reset_verification.php';
              	alert('Verification code sent to your email, Thank you');
              </script>
              <?php
     // header('location:reset_verification.php');
    }else{
      $msg="Invalid Details. Please try again.";
    }
  }
  ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php include_once 'includes/title.php';?>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
		<?php include_once 'headimage.php'; ?>
</head>
<body>
	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading" style="color:blue; font-weight: bold;"><center>DEBT TRACK SYSTEM</center></div>
				<div class="panel-heading">Account Check</div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
					<form role="form" action="" method="post" id="" name="login">
						<fieldset>
						<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input class="form-control" placeholder="Email" name="email" type="email" value="" required="true">
							</div>
						</div>
					</div>
							
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input class="form-control" placeholder="Mobile Number" name="contactno" type="text" value="" required="true">
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								
                <?php
				// check if there is internet to allow send email
				if(!$sock = @fsockopen('www.google.com', 80)){
				   ?>
				   <a href="" type="button" class="btn btn-primary" onclick= "alert('You cannot proceed to the next step, no internet connection.')";> Reset </a>
				<?php
				}else{
				?>
				   <button type="submit" name="submit" class="btn btn-primary">Reset</button>
				<?php
				}
				?>
				<span style="float:right"><a href="destroy_reset.php" class="btn btn-danger">Cancel</a></span>
							</div>
					</div>
				</div>
							</fieldset>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	

<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<!-- restrict page resubmition after refresh -->
	<?php include_once('restrict_resubmition.php');?>
</body>
</html>
