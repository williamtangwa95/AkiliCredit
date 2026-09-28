  <?php  
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

//code deletion
if(isset($_GET['delid']))
{
$rowid=intval($_GET['delid']);
$query=mysqli_query($con,"delete from tblexpense where ID='$rowid'");
if($query){
echo "<script>alert('Record successfully deleted');</script>";
echo "<script>window.location.href='manage-expense.php'</script>";
} else {
echo "<script>alert('Something went wrong. Please try again');</script>";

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
                <li class="active" style="color:white;"><?PHP echo $_GET['id']; ?> Debt Management</li>
            </ol>
          </div>
        </div><!--/.row-->  
		
		<div class="row">
			<div class="col-lg-12">			
				<div class="panel panel-default">
					<div class="panel-body">
                        <div class="panel-heading"><span style="font-weight: bold;"><?PHP echo $_GET['id']; ?> Debt Management</span><span style="float:right;"><a href="dashboard.php" class="btn btn-sm btn-danger "><span class="fa fa-chevron-circle-left"></span> Back </a></span></div>
						<div class="col-md-12">
							<div class="table-responsive">
								         <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th>Supplier</th>
                            <th>Invoice#</th>
                            <th>Description</th>
                            <th>Invoice date</th>
                            <th>Deadline</th>
                            <?php
                            if ($_GET['id']=='Critical overdue') {
                            ?>
                            <th style="color:firebrick;">Exceeded days</th>
                             <?php }else{
                            ?>
                            <th>Remain days</th>
                            <?php
                              } ?>
                            <th>Debt Total Amount</th>
                            <th>Debt remain Amount</th>
                            <th>Attachment</th>
                            <th>Payment</th>
                            <th>Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $_GET['id']; ?>
                    <?php
                        include('includes/dbconnection.php');
                        //critica overdue sql
                        if ($_GET['id']=='Critical overdue') {
                            $sql2="SELECT *,DATEDIFF(d.dept_deadline,d.dept_current_date) AS rday FROM dept AS d JOIN supplier AS s ON s.supplier_id=d.supplier_id WHERE d.dept_id IN (SELECT dept_id FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<=0)";

                            //overdue sql
                        }else if ($_GET['id']=='Overdue') {
                             $sql2="SELECT *,DATEDIFF(d.dept_deadline,d.dept_current_date) AS rday FROM dept AS d JOIN supplier AS s ON s.supplier_id=d.supplier_id WHERE d.dept_id IN (SELECT dept_id FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)>0 AND  ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<=25)";

                             //normal overdue
                        }else if ($_GET['id']=='Normal') {
                            $sql2="SELECT *,DATEDIFF(d.dept_deadline,d.dept_current_date) AS rday FROM dept AS d JOIN supplier AS s ON s.supplier_id=d.supplier_id WHERE d.dept_id IN (SELECT dept_id FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<=100 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)>=50)";

                            //coming
                        }else if($_GET['id']=='Coming overdue'){
                        $sql2="SELECT *,DATEDIFF(d.dept_deadline,d.dept_current_date) AS rday FROM dept AS d JOIN supplier AS s ON s.supplier_id=d.supplier_id WHERE d.dept_id IN (SELECT dept_id  FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<50 AND  ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)>25)";
                          }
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
                                    <td><span style='color:red'; font-weight:bold;>".$row['rday']."</span></td>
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
	                                <a href="pay_dept.php?did=<?php  echo $row['dept_id']; ?> & dn=<?php  echo $row['supplier_name'].' , '.$row['supplier_company']; ?> & rid=<?php echo ($row['dept_remain']); ?> & dsc=<?php echo ($row['dept_desc']); ?> & as=<?php echo 'all'; ?>" class="btn btn-xs btn-primary"><span class="fa fa-plus-square"></span></a>
	                              <?php } ?>
                               </td>
                                <td>
	                              <a style="text-decoration: none;" class="btn btn-xs btn-info" href="download.php?nama=<?php echo $row['dept_attachment']; ?>"><span class="fa fa-download"></span></a>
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
                                    <td><span style='color:red'; font-weight:bold;>".$row['rday']."</span></td>
                                    <td>".$row['dept_amount']."</td>
                                    <td>".$row['dept_remain']."</td>";
                                       ?>
                                       <td>   
                               <a style="text-decoration: none;" href="attachments/<?php echo $row['dept_attachment']; ?>" class="btn btn-xs btn-primary"><span class="fa fa-eye"></span></a>&nbsp;
                              
                               </td>
                                       
                                 <td>
                                 	<?php if ($row['dept_remain']=='0') {
                                         ?>
                                         <span class="fa fa-check-square-o"></span>
                                         <?php
                                 	}else{
                                 	 ?>
	                                <a href="pay_dept.php?did=<?php  echo $row['dept_id']; ?> & dn=<?php  echo $row['supplier_name'].' , '.$row['supplier_company']; ?> & rid=<?php echo ($row['dept_remain']); ?>  & dsc=<?php echo ($row['dept_desc']); ?> & as=<?php echo 'all'; ?>" class="btn btn-xs btn-primary"><span class="fa fa-plus-square"></span></a>
	                              <?php } ?>
                                 </td>

                                    <td>
	                              <a style="text-decoration: none;" class="btn btn-xs btn-info" href="download.php?nama=<?php echo $row['dept_attachment']; ?>"><span class="fa fa-download"></span></a>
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
			<?php include_once('includes/footer.php');
			?>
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