<?php
//session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['add'])){
    $fname=mysqli_escape_string($con ,$_POST['name']);
    $mobno=mysqli_escape_string($con ,$_POST['mobilenumber']);
    $email=mysqli_escape_string($con ,$_POST['email']);
    $position=mysqli_escape_string($con ,$_POST['position']);
    $role=mysqli_escape_string($con ,$_POST['role']);
    $status=mysqli_escape_string($con ,$_POST['status']);
    $password=md5(mysqli_escape_string($con ,$_POST['password']));
    $cpassword=md5(mysqli_escape_string($con ,$_POST['cpassword']));


    $query=mysqli_query($con, "insert into tbluser(FullName, MobileNumber, Email,  Password, role, position,status,profile) value('$fname', '$mobno', '$email', '$cpassword','$role','$position','Active','NULL')");
    if ($query) {
    	?>
			     ?>
            <script type="text/javascript">
            	  window.location='index.php';
                alert('User account registration completed successfully!.');
            </script>  
    <?php  }
  else
    {
       ?>
            <script type="text/javascript">
                alert('User account not registered please try again, Thank you!.');
            </script>  
    <?php 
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
	<link href="css/validation.css" rel="stylesheet">
	<?php include_once 'headimage.php'; ?>

	<script type="text/javascript">
		function checkpass()
		{
		if(document.changepassword.password.value!=document.changepassword.cpassword.value)
		{
		alert('Password and Confirm Password field does not match');
		document.changepassword.cpassword.focus();
		return false;
		}
		return true;
		} 
    </script>
</head>
<body>
  <div class="container-fluid">
	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading" style="color:blue; font-weight: bold;"><center>DEBT TRACK SYSTEM</center></div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
           <p style="font-weight:bold; color:black;">Resiter your user account!</p>
			<form role="form" action="" method="post"  name="changepassword" onsubmit="return checkpass();" >
						<fieldset>
							<div class="row">
								<div class="col-md-12">
							  <div class="form-group">
								<label>Full name</label>
								<input class="form-control " placeholder="Enter your full name" name="name" type="text" required="true" pattern="<?php echo '([A-Za-z\s]){3,}'; ?>" title="Name shall contain characters only, with atleast 3 characters and space is allowed.">
							  </div>
							</div>
							</div>

							<div class="row">
							<div class="col-md-12">
							<div class="form-group">
								<label>Email</label>
								<input class="form-control " placeholder="Enter your email" name="email" type="email" required="true">
							</div>
							</div>
							</div>
              
                           <div class="row">
							<div class="col-md-12">
							<div class="form-group">
								<label>Mobile number</label>
								<input type="text" class="form-control " id="mobilenumber" name="mobilenumber" placeholder="Enter your mobile number"  pattern="([0]{1}|[255]{3}|[+]{1}[255]{3})[6-7]{1}[0-9]{8}" placeholder="Enter receiver phone" title="Phone number format: 06 or 07 0r 255 or +255 " required="true" oninput="this.value=this.value.replace(/[A-ZAa-z]/g,'')">
							        </div>
						        </div>
					        </div>

						<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Position</label>
								<input class="form-control " placeholder="Enter your position" name="position" type="text" value="" pattern="([A-Za-z0-9\s]){1,}" required="true" required>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Password</label>
								<input class="form-control " placeholder="Enter password" name="password" type="password" value="" required="true" onPaste="return false" onCopy="return false" minlength="5" required>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Confirm Password</label>
								<input class="form-control " placeholder="Enter again your password to confirm" name="cpassword" type="password" value="" required="true" onPaste="return false" onCopy="return false" minlength="5" required>
							</div>
						</div>
					</div>

					  	<div class="row hidden">
								<div class="col-md-6">
							 <div class="form-group">
								<label>Role</label>
								<select class="form-control " name="role" required>
									<option selected value="">Select user role</option>
									<option selected>director</option>
									<option>supervisor</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							 <div class="form-group">
								<label>Status</label>
								<select class="form-control " name="status" required>
									<option selected value="">Select status</option>
									<option selected>Active</option>
									<option>Not Active</option>
								</select>
							</div>
						</div>
					</div>

					 	<div class="row">
						 <div class="col-md-12">
							<div class="checkbox">
								<button type="submit" value="submit" name="add" class="btn btn-sm btn-primary"><span class="fa fa-plus-circle"></span> Register </button>&nbsp;<button type="reset" class="btn btn-sm btn-danger" name="erase"><span class="fa fa-eraser"></span> Clear </button>&nbsp;<a href="index.php" class="btn btn-sm btn-danger"><span class="fa fa-chevron-circle-left"></span> Back </a>
							</div>
						</div>
					</div>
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
