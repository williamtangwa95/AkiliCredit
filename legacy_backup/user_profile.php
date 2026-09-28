<?php
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {
     $userid=mysqli_escape_string($con,$_SESSION['detsuid']);
     $fullname=mysqli_escape_string($con,$_POST['fullname']);
     $mobno=mysqli_escape_string($con,$_POST['contactnumber']);
     $position=mysqli_escape_string($con,$_POST['position']);

       date_default_timezone_set('Africa/Nairobi');
      $posted_date=date('Y-m-d');
      $time=date('H:i:s');
       //call time for making picture uploaded unique.
       $pd=date('Ymd').'_'.date('His');

     // profile_picture
		    if($_FILES['file']['size'] != 0){
		  // update with photo
		   //product picture info
		$pic=$_FILES["file"]["name"];
		$tmp_name=$_FILES['file']['tmp_name'];

		   // define photo extension ie .png, .jpg, .jpeg
		 $extension = explode("/", $_FILES["file"]["type"]);
		    // renaming of image company profile depending datetime and company name
		 $rename_image=md5($fullname.'_'.$pd).".".$extension[1];
		   // assign shop path to new path
		 $pic=$rename_image;
		// folder directory to place photo
		$upload_to = 'images/profile/';
		move_uploaded_file($tmp_name,$upload_to.$pic);

		 $query=mysqli_query($con, "update tbluser set FullName ='$fullname', MobileNumber='$mobno', position='$position', profile='$pic' WHERE ID='$userid'");

		 }else{

     $query=mysqli_query($con, "update tbluser set FullName ='$fullname', MobileNumber='$mobno', position='$position' WHERE ID='$userid'");
       }
    if ($query) {
    	?>
    	?>
            <script type="text/javascript">
            	  window.location='user_profile.php';
                alert('User profile updated successfully.');
            </script>  
    	<?php
  }
  else
    {
    	 	?>
            <script type="text/javascript">
            	  window.location='user_profile.php';
                alert('Something Went Wrong. Please try again.');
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
					<em class="fa fa-user"></em>
				</a></li>
				<li class="active" style="color:white;">Profile</li>
			</ol>
		  </div>
		</div><!--/.row-->
		<div class="row">
			<div class="col-lg-12">
			
				<div class="panel panel-default">
					<div class="panel-body">
						<div class="col-md-12">
							 <?php
$userid=$_SESSION['detsuid'];
$ret=mysqli_query($con,"select * from tbluser where ID='$userid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>
							<form role="form" method="post" action="" enctype="multipart/form-data">
								<div class="form-group">
									<label>Full Name</label>
									<input class="form-control" type="text" value="<?php  echo $row['FullName'];?>" name="fullname" required="true">
								</div>
								<div class="form-group">
									<label>Email</label>
                                  <input type="email" class="form-control" name="email" value="<?php  echo $row['Email'];?>" required="true" readonly="true">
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
									<input class="form-control" type="text" value="<?php  echo $row['position'];?>" required="true" name="position" readonly>
								</div>
								<div class="form-group">
									<label>Role</label>
									<input class="form-control" type="text" value="<?php  echo $row['role'];?>" required="true" name="role" readonly>
								</div>
									<div class="form-group">
									<label>Profile Picture</label>
									<input class="form-control" type="file" name="file" accept="image/*" title="Attach jpg or png or jpeg format picture">
								</div>
								
								<div class="form-group has-success">
									<button type="submit" class="btn btn-primary" name="submit"><span class="fa fa-upload"></span> Update</button>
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