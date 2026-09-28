<?php
  //include session and session expired
  include_once'session_check.php';
  
error_reporting(0);
include('includes/dbconnection.php');
//calling remaining dept to be paid
$data_points2 = array();
$query2="SELECT *,SUM(d.dept_remain) AS salia FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id  GROUP BY d.supplier_id HAVING salia>0 ORDER BY salia desc ";
$result2 = mysqli_query($con , $query2);
while ($row2 = mysqli_fetch_array($result2)){
$point2 = array("label" => $row2['supplier_company'] , "y" => $row2['salia']);
array_push($data_points2, $point2);
}
if (strlen($_SESSION['detsuid']==0)) {
  header('location:logout.php');
  } else{

  

  ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1" >
	<?php include_once 'includes/title.php';?>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<?php include_once 'headimage.php'; ?>
	<!-- refresh dshboard div -->
  <script src="tables/jquery.min.js"></script>
  <style type="text/css">
    	#box1,#box2,#box3,#box4{
   		 padding: 2%; 
   		 color: white;
   		 font-weight: bold;
   		 border-radius: 5px;
   		 cursor: pointer;
   		 box-shadow: 3px 2px black;
   	/*	 font-size: 14px;*/
   	}
  </style>
      <!-- graph for tranding service and product -->
        <script>
           window.onload = function() {

           var chart2 = new CanvasJS.Chart("chartContainer2", {
             //Lbeling  Axis
            axisX:{
              title: "Suppliers",
              gridThickness: 0,
              tickLength:10
            },

               //Labeling Y axix
             axisY:{
              title: "Amount",
              gridThickness: 1,
              tickLength:10
            },

           animationEnabled: true,
           title: {
           text: "DEBT REMAIN AGAINST SUPPLIER."
           },
           subtitles: [{
            text: "<?php echo 'debt remain and supplier.';?>"
            }],
           data: [{
           // type: "line",
           // type: "pie",
           type: "column",
          // type: "doughnut",
           //<!---delete percent--->
           yValueFormatString: "#",
           yValueFormatString: "#,##0.00\"\"",
             // indexLabel: "{label} ({y})",
           dataPoints: <?php echo json_encode($data_points2, JSON_NUMERIC_CHECK
          ); ?>
           }]
           });
           chart2.render();

            }
        </script>
   <style type="text/css">
     .canvasjs-chart-credit
          {
              display: none !important;
          }
   </style>
</head>
<body>
	
	<?php include_once('includes/header.php');?>
	<?php include_once('includes/sidebar.php');?>
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<div class="col-md-12">
			<ol class="breadcrumb" style="background-color: rgb(0, 80, 120);">
				<li><a href="#">
					<em class="fa fa-dashboard"></em>
				</a></li>
				<li class="active" style="color:white;">Dashboard</li>
			</ol>
		  </div>
		</div><!--/.row-->
		
		<div class="panel panel-default">
			<!-- <hr> -->

					<div class="panel-body"><div class="panel panel-default">
					<div class="panel-heading h2" style="font-family: Cooper Black;">Current debt status</div>
					<div class="panel-body">
						
		<!-- //notification summary -->
		    <div class="row" id="dashboard_refresh2">

		         <?php include_once'update_dashboard_overdue.php'; ?>
			</div>
			<hr>
		<br>
     
     <?php if ($_SESSION['role'] == 'director') {
     	// code...
     ?>
		<!-- dept summary -->
		<div class="row" >
			<div class="col-md-6">
				<div id="chartContainer2" style="height: 320px; width: 100%;"></div>
			</div>
       <!-- This div will be refreshed every 5 seconds -->
        <div class="col-md-6" id="dashboard_refresh">
        	<?php include 'update_dashboard.php'; ?>
        </div>
		</div>
				<?php  }else{ ?>
		<div class="row" >
			<div class="col-md-12">
				<div id="chartContainer2" style="height: 320px; width: 100%;"></div>
			</div>
		</div>

				<?php } ?>


		<div class="row">
			<div class="col-md-12">
				<p style="font-family: Cooper Black;">Send debt current summary to system register mail.</p>
				<?php
				// check if there is internet to allow send email
				if(!$sock = @fsockopen('www.google.com', 80))
				{
				   ?>
				   <a href="#offlineemail" type="button" class="btn btn-sm btn-primary" onclick= "alert('You cannot send an email because there is no internet.')";><span class="fa fa-paper-plane"></span> Email </a>&nbsp;<a href="#offlinesms" type="button" class="btn btn-sm btn-primary" onclick= "alert('You cannot send an SMS because there is no internet.')";><span class="fa fa-envelope"></span> SMS </a>
				<?php
				}else{
				?>
				   <a href="email_notification.php" class="btn btn-sm btn-primary"><span class="fa fa-paper-plane"></span> Email </a>&nbsp; <a href="sms_notification.php" class="btn btn-sm btn-primary"><span class="fa fa-envelope"></span> SMS </a>
				<?php
				}
				?>
			</div>
		</div>
</div>
</div>
</div>
		</div><!--/.row-->

		
		<!--/.row-->
	</div>	<!--/.main-->
		  <?php include_once 'footer.php';?>
	<?php include_once('includes/footer.php');?>
	<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/chart.min.js"></script>
	<script src="js/chart-data.js"></script>
	<script src="js/easypiechart.js"></script>
	<script src="js/easypiechart-data.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/custom.js"></script>

     </script>
	    <!-- Script to refresh the div content -->
    <script>
        $(document).ready(function() {
            // Function to refresh the div content
            function refreshDiv() {
                $('#dashboard_refresh').load('update_dashboard.php');
            }

            // Refresh the div every 5 seconds
            setInterval(refreshDiv, 15000);
        });

            $(document).ready(function() {
            // Function to refresh the div content
            function refreshDiv() {
                $('#dashboard_refresh2').load('update_dashboard_overdue.php');
            }

            // Refresh the div every 5 seconds
            setInterval(refreshDiv, 15000);
        });
    </script>
	<script src="canvasjs/canvasjs.min.js"></script>	
</body>
</html>
<?php } ?>