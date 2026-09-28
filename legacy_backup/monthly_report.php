<?php
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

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
					<em class="fa fa-file-pdf-o"></em>
				</a></li>
				<li class="active" style="color:white;">Monthly Report</li>
			</ol>
		  </div>
		</div><!--/.row-->		
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Monthly Report</div>
					<div class="panel-body">
						<div class="col-md-12">
               <form role="form" method="post" action="download_monthly_report.php">
							<div class="row">	
							<div class="col-md-6">
								<div class="form-group">
									<label>Report type</label>
									<select name="report_type" class="form-control" required>
										<option selected value="">Select report type</option>
											<option>Debt Report</option>
										  <option>Payment Report</option>
									</select>
							</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Report Year</label>
									<select class="form-control" name="year" required="true">
										<option selected value="" >Select Year</option>
										<?php
										   //calling year depnd on pay date and dept date
										    $sql ="SELECT YEAR(dept_invoice_date) as year FROM dept UNION  SELECT YEAR(pay_date) as year FROM pay ORDER BY year ASC";
                        $query = mysqli_query($con, $sql);  
                        while($row = mysqli_fetch_array($query)){
                        	?>
                           	<option><?php echo $row['year']; ?></option>
                        	<?php
                         }?>
									</select>
							 </div>
						</div>
							</div>
								<div class="row">	
						
							<div class="col-md-6">
								<div class="form-group">
									<label>Report Month</label>
									<select class="form-control" name="month" required="true">
										<option selected value="" ><b>Select Month</b></option>
									   <option value="1">January</option>
									   <option value="2">February</option>
									   <option value="3">March</option>
									   <option value="4">April</option>
									   <option value="5">May</option>
									   <option value="6">June</option>
									   <option value="7">July</option>
									   <option value="8">August</option>
									   <option value="9">September</option>
									   <option value="10">October</option>
									   <option value="11">November</option>
									   <option value="12">December</option>
									</select>
							 </div>
						</div>
						<div class="col-md-6">
								<div class="form-group">
									<label>Supplier</label>
									<select name="supplier_id" class="form-control">
										<option selected value="">Select supplier</option>
										<option value="allsuppliers">All Suppliers</option>
									<?php
                    $sql3="SELECT * FROM supplier ORDER BY supplier_company ASC ";
                    $result3=mysqli_query($con,$sql3);
                    while ($row3=mysqli_fetch_assoc($result3)){
                                ?>
                     	<option value="<?php echo $row3['supplier_id']; ?>"><?php echo $row3['supplier_company']; ?></option>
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
									<button type="submit" class="btn btn-primary" name="download"><span class="fa fa-download"></span> Download Report </button>&nbsp;<button type="reset" class="btn btn-danger" name="erase"><span class="fa fa-eraser"></span> Clear </button>
								</div>
							</div>
						</div>
							</form>
						</div>	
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
	
</body>
</html>
<?php }  ?>