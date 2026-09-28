  <?php  
//include session and session expired
include_once'session_check.php';

error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

//code deletion
if(isset($_POST['delete'])){
$uid=$_POST['uid'];
$query=mysqli_query($con,"DELETE FROM supplier WHERE supplier_id='$uid'");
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
                    <em class="fa fa-users"></em>
                </a></li>
                <li class="active" style="color:white;">Registered suppliers</li>
            </ol>
          </div>
        </div><!--/.row-->  
		
		<div class="row">
			<div class="col-lg-12">
			
				<div class="panel panel-default">

					<div class="panel-heading">Supplier list<span style="float: right;"><a href="download_suppliers.php" class="btn btn-sm btn-primary"><span class="fa fa-print"></span> Download supplier list </a></span></div>
					<div class="panel-body">
						<div class="col-md-12">
							<div class="table-responsive">
						 <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Supplier</th>
                                    <th>Company</th>
                                    <th>Description</th>
                                    <th>Address</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>TIN</th>
                                    <th>Reg Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                        
                    <?php
                        include('includes/dbconnection.php');
                        $sql2="SELECT * FROM supplier ORDER BY supplier_regdate DESC";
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
                                    <td>".$row['supplier_name']."</td>
                                    <td>".$row['supplier_company']."</td>
                                    <td>".$row['supplier_companydesc']."</td>
                                    <td>".$row['supplier_address']."</td>
                                     <td>".$row['supplier_phone']."</td>
                                    <td>".$row['supplier_email']."</td>
                                    <td>".$row['supplier_tin']."</td>
                                    <td>".$row['supplier_regdate']."</td>
                                    <td>".$row['supplier_status']."</td>
                                     ";
                                       ?>
                                <td>   
	                                <a href="supplier_edit.php?sid=<?php  echo $row['supplier_id']; ?> " class="btn btn-xs btn-primary"><span class="fa fa-edit"></span> Edit </a>
                               </td>
                                <td>
                                    <?PHP 
                                    $sqlss="SELECT * FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id  WHERE s.supplier_id='$row[supplier_id]'";
                                       $resultss=mysqli_query($con,$sqlss);
                                       $countss=mysqli_num_rows($resultss);
                                      if ($countss>=1) {
                                          ?>
                                         <form method="POST" action="">
                                            <button class="btn btn-xs btn-danger" type="submit" name="delete" disabled><span class="fa fa-trash"></span> Delete </button>
                                         </form> 
                                          <?php
                                      }else{
                                    ?>
                               <form method="POST" action="">
                                        <input class="form-control hidden" type="text" name="uid" value="<?php echo $row['supplier_id']; ?>">
                                        <button class="btn btn-xs btn-danger" type="submit" name="delete"  onclick ="return confirm('Are you sure yo want to delete supplier, <?php echo $row['supplier_company']; ?>.')"><span class="fa fa-trash"></span> Delete </button>
                                    </form>
                                <?php }?>
                                </td>
                               </tr>
  
                              <?php
                            }
                            else
                            {
                                     echo"<tr class='gradeC'>
                                 <td>".$i."</td>
                                    <td>".$row['supplier_name']."</td>
                                    <td>".$row['supplier_company']."</td>
                                    <td>".$row['supplier_companydesc']."</td>
                                    <td>".$row['supplier_address']."</td>
                                    <td>".$row['supplier_phone']."</td>
                                    <td>".$row['supplier_email']."</td>
                                    <td>".$row['supplier_tin']."</td>
                                    <td>".$row['supplier_regdate']."</td>
                                    <td>".$row['supplier_status']."</td>

                                    ";
                                       ?>
                                      <td>   
                                            <a href="supplier_edit.php?sid=<?php  echo $row['supplier_id']; ?> " class="btn btn-xs btn-primary"><span class="fa fa-edit"></span> Edit </a>
                                       </td>
                                     <td>
                                    <?PHP 
                                    $sqlss="SELECT * FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id  WHERE s.supplier_id='$row[supplier_id]'";
                                       $resultss=mysqli_query($con,$sqlss);
                                       $countss=mysqli_num_rows($resultss);
                                      if ($countss>=1) {
                                          ?>
                                         <form method="POST" action="">
                                            <button class="btn btn-xs btn-danger" type="submit" name="delete" disabled><span class="fa fa-trash"></span> Delete </button>
                                         </form> 
                                          <?php
                                      }else{
                                    ?>
                               <form method="POST" action="">
                                        <input class="form-control hidden" type="text" name="uid" value="<?php echo $row['supplier_id']; ?>">
                                        <button class="btn btn-xs btn-danger" type="submit" name="delete"  onclick ="return confirm('Are you sure yo want to delete supplier, <?php echo $row['supplier_company']; ?>.')"><span class="fa fa-trash"></span> Delete </button>
                                    </form>
                                <?php }?>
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