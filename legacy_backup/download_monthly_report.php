<?php
  //include session and session expired
   include_once'session_check.php';
   
include('includes/dbconnection.php');

 if (isset($_POST['download'])) {
     // if downloa button clicked

// Include the TCPDF library
require_once('tcpdf/tcpdf.php');

include('includes/dbconnection.php');

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('dtc system');
$pdf->SetTitle('dtc pdf report');
$pdf->SetSubject('dtc pdf report');
// $pdf->SetKeywords('TCPDF, PDF, database, PHP');

//Data from form
$report_type = mysqli_escape_string($con ,$_POST['report_type']);
$report_year = mysqli_escape_string($con ,$_POST['year']);
$report_month = mysqli_escape_string($con ,$_POST['month']);

 //calling time and date according to nairobi time zone
  date_default_timezone_set('Africa/Nairobi');
  $posted_date=date('Y-m-d');
  $time=date('H:i:s');

//calling data pharmacy
$sqlp ="SELECT * FROM pharmacy ORDER BY pharmacy_id DESC LIMIT 1"; 
$queryp = mysqli_query($con, $sqlp) or die (mysqli_error($con));  
$rowp = mysqli_fetch_array($queryp);

//call company name
$sqlsp ="SELECT * FROM supplier WHERE supplier_id='$_POST[supplier_id]'"; 
$querysp = mysqli_query($con, $sqlsp);  
$rowsp = mysqli_fetch_array($querysp);

// call company name to display on report
 if ($_POST['supplier_id']=='allsuppliers') {
         $sname='All suppliers';
 }else{
      $sname=$rowsp['supplier_company'];
 }

//switch for checking month
switch ($report_month) {
    case '1':
        $monthname='January';
        break;
        case '2':
         $monthname='February';
        break;
        case '3':
         $monthname='March';
        break;
          case '4':
         $monthname='April';
        break;
        case '5':
         $monthname='May';
        break;
        case '6':
         $monthname='June';
        break;
         case '7':
         $monthname='July';
        break;
         case '8':
         $monthname='August';
        break;
        case '9':
         $monthname='September';
        break;
         case '10':
         $monthname='October';
        break;
         case '11':
         $monthname='November';
        break;
          case '12':
         $monthname='December';
        break;
        default:
        // code...
        break;
}



// Set default header data
// $PDF_HEADER_LOGO="medlife.jpeg";
$PDF_HEADER_LOGO_WIDTH='45';
$PDF_HEADER_TITLE=$report_type.' '.$sname.', '.$monthname.' '.$report_year.'.';
$PDF_HEADER_STRING=$rowp['pharmacy_name'].','.$rowp['pharmacy_description']." \n"."Phone: ".$rowp['pharmacy_phone']." Email:".$rowp['pharmacy_email']."\n".$rowp['pharmacy_address'].'.';



$pdf->SetHeaderData(PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE.'', $PDF_HEADER_STRING);

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

//MAKE DECISION IF PAYMENT REPORT OR DEPT REPORT
  if ($report_type=='Payment Report') {
      // execute after payment
     // execute for dept
// ------------------------PAYMENT REPORT START---------------------------------

// Add a page
$pdf->AddPage();

function fetch_data()
{
$output = '';  
include('includes/dbconnection.php');
        // Colors, line width and bold font
        //CALL DEPT ACCORDING TO YEAR
// call company name to display on report
 if ($_POST['supplier_id']=='allsuppliers') {
        $sql ="SELECT *, YEAR(p.pay_date),MONTH(p.pay_date) FROM supplier AS s JOIN dept AS d JOIN pay AS p ON s.supplier_id=d.supplier_id AND p.dept_id=d.dept_id WHERE YEAR(p.pay_date)='$_POST[year]' AND MONTH(p.pay_date)='$_POST[month]' ORDER BY p.pay_post_date ASC";
    }else{
           $sql ="SELECT *, YEAR(p.pay_date),MONTH(p.pay_date) FROM supplier AS s JOIN dept AS d JOIN pay AS p ON s.supplier_id=d.supplier_id AND p.dept_id=d.dept_id WHERE YEAR(p.pay_date)='$_POST[year]' AND MONTH(p.pay_date)='$_POST[month]' AND s.supplier_id='$_POST[supplier_id]' ORDER BY p.pay_post_date ASC";
    }

        $query = mysqli_query($con, $sql) or die (mysqli_error($con));  
        $countq=mysqli_num_rows($query);
        $i=1;
         if ($countq>0) {
     
        while ($i<=$countq){
        while($row = mysqli_fetch_array($query)) { 
$output .= '<tr>  
                          <td style="border-left:1px thin black; border-bottom:1px thin #666; border-right:1px thin black; font-size:12px; font-weight:normal; font-style:normal;">'.$i.'</td>
                           <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["dept_invoice"].'</td>
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_company"].' - '.$row['supplier_name'].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["payer_name"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal;border-right:1px thin black; ">'.$row["pay_desc"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; color:red;">'.$row["dept_deadline"].'</td>    
                         <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; ">'.$row["pay_date"].'</td>  
                         <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; ">'.$row["pay_check"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;  text-align:right;">'.number_format($row["pay_amount"]).'</td>  
                     </tr>  
                          ';  
                   $i++;
                  }

          }

             //compute total below summary
          // call company name to display on report
         if ($_POST['supplier_id']=='allsuppliers') {
              $sql ="SELECT *, YEAR(p.pay_date), MONTH(p.pay_date),SUM(P.pay_amount) AS paid FROM supplier AS s JOIN dept AS d JOIN pay AS p ON s.supplier_id=d.supplier_id AND p.dept_id=d.dept_id WHERE YEAR(p.pay_date)='$_POST[year]' AND MONTH(p.pay_date)='$_POST[month]'  ORDER BY p.pay_post_date ASC";
          }else{
              $sql ="SELECT *, YEAR(p.pay_date), MONTH(p.pay_date),SUM(P.pay_amount) AS paid FROM supplier AS s JOIN dept AS d JOIN pay AS p ON s.supplier_id=d.supplier_id AND p.dept_id=d.dept_id WHERE YEAR(p.pay_date)='$_POST[year]' AND MONTH(p.pay_date)='$_POST[month]' AND s.supplier_id='$_POST[supplier_id]' ORDER BY p.pay_post_date ASC";
          }
               $query = mysqli_query($con, $sql);
               $row2=mysqli_fetch_assoc($query);

                //calling time and date according to nairobi time zone
                  date_default_timezone_set('Africa/Nairobi');
                  $posted_date=date('Y-m-d');
                  $time=date('H:i:s');
                  
                  $uid=$_SESSION['detsuid'];
                    $ret=mysqli_query($con,"select FullName from tbluser where ID='$uid'");
                    $rown=mysqli_fetch_array($ret);
                    $name=$rown['FullName'];


        $output .= '
                     <tr>
                       <td colspan="8" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px;"><b>'.' TOTAL AMOUNT PAID'.'</b></td>
                        <td colspan="1" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px; text-align:right;" ><b>'.number_format($row2["paid"]).'</b></td>
                     </tr>  
                     <tr>
                       <td colspan="9"></td>
                     </tr>

                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed By : '.$name.'</p></td>
                     </tr>
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed on : '.$posted_date.' '.$time.'</p></td>
                     </tr>  
                     
                     
                          '; 
      }else{
                        //calling time and date according to nairobi time zone
                  date_default_timezone_set('Africa/Nairobi');
                  $posted_date=date('Y-m-d');
                  $time=date('H:i:s');
                  
                  $uid=$_SESSION['detsuid'];
                    $ret=mysqli_query($con,"select FullName from tbluser where ID='$uid'");
                    $rown=mysqli_fetch_array($ret);
                    $name=$rown['FullName'];

         $output .= '<tr>  
                        <td colspan="9" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px;">'.'No payment records found.'.'</td>   
                     </tr> 
                        <tr>
                       <td colspan="9"></td>
                     </tr>
 
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed By : '.$name.'</p></td>
                     </tr>
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed on : '.$posted_date.' '.$time.'</p></td>
                     </tr>  
                     
                          ';  
      }

      return $output;
}

$content = ''; 

      $content .= '  
      <table border="0"><tr><td width="100%">
      <table border="0" style="padding:3px;">
           <tr bgcolor="firebrick" style="color:#FFF; font-size:13px;">
                <th width="5%">SN</th> 
                <th width="14%"  align="left">Invoice#</th>
                <th width="13%" align="left" style="border-left-color:black;">Supplier</th> 
                 <th width="12%" align="left" style="border-left-color:black;">Issued By</th> 
                <th width="16%" align="left" style="border-left-color:black;">Payment Description</th> 
                <th width="11%" align="left">Deadline Date</th>  
                <th width="11%" align="left">Pay Date</th> 
                <th width="7%" align="left">Pay status</th>
                <th width="11%" align="center">Paid Amount</th>    
           </tr>  
      '; 

      $content .= fetch_data();  
      $content .= '</table></td></tr></table>';  
$pdf->writeHTML($content);

// Close the database connection
$con->close();

// -----------------------------PAYMENT REPORT END------------------------------------
  }else{

    // execute for dept

// ------------------------DEPT REPORT START---------------------------------

// Add a page
$pdf->AddPage();

function fetch_data()
{
$output = '';  
include('includes/dbconnection.php');
        // Colors, line width and bold font
        //My sql
            // call company name to display on report
         if ($_POST['supplier_id']=='allsuppliers') {
        $sql ="SELECT *, YEAR(d.dept_invoice_date), MONTH(d.dept_invoice_date) FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id WHERE YEAR(d.dept_invoice_date)='$_POST[year]' AND MONTH(d.dept_invoice_date)='$_POST[month]' ORDER BY d.dept_posted_date ASC";
    }else{
            $sql ="SELECT *, YEAR(d.dept_invoice_date), MONTH(d.dept_invoice_date) FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id WHERE YEAR(d.dept_invoice_date)='$_POST[year]' AND MONTH(d.dept_invoice_date)='$_POST[month]' AND s.supplier_id='$_POST[supplier_id]'  ORDER BY d.dept_posted_date ASC";
    }

        $query = mysqli_query($con, $sql) or die (mysqli_error($con));  
        $countq=mysqli_num_rows($query);
        $i=1;
         if ($countq>0) {
     
        while ($i<=$countq){
        while($row = mysqli_fetch_array($query)) { 
$output .= '<tr>  
                          <td style="border-left:1px thin black; border-bottom:1px thin #666; border-right:1px thin black; font-size:12px; font-weight:normal; font-style:normal;">'.$i.'</td>
                           <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["dept_invoice"].'</td>
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_company"].' - '.$row['supplier_name'].'</td>  
                            <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal;border-right:1px thin black; ">'.$row["dept_desc"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["dept_invoice_date"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; ">'.$row["dept_deadline"].'</td>    
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;  text-align:right;">'.number_format($row["dept_amount"]).'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;  text-align:right;">'.number_format($row["dept_remain"]).'</td>  
                     </tr>  
                          ';  
                   $i++;
                  }

          }

                    //compute total below summary
                    // call company name to display on report
         if ($_POST['supplier_id']=='allsuppliers') {
              $sql ="SELECT SUM(d.dept_amount) as dtotal, SUM(d.dept_remain) AS dremain, (SUM(d.dept_amount)- SUM(d.dept_remain)) as paid,YEAR(d.dept_invoice_date),MONTH(d.dept_invoice_date)  FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id WHERE YEAR(d.dept_invoice_date)='$_POST[year]' AND MONTH(d.dept_invoice_date)='$_POST[month]' ORDER BY d.dept_posted_date ASC";
          }else{
               $sql ="SELECT SUM(d.dept_amount) as dtotal, SUM(d.dept_remain) AS dremain, (SUM(d.dept_amount)- SUM(d.dept_remain)) as paid,YEAR(d.dept_invoice_date),MONTH(d.dept_invoice_date)  FROM supplier AS s JOIN dept AS d ON s.supplier_id=d.supplier_id WHERE YEAR(d.dept_invoice_date)='$_POST[year]' AND MONTH(d.dept_invoice_date)='$_POST[month]' AND s.supplier_id='$_POST[supplier_id]' ORDER BY d.dept_posted_date ASC";
          }
  
               $query = mysqli_query($con, $sql);
               $row2=mysqli_fetch_assoc($query);

                //calling time and date according to nairobi time zone
                  date_default_timezone_set('Africa/Nairobi');
                  $posted_date=date('Y-m-d');
                  $time=date('H:i:s');
                  
                  $uid=$_SESSION['detsuid'];
                    $ret=mysqli_query($con,"select FullName from tbluser where ID='$uid'");
                    $rown=mysqli_fetch_array($ret);
                    $name=$rown['FullName'];


        $output .= '<tr>  
                          <td colspan="7" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px;"><b>'.'TOTAL DEPT AMOUNT'.'</b></td>
                          <td colspan="2" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px; text-align:right;" ><b>'.number_format($row2["dtotal"]).'</b></td>    
                     </tr>
                     <tr>  
                          <td colspan="7" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px;"><b>'.' TOTAL DEPT REMAIN'.'</b></td>  
                            <td colspan="2" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px; text-align:right;"><b>'.number_format($row2["dremain"]).'</b></td>    
                     </tr>
                     <tr>
                       <td colspan="7" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px;"><b>'.' TOTAL PAID AMOUNT'.'</b></td>
                        <td colspan="2" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px; text-align:right;" ><b>'.number_format($row2["paid"]).'</b></td>
                     </tr>  
                     <tr>
                       <td colspan="9"></td>
                     </tr>

                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed By : '.$name.'</p></td>
                     </tr>
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed on : '.$posted_date.' '.$time.'</p></td>
                     </tr>  
                     
                     
                          '; 
      }else{
                        //calling time and date according to nairobi time zone
                  date_default_timezone_set('Africa/Nairobi');
                  $posted_date=date('Y-m-d');
                  $time=date('H:i:s');
                  
                  $uid=$_SESSION['detsuid'];
                    $ret=mysqli_query($con,"select FullName from tbluser where ID='$uid'");
                    $rown=mysqli_fetch_array($ret);
                    $name=$rown['FullName'];

         $output .= '<tr>  
                        <td colspan="9" style="border-bottom:1px thin #black; border-left:1px thin #black; border-right:1px thin #black; font-size:12px;">'.'No dept records found.'.'</td>   
                     </tr> 
                        <tr>
                       <td colspan="9"></td>
                     </tr>
 
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed By : '.$name.'</p></td>
                     </tr>
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed on : '.$posted_date.' '.$time.'</p></td>
                     </tr>  
                     
                          ';  
      }

      return $output;
}

$content = ''; 

      $content .= '  
      <table border="0"><tr><td width="100%">
      <table border="0" style="padding:3px;">
           <tr bgcolor="firebrick" style="color:#FFF; font-size:13px;">
                <th width="5%">SN</th> 
                <th width="14%"  align="left">Invoice#</th>
                <th width="13%" align="left" style="border-left-color:black;">Supplier</th> 
                <th width="20%" align="left" style="border-left-color:black;">Description</th> 
                <th width="12%" align="left" style="border-left-color:black;">Invoice Date</th>  
                <th width="12%" align="left">Deadline</th>  
                <th width="12%" align="left">Amount</th> 
                <th width="12%" align="center">Remain</th>    
           </tr>  
      '; 

      $content .= fetch_data();  
      $content .= '</table></td></tr></table>';  
$pdf->writeHTML($content);

// Close the database connection
$con->close();

// -----------------------------DEPT REPORT END------------------------------------
}


// Close and output PDF document
//rename the document
if ($report_type=='Payment Report') {
     $full='monthpayment'.$posted_date.' '.$time;
}else{
     $full='monthdept'.$posted_date.' '.$time;
}

// unique doc name for pdf
$name=md5($full);

// for preview
// $pdf->Output("$name.pdf", 'I');

// Close and output PDF document by printing
$pdf->Output("$name.pdf", 'D');
$pdf->Output();

 }else{
    header('location:dashboard.php');
 }
?>

