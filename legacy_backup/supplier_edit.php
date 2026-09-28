<?php
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['edit'])){
	    include('includes/dbconnection.php');

  $supplier_name = mysqli_escape_string($con ,$_POST['supplier_name']);
   $supplier_company =  mysqli_escape_string($con ,$_POST['company_name']);
     $supplier_companydesc = mysqli_escape_string($con ,$_POST['supplier_desc']);
       $supplier_address = mysqli_escape_string($con ,$_POST['supplier_address']);
        $supplier_account = mysqli_escape_string($con ,$_POST['supplier_account']);
           $supplier_phone = mysqli_escape_string($con ,$_POST['supplier_phone']);
            $supplier_email = mysqli_escape_string($con ,$_POST['supplier_email']);
              $supplier_tin = mysqli_escape_string($con ,$_POST['supplier_tin']);
                $supplier_status = mysqli_escape_string($con ,$_POST['status']);
                 $sid = mysqli_escape_string($con ,$_POST['sid']);

			     //update supplier 
			     $sql="UPDATE `supplier` SET `supplier_name`='$supplier_name',`supplier_company`='$supplier_company',`supplier_companydesc`='$supplier_companydesc',`supplier_address`='$supplier_address',`supplier_account`='$supplier_account',`supplier_phone`='$supplier_phone',`supplier_email`='$supplier_email',`supplier_tin`='$supplier_tin',`supplier_status`='$supplier_status' WHERE supplier_id='$sid'";
			      $result_supplier=mysqli_query($con, $sql);
            
					if($result_supplier==true){
					               ?>
					            <script type="text/javascript">
					            	 window.location='supplier_list.php';
					                alert('Supplier updated successfully.');
					               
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
		    <?php
            $sql2="SELECT * FROM supplier WHERE supplier_id='$_GET[sid]'";
                $re2 = mysqli_query($con,$sql2);
                $rowsup = mysqli_fetch_array($re2)    
                  ?>
<div class="row">
			<div class="col-md-12">
			<ol class="breadcrumb" style="background-color: rgb(0, 80, 120);">
				<li><a href="#">
					<em class="fa fa-users"></em>
				</a></li>
				<li class="active" style="color:white;">Supplier edit</li>
			</ol>
		  </div>
		</div><!--/.row-->		
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Edit supplier</div>
					<div class="panel-body">
						<div class="col-md-12">
							<form role="form" method="post" action=""  enctype="multipart/form-data">
							<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Supplier name</label>
									<input class="form-control" type="text"  required="true" name="supplier_name" placeholder="Enter Supplier name" value="<?php echo $rowsup['supplier_name']; ?>">
									<input type="text" class="hidden" name="sid" value="<?php echo $rowsup['supplier_id']; ?>">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier Company</label>
									<input class="form-control" type="text" required="true" name="company_name" placeholder="Enter supplier company" value="<?php echo $rowsup['supplier_company']; ?>">
							</div>
							</div>
							</div>

							<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier Description</label>
									 <textarea class="form-control" placeholder="Enter supplier description" name="supplier_desc" required><?php echo $rowsup['supplier_companydesc']; ?></textarea>
							</div>
							</div>
							<div class="col-md-6">
							  <div class="form-group">
									<label>Supplier Adress</label>
									<textarea class="form-control" placeholder="Enter supplier address" name="supplier_address" required><?php echo $rowsup['supplier_address']; ?></textarea>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Supplier account</label>
									<input class="form-control" type="text"  required="true" name="supplier_account" placeholder="Enter Supplier account" value="<?php echo $rowsup['supplier_account']; ?>">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier TIN</label>
									<input class="form-control" type="text" required="true" name="supplier_tin" placeholder="Enter supplier TIN" value="<?php echo $rowsup['supplier_tin']; ?>">
							</div>
							</div>
							</div>


						<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Supplier phone</label>
									<input class="form-control" type="text"  required="true" name="supplier_phone" placeholder="Enter Supplier account" value="<?php echo $rowsup['supplier_phone']; ?>">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier email</label>
									<input class="form-control" type="email" required="true" name="supplier_email" placeholder="Enter supplier email" value="<?php echo $rowsup['supplier_email']; ?>">
							</div>
							</div>
							</div>

						<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label>Status</label>
								<select class="form-control" name="status">
									<option>Select status</option>
									<?php 
                    if ($rowsup['supplier_status']=='Active'){
                    	 ?>
                    	 <option selected>Active</option>
									     <option>Not Active</option>
                    	 <?php
                    }else if($rowsup['supplier_status']=='Not Active'){
                    		 ?>
                    	 <option>Active</option>
									     <option selected>Not Active</option>
                    	 <?php
                    }
									 ?>
								</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">							
								<div class="form-group has-success">
									<button type="submit" class="btn btn-primary input-md" name="edit"><span class="fa fa-upload"></span> Update </button>&nbsp;<a href="supplier_list.php" class="btn btn-danger input-md"><span class="fa fa-chevron-circle-left"></span> Back </a>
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