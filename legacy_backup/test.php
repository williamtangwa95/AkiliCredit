<?php
        include('includes/dbconnection.php');
         // ******SEND SMS TO PHONE NUMBER******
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

 // call data for pharmacy name
                   $sqlp="SELECT * FROM pharmacy LIMIT 1";
                   $resultp=mysqli_query($con,$sqlp);
                   while ($rowp=mysqli_fetch_assoc($resultp)){
                       $company_name=$rowp['pharmacy_name'];
                       $company_desc=$rowp['pharmacy_description'];
                       $company_phone=$rowp['pharmacy_phone'];
                       $notification_receiver=$rowp['notification_receiver'];
                       $pharmacy_email=$rowp['pharmacy_email'];
                   }
                       //A MESSAGE TO SMS PHONE
                             $sms="<p>Summary of your debt is listed bellow as follows: Total Normal debt is $normal, Total coming debt is $coming, Total overdue debt is $overdue, Total critical overdue debt is $critical. Please you may go to the system to check your debt info in detail. Thank you.<p>";    
         
                        echo $sms                    
?>