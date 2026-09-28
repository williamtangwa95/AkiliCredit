<?php
  //include session and session expired
   include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['add'])){
	    include('includes/dbconnection.php');

$organization_name = mysqli_escape_string($con ,$_POST['organization_name']);
$organization_reg =  mysqli_escape_string($con ,$_POST['organization_reg']);
 $organization_address = mysqli_escape_string($con ,$_POST['organization_address']);
   $org_desc = mysqli_escape_string($con ,$_POST['org_desc']);
     $organization_phone = mysqli_escape_string($con ,$_POST['organization_phone']);
       $organization_email = mysqli_escape_string($con ,$_POST['organization_email']);
         $receiver = mysqli_escape_string($con ,$_POST['email_receiver']);
  
			     //insert company 
			     $sql="INSERT INTO `pharmacy`(`pharmacy_id`, `pharmacy_name`, `pharmacy_reg`, `pharmacy_phone`, `pharmacy_email`, `pharmacy_address`, `pharmacy_description`,`notification_receiver`) VALUES (NULL,'$organization_name','$organization_reg','$organization_phone','$organization_email','$organization_address','$org_desc','$receiver')";
			      $result_office=mysqli_query($con, $sql);
            
		if($result_office==true){
		               ?>
		            <script type="text/javascript">
		            	 // window.location='add_office.php';
		                alert('Company infromation added successfully.');		               
		            </script>
		           <?php   
		     }else{
		     	    ?>
		            <script type="text/javascript">
		            	  // window.location='add_office.php';
		                alert('Company information not added.');
		               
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
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active" style="color:white;">Organization</li>
			</ol>
		  </div>
		</div><!--/.row-->	
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Organization register</div>
					<div class="panel-body">
						<div class="col-md-12">
							<form role="form" method="post" action=""  enctype="multipart/form-data">
							<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Organization name</label>
									<input class="form-control" type="text"  required="true" name="organization_name" placeholder="Enter Organization name">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Organization Reg</label>
									<input class="form-control" type="text" required="true" name="organization_reg" placeholder="Enter registration number">
							</div>
							</div>
							</div>

							<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Organization Description</label>
									 <textarea class="form-control" placeholder="Enter Organization description" name="org_desc" required ></textarea>
							</div>
							</div>
							<div class="col-md-6">
							  <div class="form-group">
									<label>Organization Adress</label>
									<textarea class="form-control" placeholder="Enter organization address" name="organization_address" required ></textarea>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Organization phone</label>
									<input class="form-control" type="text"  required="true" name="organization_phone" placeholder="Enter phone #">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Organization email</label>
									<input class="form-control" type="email" required="true" name="organization_email" placeholder="Enter organization email">
							</div>
							</div>
							</div>

							<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Email notification receiver</label>
									<input class="form-control" type="text"  required="true" name="email_receiver" placeholder="Enter email for notification">
								</div>
							</div>	
				<!-- 			<div class="col-md-6">
								<div class="form-group">
									<label>Organization email</label>
									<input class="form-control" type="email" required="true" name="organization_email" placeholder="Enter organization email">
							</div>
							</div> -->
							</div>

						<div class="row">
							<div class="col-md-6">							
								<div class="form-group has-success">
									<?php 
                    //calling data pharmacy
								$sqlp ="SELECT * FROM pharmacy ORDER BY pharmacy_id DESC LIMIT 1"; 
								$queryp = mysqli_query($con, $sqlp);  
								$rcount = mysqli_num_rows($queryp);
                    if ($rcount>=1) {
                    	  ?>
                    	  <button type="submit" class="btn btn-sm btn-primary" name="add" disabled><span class="fa fa-plus-circle"></span> Add </button>
                    	  &nbsp;&nbsp;<a href="view_office.php" class="btn btn-sm btn-danger" name="add"><span class="fa fa-eye"></span> View </a>

                    	  <?php
                    }else{
                    	?>
                    	  <button type="submit" class="btn btn-sm btn-primary" name="add"><span class="fa fa-plus-circle"></span> Add </button>
                    	  &nbsp;&nbsp;<button type="reset" class="btn btn-sm btn-danger" name="erase"><span class="fa fa-eraser"></span> Clear </button>
                    	  <?php
                    }
									 ?>
									
								</div>
							</div>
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