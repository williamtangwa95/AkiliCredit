<?php
  //include session and session expired
   include_once'session_check.php';
   
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['add'])){
    $fname=mysqli_escape_string($con ,$_POST['name']);
    $mobno=mysqli_escape_string($con ,$_POST['mobilenumber']);
    $email=mysqli_escape_string($con ,$_POST['email']);
    $position=mysqli_escape_string($con ,$_POST['position']);
    $role=mysqli_escape_string($con ,$_POST['role']);
    $status=mysqli_escape_string($con ,$_POST['status']);
    $password=md5(mysqli_escape_string($con ,$_POST['mobilenumber']));

    $ret=mysqli_query($con, "select Email from tbluser where Email='$email' ");
    $result=mysqli_fetch_array($ret);
    if($result>0){
    	?>
            <script type="text/javascript">
            	  window.location='add_user.php';
                alert('This email  associated with another account.');
            </script>  
    <?php 
    }
    else{
    $query=mysqli_query($con, "insert into tbluser(FullName, MobileNumber, Email,  Password, role, position,status,profile) value('$fname', '$mobno', '$email', '$password','$role','$position','Active','NULL')");
    if ($query) {
    	?>
			     ?>
            <script type="text/javascript">
            	  window.location='user_list.php';
                alert('User added successfully.');
            </script>  
    <?php  }
  else
    {
       ?>
            <script type="text/javascript">
            	  window.location='add_user.php';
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
	<?php include_once 'includes/title.php';?>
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
				<li class="active" style="color:white;">User registration</li>
			</ol>
		  </div>
		</div><!--/.row-->	
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Add user</div>
					<div class="panel-body">
						<div class="col-md-12">
					<div class="panel-body">
					<form role="form" action="" method="post">
						<fieldset>
							<div class="row">
								<div class="col-md-6">
							  <div class="form-group">
								<label>Full name</label>
								<input class="form-control " placeholder="Full Name" name="name" type="text" required="true">
							  </div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label>Email</label>
								<input class="form-control " placeholder="E-mail" name="email" type="email" required="true">
							</div>
							</div>
							</div>
              
             <div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label>Mobile number</label>
								<input type="text" class="form-control " id="mobilenumber" name="mobilenumber" placeholder="Mobile Number" maxlength="10" pattern="[0-9]{10}" required="true">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Position</label>
								<input class="form-control " placeholder="Position" name="position" type="text" value="" required="true" required>
							</div>
						</div>
					</div>

					  	<div class="row">
								<div class="col-md-6">
							 <div class="form-group">
								<label>Role</label>
								<select class="form-control " name="role" required>
									<option selected value="">Select user role</option>
									<option>director</option>
									<option>supervisor</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							 <div class="form-group">
								<label>Status</label>
								<select class="form-control " name="status" required>
									<option selected value="">Select status</option>
									<option>Active</option>
									<option>Not Active</option>
								</select>
							</div>
						</div>
					</div>

					 	<div class="row">
						 <div class="col-md-12">
							<div class="checkbox">
								<button type="submit" value="submit" name="add" class="btn btn-sm btn-primary"><span class="fa fa-plus-circle"></span> Register </button>&nbsp;<button type="reset" class="btn btn-sm btn-danger" name="erase"><span class="fa fa-eraser"></span> Clear </button>
							</div>
						</div>
					</div>
							 </fieldset>
					</form>
				</div>		
						</div>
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