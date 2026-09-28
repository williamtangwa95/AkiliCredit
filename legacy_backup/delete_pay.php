<?php
  //include session and session expired
   include_once'session_check.php';
   
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_GET['pid'])){
$pid=$_GET['pid'];
$did=$_GET['did'];

//calling dept value
 $sql="SELECT * FROM dept as d JOIN pay AS p ON p.dept_id=d.dept_id WHERE d.dept_id='$_GET[did]' AND p.pay_id='$_GET[pid]'";
     $result=mysqli_query($con,$sql);
     $rowpd=mysqli_fetch_assoc($result);
     // add dept pay
     $dr=$rowpd['dept_remain'];
     $da=$rowpd['dept_amount'];
     $pa=$rowpd['pay_amount'];

     // update remain after delete
     $ur=$dr+$pa;
   $queryur=mysqli_query($con,"UPDATE dept SET dept_remain='$ur'  where dept_id='$did'");
   $querydl=mysqli_query($con,"DELETE FROM pay WHERE pay_id='$pid'");
if($queryur==true && $querydl==true){
?>
<script type="text/javascript">
	window.location="dept_management.php";
	// alert('Payment deleted succesfully.');
</script>
<?php
} else {
?>
<script type="text/javascript">
	window.location="paydept_management.php";
	// alert('Payment delete failed.');
</script>
<?php
    }
}

?>