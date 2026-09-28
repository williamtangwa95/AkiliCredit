<?php
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit'])){
     $userid=mysqli_escape_string($con,$_SESSION['detsuid']);
     $fullname=mysqli_escape_string($con,$_POST['fullname']);
     $mobno=mysqli_escape_string($con,$_POST['contactnumber']);
     $position=mysqli_escape_string($con,$_POST['position']);
     $email=mysqli_escape_string($con,$_POST['email']);
     $email2=mysqli_escape_string($con,$_POST['email2']);
     $role=mysqli_escape_string($con,$_POST['role']);
     $status=mysqli_escape_string($con,$_POST['status']);

     $sqle="SELECT * FROM tbluser WHERE Email='$email'";
     $resulte=mysqli_query($con,$sqle);
     $counte=mysqli_num_rows($resulte);
     if ($counte>=1 && $email!=$email2){
     	    ?>
     	    <script type="text/javascript">
     	    	alert('User email alredy exists. Please try to use another email. Thank you!');
     	    </script>
     	    <?php
     }else{

     $query=mysqli_query($con, "update tbluser set FullName ='$fullname', MobileNumber='$mobno', position='$position', role='$role', status='$status', Email='$email' WHERE ID='$_GET[uid]'");
    if ($query) {
    	?>
    	?>
            <script type="text/javascript">
            	  window.location='user_list.php';
                alert('User profile has been updated.');
            </script>  
    	<?php
  }
  else
    {
    	 	?>
            <script type="text/javascript">
            	  // window.location='user_list.php';
                alert('Something Went Wrong. Please try again.');
            </script>  
    	<?php
    }
  }
}
  ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	 <?php include_once('includes/title.php');?>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<?php include_once 'headimage.php'; ?>
</head>
<body>
	<?php include_once('includes/header.php');?>
	<?php include_once('includes/sidebar.php');?>
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
<div class="row">
			<div class="col-md-12">
			<ol class="breadcrumb" style="background-color: rgb(0, 80, 120);">
				<li><a href="#">
					<em class="fa fa-users"></em>
				</a></li>
				<li class="active" style="color:white;">User edit</li>
			</ol>
		  </div>
		</div><!--/.row-->		
		
		<div class="row">
			<div class="col-lg-12">
			
				<div class="panel panel-default">
					<div class="panel-heading">Profile</div>
					<div class="panel-body">
						<div class="col-md-12">
							 <?php
				$userid=$_SESSION['detsuid'];
				$ret=mysqli_query($con,"select * from tbluser where ID='$_GET[uid]'");
				$cnt=1;
				while ($row=mysqli_fetch_array($ret)) {

				?>
							<form role="form" method="post" action="">
								<div class="form-group">
									<label>Full Name</label>
									<input class="form-control" type="text" value="<?php  echo $row['FullName'];?>" name="fullname" required="true">
								</div>
								<div class="form-group">
									<label>Email</label>
								<input type="email" class="form-control" name="email" value="<?php  echo $row['Email'];?>" required="true" placeholder="Enter an email">
								<input type="email" class="form-control hidden" name="email2" value="<?php  echo $row['Email'];?>" required="true" placeholder="Enter an email">
								</div>
								
								<div class="form-group">
									<label>Mobile Number</label>
									<input class="form-control" type="text" value="<?php  echo $row['MobileNumber'];?>" required="true" name="contactnumber" maxlength="10">
								</div>
								<div class="form-group">
									<label>Registration Date</label>
									<input class="form-control" name="regdate" type="text" value="<?php  echo $row['RegDate'];?>" readonly="true">
								</div>
								<div class="form-group">
									<label>Position</label>
									<input class="form-control" type="text" value="<?php  echo $row['position'];?>" required="true" name="position">
								</div>
								<div class="form-group">
									<label>Role</label>
									<select name="role" class="form-control">
										<option selected value="">Select role</option>
										<?PHP if ($row['role']=='director') {

											?>
											<option selected>director</option>
											<option>supervisor</option>
											<?php
										}else{ ?>
										?>
											<option >director</option>
											<option selected>supervisor</option>
											<?php
											 } ?>
										
									</select>
								</div>

							 <div class="form-group">
									<label>Status</label>
									<select name="status" class="form-control">
										<option selected value="">Select role</option>
										<?PHP if ($row['status']=='Active') {

											?>
											<option selected>Active</option>
											<option>Not Active</option>
											<?php
										}else{ ?>
										?>
											<option >Active</option>
											<option selected>Not Active</option>
											<?php
											 } ?>
										
									</select>
								</div>
								
								<div class="form-group has-success">
								<button type="submit" class="btn btn-primary" name="submit"><span class="fa fa-upload"></span> Update </button>&nbsp;<a href="user_list.php" class="btn btn-danger"><span class="fa fa-chevron-circle-left"></span> Back </a>
								</div>
								
								
								</div>
								<?php } ?>
							</form>
						</div>
					</div>
				</div><!-- /.panel-->
			</div><!-- /.col-->
			
		</div><!-- /.row -->
		   <?php include_once 'footer.php';?>
	</div><!--/.main-->
	
<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/chart.min.js"></script>
	<script src="js/chart-data.js"></script>
	<script src="js/easypiechart.js"></script>
	<script src="js/easypiechart-data.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/custom.js"></script>
	<!-- restrict page resubmition after refresh -->
	<?php include_once('restrict_resubmition.php');?>
	
</body>
</html>
<?php }  ?>