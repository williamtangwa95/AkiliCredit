<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])){
    $email=mysqli_escape_string($con,$_POST['email']);
    $password=md5(mysqli_escape_string($con,$_POST['password']));
    $query=mysqli_query($con,"SELECT * FROM tbluser WHERE  Email='$email' AND Password='$password' ");
    $ret=mysqli_fetch_array($query);
    $countret=mysqli_num_rows($query);

    if($countret == 1 & $ret['status']=='Active'){
      $_SESSION['detsuid']=$ret['ID'];
      $_SESSION['role']=$ret['role'];
     header('location:dashboard.php');
    }else if($countret == 1 & $ret['status']=='Not Active'){
         $msg="Sorry! your account is deactivated.";
    }else{
       $msg="Username or password is inncorect.";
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
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<?php include_once 'headimage.php'; ?>
</head>
<body>
  <div class="container-fluid">
<!--   	<div class="row">
  		<div class="col-md-offset-3 col-md-6">
  		<marquee><h4 style="color:firebrick; text-transform: uppercase;"><b>The System is under maintanance, Sorry for inconvenience that will Exist.</b></h4></marquee>
  		</div>
  	</div> -->
	<div class="row">
	<hr />
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading" style="color:blue; font-weight: bold;"><center>DEBT TRACK SYSTEM</center></div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
					<form role="form" action="" method="post" id="" name="login">
						<fieldset>
							<div class="row">
								<div class="col-md-12">
								<div class="form-group">
									<label><span class="fa fa-user"></span> Username</label>
								<input class="form-control" placeholder="Enter your email" name="email" type="email" autofocus="" required="true">
							</div>
							</div>
					    </div>
						<div class="row">
								<div class="col-md-12">
							<div class="form-group">
								<label><span class="fa fa-lock"></span> Password</label>
								<input class="form-control" placeholder="Enter your password" name="password" type="password" value="" required="true" onPaste="return false" onCopy="return false">
							</div>
						</div>
					</div>
              
           <div class="row">
						<div class="col-md-12">
							<center><div class="form-group">
								<button type="submit" value="login" name="login" class="btn btn-primary">login</button>
								<span style="float: right;">
									<!-- <a href="forgot-password.php" style="text-decoration:none;">Forgot Password?</a> -->
							</span>
							</div>
						</center>
						</div>
					</div>
                          <?php
                            //check for system start.
                            $sql="SELECT * FROM tbluser WHERE role='director'";
                             $result=mysqli_query($con,$sql);
                              $countd=mysqli_num_rows($result);
                              if ($countd > 0) {
                                 //if user exist
                          
                           ?>
							<div class="row">
							<div class="col-md-12">
								<center><a href="forgot_password.php" style="text-decoration:none;">Forgot Password?</a></center>
							</div>
							</div>
						<?php }else{ ?>
                            		<div class="row">
							<div class="col-md-12">
								<span style="float:left;"><a href="forgot_password.php" style="text-decoration:none;">Forgot Password?</a></span>&nbsp;<span style="float:right;"><a href="user_register.php" style="text-decoration:none;">Register Account</a></span>
							</div>
							</div>
					    <?php     } ?>

				</fieldset>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->
		             <?php// include_once 'footer.php';?>
	</div>
	

<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script
	<!-- restrict page resubmition after refresh -->
	<?php include_once('restrict_resubmition.php');?>
</body>
</html>
