<?php
            //include session and session expired
            include_once'session_check.php';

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
              $sms="Dear $company_name, Summary of your debt is listed bellow as follows: Total Normal debt is $normal, Total coming debt is $coming, Total overdue debt is $overdue, Total critical overdue debt is $critical. Please you may go to the system to check your debt info in detail. Thank you.";     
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

       $phone =$company_phone;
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
 // echo $send.$sender.$receiver.$message.$messagedate;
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
                alert('Sms not sent.');
            </script>
                <?php
}else{
     ?>
            <script type="text/javascript">
                window.location="dashboard.php";
                alert('Message sent successfully.');
            </script>
                <?php
}


?>