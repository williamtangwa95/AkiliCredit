<?php
  //include session and session expired
  include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['addd'])){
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
                $supplier_id = mysqli_escape_string($con,$_POST['supplier_id']);

                   //compute number of days
                      $diff = abs(strtotime($datededline) - strtotime($dateinvoice)); 
                       $years   = floor($diff / (365*60*60*24)); 
                        $months  = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
                        $days    = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
                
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
			            // Insert image file name into database
			     //insert student 
			     $sql="INSERT INTO `dept`(`dept_invoice`,`dept_cargo_transporter`, `dept_cargo_receiver`, `dept_desc`, `dept_invoice_date`, `dept_deadline`, `dept_amount`,`dept_remain`,`dept_posted_date`, `dept_attachment`, `dept_current_date`,`ID`,`supplier_id`) VALUES ('$invoiceno','$cargo_transporter','$cargo_receiver','$deptdesc','$dateinvoice','$datededline','$deptamount','$deptamount','$full','$fileName','$posted_date','$_SESSION[detsuid]','$supplier_id')";
			      $result_final=mysqli_query($con, $sql);
            }
		if($result_final==true){
		               ?>
		            <script type="text/javascript">
		            	  window.location='dept_management.php';
		                alert('Dept added successfully.');
		               
		            </script>
		           <?php   
		    }else{
		    	          ?>
		            <script type="text/javascript">
		            	  window.location='add_dept.php';
		                alert('Dept adding fail.');
		               
		            </script>
		           <?php
		    }
}else{
	  ?>
		            <script type="text/javascript">
		            	  window.location='add_dept.php';
		                alert('Invalid file extension, please make sure the file is pdf document!.');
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
	<link href="css/validation.css" rel="stylesheet">
		<script type="text/javascript">
		function checkdate()
		{
			var date1 = document.validity.dateinvoice.value;
			var date2 = document.validity.datededline.value;
	
			date11 = new Date(date1);
			date22 = new Date(date2);

		if(date22<date11){
		alert('Please check the deadline date correctly, Deadline date should greater than an invoice date.! Thank you.');
		document.validity.datededline.focus();
		return false;
		}
		return true;
		} 
    </script>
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
				<li class="active" style="color:white;">Debt register</li>
			</ol>
		  </div>
		</div><!--/.row-->		
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Add debt</div>
					<div class="panel-body">
						<div class="col-md-12">
							<form role="form" method="post" action=""  enctype="multipart/form-data" name="validity" onsubmit="return checkdate();" >
							<div class="row">
							<div class="col-md-6">
										<div class="form-group">
									<label>Invoice Number</label>
									<input class="form-control" type="text"  required="true" name="invoiceno" placeholder="Enter invoice number">
								</div>
							</div>	
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier</label>
									<select name="supplier_id" class="form-control" required>
										<option selected value="">Select supplier</option>
									<?php
                    $sql3="SELECT * FROM supplier WHERE supplier_status='Active' ORDER BY supplier_company ASC ";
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
									<input class="form-control" type="text" required="true" name="cargo_transporter" placeholder="Enter cargo transporter" pattern="<?php echo '([A-Za-z\s]){3,}'; ?>" title="Name shall contain characters only, with atleast 3 characters and space is allowed.">
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
									<label>Cargo receiver</label>
									<input class="form-control" type="text"  required="true" name="cargo_receiver" placeholder="Enter cargo receiver" pattern="<?php echo '([A-Za-z\s]){3,}'; ?>" title="Name shall contain characters only, with atleast 3 characters and space is allowed.">
								</div>
							</div>	
		
							</div>

							<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Debt description</label>
									 <textarea class="form-control" placeholder="Enter dept description" name="deptdesc" required ></textarea>
							</div>
							</div>
							<div class="col-md-6">
							  <div class="form-group">
									<label>Invoice Date</label>
									<input class="form-control" type="date"  name="dateinvoice" required name="Invoicedate">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
							<div class="form-group">
								<label>Debt dedline Date</label>
								<input class="form-control" type="date" name="datededline" required="true">
								</div>
							</div>
							<div class="col-md-6">
									<div class="form-group">
									<label>Debt amount</label>
									<input type="number" class="form-control" name="deptamount" required  placeholder="Enter amount"  oninput="this.value=this.value.replace(/[A-ZAa-z]/g,'')" min="0">
								</div>
							</div>
						</div>
								
								<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Attachment</label>
									<input class="form-control" type="file"  required="true" name="file" placeholder="Attach File" accept=".pdf" title="Attach pdf document format">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">							
								<div class="form-group has-success">
									<button type="submit" class="btn btn-sm btn-primary" name="add"><span class="fa fa-plus-circle"></span> Add</button>&nbsp;&nbsp;<button type="reset" class="btn btn-sm btn-danger" name="erase"><span class="fa fa-eraser"></span> Clear </button>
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