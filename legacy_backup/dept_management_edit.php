<?php
  //include session and session expired
  include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['update'])){
	    include('includes/dbconnection.php');
  	  //calling time and date according to nairobi time zone
      date_default_timezone_set('Africa/Nairobi');
      $posted_date=date('Y-m-d');
      $time=date('H:i:s');
      $full=$posted_date.' '.$time;
    //call time for making picture uploaded unique.
       $pdh=date('Ymd').'_'.date('His');

       $invoiceno = mysqli_escape_string($con ,$_POST['invoiceno']);
        $cargo_transporter = mysqli_escape_string($con ,$_POST['cargo_transporter']);
         $cargo_receiver = mysqli_escape_string($con ,$_POST['cargo_receiver']);
          $deptdesc = mysqli_escape_string($con ,$_POST['deptdesc']);
           $dateinvoice = mysqli_escape_string($con ,$_POST['dateinvoice']);
             $datededline = mysqli_escape_string($con ,$_POST['datededline']);
               $deptamount = mysqli_escape_string($con ,$_POST['deptamount']);
               $deptamount2 = mysqli_escape_string($con ,$_POST['deptamount2']);
                 $deptremain = mysqli_escape_string($con ,$_POST['deptremain']);
                  $supplier_id = mysqli_escape_string($con,$_POST['supplier_id']);
                    $debtid = mysqli_escape_string($con,$_POST['deptid']);

                   //compute number of days
                      $diff = abs(strtotime($datededline) - strtotime($dateinvoice)); 
                       $years   = floor($diff / (365*60*60*24)); 
                        $months  = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
                        $days    = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
                if ($datededline>$dateinvoice){
                	// valid date
  
                if ($_FILES['file']['size'] > 0){
							        // Uploading product/ frame picture...............
							          $product_image = $_FILES["file"]["name"];
							          $tempname = $_FILES["file"]["tmp_name"];

							          // define photo extension ie .png, .jpg
							          $extension = explode("/", $_FILES["file"]["type"]);
							          // renaming of image by combining category, id, date and time
							          $rename_image=md5($_SESSION['detsuid'].'_'.$pdh).".".$extension[1];

							          $fileName = $rename_image;
							           // rename image end

							        // if student not exist proceed
							          // File upload path picture
							        $targetDir = "attachments/";
							        $targetFilePath = $targetDir . $fileName;
							        $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);

							        // Allow certain file formats
							        $allowTypes = array('pdf');

			                 if(in_array($fileType, $allowTypes)){
			        // Upload file to server
			        if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)){
			            // update system
                if ($deptremain == $deptamount2) {
                	// no payment dode
              			     $sql="UPDATE `dept` SET `dept_invoice`='$invoiceno',`dept_cargo_transporter`='$cargo_transporter',`dept_cargo_receiver`='$cargo_receiver',`dept_desc`='$deptdesc',`dept_invoice_date`='$dateinvoice',`dept_deadline`='$datededline',`dept_amount`='$deptamount',`dept_remain`='$deptamount',`dept_attachment`='$fileName' WHERE dept_id='$debtid'";
              			       }
              			       else{
                          $sql="UPDATE `dept` SET `dept_invoice`='$invoiceno',`dept_cargo_transporter`='$cargo_transporter',`dept_cargo_receiver`='$cargo_receiver',`dept_desc`='$deptdesc',`dept_invoice_date`='$dateinvoice',`dept_deadline`='$datededline',`dept_attachment`='$fileName' WHERE dept_id='$debtid'";
              			       }
                        }
             }
                }else{
                	//cont with no attachment
                	 if ($deptremain == $deptamount2){
                	// no payment dode
               $sql="UPDATE `dept` SET `dept_invoice`='$invoiceno',`dept_cargo_transporter`='$cargo_transporter',`dept_cargo_receiver`='$cargo_receiver',`dept_desc`='$deptdesc',`dept_invoice_date`='$dateinvoice',`dept_deadline`='$datededline',`dept_amount`='$deptamount', `dept_remain`='$deptamount' WHERE dept_id='$debtid'";
             }
             else{
             	  $sql="UPDATE `dept` SET `dept_invoice`='$invoiceno',`dept_cargo_transporter`='$cargo_transporter',`dept_cargo_receiver`='$cargo_receiver',`dept_desc`='$deptdesc',`dept_invoice_date`='$dateinvoice',`dept_deadline`='$datededline' WHERE dept_id='$debtid'";
                }
             }
        $result_final=mysqli_query($con, $sql);
		     if($result_final==true){
		               ?>
		            <script type="text/javascript">
		            	  window.location='dept_management.php';
		                alert('Debt edited successfully!.');
		               
		            </script>
		           <?php   
		    }else{
		    	 echo $deptremain.' '.$deptremain;
		    	          ?>
		            <script type="text/javascript">
//window.location='add_dept.php';
//alert('Debt editing fail.');
		               
		            </script>
		           <?php
		    }
		  }else{
		  	 ?>
		            <script type="text/javascript">
		                alert('Check deadline date validity and try again. Thank you');
		               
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
				<li class="active" style="color:white;">Edit debt</li>
			</ol>
		  </div>
		</div><!--/.row-->		
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Edit debt information</div>
					<div class="panel-body">
						<div class="col-md-12">
							<?php 
                     include('includes/dbconnection.php');
                        $sql2="SELECT * FROM dept AS d JOIN supplier as s ON d.supplier_id=s.supplier_id WHERE d.dept_id='$_GET[eid]'";
                        $re2 = mysqli_query($con,$sql2);
                        while($row = mysqli_fetch_array($re2)){
                      
							?>
							<form role="form" method="post" action=""  enctype="multipart/form-data">
							<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Invoice Number</label>
									<input class="form-control" type="text"  required="true" name="invoiceno" placeholder="Enter invoice number" value="<?php echo $row['dept_invoice'] ?>">
										<input class="form-control hidden" type="text"  required="true" name="deptid" placeholder="Enter debt id" value="<?php echo $row['dept_id'] ?>">
										<input class="form-control hidden" type="text"  required="true" name="deptremain" placeholder="Enter debt id" value="<?php echo $row['dept_remain'] ?>">
												<input class="form-control hidden" type="text"  required="true" name="deptamount2" placeholder="Enter dept amount" value="<?php echo $row['dept_amount'] ?>">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier</label>
									<select name="supplier_id" class="form-control">
										<option selected value="">Select supplier</option>
											<option  selected value="<?php echo $row['supplier_id']; ?>"><?php echo $row['supplier_company']; ?></option>
									<?php
                    $sql3="SELECT * FROM supplier WHERE supplier_id != '$row[supplier_id]' ORDER BY supplier_company ASC ";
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
								<div class="form-group">
									<label>Cargo transporter</label>
									<input class="form-control" type="text" required="true" name="cargo_transporter" placeholder="Enter cargo transporter" value="<?php echo $row['dept_cargo_transporter']; ?>">
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
									<label>Cargo receiver</label>
									<input class="form-control" type="text"  required="true" name="cargo_receiver" placeholder="Enter cargo receiver"  value="<?php echo $row['dept_cargo_receiver']; ?>">
								</div>
							</div>	
		
							</div>

							<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Debt description</label>
									 <textarea class="form-control" placeholder="Enter dept description" name="deptdesc" required ><?php echo $row['dept_desc']; ?></textarea>
							</div>
							</div>
							<div class="col-md-6">
							  <div class="form-group">
									<label>Invoice Date</label>
									<input class="form-control" type="date"  name="dateinvoice" required name="Invoicedate" value="<?php echo $row['dept_invoice_date']; ?>">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label>Debt dedline Date</label>
								<input class="form-control" type="date" name="datededline" required="true" value="<?php echo $row['dept_deadline']; ?>">
								</div>
							</div>
                <?php if ($row['dept_amount']==$row['dept_remain']){
                	//check if no payment comited if exit diable amount changes
               ?>
							<div class="col-md-6">
									<div class="form-group">
									<label>Debt amount</label>
									<input type="number" class="form-control" name="deptamount" required  placeholder="Enter amount" value="<?php echo $row['dept_amount']; ?>">
								</div>
							</div>
						<?php  }else{
							?>
							   	<div class="col-md-6">
									<div class="form-group">
									<label>Debt amount</label>
									<input type="number" class="form-control" name="deptamount" required  placeholder="Enter amount" value="<?php echo $row['dept_amount']; ?>" disabled>
								</div>
							</div>
							<?php
						}  ?>

						</div>
								
							<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Attachment</label>
									<input class="form-control" type="file"  name="file" placeholder="Attach File" accept=".pdf" title="Attach pdf document format">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Preview Attachment</label>
								<a class="form-control btn btn-info" style="text-decoration: none; text-align: center;" href="attachments/<?php echo $row['dept_attachment']; ?>" ><span class="fa fa-file-pdf-o"></span> Preview</a>
							</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">							
								<div class="form-group has-success">
									<button type="submit" class="btn btn-sm btn-primary" name="update"><span class="fa fa-save"></span> Update </button>&nbsp;&nbsp;
														<?php
              // make decision on link click
                if ($_GET['ds']=='all') {
                    ?>
                     <a href="dept_management.php" class="btn btn-danger btn-sm"><span class="fa fa-chevron-circle-left"></span>  Back </a>
                    <?php
                }else{
                  ?>
                   <a href="supplier_dept_management.php" class="btn btn-danger btn-sm"><span class="fa fa-chevron-circle-left"></span> Back </a>
                  <?php
                }
             ?>
								</div>
							</div>
						</div>
								
								
								</div>
							</form>
							<?php   } ?>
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