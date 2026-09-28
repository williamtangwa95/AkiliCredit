<?php
//include session and session expired
include_once'session_check.php';

include('includes/dbconnection.php');

// Include the TCPDF library
require_once('tcpdf/tcpdf.php');



// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('DTC SYSTEM');
$pdf->SetTitle('Database Data PDF');
$pdf->SetSubject('Database Data PDF');
$pdf->SetKeywords('TCPDF, PDF, database, PHP');

//calling data pharmacy
$sqlp ="SELECT * FROM pharmacy ORDER BY pharmacy_id DESC LIMIT 1"; 
$queryp = mysqli_query($con, $sqlp) or die (mysqli_error($con));  
$rowp = mysqli_fetch_array($queryp);

// Set default header data
// $PDF_HEADER_LOGO="medlife.jpeg";
$PDF_HEADER_LOGO_WIDTH='45';
$PDF_HEADER_TITLE='PAYMENT SUMMARY FOR INVOICE NO: '.$_GET['inv'];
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

// ---------------------------------------------------------

// Add a page
$pdf->AddPage();

function fetch_data()
{
$output = '';  
include('includes/dbconnection.php');

      
      $sqlps="SELECT *, SUM(p.pay_amount) AS total_subpay,(d.dept_amount-SUM(p.pay_amount)) as total_remain FROM pay as p JOIN dept as d JOIN supplier AS s ON p.dept_id=d.dept_id AND s.supplier_id =d.supplier_id WHERE d.dept_id='$_GET[did]' GROUP BY p.dept_id ORDER BY p.pay_post_date DESC ";
                   $resultps=mysqli_query($con,$sqlps);
                   $rowps=mysqli_fetch_assoc($resultps);

      $output .= '
                 

                        <tr>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; border-left:1px thin black;">'.$rowps["dept_invoice"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$rowps["supplier_name"].$rowps["supplier_company"].'</td>
                            <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal;border-right:1px thin black; ">'.$rowps["dept_desc"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$rowps["dept_invoice_date"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; ">'.$rowps["dept_deadline"].'</td>    
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.number_format($rowps["dept_amount"]).'</td>  
                              <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.number_format($rowps["total_remain"]).'</td> 
                     </tr>  
                         ';

        // calling payment informations
 $sql ="SELECT * FROM pay as p JOIN dept as d JOIN supplier as s ON p.dept_id=d.dept_id AND s.supplier_id=d.supplier_id WHERE p.dept_id='$_GET[did]' ORDER BY pay_post_date ASC "; 
$query = mysqli_query($con, $sql) or die (mysqli_error($con));  
$countq=mysqli_num_rows($query);
$i=1;

  //calling time and date according to nairobi time zone
                  date_default_timezone_set('Africa/Nairobi');
                  $posted_date=date('Y-m-d');
                  $time=date('H:i:s');
                  
                  $uid=$_SESSION['detsuid'];
                    $ret=mysqli_query($con,"select FullName from tbluser where ID='$uid'");
                    $rown=mysqli_fetch_array($ret);
                    $name=$rown['FullName'];

$output.='
       
<tr style="background-color:firebrick; color:white; font-size:13px;">
<th colspan="7" style="border-right:1px thin black; border-bottom:1px thin black;" >Payment summary</th>
</tr>
<tr style="background-color:firebrick; color:white; font-size:12px;">
             <th width="5%">SN</th> 
            <th width="10%"  align="left">Issued By</th>  
            <th width="30%" align="left" style="border-left-color:black;">Description</th> 
            <th width="15%" align="left" style="border-left-color:black;">Amount</th> 
             <th width="15%" align="left" style="border-left-color:black;">Paid on</th>  
            <th width="15%" align="left">Posted on</th>  
            <th width="10%" align="left">status</th>   
           </tr> ';

while ($i<=$countq){
while($row = mysqli_fetch_array($query)) { 
$output .= '<tr>  
                          <td style="border-left:1px thin black; border-bottom:1px thin #666; border-right:1px thin black; font-size:12px; font-weight:normal; font-style:normal;">'.$i.'</td>
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["payer_name"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["pay_desc"].'</td>
                            <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal;border-right:1px thin black; ">'.number_format($row["pay_amount"]).'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["pay_date"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; ">'.$row["pay_post_date"].'</td>    
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["pay_check"].'</td>     
                     </tr>  
                          ';  
       $i++;
      } 
  }
   $output .= ' <tr>
                       <td colspan="9"></td>
                     </tr>

                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed By : '.$name.'</p></td>
                     </tr>
                    <tr>
                       <td colspan="9"><p style="font-size:12px; font-weight:bold;">Printed on : '.$posted_date.' '.$time.'</p></td>
                     </tr>';

      return $output;
}
$content = ''; 


      $content .= '  
      <table border="0"><tr><td width="100%">
      <table border="0" style="padding:5px;">

      <tr>
         <td colspan="7" style="border-top:1px thin black; border-bottom:1px thin black; font-size:14px; font-weight:normal; font-style:normal; border-right:1px thin black; border-left:1px thin black; color:white; background-color:firebrick;">Debt Information</td>
     </tr>' ;

        $content .= '<tr bgcolor="firebrick" style="color:#FFF; font-size:13px;"> 
                 <th width="15%">Invoice</th> 
                <th width="10%"  align="left">Supplier</th>  
                <th width="20%" align="left" style="border-left-color:black;">Description</th> 
                <th width="15%" align="left" style="border-left-color:black;">Paid on</th> 
                 <th width="15%" align="left" style="border-left-color:black;">Deadline</th>  
                <th width="15%" align="left">Debt Amount</th>  
                <th width="10%" align="left">Remain Amount</th>   
           </tr>  
      '; 

      $content .= fetch_data();  
      $content .= '</table></td></tr></table>';  
$pdf->writeHTML($content);

// Close the database connection
$con->close();


  //calling time and date according to nairobi time zone
  date_default_timezone_set('Africa/Nairobi');
  $posted_date=date('Y-m-d');
  $time=date('H:i:s');
  $full='payment'.$posted_date.' '.$time;

// unique doc name for pdf
$name=md5($full);

// for preview
// $pdf->Output('database_data.pdf', 'I');


// Close and output PDF document by printing
$pdf->Output("$name.pdf", 'D');
$pdf->Output();

?>

