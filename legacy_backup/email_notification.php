<?php
            //include session and session expired
            include_once'session_check.php';

            include('includes/dbconnection.php');
            // ***************EMAIL CONFIGURATIONS*******************
              //Import PHPMailer classes into the global namespace
            //These must be at the top of your script, not inside a function
            use PHPMailer\PHPMailer\PHPMailer;
            use PHPMailer\PHPMailer\Exception;
             
            //required files
            require 'phpmailer/src/Exception.php';
            require 'phpmailer/src/PHPMailer.php';
            require 'phpmailer/src/SMTP.php';
             
            //Create an instance; passing `true` enables exceptions

            // ***************EMAIL CONFIGURATIONS END*******************

                       // ***************************
             // *******SEND AN EMAIL TO DEPT CONTROL SYSTEM FOR FUTHER FOLLOW UP******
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
                       //A MESSAGE TO MESSINA EMAIL
                        $smstodirector="
                        <p>Dear : $company_name <br><b>Summary of your debt is listed bellow as follows.</b><br>
                        $company_desc<br></p>
                        <table style='border: 1px inset black; border-collapse: collapse; border-spacing: 0;'>
                          <thead><th style =' border: 1px inset black;'>Normal</th><th style =' border: 1px inset black;'>Coming</th><th style =' border: 1px inset black;'>Overdue</th><th style =' border: 1px inset black;'>Critical</th></thead>
                          <tbody><tr style =' border: 1px inset black;'><td style =' border: 1px inset black;'>$normal</td><td style =' border: 1px inset black;'>$coming</td><td style =' border: 1px inset black;'>$overdue</td><td style =' border: 1px inset black;'>$critical</td></tr></tbody>
                        </table>
                        <p>Please you may go to the system to check your debt info in detail.<br>
                        Thank you.<p>";              

                    $mail = new PHPMailer(true);
 
                    //Server settings
                    $mail->isSMTP();                         //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';    //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;             //Enable SMTP authentication
                    $mail->Username   = 'williamtangwa95@gmail.com';   //SMTP write your email
                    $mail->Password   = 'rfykhhgeixypqzdk'; //SMTP password
                    $mail->SMTPSecure = 'ssl';       //Enable implicit SSL encryption
                    $mail->Port       = 465;                                    
                      
                    //RECIPIENT MESSINA EMAIL
                    //Recipients one
                    $mail->setFrom('williamtangwa95@gmail.com','DEBT CONTROL SYSTEM'); 
                    $mail->addAddress($notification_receiver); //Add a recipient email  
                 
                    //Content recipient one
                    $mail->isHTML(true);               //Set email format to HTML
                    $mail->Subject = 'DEPT NOTIFICATION FROM DCS For '.$company_name;   // email subject headings
                    $mail->Body    = $smstodirector; //email message

                    //send to recipirnt one
                    $mail->send();
    
                      if ($mail == false){
                          ?>
                        <script type="text/javascript">
                          window.location="dashboard.php";
                          alert('Your offline, No email will be sent!');
                        </script>
                          <?php
                      }else{
                         ?>
                          <script type="text/javascript">
                            window.location="dashboard.php";
                            alert('Email sent successfully!');
                        </script>
                          <?php
                      }                     
                 // *******END SEND AN EMAIL TO MESSINA STAFF AND GUEST********
?>