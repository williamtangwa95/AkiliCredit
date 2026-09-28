<?php
            //include session and session expired
             include_once'session_check.php';

              include('includes/dbconnection.php');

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
                   $phone_1=$rowdd['supplier_phone'];
                   

                       //A MESSAGE TO EMAIL RECIPIENTS
                        if ($_GET['lpchk']=='Partial'){
                          //if payment not completed
                          $sms="Dear: $company_name,$company_desc.Please receive, payment summary for invoice: <b>$rowdd[dept_invoice] belonging to supplier $rowdd[supplier_company] which has total amount of TSHS ".number_format($rowdd[dept_amount])."and the remaining amount to finish dept is TSHS ".number_format($rowdd[dept_remain])." List of attachment of receipts and invoice is attached on this email from DCM SYSTEM. Thank you.";

                        }else{
                          //if payment completed
                        $sms="Dear: <b>$company_name, $company_desc.Please receive, payment summary for invoice: $rowdd[dept_invoice] belonging to supplier $rowdd[supplier_company] which has total amount of TSHS ".number_format($rowdd[dept_amount])." that dept payment completed successfuly.List of attachment of receipts and invoice is attached on this email from DCM SYSTEM. Thank you."; 
                        }             
              ?>
               <?php
            // SEND AN EMAIL
            // call date send date
         //time zone set
        date_default_timezone_set('Africa/Nairobi');
        //create min date out picker
        $sentdate=date('Y-m-d');
        $senttime=date('H:i:s');
        $messagedate= date('Y-m-d').' '.date('H:i:s');

       $phone = $phone_1;
       $code="+255";
            function like($str, $searchTerm) {
                $searchTerm = strtolower($searchTerm);
                $str = strtolower($str);
                $pos = strpos($str, $searchTerm);
                if ($pos === false)
                    return false;
                else
                    return true;
            }
            $found = like($phone, $code);

            if($found == true){
                $send=preg_replace('/^\+?1|\|1|\D/', '', ($phone));  
            }else{

                //conert number to beem(bongolive) send format
                  // for all numbers start with 255';
                $code2="255";
                function like2($str, $searchTerm) {
                    $searchTerm = strtolower($searchTerm);
                    $str = strtolower($str);
                    $pos = strpos($str, $searchTerm);
                    if ($pos === false)
                        return false;
                    else
                        return true;
                }
                $found2 = like2($phone, $code2); 
                if($found2 == true){
                    //remove 255
                  $send=$phone;
                
                }else{

                     // for all numbers start with 0';
                $code3="0";
                function like3($str, $searchTerm) {
                    $searchTerm = strtolower($searchTerm);
                    $str = strtolower($str);
                    $pos = strpos($str, $searchTerm);
                    if ($pos === false)
                        return false;
                    else
                        return true;
                }
                $found3 = like3($phone, $code3); 
                if($found3 == true){
                 $send=preg_replace('/^0/','255', $phone);
                //remove 255
                   }
                }
            }
   
   //SEND MESSAGE TO PHONE NUMBER
            
  $api_key='f9bb2791ca9dfc7d';
$secret_key = 'NTRmODgyZGFjODk2Yjg1Mzc4YTFhY2M5MjM4YzUzMTkwYzkxMjQ0M2MwZGQ3ZTlmYmYwYTE1YjE5YjEyNWM2Yg==';

$postData = array(
    'source_addr' => 'INFO',
    'encoding'=>0,
    'schedule_time' => '',
    'message' => $sms.' '.$messagedate.'.',
     'recipients' => [array('recipient_id' => '1','dest_addr'=>$send)]
);
    // 'recipients' => [array('recipient_id' => '1','dest_addr'=>'255700000001'),array('recipient_id' => '2','dest_addr'=>'255700000011')]

$Url ='https://apisms.beem.africa/v1/send';

$ch = curl_init($Url);
error_reporting(E_ALL);
ini_set('display_errors', 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt_array($ch, array(
    CURLOPT_POST => TRUE,
    CURLOPT_RETURNTRANSFER => TRUE,
    CURLOPT_HTTPHEADER => array(
        'Authorization:Basic ' . base64_encode("$api_key:$secret_key"),
        'Content-Type: application/json'
    ),
    CURLOPT_POSTFIELDS => json_encode($postData)
));

$response = curl_exec($ch);
if ($response == false){
    // code...
    ?>
            <script type="text/javascript">
                window.location="dashboard.php";
                alert('Sms not sent to supplier.');
            </script>
                <?php
}else{
     ?>
            <script type="text/javascript">
                window.location="dashboard.php";
                alert('Message sent to supplier successfully.');
            </script>
                <?php
}


?>