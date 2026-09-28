<?php
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST["edit"])){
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
                $payamountorg = mysqli_escape_string($con ,$_POST['payamountorg']);
                 $remain_deptamount = mysqli_escape_string($con ,$_POST['deptamount']);

                    
                    $remain_deptamount_add_oldpay=$remain_deptamount + $payamountorg;
                      //RESTRICT AMOUNT TO EXCEED REMAIN AMOUNT
		                 if ($payamount>$remain_deptamount_add_oldpay){
		                     ?>
		                     <script type="text/javascript">
		                     	 // window.location='pay_dept.ptp'
		                       alert('Payment amount exceed remain dept amount, sorry you cant pay more!, Please check and try again.');
		                     </script>
		                     <?php
		                    }else{
		                    //check remaining amount to balance dept after update
                         $final_remain= $remain_deptamount_add_oldpay - $payamount;

				                  //Check payment status
				                  if ($final_remain == 0){
				                  	  //asign new check status to payment
				                  	    $paycheck='Full';
				                           }else{
				                  	    $paycheck='Partial';
				                      }
		                  //  	}//restrict greater payment
                        
                    if($_FILES['file']['size'] == 0 && $payamountorg != $payamount){
                             $sql2="UPDATE `dept` SET dept_remain='$final_remain' WHERE dept_id='$deptid' ";
												      $result2=mysqli_query($con,$sql2);
											    
											       //Update payment amount with payment details
												      $sql="UPDATE `pay` SET `payer_name`='$payername',`pay_date`='$paydate',`pay_amount`='$payamount',`pay_desc`='$paydesc',`pay_check`='$paycheck' WHERE pay_id='$_GET[pid]'";
											           $result_final=mysqli_query($con,$sql);

											       //UPDATE PAYMENT DETAILS ONLY WITHOUT AMOUNT
                         }else if($_FILES['file']['size'] == 0 && $payamountorg == $payamount){
                           $sql2="SELECT * FROM `dept` WHERE dept_id='$deptid' ";
												      $result2=mysqli_query($con,$sql2);
											    
											       //Update payment details details without amount
												      $sql="UPDATE `pay` SET `payer_name`='$payername',`pay_date`='$paydate',`pay_desc`='$paydesc',`pay_check`='$paycheck' WHERE pay_id='$_GET[pid]'";
											           $result_final=mysqli_query($con,$sql);
                                       //EXECUTE AN SQL
                          //UPDATE ATTACHMENT ONLY
                        }else if($_FILES['file']['size'] != 0 && $payamountorg == $payamount ){
       
                            //no empty file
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
                      	   if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)){
                         $sql2="SELECT * FROM `dept` WHERE dept_id='$deptid'";
												      $result2=mysqli_query($con, $sql2);
											    
											     //update payment details without amount update
												   $sql="UPDATE `pay` SET `payer_name`='$payername',`pay_date`='$paydate',`pay_desc`='$paydesc',`pay_check`='$paycheck',`pay_attachment`='$fileName' WHERE pay_id='$_GET[pid]'";
											           $result_final=mysqli_query($con,$sql);
											          }
											        }
											      
											       //UPDATE ATTACHMENT AND AMOUNT
		                      }else if($_FILES['file']['size'] != 0 && $payamountorg != $payamount){
		                 
                           // empty file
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
		                      if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)){
                         $sql2="UPDATE `dept` SET dept_remain='$final_remain' WHERE dept_id='$deptid' ";
												      $result2=mysqli_query($con,$sql2);
											    
											        //update payment details with amount
												      $sql="UPDATE `pay` SET `payer_name`='$payername',`pay_date`='$paydate',`pay_amount`='$payamount',`pay_desc`='$paydesc',`pay_check`='$paycheck',`pay_attachment`='$fileName' WHERE pay_id='$_GET[pid]'";
											           $result_final=mysqli_query($con,$sql);
											          }
											        }

											          //UPDATE AMOUNT ONLY
                         }
       

              //NOTIFICATION AFTER UPDATE
		        if($result_final == true && $result2 == true){
		               ?>
		            <script type="text/javascript">
		            	  // window.location='paydept_management.php';
		                alert('Payment edited successfully.');
		            </script>
		           <?php   
						           }else{
					  ?>
			            <script type="text/javascript">
			                alert('Payment update failed.');
			            </script>
			           <?php   
				     }
				 }//avoid greater payment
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
					<em class="fa fa-money"></em>
				</a></li>
				<li class="active" style="color:white;">Individual payment detail edit</li>
			</ol>
		  </div>
		</div><!--/.row-->			
		
		<div class="row">
			<div class="col-lg-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Individual payment details edit<span style="float:right;">
                     <a href="paydept_management.php" class="btn btn-danger btn-sm"><span class="fa fa-chevron-circle-left"></span>  Back </a>
       
					</span></div>
					<div class="panel-body">
						<div class="col-md-12">
                 <!-- start -->

            <div class="panel panel-default">
            <div class="panel-body">

      <div class="row">
        <div class="col-md-12">
           <form role="form" method="post" action=""  enctype="multipart/form-data">
								       <?php 
                $sqlq="SELECT * FROM supplier as s JOIN dept as d JOIN pay AS p ON d.dept_id=p.dept_id AND s.supplier_id=d.supplier_id WHERE p.pay_id='$_GET[pid]'";
                $resultq=mysqli_query($con,$sqlq);
                while ($rowq=mysqli_fetch_assoc($resultq)){
                
             ?>
              <div class="row">
					     	<div class="col-md-6">
								<div class="form-group">
									<label>Invoice #</label>
									<input class="form-control" type="text" required="true" name="deptname" placeholder="Enter deptor name" value="<?php echo $rowq['dept_invoice']; ?>" readonly>
										<input class="form-control hidden" type="text" required="true" name="deptid" placeholder="Dept id" value="<?php echo $rowq['dept_id']; ?>" readonly>
							</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Supplier</label>
									<input class="form-control" type="text" required="true" name="deptname" placeholder="Enter deptor name" value="<?php echo $rowq['supplier_company']; ?>" readonly>
							</div>
							</div>
               </div>
								
							<div class="row">
								<div class="col-md-6">
								<div class="form-group">
									<label>Debt Description</label>
									 <input class="form-control hidden" type="number" required="true" name="deptamount" placeholder="Enter deptor amount" value="<?php echo $rowq['dept_remain']; ?>" readonly>
									 <textarea class="form-control" readonly><?php echo $rowq['dept_desc']; ?></textarea>
							</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Issued By</label>
									<input class="form-control" type="text" required="true" name="payername" placeholder="Enter name or position" value="<?php echo $rowq['payer_name']; ?>">
							</div>
							</div>
							</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Payment description</label>
									 <textarea class="form-control" placeholder="Enter your payment description" name="paydesc" required ><?php echo $rowq['pay_desc']; ?></textarea>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<label>Payment date</label>
								<input class="form-control" type="date" name="paydate" value="<?php echo $rowq['pay_date']; ?>" max="<?php echo $rowq['pay_date']; ?>" required="true">
								</div>
							</div>
						</div>
								
								<div class="row">
								<div class="col-md-6">
									<div class="form-group">
									<label>Payment amount</label>
									<input type="number" class="form-control hidden" name="payamountorg" required  placeholder="Enter amount" value="<?php echo $rowq['pay_amount']; ?>">
										<input type="number" class="form-control" name="payamount" required  placeholder="Enter amount" value="<?php echo $rowq['pay_amount']; ?>">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Attachment</label>
									<input class="form-control" type="file"  name="file" placeholder="Attach File" accept=".pdf" title="Attach pdf document format">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group">
									<label>Preview Attachment</label>
								<a class="form-control btn btn-info" style="text-decoration: none; text-align: center;" href="attachments/<?php echo $rowq['pay_attachment']; ?>" ><span class="fa fa-file-pdf-o"></span> Preview</a>
							</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">							
								<div class="form-group has-success">
									<button type="submit" class="btn btn-md btn-primary" name="edit"><span class="fa fa-plus-circle"></span> Save </button>
								</div>
							</div>
						</div>
						</form>
					<?php } ?>
        </div>
      </div>

         </div>
        </div>
                 <!-- end -->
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