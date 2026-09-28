  <?php  
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

    //code deletion
if(isset($_POST['did'])){
$did=mysqli_escape_string($con,$_POST['did']);
$query=mysqli_query($con,"DELETE FROM dept WHERE dept_id='$did'");
// if($query){
//     header('location:dept_management.php');
//      }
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
	<!-- css for table  -->
	<link href="js/dataTables/dataTables.bootstrap.css" rel="stylesheet">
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
                <li class="active" style="color:white;">Individual supplier debt list</li>
            </ol>
          </div>
        </div><!--/.row-->  
		
		
				
		
		<div class="row">
			<div class="col-lg-12">
			
				
				
				<div class="panel panel-default">
                    <div class="row">
                     <div class="col-md-12">
					 <div class="panel-heading">
                      <?php 
                          //total dept
                          $sqls="SELECT * FROM supplier WHERE supplier_id='$_GET[sid]'";
                            $res=mysqli_query($con,$sqls);
                            while($rowe = mysqli_fetch_array($res))
                        {
                             $sid=$rowe['supplier_company'];
                        }
                      ?>
                        <div class="col-md-12">Individual supplier debt list : <span style="color:firebrick; font-weight:bold;"><?php echo $sid; ?></span> <span style="float:right;"><a class="btn btn-danger btn-sm" href="supplier_dept_management.php">Supplier debt list</a></span></div></div><br>
                    </div>
                </div><br>

					<div class="panel-body">
                          <?php 
                               //total dept
                          $sqld="SELECT SUM(dept_amount) AS total_dept FROM dept WHERE supplier_id='$_GET[sid]'";
                            $red=mysqli_query($con,$sqld);
                            while($rowd = mysqli_fetch_array($red))
                        {
                             $totaldept=$rowd['total_dept'];
                        }

                            //total payment
                         $sqlp="SELECT SUM(p.pay_amount) AS payment FROM dept as d JOIN pay as p ON d.dept_id=p.dept_id WHERE d.supplier_id='$_GET[sid]'";
                            $rep=mysqli_query($con,$sqlp);
                            while($rowp = mysqli_fetch_array($rep))
                        {
                             $totalpay=$rowp['payment'];
                        }
                             
                          // remain dept
                        $remaindept=($totaldept - $totalpay);

          ?>

                    <?php if ($_SESSION['role'] == 'director') {
                        //allow summary to director
                    ?>
                        <div class="row">
                            <div class="col-md-12">
                            <div class="col-md-4">
                               <label class="form-control"> Totat Debt :<span style="color:darkblue; float:right;"><?php echo number_format($totaldept); ?></span> </label>
                            </div>
                            <div class="col-md-4">
                                    <label class="form-control"> Total Payment :<span style="color:green; float:right;"><?php echo number_format($totalpay); ?></span></label>
                            </div>
                                  <div class="col-md-4">
                                    <label class="form-control">Total Debt Remain :<span style="color:firebrick; float:right; font-weight: bold;"><?php echo number_format($remaindept); ?></span></label>
                            </div>
                            </div>
                        </div>
                            <?php }else{ ?>
                         <div class="row">
                            <div class="col-md-12">
                            <div class="col-md-12">
                             <label class="form-control">Total Debt Remain :<span style="color:firebrick; float:right; font-weight: bold;"><?php echo number_format($remaindept); ?></span></label>
                            </div>
                            </div>
                        </div>   
                            <?php } ?>

                <!--            <hr style="background-color:red;"> -->

                     

						<div class="col-md-12">
							<div class="table-responsive">
								         <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th>Person</th>
                            <th>Invoice#</th>
                            <th>Description</th>
                            <th>Invoice date</th>
                            <th>Deadline</th>
                            <th>Posted date</th>
                            <th>Debt Total Amount</th>
                            <th>Debt remain Amount</th>
                            <th>Attachment</th>
                            <th>Payment</th>
                            <th>Edit</th>
                            <th>Download</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    <?php
                        $sql2="SELECT * FROM dept AS d JOIN supplier as s ON d.supplier_id=s.supplier_id WHERE s.supplier_id='$_GET[sid]' ORDER BY d.dept_posted_date DESC";
                        $re2 = mysqli_query($con,$sql2);
                        $countq=mysqli_num_rows($re2);
                         // if ($countq>0) {
                        $i=1;
                        while ($i<=$countq){
                        while($row = mysqli_fetch_array($re2))
                        {
                        
                            $id = $row['id']=$countq;
                            
                            if($id % 2 ==1 )
                            {
                                echo"<tr class='gradeC'>
                                    <td>".$i."</td>
                                   <td>".$row['supplier_name'].' , '.$row['supplier_company']."</td>
                                    <td>".$row['dept_invoice']."</td>
                                    <td>".$row['dept_desc']."</td>
                                    <td>".$row['dept_invoice_date']."</td>
                                    <td>".$row['dept_deadline']."</td>
                                    <td>".$row['dept_posted_date']."</td>
                                    <td>".$row['dept_amount']."</td>
                                    <td>".$row['dept_remain']."</td>
                                     ";
                                       ?>
                                       <td>   
                                <a style="text-decoration: none;" href="attachments/<?php echo $row['dept_attachment']; ?>" class="btn btn-xs btn-primary" ><span class="fa fa-eye"></span></a>
                               </td>
                               <td>
                                 	<?php if ($row['dept_remain']=='0') {
                                 		 ?>
                                         <span class="fa fa-check-square-o"></span>
                                         <?php
                                 	}else{
                                 	 ?>
	                                <a href="pay_dept.php?did=<?php  echo $row['dept_id']; ?> & is=<?php echo 'individual'; ?>" class="btn btn-xs btn-primary"><span class="fa fa-plus-square"></span></a>
	                              <?php } ?>
                               </td>
                               <td>
                                  <a style="text-decoration: none;" class="btn btn-xs btn-success" href="dept_management_edit.php?eid=<?php echo $row['dept_id']; ?>&ds=<?php echo'indv'; ?>"><span class="fa fa-edit"></span></a>
                                </td>
                                <td>
	                              <a style="text-decoration: none;" class="btn btn-xs btn-info" href="download.php?nama=<?php echo $row['dept_attachment']; ?>"><span class="fa fa-download"></span></a>
                                </td>
                                <td>
                                    <form method="POST" action="">
                                    <?php 
                                   if ($row['dept_amount']==$row['dept_remain']) {
                                       ?>
                                       <input type="text" name="did" value="<?php echo $row['dept_id']; ?>" class="hidden">
                                       <button class="btn btn-xs btn-danger" onclick ="return confirm('Are you sure yo want to delete dept: , <?php echo $row['dept_invoice'].' '.$row['dept_desc'].' '.number_format($row['dept_amount']); ?>.')"><span class="fa fa-trash"></span></button>
                                       <?php
                                   }else{
                                    ?>
                                    <button class="btn btn-xs btn-danger" disabled><span class="fa fa-trash"></span></button>
                                    <?php
                                   }
                                     ?>
                                     </form>
                                </td>
                               </tr>

                              <?php
                            }
                            else
                            {
                                     echo"<tr class='gradeC'>
                                    <td>".$i."</td>
                                    <td>".$row['supplier_name'].' , '.$row['supplier_company']."</td>
                                    <td>".$row['dept_invoice']."</td>
                                    <td>".$row['dept_desc']."</td>
                                    <td>".$row['dept_invoice_date']."</td>
                                    <td>".$row['dept_deadline']."</td>
                                    <td>".$row['dept_posted_date']."</td>
                                    <td>".$row['dept_amount']."</td>
                                    <td>".$row['dept_remain']."</td>";
                                       ?>
                                       <td>   
                               <a style="text-decoration: none;" href="attachments/<?php echo $row['dept_attachment']; ?>" class="btn btn-xs btn-primary" ><span class="fa fa-eye"></span></a>&nbsp;
                              
                               </td>
                                       
                                 <td>
                                 	<?php if ($row['dept_remain']=='0') {
                                 		 ?>
                                         <span class="fa fa-check-square-o"></span>
                                         <?php
                                 	}else{
                                 	 ?>
	                                <a href="pay_dept.php?did=<?php  echo $row['dept_id']; ?>&&is=<?php echo 'individual'; ?>" class="btn btn-xs btn-primary"><span class="fa fa-plus-square"></span></a>
	                              <?php } ?>
                                 </td>
                                <td>
                                  <a style="text-decoration: none;" class="btn btn-xs btn-success" href="dept_management_edit.php?eid=<?php echo $row['dept_id']; ?>&ds=<?php echo'indv'; ?>"><span class="fa fa-edit"></span></a>
                                </td>

                                    <td>
	                              <a style="text-decoration: none;" class="btn btn-xs btn-info" href="download.php?nama=<?php echo $row['dept_attachment']; ?>"><span class="fa fa-download"></span></a>
                                    </td>
                                     <td>
                                    <form method="POST" action="">
                                    <?php 
                                   if ($row['dept_amount']==$row['dept_remain']) {
                                       ?>
                                       <input type="text" name="did" value="<?php echo $row['dept_id']; ?>" class="hidden">
                                       <button class="btn btn-xs btn-danger" onclick ="return confirm('Are you sure yo want to delete dept: , <?php echo $row['dept_invoice'].' '.$row['dept_desc'].' '.number_format($row['dept_amount']); ?>.')"><span class="fa fa-trash"></span></button>
                                       <?php
                                   }else{
                                    ?>
                                    <button class="btn btn-xs btn-danger" disabled><span class="fa fa-trash"></span></button>
                                    <?php
                                   }

                                     ?>
                                     </form>
                                </td>
                                    </tr>
 
                                         <?php
                                }
                          $i++;
                        }
                    }
                        
                    ?>
                        
                    </tbody>
                </table>
             </div>
						</div>
					</div>

				</div><!-- /.panel-->
			</div><!-- /.col-->
			
		</div><!-- /.row -->
          <?php include_once 'footer.php';?>
	</div><!--/.main-->
	
<!-- <script src="js/jquery-1.11.1.min.js"></script> -->
<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/chart.min.js"></script>
	<script src="js/chart-data.js"></script>
	<script src="js/easypiechart.js"></script>
	<script src="js/easypiechart-data.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/custom.js"></script>

	    <!-- restrict page resubmition after refresh -->
<script type="text/javascript">
    if (window.history.replaceState) {
        window.history.replaceState(null,null,window.location.href);
    }
</script>

	<?php 
      include_once('tablelinks.php');
	?>
</body>
</html>
<?php }  ?>