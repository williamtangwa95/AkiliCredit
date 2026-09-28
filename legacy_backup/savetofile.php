<?php
session_start();
// Include the TCPDF library
require_once('tcpdf/tcpdf.php');

include('includes/dbconnection.php');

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
$PDF_HEADER_TITLE='SUPLLIER REGISTERED ON THE DTC SYSTEM';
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
        // Colors, line width and bold font
        //My sql
        $sql ="SELECT * FROM supplier ORDER BY supplier_name ASC"; 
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


while ($i<=$countq){
while($row = mysqli_fetch_array($query)) { 
$output .= '<tr>  
                          <td style="border-left:1px thin black; border-bottom:1px thin #666; border-right:1px thin black; font-size:12px; font-weight:normal; font-style:normal;">'.$i.'</td>
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_name"].'</td>  
                             <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_company"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_companydesc"].'</td>
                            <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal;border-right:1px thin black; ">'.$row["supplier_address"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_phone"].'</td>  
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black; ">'.$row["supplier_email"].'</td>    
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_tin"].'</td>  
                         <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_regdate"].'</td> 
                          <td style="border-bottom:1px thin #666; font-size:12px; font-weight:normal; font-style:normal; border-right:1px thin black;">'.$row["supplier_status"].'</td>   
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
      <table border="0" style="padding:3px;">
           <tr bgcolor="firebrick" style="color:#FFF; font-size:13px;">' ;

        $content .= ' 
                 <th width="5%">SN</th> 
                <th width="8%"  align="left">Supplier</th>
                <th width="9%"  align="left">Company</th>   
                <th width="15%" align="left" style="border-left-color:black;">Description</th> 
                <th width="13%" align="left" style="border-left-color:black;">Address</th> 
                 <th width="10%" align="left" style="border-left-color:black;">Phone</th>  
                <th width="13%" align="left">Email</th>  
                <th width="7%" align="left">Tin</th> 
                <th width="12%" align="center">Regdate</th> 
                <th width="8%" align="center">Status</th>   
           </tr>  


      '; 

      $content .= fetch_data();  
      $content .= '</table></td></tr></table>';  
$pdf->writeHTML($content);

// Close the database connection
$con->close();

// ---------------------------------------------------------

// Close and output PDF document
// $pdf->Output('database_data.pdf', 'I');
 //calling time and date according to nairobi time zone
  date_default_timezone_set('Africa/Nairobi');
  $posted_date=date('Y-m-d');
  $time=date('H:i:s');
  $full='supplier'.$posted_date.' '.$time;

// unique doc name for pdf
$name=md5($full);

// for preview
// $pdf->Output('database_data.pdf', 'I');

//move file to sent
 $filename= $name.'.pdf'; 
 $filelocation = "C:\\xampp\htdocs\dets\sent"; 
  // $filelocation = "./sent"; 

 $fileNL = $filelocation."\\".$filename;
 $pdf->Output($fileNL,'F');

// Close and output PDF document by printing
// $pdf->Output("$name.pdf", 'D');

$pdf->Output();
exit();

?>

