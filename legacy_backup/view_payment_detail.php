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

       $invoiceno = mysqli_escape_string($con ,$_POST['invoiceno']);
       $dpersonel =  mysqli_escape_string($con ,$_POST['dpersonel']);
         $deptdesc = mysqli_escape_string($con ,$_POST['deptdesc']);
           $dateinvoice = mysqli_escape_string($con ,$_POST['dateinvoice']);
             $datededline = mysqli_escape_string($con ,$_POST['datededline']);
               $deptamount = mysqli_escape_string($con ,$_POST['deptamount']);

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
			     $sql="INSERT INTO `dept`(`dept_invoice`, `dept_personel`, `dept_desc`, `dept_invoice_date`, `dept_deadline`, `dept_amount`,`dept_remain`, `dept_limit_days`, `dept_posted_date`, `dept_attachment`, `ID`) VALUES ('$invoiceno','$dpersonel','$deptdesc','$dateinvoice','$datededline','$deptamount','$deptamount','$days','$full','$fileName','$_SESSION[detsuid]')";
			      $result_final=mysqli_query($con, $sql);
            }
		if($result_final==true){
		               ?>
		            <script type="text/javascript">
		            	  window.location='dept_management.php';
		                alert('Dept added successfully.');
		               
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
				<li class="active" style="color:white;">Individual payment detail</li>
			</ol>
		  </div>
		</div><!--/.row-->			
		
		<div class="row">
			<div class="col-md-12">
		
				<div class="panel panel-default">
					<div class="panel-heading">Individual payment details<span style="float:right;">
						<?php
              // make decision on link click
                if ($_GET['st']=='all') {
                    ?>
                     <a href="paydept_management.php" class="btn btn-danger btn-sm"><span class="fa fa-chevron-circle-left"></span>  Back </a>
                    <?php
                }else if($_GET['st']=='individual'){
                  ?>
                   <a href="supplier_payment_management.php" class="btn btn-danger btn-sm"><span class="fa fa-chevron-circle-left"></span> Back </a>
                  <?php
                }
             ?>
					</span>
				</div>
					<div class="panel-body">
						<div class="col-md-12">
                 <!-- start -->

            <div class="panel panel-default">
            <div class="panel-body">
            <?php
             include_once'includes/dbconnection.php';
                   $sql="SELECT *, SUM(p.pay_amount) AS total_subpay,(d.dept_amount-SUM(p.pay_amount)) as total_remain FROM pay as p JOIN dept as d JOIN supplier AS s ON p.dept_id=d.dept_id AND s.supplier_id =d.supplier_id WHERE d.dept_id='$_GET[pid]' GROUP BY p.dept_id ORDER BY p.pay_post_date DESC ";
                   $result=mysqli_query($con,$sql);
                   while ($row=mysqli_fetch_assoc($result)){
                   	$did=$row['dept_id'];
                    ?>

           <div class="row">
             <div class="col-md-12">
              <div class="table table-responsive">
              <table class="table table-bordered">
                <caption>Payment Details</caption>
                <thead><th colspan="4">INDIVIDUAL DETAIL PAYMENT.</th></thead>
                <tbody>
                  <tr><th>Invoice</th><td><?php echo $row['dept_invoice'];?></td><th>Supplier</th><td><?php echo $row['supplier_name'].','.$row['supplier_company']; ?></td></tr>
                  <tr><th>Description</th><td><?php echo $row['dept_desc']; ?></td><th>Invoice Date</th><td><?php echo $row['dept_invoice_date']; ?></td></tr>
                    <tr><th>Posted on</th><td><?php echo $row['dept_posted_date']; ?></td><th>Deadline Date</th><td><?php echo $row['dept_deadline']; ?></td></tr>
                     <tr><th>Total Amount</th><td style="color:darkblue; font-weight:bold;"><?php echo number_format($row['dept_amount']); ?></td><th>Total remain debt</th><td style="color:firebrick; font-weight:bold;"><?php echo number_format($row['total_remain']); ?></td></tr>
                </tbody>
              </table>
            </div>
          </div>
          </div>

    <?php } ?>
      <!-- end --> 

      <div class="row">
        <div class="col-md-12">
          <div class="table table-responsive">
              <table class="table table-bordered">
                <caption>Payment Summary</caption>
                <thead><th>SN</th><th>Issued by</th><th>Description</th><th>Amount</th><th>Paid on</th><th>Posted on</th><th>Status</th><th colspan="2" style="text-align:center;">Attachment</th><th>Edit</th><th>Action</th></thead>
                <?php

                //DISPLAY PAYMENT SUMMARY
                   $sqla="SELECT * FROM pay as p JOIN dept as d JOIN supplier as s ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id WHERE p.dept_id='$_GET[pid]' ORDER BY pay_post_date ASC";
                   $resulta=mysqli_query($con,$sqla);
                   $count=mysqli_num_rows($resulta);
                   $a=1;
                   while($a<=$count){
                   while ($rowa=mysqli_fetch_assoc($resulta)){
                   	//call data to use
                   	$did=$rowa['dept_id'];
                   	$pid=$rowa['pay_id'];
                   	$invoice=$rowa['dept_invoice'];
                   	$supplier_email=$rowa['supplier_email'];
                     ?>
                      <tbody><td><?php echo $a; ?></td><td><?php echo  $rowa['payer_name']; ?></td><td><?php echo $rowa['pay_desc']; ?></td><td><?php echo number_format($rowa['pay_amount']); ?></td><td><?php echo $rowa['pay_date']; ?></td><td><?php echo $rowa['pay_post_date']; ?></td><td><span style="color: darkblue; font-weight: bold;"><?php echo $rowa['pay_check']; ?></span></td><td><a style="text-decoration: none;" class="btn btn-xs btn-primary" href="attachments/<?php echo $rowa['pay_attachment']; ?>" ><span class="fa fa-eye"></span></a></td>
                      	<td><a style="text-decoration: none;" class="btn btn-xs btn-info" href="download.php?nama=<?php echo $rowa['pay_attachment']; ?>"><span class="fa fa-download"></span></a></td>
                      	<td><a href="view_payment_detail_edit.php?pid=<?php echo $rowa['pay_id']; ?>" class="btn btn-xs btn-success"><span class="fa fa-edit"></span></a></td>
                      	<td>
                          <?php
                            //check if role suppervor
                            if ($_SESSION['role']=='supervisor'){
                            	// restrict delete
                            	?>
                            		<button class="btn btn-xs btn-danger"  disabled><span class="fa fa-trash"></span></button>
                           <?php }else{
                           	?>
                           	<a style="text-decoration: none;" class="btn btn-xs btn-danger" onclick ="return confirm('Are you sure yo want to, <?php echo $rowa['dept_invoice'].' '.$rowa['pay_desc'].' '.number_format($rowa['pay_amount']); ?>.')" href="delete_pay.php?pid=<?php echo $rowa['pay_id']; ?>&&did=<?php echo $rowa['dept_id']; ?>"><span class="fa fa-trash"></span></a>
                           	<?php
                            }
                           ?>
                      		</td>
                      </tbody>
                     <?php
                      $a++;
                     }
                 }

                 ?>
              </table>
            </div>
        </div>
        
      </div>



            <div class="row">
          <div class="box-footer col-md-12">
          	<p><b style="color: firebrick;">NB:</b> Payment summary for invoice:<span style="font-weight:bold;"><?php echo $invoice; ?></span> will be sent to supplier email and system register mail or phone number depends on selection (Email or SMS).</p>
          	<span style="float:right;">
          					<?php
				// check if there is internet to allow send email
				if(!$sock = @fsockopen('www.google.com', 80))
				{
				   ?>
               <!-- //allow complete to send email else stop -->
                 <a href="#offline" type="button" class="btn btn-sm btn-primary" onclick= "alert('You cannot send an email because there is no internet.')";><span class="fa fa-paper-plane"></span> Email </a>&nbsp;  <a href="#offline" type="button" class="btn btn-sm btn-primary" onclick= "alert('You cannot send SMS because there is no internet.')";><span class="fa fa-envelope"></span> SMS </a>
          		<?php }else{ 

          			      // calling dept id to show lat pay status
                       $sqls="SELECT * FROM pay as p JOIN dept as d JOIN supplier as s ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id WHERE p.dept_id='$did' ORDER BY pay_post_date DESC LIMIT 1";
                       $results=mysqli_query($con,$sqls);
                       $rows=mysqli_fetch_assoc($results);
                       $lastpaystatus=$rows['pay_check'];
                       // echo $lastpaystatus;
          			?>
              		<a href="sendfullpayment_notification.php?did=<?php echo $did; ?>&&lpchk=<?php echo $lastpaystatus; ?>" class="btn btn-sm btn-primary"  title="Send payment invoice and receipts to gmail"><span class="fa fa-paper-plane"></span> Send email</a>&NBSP;<a href="#?did=<?php echo $did; ?>&&lpchk=<?php echo $lastpaystatus; ?>" class="btn btn-sm btn-primary"  title="Send payment summary to phone number"><span class="fa fa-envelope"></span> SMS</a>
          		<?php } ?>&nbsp;   
          	<a href="download_payment_detail.php?did=<?php echo $did; ?> & inv=<?php echo $invoice; ?>" class="btn btn-sm btn-primary" title="Download payment summary pdf"><span class="fa fa-print"></span> Download </a>  </span>

          </div>
            </div>

         </div>
        </div>
                 <!-- end -->
						</div>
					</div>
				</div><!-- /.panel-->
			</div><!-- /.col-->
			<?php //include_once('includes/footer.php');?>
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