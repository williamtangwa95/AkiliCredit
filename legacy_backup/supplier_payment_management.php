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
                    <em class="fa fa-money"></em>
                </a></li>
                <li class="active" style="color:white;">Supplier payment management</li>
            </ol>
          </div>
        </div><!--/.row-->  
        
        
                
        
        <div class="row">
            <div class="col-lg-12">
            
                
                
                <div class="panel panel-default">

                    <div class="panel-heading">Supplier payment list</div>
                    <div class="panel-body">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                         <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Description</th>
                            <th>Account</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Payment Trace</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    <?php
                        include('includes/dbconnection.php');
                        $sql2="SELECT * FROM supplier ORDER BY supplier_name DESC";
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
                                    <td>".$row['supplier_name'].','.$row['supplier_company']."</td>
                                    <td>".$row['supplier_address']."</td>
                                    <td>".$row['supplier_companydesc']."</td>
                                    <td>".$row['supplier_account']."</td>
                                    <td>".$row['supplier_phone']."</td>
                                    <td>".$row['supplier_email']."</td>
                                    <td>".$row['supplier_status']."</td>
                                     ";
                                       ?>
                               <td>
                                                      <?php
                            $sql="SELECT SUM(p.pay_amount) AS payment FROM pay as p JOIN dept as d JOIN supplier as s ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id WHERE s.supplier_id='$row[supplier_id]' GROUP BY d.supplier_id";
                               $result=mysqli_query($con,$sql);
                                $count=mysqli_num_rows($result);
                               while ($row3=mysqli_fetch_assoc($result)){
                                   $payment = $row3['payment'];
                                  }                               

                                     if ($count <= 0) {
                                         echo "<p><b>No payment.</b></p>";
                                    }else{
                                        echo "<p><b>".$payment."</b></p>";
                                    }
                              ?>
                               </td>
                                <td>
                                  <a style="text-decoration: none;" class="btn btn-xs btn-info" href="individual_supplier_payment_list.php?sid=<?php echo $row['supplier_id']; ?>"><span class="fa fa-eye"></span></a>
                                </td>
                               </tr>
  
                              <?php
                            }
                            else
                            {
                                echo"<tr class='gradeU'>
                                    <td>".$i."</td>
                                    <td>".$row['supplier_name'].','.$row['supplier_company']."</td>
                                    <td>".$row['supplier_address']."</td>
                                    <td>".$row['supplier_companydesc']."</td>
                                    <td>".$row['supplier_account']."</td>
                                    <td>".$row['supplier_phone']."</td>
                                    <td>".$row['supplier_email']."</td>
                                    <td>".$row['supplier_status']."</td>
                                     ";
                                       ?>
                               <td>
                                    <?php
                            $sql="SELECT SUM(p.pay_amount) AS payment FROM pay as p JOIN dept as d JOIN supplier as s ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id WHERE s.supplier_id='$row[supplier_id]' GROUP BY d.supplier_id";
                               $result=mysqli_query($con,$sql);
                               $count=mysqli_num_rows($result);
                               while ($row3=mysqli_fetch_assoc($result)){
                                   $payment = $row3['payment'];
                                  }                               

                                     if ($count <= 0) {
                                         echo "<p><b>No payment.</b></p>";
                                    }else{
                                        echo "<p><b>".$payment."</b></p>";
                                    }
                              ?>
                               </td>
                                <td>
                                  <a style="text-decoration: none;" class="btn btn-xs btn-info" href="individual_supplier_payment_list.php?sid=<?php echo $row['supplier_id']; ?>"><span class="fa fa-eye"></span></a>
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