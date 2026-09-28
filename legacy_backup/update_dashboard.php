
			<div class="col-lg-12">
				<div class="table-responsive">
					    <?php
					    include('includes/dbconnection.php');
		                //time zone set
		                date_default_timezone_set('Africa/Nairobi');
		                // CHEK IF REMEMBER DATE IS CURRENT DATE FOR remain dep>0 update current date after every 5 seconds
						$rdate=date('Y-m-d');
						$sqlr="UPDATE dept SET dept_current_date='$rdate' WHERE dept_remain>0 AND dept_current_date!='$rdate'";
						$queryr=mysqli_query($con,$sqlr);
					

					    //CALLING PAYMENT AND DEPTS SUMMARY
								//Yestreday dept
								$ydate=date('Y-m-d',strtotime("-1 days"));
								$query1=mysqli_query($con,"select sum(dept_amount)  as yesterdaydept from dept where (dept_invoice_date)='$ydate'");
								$result1=mysqli_fetch_array($query1);
								$sum_yesterday_dept=$result1['yesterdaydept'];

								// Yesterday pay
								$ydate=date('Y-m-d',strtotime("-1 days"));
								$query1p=mysqli_query($con,"select sum(pay_amount)  as yesterdaypay from pay where (pay_date)='$ydate'");
								$result1p=mysqli_fetch_array($query1p);
								$sum_yesterday_payment=$result1p['yesterdaypay'];
                
                					//Today dept
								$tddate=date('Y-m-d');
								$query1t=mysqli_query($con,"select sum(dept_amount)  as todaydept from dept where (dept_invoice_date)='$tddate'");
								$result1t=mysqli_fetch_array($query1t);
								$sum_today_dept=$result1t['todaydept'];

								// Today pay
								$tpdate=date('Y-m-d');
								$query1tp=mysqli_query($con,"select sum(pay_amount)  as todaypay from pay where (pay_date)='$tpdate'");
								$result1tp=mysqli_fetch_array($query1tp);
								$sum_today_payment=$result1tp['todaypay'];

								  //Last 7 day's dept
								$d7date=date('Y-m-d',strtotime("-1 week"));
								$crrntdte=date("Y-m-d");
								$query7d=mysqli_query($con,"select sum(dept_amount)  as todaydept from dept where ((dept_invoice_date) between '$d7date' and '$crrntdte')");
								$result7d=mysqli_fetch_array($query7d);
								$sum_7day_dept=$result7d['todaydept'];
            
								// Last 7 day's payment
								$p7date=date('Y-m-d',strtotime("-1 week"));
								$crrntdte=date("Y-m-d");
								$queryp7=mysqli_query($con,"select sum(pay_amount)  as todaypay from pay where ((pay_date) between '$p7date' and '$crrntdte')");
								$resultp7=mysqli_fetch_array($queryp7);
								$sum_7day_payment=$resultp7['todaypay'];

                			  //Last 30 day's dept
								$d30date=date('Y-m-d',strtotime("-1 month"));
								$crrntdte=date("Y-m-d");
								$query30d=mysqli_query($con,"select sum(dept_amount)  as todaydept from dept where ((dept_invoice_date) between '$d7date' and '$crrntdte')");
								$result30d=mysqli_fetch_array($query30d);
								$sum_30day_dept=$result30d['todaydept'];
            
								// Last 30 day's payment
								$p30date=date('Y-m-d',strtotime("-1 month"));
								$crrntdte=date("Y-m-d");
								$queryp30=mysqli_query($con,"select sum(pay_amount)  as todaypay from pay where ((pay_date) between '$p7date' and '$crrntdte')");
								$resultp30=mysqli_fetch_array($queryp30);
								$sum_30day_payment=$resultp30['todaypay'];

								  //Current year dept
								$dydate=date('Y');
								$querydy=mysqli_query($con,"select sum(dept_amount)  as todaydept from dept where year(dept_invoice_date)='$dydate'");
								$resultdy=mysqli_fetch_array($querydy);
								$sum_year_dept=$resultdy['todaydept'];
    
								// Current year paymenty
								$pydate=date('Y');
								$querypy=mysqli_query($con,"select sum(pay_amount)  as todaypay from pay where year(pay_date)='$pydate'");
								$resultpy=mysqli_fetch_array($querypy);
								$sum_year_payment=$resultpy['todaypay'];

								//Total system dept
							$querytotald=mysqli_query($con,"select sum(dept_amount)  as todaydept from dept");
								$resulttotald=mysqli_fetch_array($querytotald);
								$total_dept=$resulttotald['todaydept'];
    
								// Total payments
							$querytotalp=mysqli_query($con,"select sum(pay_amount)  as todaypay from pay");
								$resulttotalp=mysqli_fetch_array($querytotalp);
								$total_payment=$resulttotalp['todaypay'];


								?>
							<table class="table table-hover table-border table-bordered ">
								<thead><th colspan="4" style="text-align:center;">DEBT AND PAYMENT SUMMARY</th></thead>
								<tbody>
									<tr>
										<th>Description</th><th>DEBT</th><th>PAYMENT</th>
									</tr>
									
									<tr>
										<th>Today</th><td><?php echo number_format($sum_today_dept); ?></td><td><?php echo number_format($sum_today_payment); ?></td>
									</tr>
									<tr>
										<th>Yesterday</th>
										<td><?php echo number_format($sum_yesterday_dept); ?></td>
										<td><?php echo number_format($sum_yesterday_payment); ?></td>
									</tr>
					
									<tr>
										<th>Last 7 day's</th><td><?php echo number_format($sum_7day_dept); ?></td><td><?php echo number_format($sum_7day_payment); ?></td>
									</tr>
										<tr>
										<th>Last 30 day's</th><td><?php echo number_format($sum_30day_dept); ?></td><td><?php echo number_format($sum_30day_payment); ?></td>
									</tr>
									<tr>
										<th>Current year</th><td><?php echo number_format($sum_year_dept); ?></td><td><?php echo number_format($sum_year_payment); ?></td>
									</tr>
									<tr>
										<th>Total </th><td><b><?php echo number_format($total_dept); ?></b></td><td><b><?php echo number_format($total_payment); ?></b></td>
									</tr>
									<!-- <tr><th>RANDOM TEST:</th><td><?php //echo rand(1000,9999); ?></td></tr> -->
								</tbody>
							</table>
						</div>
			</div>
			