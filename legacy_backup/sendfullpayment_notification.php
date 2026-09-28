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
                  // $_GET['did']=48;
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
                       // call data for pharmacy name
                   $sqldd="SELECT * FROM supplier as s JOIN dept AS d JOIN pay AS p ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id WHERE d.dept_id='$_GET[did]'";
                   $resultdd=mysqli_query($con,$sqldd);
                   $rowdd=mysqli_fetch_assoc($resultdd);
                   $email_1=$rowdd['supplier_email'];
                   

                       //A MESSAGE TO EMAIL RECIPIENTS
                        if ($_GET['lpchk']=='Partial'){
                          //if payment not completed
                          $smstodirector="
                        <p>Dear : <b>$company_name </b> , $company_desc <br>
                        Please receive, payment summary for invoice: <b>$rowdd[dept_invoice]</b> belonging to supplier <b>$rowdd[supplier_company]</b> which has total amount of <b> TSHS ".number_format($rowdd[dept_amount])."</b> and the remaining amount to finish dept is <b> TSHS ".number_format($rowdd[dept_remain])."</b><br>List of attachment of receipts and invoice is attached on this email from DCM SYSTEM.</p>
                        <p>Thank you.<p>";

                        }else{
                          //if payment completed
                        $smstodirector="
                        <p>Dear : <b>$company_name </b> , $company_desc <br>
                        Please receive, payment summary for invoice: <b>$rowdd[dept_invoice]</b> belonging to supplier <b>$rowdd[supplier_company]</b> which has total amount of <b> TSHS ".number_format($rowdd[dept_amount])."</b> that dept payment completed successfuly.<br>List of attachment of receipts and invoice is attached on this email from DCM SYSTEM.</p>
                        <p>Thank you.<p>"; 
                        }             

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
                    $mail->setFrom('williamtangwa95@gmsil.com','DEPT CONTROL SYSTEM'); 
                    // Sender Email and name
                    $mail->addAddress($notification_receiver); //Add a recipient email 
                    //cc supplier also
                    $mail->AddCC($email_1); 
                 
                    //Content recipient one
                    $mail->isHTML(true);               //Set email format to HTML
                    $mail->Subject = 'PAYMENT SUMMARY FOR INVOICE NUMBER: '.$rowdd['dept_invoice'];   // email subject headings
                    $mail->Body    = $smstodirector; //email message
                    // SEND INVOICE
                    $mail->addAttachment("attachments/".$rowdd['dept_attachment']);
                    // SEND ATTACHMENT DEPENDING ON PAYMENT ATTACHMENTS
                    $attach="SELECT * FROM pay WHERE dept_id='$_GET[did]' ORDER BY pay_post_date ASC";
                    $result_attach=mysqli_query($con,$attach);
                    while ($rowattach=mysqli_fetch_assoc($result_attach)){
                    $mail->addAttachment("attachments/".$rowattach['pay_attachment']);
                    }
                    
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