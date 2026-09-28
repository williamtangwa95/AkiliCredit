<?php
  //include session and session expired
  include_once'session_check.php';
  
error_reporting(0);
include('includes/dbconnection.php');
?>


<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
        <div class="profile-sidebar">
            <div class="profile-userpic">
                                <?php
                    $uid=$_SESSION['detsuid'];
                    $ret=mysqli_query($con,"select * from tbluser where ID='$uid'");
                    $row=mysqli_fetch_array($ret);
                    $name=$row['FullName'];
                    $profile=$row['profile'];
                       ?>
                       <?php if ($profile == 'NULL') {
                           // display normal avature
                        ?>
                        <a href="user_profile.php"><img src="images/avatar2.png" class="img-responsive" alt="avatar"></a>
                        <?php
                       }else{
                        ?>
                          <img src="<?php echo 'images/profile/'. $profile; ?>" class="img-responsive" alt="photo">
                          <?php
                       }

                         ?>
            </div>
            <div class="profile-usertitle">
                <div class="profile-usertitle-name"><?php echo $name; ?></div>
                <div class="profile-usertitle-status"><span class="indicator label-success"></span>Active</div>
            </div>
            <div class="clear"></div>
        </div>
        <div class="divider"></div>
        
        <ul class="nav menu">
            <li class="active"><a href="dashboard.php"><em class="fa fa-navicon">&nbsp;</em> Dashboard</a></li>
            
            
           
            <li class="parent "><a data-toggle="collapse" href="#sub-item-1">
                <em class="fa fa-money">&nbsp;</em>Debt <span data-toggle="collapse" href="#sub-item-1" class="icon pull-right"><em class="fa fa-plus"></em></span>
                </a>
                <ul class="children collapse" id="sub-item-1">
                    <li><a class="" href="add_dept.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Add Debt
                    </a></li>
                    <li><a class="" href="supplier_dept_management.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Supplier Debt
                    </a></li>
                    <li><a class="" href="dept_management.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> General Debt
                    </a></li>
                </ul>
            </li>

            <li class="parent "><a data-toggle="collapse" href="#sub-item-3">
                <em class="fa fa-dollar">&nbsp;</em>Payment <span data-toggle="collapse" href="#sub-item-3" class="icon pull-right"><em class="fa fa-plus"></em></span>
                </a>
                <ul class="children collapse" id="sub-item-3">
                    <li><a class="" href="supplier_payment_management.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Supplier payment
                    </a></li>
                    <li><a class="" href="paydept_management.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> General payment
                    </a></li>
                </ul>

            </li>
           
           <?php if ($_SESSION['role']=='director') {
            //allow director only to print report
           ?>
  <li class="parent "><a data-toggle="collapse" href="#sub-item-2">
                <em class="fa fa-file-pdf-o">&nbsp;</em>General Report <span data-toggle="collapse" href="#sub-item-2" class="icon pull-right"><em class="fa fa-plus"></em></span>
                </a>
                <ul class="children collapse" id="sub-item-2">
                     <li><a class="" href="yearly_report.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Yearly Report
                    </a></li>
                    <li><a class="" href="monthly_report.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Monthly Report
                    </a></li>
                    <li><a class="" href="weekly_report.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Weekly Report
                    </a></li>
                    <li><a class="" href="daily_report.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Daily Report
                    </a></li>
                </ul>
            </li>

            <li class="parent "><a data-toggle="collapse" href="#sub-item-5">
                <em class="fa fa-shopping-cart">&nbsp;</em> Supplier <span data-toggle="collapse" href="#sub-item-5" class="icon pull-right"><em class="fa fa-plus"></em></span>
                </a>
                <ul class="children collapse" id="sub-item-5">
                    <li><a class="" href="add_supplier.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Add supplier
                    </a></li>
                    <li><a class="" href="supplier_list.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> View supplier
                    </a></li>

                </ul>
            </li>

           <li class="parent "><a data-toggle="collapse" href="#sub-item-4">
                <em class="fa fa-users">&nbsp;</em> Manage user<span data-toggle="collapse" href="#sub-item-4" class="icon pull-right"><em class="fa fa-plus"></em></span>
                </a>
                <ul class="children collapse" id="sub-item-4">
                    <li><a class="" href="add_user.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Add user
                    </a></li>
                    <li><a class="" href="user_list.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> View user
                    </a></li>
                </ul>
            </li>

            <li class="parent "><a data-toggle="collapse" href="#sub-item-6">
                <em class="fa fa-cog">&nbsp;</em> Settings<span data-toggle="collapse" href="#sub-item-6" class="icon pull-right"><em class="fa fa-plus"></em></span>
                </a>
                <ul class="children collapse" id="sub-item-6">
                    <li><a class="" href="user_profile.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> User profile
                    </a></li>
                    <li><a class="" href="add_office.php">
                        <span class="fa fa-chevron-circle-right">&nbsp;</span> Company profile
                    </a></li>
                </ul>
            </li>
             <?php } ?>    
                 <?php if ($_SESSION['role']=='supervisor') {
                    ?>
                      <li><a href="user_profile.php"><em class="fa fa-user">&nbsp;</em> Profile</a></li>
                    <?php
                     }
                 ?>
             <li><a href="change_password.php"><em class="fa fa-key">&nbsp;</em> Password</a></li>
          <li><a href="logout.php"><em class="fa fa-sign-out">&nbsp;</em> Logout</a></li>
        </ul>
    </div>