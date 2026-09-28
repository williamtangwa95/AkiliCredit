<?php
session_start();
if ($_SESSION['uid'] == NULL) {
        header('location:index.php');
      }
error_reporting(0);
include('includes/dbconnection.php');

//establish database connection
 include_once'db_connect.php'; 
   if(isset($_POST['submit'])){
      $code=mysqli_escape_string($con ,$_POST['code']);
              
              //generate time gen and exp
                date_default_timezone_set('Africa/Nairobi');
               $currenttime=date('Y-m-d').' '.date('H:i:s');
               
              // $sqlr="SELECT * FROM reset WHERE user_id='$_SESSION[uid]' AND pin='$code' LIMIT 1";
              $sqlr="SELECT * FROM `reset` WHERE ID='$_SESSION[uid]' AND pin='$code' ORDER BY generated_time DESC LIMIT 1";
              $resultr=mysqli_query($con,$sqlr);
              $count=mysqli_num_rows($resultr);
              echo $count;
              if ($count == 1){
                // code...

              //check pin expire
             if ($_SESSION['exp'] >= $currenttime){
               // time not expired             
                 ?>
             <script type="text/javascript">
               window.location='reset_password.php';
               alert('Proceed to complete password reset.');
             </script>
             <?php
              }else{
                   $msg="Verification code expired!. Try again process.";
               }

       }else{
          $msg="Verification code is invalid!, Check it and try again.";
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
				<div class="panel-heading">Account verification</div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
					<form role="form" action="" method="post" id="" name="login">
						<fieldset>
						<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input class="form-control" placeholder="Confirm verification code" name="code" type="text" value="" required="true" pattern="[0-9]{6}" title="Verification code should be six digit, aquired from your email." autocomplete="off">
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<button type="submit" name="submit" class="btn btn-primary">Confirm</button><span style="float:right"><a href="destroy_reset.php" class="btn btn-danger">Cancel</a></span>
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
