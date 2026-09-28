	       <div class="col-md-12">
              <?php
              include('includes/dbconnection.php');

               //normal
              $sqlnormal="SELECT dept_id,DATEDIFF(dept_deadline,dept_invoice_date) AS tday,DATEDIFF(dept_deadline,dept_current_date) AS rday,((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100) AS percentage  FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<=100 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)>=50";
                $resultnormal=mysqli_query($con,$sqlnormal);
                $normal=mysqli_num_rows($resultnormal);

                //coming
               $sqlcoming="SELECT dept_id,DATEDIFF(dept_deadline,dept_invoice_date) AS tday,DATEDIFF(dept_deadline,dept_current_date) AS rday,((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100) AS percentage  FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<50 AND  ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)>25";
              $resultcoming=mysqli_query($con,$sqlcoming);
              $coming=mysqli_num_rows($resultcoming);

                 //overdue 
              $sqloverdue="SELECT dept_id,DATEDIFF(dept_deadline,dept_invoice_date) AS tday,DATEDIFF(dept_deadline,dept_current_date) AS rday,((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100) AS percentage  FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)>0 AND  ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<=25";
              $resultoverdue=mysqli_query($con,$sqloverdue);
              $overdue=mysqli_num_rows($resultoverdue);

               //critical
                $sqlcritical="SELECT dept_id,DATEDIFF(dept_deadline,dept_invoice_date) AS tday,DATEDIFF(dept_deadline,dept_current_date) AS rday,((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100) AS percentage  FROM `dept` WHERE dept_remain>0 AND ((DATEDIFF(dept_deadline,dept_current_date)/DATEDIFF(dept_deadline,dept_invoice_date))*100)<=0";
              $resultcritical=mysqli_query($con,$sqlcritical);
              $critical=mysqli_num_rows($resultcritical);
		       ?>
      
				<a href="overdue_dept_management.php ?id=<?php echo'Normal'; ?>" style="text-decoration:none;" title="The Debt payment period is between 100% and 50%"><div class="col-md-2"  style="background-color: green; color: white; text-align: center; font-size: 16px;" id="box1"><span class="fa fa-battery-4"></span><br>Normal<span><br><?php echo $normal; ?></span></div></a><div class="col-md-1"></div>
				
        <a href="overdue_dept_management.php ?id=<?php echo'Coming overdue'; ?> " style="text-decoration:none;" title="The Debt payment period is between 50% and 25%"><div class="col-md-2" style="background-color: #4682B4;  color: white; text-align: center; font-size: 16px" id="box2" ><span class="fa fa-battery-3"></span><br>Coming<span><br><?php echo $coming; ?></span></div></a><div class="col-md-1"></div>

				<a href="overdue_dept_management.php ?id=<?php echo'Overdue'; ?>" style="text-decoration:none;" title="The Debt payment period is between 25% and 0%"><div class="col-md-2" style="background-color: orange; text-align:center; font-size: 16px" id="box3"><span class="fa fa-battery-2"></span><br>Overdue<span><br><?php echo $overdue; ?></span></div></a><div class="col-md-1"></div>

				<a href="overdue_dept_management.php ?id=<?php echo'Critical overdue'; ?>" title="The Debt payment period is less than 0%" style="text-decoration:none;"><div class="col-md-2" style="background-color: #dd4814; text-align:center; font-size: 16px" id="box4"><span class="fa fa-battery-empty"></span><br>Critical<span><br><?php echo $critical; ?></span></div></a>
			   </div>
        <?php //include_once'email_notification.php'; ?>