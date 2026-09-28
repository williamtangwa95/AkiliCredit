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
  	  //calling time and date according to nairobi time zone
      date_default_timezone_set('Africa/Nairobi');
      $posted_date=date('Y-m-d');
      $time=date('H:i:s');
      $full=$posted_date.' '.$time;
    //call time for making picture uploaded unique.
       $pdh=date('Ymd').'_'.date('His');

       $deptid = mysqli_escape_string($con ,$_POST['deptid']);
         $payername = mysqli_escape_string($con ,$_POST['payername']);
           $paydesc = mysqli_escape_string($con ,$_POST['paydesc']);
             $paydate = mysqli_escape_string($con ,$_POST['paydate']);
               $payamount = mysqli_escape_string($con ,$_POST['payamount']);
                 $remain_deptamount = mysqli_escape_string($con ,$_POST['deptamount']);

                     //check amount validity
		                 if ($payamount>$remain_deptamount){
		                     ?>
		                     <script type="text/javascript">
		                     	 // window.location='pay_dept.ptp'
		                       alert('Payment amount exceed remain amount, sorry you cant pay more!, Please check and try again.');
		                     </script>
		                     <?php
		                    }else{

                  //check remaining amount to balance dept
                  $final_remain= $remain_deptamount - $payamount;

                  //Check payment status
                  if ($final_remain == 0){
                  	  //asign new check status to payment
                  	    $paycheck='Full';
                           }else{
                  	    $paycheck='Partial';
                      }
                
				        // Uploading pdf...............
				          $product_image = $_FILES["file"]["name"];
				          $tempname = $_FILES["file"]["tmp_name"];

				          // define photo extension ie .pdf
				          $extension = explode("/", $_FILES["file"]["type"]);
				          // renaming of image by combining category, id, date and time
				          $rename_image=md5($_SESSION['detsuid'].'_'.$pdh.$time).".".$extension[1];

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
            
        	//UPDATE REMAIN AMOUNT AFTER ADD PAYMENT
	     $sql2="UPDATE `dept` SET dept_remain='$final_remain' WHERE dept_id='$deptid' ";
	      $result2=mysqli_query($con, $sql2);

     //ADD PAYMENT
     $sql="INSERT INTO `pay`(`payer_name`, `pay_date`, `pay_post_date`, `pay_amount`, `pay_desc`, `pay_check`, `pay_attachment`, `dept_id`) VALUES ('$payername',' $paydate','$full','$payamount','$paydesc','$paycheck','$fileName','$deptid')";
      $result_final=mysqli_query($con, $sql);
            }
		if($result_final==true && $result2 == true){
		               ?>
		            <script type="text/javascript">
		            	  window.location='paydept_management.php';
		                alert('Payment added successfully.');
		               
		            </script>
		           <?php   
		           }
           }else{
	  ?>
		            <script type="text/javascript">
		                alert('Invalid file extension, please make sure the file is pdf document!.');
		            </script>
		           <?php   
     }
 }//restrict greater payment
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
				<li class="active" style="color:white;">Debt payment</li>
			</ol>
		  </div>
		</div><!--/.row-->			
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Debt payment</div>
					<div class="panel-body">
      
						<div class="col-md-12">
							<form role="form" method="post" action=""  enctype="multipart/form-data" name="checkremain" onsubmit="return checkamount();">
								       <?php 
                $sqlq="SELECT * FROM dept WHERE dept_id='$_GET[did]'";
                $resultq=mysqli_query($con,$sqlq);
                while ($rowq=mysqli_fetch_assoc($resultq)){
                
             ?>
					     <div class="row">
					     	<div class="col-md-6">
								<div class="form-group">
									<label>Supplier</label>
									<input class="form-control" type="text" required="true" name="deptname" placeholder="Enter deptor name" value="<?php echo $rowq['dept_invoice']; ?>" readonly>
									<input class="form-control hidden" type="text" required="true" name="deptid" placeholder="Enter dept id" value="<?php echo $rowq['dept_id']; ?>" readonly>
									<input class="form-control hidden" type="text" required="true" name="totaldept" placeholder="Enter dept id" value="<?php echo $rowq['dept_amount']; ?>" readonly>
							</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Debt Description</label>
									<textarea class="form-control" readonly><?php echo $rowq['dept_desc'];  ?></textarea>
							</div>
							</div>
               </div>
								
							<div class="row">
								<div class="col-md-6">
								<div class="form-group">
									<label>Debt Amount</label>
									 <input class="form-control" type="number" required="true" name="deptamount" placeholder="Enter deptor amount" value="<?php echo $rowq['dept_remain']; ?>" readonly>
							</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Issued By</label>
									<input class="form-control" type="text" required="true" name="payername" placeholder="Enter name or position">
							</div>
							</div>
							</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Payment description</label>
									 <textarea class="form-control" placeholder="Enter your payment description" name="paydesc" required ></textarea>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label>Payment date</label>
								<input class="form-control" type="date" name="paydate" max="<?php echo date("Y-m-d"); ?>" required="true">
								</div>
							</div>
						</div>
								
								<div class="row">
								<div class="col-md-6">
									<div class="form-group">
									<label>Payment amount</label>
									<input type="number" class="form-control" name="payamount" required  placeholder="Enter amount">
								</div>
							</div>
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
									<button type="submit" class="btn btn-sm btn-primary" name="add"><span class="fa fa-plus-circle"></span> Add </button> &nbsp;
                   <?php
                        //COMMAND BUTTON LINK TO COMMUNICATE WITH TWO LIKS TO THE SAME BUTTON TO DIFFERENT PAGE DEPND ON PAGE PICKED
                    if ($_GET['is'] == 'individual') {
                   	?>
                   	<a href="supplier_dept_management.php" class="btn btn-sm btn-danger"><span class="fa fa-chevron-circle-left"></span> Back </a>
                   	<?php
                   }elseif ($_GET['as'] == 'all'){
                   	    	?>
                   	<a href="dept_management.php" class="btn btn-sm btn-danger"><span class="fa fa-chevron-circle-left"></span> Back</a>
                   	<?php
                   }elseif($_GET['as'] == 'pay'){
                   	 	?>
                   	<a href="paydept_management.php" class="btn btn-sm btn-danger"><span class="fa fa-chevron-circle-left"></span> Back</a>
                   	<?php
                   }elseif($_GET['as'] == 'spay'){ 
                   	 	 	?>
                   	<a href="supplier_payment_management.php" class="btn btn-sm btn-danger"><span class="fa fa-chevron-circle-left"></span> Back</a>
                   	<?php
                    }
                    ?>

								</div>
							</div>
						</div>
						</form>
					</div>
									<?php } ?>
							
					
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