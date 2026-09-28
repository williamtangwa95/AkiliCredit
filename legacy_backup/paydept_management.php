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
                    <em class="fa fa-money"></em>
                </a></li>
                <li class="active" style="color:white;">Debt payment management</li>
            </ol>
          </div>
        </div><!--/.row-->  

			<div class="row">
			<div class="col-lg-12">
				
				<div class="panel panel-default">

					<div class="panel-heading">View debt payment: <span style="color:firebrick; font-weight:bold;">All suppliers</span></div>
					<div class="panel-body">
                          <?php 
                             //total dept
                       $sqlpp="SELECT *,SUM(dept_amount) AS total_dept, SUM(dept_remain) AS dept_remain,(SUM(dept_amount)-SUM(dept_remain)) AS paid FROM dept";
                            $repp=mysqli_query($con,$sqlpp);
                            $rowpp = mysqli_fetch_array($repp);
                          ?>
                           
                           <?php if ( $_SESSION['role']=='director') {
                           ?>
                        <div class="row">
                            <div class="col-md-12">
                            <div class="col-md-4">
                               <label class="form-control"> Totat Debt :<span style="color:darkblue; float: right;"><?php echo number_format($rowpp['total_dept']); ?></span> </label>
                            </div>
                            <div class="col-md-4">
                                    <label class="form-control"> Total Payment :<span style="color:green; float:right;"><?php echo number_format($rowpp['paid']); ?></span></label>
                            </div>
                                  <div class="col-md-4">
                                    <label class="form-control">Total Debt Remain :<span style="color:firebrick; float:right; font-weight: bold;"><?php echo number_format($rowpp['dept_remain']); ?></span></label>
                            </div>
                            </div>
                        </div>
                    <?php }else{ ?>
                             <div class="row">
                            <div class="col-md-12">
                                  <div class="col-md-12">
                                    <label class="form-control">Total Debt Remain :<span style="color:firebrick; float:right; font-weight: bold;"><?php echo number_format($rowpp['dept_remain']); ?></span></label>
                            </div>
                        </div>
                    </div>
                    <?php }?>

						<div class="col-md-12">
							<div class="table-responsive">
								         <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th>Invoice</th>
                            <th>Supplier</th>
                            <th>Description</th>
                            <th>Deadline</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Debt remain</th>
                            <th>View More</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    <?php
                        $sql2="SELECT *, SUM(p.pay_amount) AS total_subpay,(d.dept_amount-SUM(p.pay_amount)) as total_remain FROM pay as p JOIN dept as d JOIN supplier as s ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id GROUP BY p.dept_id ORDER BY d.dept_remain DESC,p.pay_post_date ASC";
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
                                    <td>".$row['dept_invoice']."</td>
                                     <td>".$row['supplier_name'].','.$row['supplier_company']."</td>
                                    <td>".$row['dept_desc']."</td>
                                    <td>".$row['pay_date']."</td>
                                    <td>".$row['dept_amount']."</td>
                                    <td>".$row['total_subpay']."</td>
                                    <td>".$row['total_remain']."</td>
                                     ";
                                       ?>  
                                    <td>
                              <a style="text-decoration: none;" class="btn btn-xs btn-primary" href="view_payment_detail.php?pid=<?php echo $row['dept_id']; ?>&&st=<?php echo 'all'; ?> "><span class=" fa fa-eye"></span></a>
                                    </td>
                                           <td>
                                    <?php if ($row['dept_remain']=='0') {
                                          ?>
                                         <span class="fa fa-check-square-o"></span>
                                         <?php
                                    }else{
                                     ?>
                                    <a href="pay_dept.php?did=<?php  echo $row['dept_id']; ?>&&as=<?php echo 'pay'; ?>" class="btn btn-xs btn-primary"><span class="fa fa-plus-square"></span></a>
                                  <?php } ?>
                               </td>

                                    </tr>
  
                              <?php
                            }
                            else
                            {

                          echo"<tr class='gradeU'>
                                    <td>".$i."</td>
                                     <td>".$row['dept_invoice']."</td>
                                     <td>".$row['supplier_name'].','.$row['supplier_company']."</td>
                                    <td>".$row['dept_desc']."</td>
                                    <td>".$row['pay_date']."</td>
                                    <td>".$row['dept_amount']."</td>
                                    <td>".$row['total_subpay']."</td>
                                    <td>".$row['total_remain']."</td>
                                     ";
                                       ?>
                                         <td>
                              <a style="text-decoration: none;" class="btn btn-xs btn-primary" href="view_payment_detail.php?pid=<?php echo $row['dept_id']; ?>&&st=<?php echo 'all'; ?> "><span class=" fa fa-eye"></span></a>
                                    </td>
                                    <td>
                                    <?php if ($row['dept_remain']=='0') {
                                          ?>
                                         <span class="fa fa-check-square-o"></span>
                                         <?php
                                    }else{
                                     ?>
                                    <a href="pay_dept.php?did=<?php  echo $row['dept_id']; ?>&&as=<?php echo 'pay'; ?>" class="btn btn-xs btn-primary"><span class="fa fa-plus-square"></span></a>
                                  <?php } ?>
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
    <?php include_once('restrict_resubmition.php');?>

	<?php 
      include_once('tablelinks.php');
	?>
</body>
</html>
<?php }  ?>