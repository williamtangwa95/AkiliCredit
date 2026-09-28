<?php
session_start();
if ($_SESSION['uid'] == NULL) {
        header('location:index.php');
      }

error_reporting(0);
include('includes/dbconnection.php');
error_reporting(0);

if(isset($_POST['submit'])){
    $password=md5(mysqli_escape_string($con,$_POST['newpassword']));

    $query=mysqli_query($con,"update tbluser set Password='$password'  where ID='$_SESSION[uid]'");
   if($query)
   {
   	?>
   	<script type="text/javascript">
   		alert('Password changed successfully.')
   		window.location='destroy_reset.php'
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
	<?php include_once 'headimage.php'; ?>
	<script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
} 

</script>
</head>
<body>
	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading" style="color:blue; font-weight: bold;"><center>DEBT TRACK SYSTEM</center></div>
				<div class="panel-heading">Reset Password</div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
					<form role="form" action="" method="post" name="changepassword" onsubmit="return checkpass()">
						<fieldset>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input class="form-control" placeholder="Enter new password" name="newpassword" type="password" value="" required="true" onPaste="return false" onCopy="return false">
							</div>
						</div>
					</div>
							
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input class="form-control" placeholder="Confirm new password" name="confirmpassword" type="password" value="" required="true" onPaste="return false" onCopy="return false">
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<button type="submit" name="submit" class="btn btn-primary">Reset</button><span style="float:right"><a href="destroy_reset.php" class="btn btn-danger">Cancel</a></span>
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
