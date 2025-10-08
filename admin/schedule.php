<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="icon" href="../Images/G-icon.png">
        
    <title>Schedule</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
<<<<<<< HEAD
        .notification-bell { 
            position: relative; 
            display: inline-block; 
        }
        .notification-count { 
            position: absolute; 
            top: -5px; 
            right: -5px; 
            background: red; 
            color: white; 
            border-radius: 50%; 
            padding: 2px 6px; 
            font-size: 12px;
        }
        .bell-icon { 
            width: 30px; 
            height: 30px; 
            cursor: pointer; 
            fill: #333; /* Default color */
        }
        .bell-icon:hover { 
            fill: #007bff; /* Hover color */
        }
        .notification-dropdown {
            display: none;
            position: absolute;
            right: 0;
            background: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .notification-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .notification-item:last-child { 
            border-bottom: none; 
        }
        .notification-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        .btn-approve {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
        .btn-reject {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php
=======
</style>
</head>
<body>
    <?php

    //learn from w3schools.com

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
            header("location: ../login.php");
        }
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
    }else{
        header("location: ../login.php");
    }
    
<<<<<<< HEAD
    //import database
    include("../connection.php");
=======
    

    //import database
    include("../connection.php");

    
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
    ?>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title">Administrator</p>
                                    <p class="profile-subtitle">admin@edoc.com</p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                <a href="../logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
<<<<<<< HEAD
=======
                
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-dashbord" >
                        <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor ">
                        <a href="doctors.php" class="non-style-link-menu "><div><p class="menu-text">Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule menu-active menu-icon-schedule-active">
                        <a href="schedule.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Appointment</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></a></div>
                    </td>
                </tr>
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%" >
                    <a href="schedule.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
<<<<<<< HEAD
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;">Schedule Manager</p>
=======
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;">Shedule Manager</p>
                                           
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 
<<<<<<< HEAD
                            date_default_timezone_set('Asia/Kolkata');
                            $today = date('Y-m-d');
                            echo $today;
                            $list110 = $database->query("select * from schedule;");
                            ?>
                        </p>
                    </td>
                    <td width="10%">
                        <a href="#" class="non-style-link">
                            <div class="notification-bell" onclick="toggleNotifications()">
                                <svg class="bell-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                                </svg>
                                <?php
                                $request_query = $database->query("SELECT COUNT(*) as count FROM session_requests WHERE status='pending'");
                                $request_count = $request_query->fetch_assoc()['count'];
                                if($request_count > 0) {
                                    echo '<span class="notification-count">'.$request_count.'</span>';
                                }
                                ?>
                                <div id="notificationDropdown" class="notification-dropdown">
                                    <?php
                                    $requests = $database->query("SELECT sr.*, d.docname FROM session_requests sr 
                                                                INNER JOIN doctor d ON sr.docid = d.docid 
                                                                WHERE sr.status='pending' 
                                                                ORDER BY sr.request_date DESC");
                                    if($requests->num_rows == 0) {
                                        echo '<div class="notification-item">No pending requests</div>';
                                    } else {
                                        while($request = $requests->fetch_assoc()) {
                                            $request_id = $request['request_id'];
                                            echo '<div class="notification-item">';
                                            echo '<p><strong>'.$request['docname'].'</strong></p>';
                                            echo '<p>Title: '.$request['title'].'</p>';
                                            echo '<p>Sessions: '.$request['num_sessions'].'</p>';
                                            echo '<p>Date: '.$request['session_date'].' '.$request['session_time'].'</p>';
                                            echo '<p>Requested: '.$request['request_date'].'</p>';
                                            echo '<div class="notification-actions">';
                                            echo '<a href="handle_request.php?action=approve&id='.$request_id.'"><button class="btn-approve">Approve</button></a>';
                                            echo '<a href="handle_request.php?action=reject&id='.$request_id.'"><button class="btn-reject">Reject</button></a>';
                                            echo '</div>';
                                            echo '</div>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </a>
                    </td>
                </tr>
=======

                        date_default_timezone_set('Asia/Kolkata');

                        $today = date('Y-m-d');
                        echo $today;

                        $list110 = $database->query("select  * from  schedule;");

                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                <tr>
                    <td colspan="4" >
                        <div style="display: flex;margin-top: 40px;">
                        <div class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49);margin-top: 5px;">Schedule a Session</div>
                        <a href="?action=add-session&id=none&error=0" class="non-style-link"><button  class="login-btn btn-primary btn button-icon"  style="margin-left:25px;background-image: url('../img/icons/add.svg');">Add a Session</font></button>
                        </a>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="padding-top:10px;width: 100%;" >
<<<<<<< HEAD
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">All Sessions (<?php echo $list110->num_rows; ?>)</p>
                    </td>
=======
                    
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">All Sessions (<?php echo $list110->num_rows; ?>)</p>
                    </td>
                    
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                </tr>
                <tr>
                    <td colspan="4" style="padding-top:0px;width: 100%;" >
                        <center>
                        <table class="filter-container" border="0" >
                        <tr>
                           <td width="10%">
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                           </td> 
                        <td width="5%" style="text-align: center;">
                        Date:
                        </td>
                        <td width="30%">
                        <form action="" method="post">
<<<<<<< HEAD
                            <input type="date" name="sheduledate" id="date" class="input-text filter-container-items" style="margin: 0;width: 95%;">
=======
                            
                            <input type="date" name="sheduledate" id="date" class="input-text filter-container-items" style="margin: 0;width: 95%;">

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        </td>
                        <td width="5%" style="text-align: center;">
                        Doctor:
                        </td>
                        <td width="30%">
                        <select name="docid" id="" class="box filter-container-items" style="width:90% ;height: 37px;margin: 0;" >
                            <option value="" disabled selected hidden>Choose Doctor Name from the list</option><br/>
<<<<<<< HEAD
                            <?php 
                                $list11 = $database->query("select * from doctor order by docname asc;");
=======
                                
                            <?php 
                            
                                $list11 = $database->query("select  * from  doctor order by docname asc;");

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                for ($y=0;$y<$list11->num_rows;$y++){
                                    $row00=$list11->fetch_assoc();
                                    $sn=$row00["docname"];
                                    $id00=$row00["docid"];
                                    echo "<option value=".$id00.">$sn</option><br/>";
                                };
<<<<<<< HEAD
                            ?>
=======


                                ?>

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        </select>
                    </td>
                    <td width="12%">
                        <input type="submit"  name="filter" value=" Filter" class=" btn-primary-soft btn button-icon btn-filter"  style="padding: 15px; margin :0;width:100%">
                        </form>
                    </td>
<<<<<<< HEAD
                    </tr>
                            </table>
                        </center>
                    </td>
                </tr>
                <?php
                    if($_POST){
=======

                    </tr>
                            </table>

                        </center>
                    </td>
                    
                </tr>
                
                <?php
                    if($_POST){
                        //print_r($_POST);
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        $sqlpt1="";
                        if(!empty($_POST["sheduledate"])){
                            $sheduledate=$_POST["sheduledate"];
                            $sqlpt1=" schedule.scheduledate='$sheduledate' ";
                        }
<<<<<<< HEAD
=======


>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        $sqlpt2="";
                        if(!empty($_POST["docid"])){
                            $docid=$_POST["docid"];
                            $sqlpt2=" doctor.docid=$docid ";
                        }
<<<<<<< HEAD
=======
                        //echo $sqlpt2;
                        //echo $sqlpt1;
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid ";
                        $sqllist=array($sqlpt1,$sqlpt2);
                        $sqlkeywords=array(" where "," and ");
                        $key2=0;
                        foreach($sqllist as $key){
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                            if(!empty($key)){
                                $sqlmain.=$sqlkeywords[$key2].$key;
                                $key2++;
                            };
                        };
<<<<<<< HEAD
                    }else{
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid  order by schedule.scheduledate desc";
                    }
                ?>
=======
                        //echo $sqlmain;

                        
                        
                        //
                    }else{
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid  order by schedule.scheduledate desc";

                    }



                ?>
                  
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="93%" class="sub-table scrolldown" border="0">
                        <thead>
                        <tr>
<<<<<<< HEAD
                                <th class="table-headin">Session Title</th>
                                <th class="table-headin">Doctor</th>
                                <th class="table-headin">Scheduled Date & Time</th>
                                <th class="table-headin">Max num that can be booked</th>
                                <th class="table-headin">Events</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                                $result= $database->query($sqlmain);
=======
                                <th class="table-headin">
                                    
                                
                                Session Title
                                
                                </th>
                                
                                <th class="table-headin">
                                    Doctor
                                </th>
                                <th class="table-headin">
                                    
                                    Sheduled Date & Time
                                    
                                </th>
                                <th class="table-headin">
                                    
                                Max num that can be booked
                                    
                                </th>
                                
                                <th class="table-headin">
                                    
                                    Events
                                    
                                </tr>
                        </thead>
                        <tbody>
                        
                            <?php

                                
                                $result= $database->query($sqlmain);

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="../img/notfound.svg" width="25%">
<<<<<<< HEAD
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We couldn\'t find anything related to your keywords!</p>
                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp;Show all Sessions&nbsp;</font></button>
=======
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to your keywords !</p>
                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all Sessions &nbsp;</font></button>
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
<<<<<<< HEAD
=======
                                    
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $scheduleid=$row["scheduleid"];
                                    $title=$row["title"];
                                    $docname=$row["docname"];
                                    $scheduledate=$row["scheduledate"];
                                    $scheduletime=$row["scheduletime"];
                                    $nop=$row["nop"];
                                    echo '<tr>
<<<<<<< HEAD
                                        <td>&nbsp;'.substr($title,0,30).'</td>
                                        <td>'.substr($docname,0,20).'</td>
                                        <td style="text-align:center;">'.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'</td>
                                        <td style="text-align:center;">'.$nop.'</td>
                                        <td>
                                        <div style="display:flex;justify-content: center;">
                                        <a href="?action=view&id='.$scheduleid.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">View</font></button></a>
                                        &nbsp;&nbsp;
=======
                                        <td> &nbsp;'.
                                        substr($title,0,30)
                                        .'</td>
                                        <td>
                                        '.substr($docname,0,20).'
                                        </td>
                                        <td style="text-align:center;">
                                            '.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'
                                        </td>
                                        <td style="text-align:center;">
                                            '.$nop.'
                                        </td>

                                        <td>
                                        <div style="display:flex;justify-content: center;">
                                        
                                        <a href="?action=view&id='.$scheduleid.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">View</font></button></a>
                                       &nbsp;&nbsp;&nbsp;
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                       <a href="?action=drop&id='.$scheduleid.'&name='.$title.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-delete"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Remove</font></button></a>
                                        </div>
                                        </td>
                                    </tr>';
<<<<<<< HEAD
                                }
                            }
                            ?>
                            </tbody>
=======
                                    
                                }
                            }
                                 
                            ?>
 
                            </tbody>

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
<<<<<<< HEAD
=======
                       
                        
                        
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
            </table>
        </div>
    </div>
    <?php
<<<<<<< HEAD
=======
    
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
    if($_GET){
        $id=$_GET["id"];
        $action=$_GET["action"];
        if($action=='add-session'){
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
<<<<<<< HEAD
                        <a class="close" href="schedule.php">×</a> 
=======
                    
                    
                        <a class="close" href="schedule.php">&times;</a> 
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        <div style="display: flex;justify-content: center;">
                        <div class="abc">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        <tr>
<<<<<<< HEAD
                                <td class="label-td" colspan="2"></td>
                            </tr>
=======
                                <td class="label-td" colspan="2">'.
                                   ""
                                
                                .'</td>
                            </tr>

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                            <tr>
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Add New Session.</p><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                <form action="add-session.php" method="POST" class="add-new-form">
                                    <label for="title" class="form-label">Session Title : </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" name="title" class="input-text" placeholder="Name of this Session" required><br>
                                </td>
                            </tr>
                            <tr>
<<<<<<< HEAD
=======
                                
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                <td class="label-td" colspan="2">
                                    <label for="docid" class="form-label">Select Doctor: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <select name="docid" id="" class="box" >
                                    <option value="" disabled selected hidden>Choose Doctor Name from the list</option><br/>';
<<<<<<< HEAD
                                        $list11 = $database->query("select * from doctor order by docname asc;");
=======
                                        
        
                                        $list11 = $database->query("select  * from  doctor order by docname asc;");
        
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                        for ($y=0;$y<$list11->num_rows;$y++){
                                            $row00=$list11->fetch_assoc();
                                            $sn=$row00["docname"];
                                            $id00=$row00["docid"];
                                            echo "<option value=".$id00.">$sn</option><br/>";
                                        };
<<<<<<< HEAD
=======
        
        
        
                                        
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        echo     '       </select><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="nop" class="form-label">Number of Patients/Appointment Numbers : </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="number" name="nop" class="input-text" min="0"  placeholder="The final appointment number for this session depends on this number" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="date" class="form-label">Session Date: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="date" name="date" class="input-text" min="'.date('Y-m-d').'" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="time" class="form-label">Schedule Time: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="time" name="time" class="input-text" placeholder="Time" required><br>
                                </td>
                            </tr>
<<<<<<< HEAD
                            <tr>
                                <td colspan="2">
                                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="submit" value="Place this Session" class="login-btn btn-primary btn" name="shedulesubmit">
                                </td>
                            </tr>
=======
                           
                            <tr>
                                <td colspan="2">
                                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                
                                    <input type="submit" value="Place this Session" class="login-btn btn-primary btn" name="shedulesubmit">
                                </td>
                
                            </tr>
                           
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                            </form>
                            </tr>
                        </table>
                        </div>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';
        }elseif($action=='session-added'){
            $titleget=$_GET["title"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <br><br>
                        <h2>Session Placed.</h2>
<<<<<<< HEAD
                        <a class="close" href="schedule.php">×</a>
                        <div class="content">
                        '.substr($titleget,0,40).' was scheduled.<br><br>
                        </div>
                        <div style="display: flex;justify-content: center;">
=======
                        <a class="close" href="schedule.php">&times;</a>
                        <div class="content">
                        '.substr($titleget,0,40).' was scheduled.<br><br>
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        <a href="schedule.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                        <br><br><br><br>
                        </div>
                    </center>
            </div>
            </div>
            ';
        }elseif($action=='drop'){
            $nameget=$_GET["name"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Are you sure?</h2>
<<<<<<< HEAD
                        <a class="close" href="schedule.php">×</a>
                        <div class="content">
                            You want to delete this record<br>('.substr($nameget,0,40).').
=======
                        <a class="close" href="schedule.php">&times;</a>
                        <div class="content">
                            You want to delete this record<br>('.substr($nameget,0,40).').
                            
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a href="delete-session.php?id='.$id.'" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="schedule.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        </div>
                    </center>
            </div>
            </div>
            '; 
        }elseif($action=='view'){
            $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid  where  schedule.scheduleid=$id";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $docname=$row["docname"];
            $scheduleid=$row["scheduleid"];
            $title=$row["title"];
            $scheduledate=$row["scheduledate"];
            $scheduletime=$row["scheduletime"];
<<<<<<< HEAD
            $nop=$row['nop'];
=======
            
           
            $nop=$row['nop'];


>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
            $sqlmain12= "select * from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.scheduleid=$id;";
            $result12= $database->query($sqlmain12);
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup" style="width: 70%;">
                    <center>
                        <h2></h2>
<<<<<<< HEAD
                        <a class="close" href="schedule.php">×</a>
                        <div class="content">
                        </div>
                        <div class="abc scroll" style="display: flex;justify-content: center;">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
=======
                        <a class="close" href="schedule.php">&times;</a>
                        <div class="content">
                            
                            
                        </div>
                        <div class="abc scroll" style="display: flex;justify-content: center;">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                            <tr>
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
                                </td>
                            </tr>
<<<<<<< HEAD
                            <tr>
=======
                            
                            <tr>
                                
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Session Title: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$title.'<br><br>
                                </td>
<<<<<<< HEAD
=======
                                
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Email" class="form-label">Doctor of this session: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                '.$docname.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="nic" class="form-label">Scheduled Date: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                '.$scheduledate.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Tele" class="form-label">Scheduled Time: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                '.$scheduletime.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
<<<<<<< HEAD
                                    <label for="spec" class="form-label"><b>Patients that Already registered for this session:</b> ('.$result12->num_rows."/".$nop.')</label>
                                    <br><br>
                                </td>
                            </tr>
=======
                                    <label for="spec" class="form-label"><b>Patients that Already registerd for this session:</b> ('.$result12->num_rows."/".$nop.')</label>
                                    <br><br>
                                </td>
                            </tr>

                            
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                            <tr>
                            <td colspan="4">
                                <center>
                                 <div class="abc scroll">
                                 <table width="100%" class="sub-table scrolldown" border="0">
                                 <thead>
                                 <tr>   
<<<<<<< HEAD
                                        <th class="table-headin">Patient ID</th>
                                        <th class="table-headin">Patient name</th>
                                        <th class="table-headin">Appointment number</th>
                                        <th class="table-headin">Patient Telephone</th>
                                 </thead>
                                 <tbody>';
                                         $result= $database->query($sqlmain12);
=======
                                        <th class="table-headin">
                                             Patient ID
                                         </th>
                                         <th class="table-headin">
                                             Patient name
                                         </th>
                                         <th class="table-headin">
                                             
                                             Appointment number
                                             
                                         </th>
                                        
                                         
                                         <th class="table-headin">
                                             Patient Telephone
                                         </th>
                                         
                                 </thead>
                                 <tbody>';
                                 
                
                
                                         
                                         $result= $database->query($sqlmain12);
                
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                         if($result->num_rows==0){
                                             echo '<tr>
                                             <td colspan="7">
                                             <br><br><br><br>
                                             <center>
                                             <img src="../img/notfound.svg" width="25%">
<<<<<<< HEAD
                                             <br>
                                             <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We couldn\'t find anything related to your keywords!</p>
                                             <a class="non-style-link" href="appointment.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp;Show all Appointments&nbsp;</font></button>
=======
                                             
                                             <br>
                                             <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to your keywords !</p>
                                             <a class="non-style-link" href="appointment.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all Appointments &nbsp;</font></button>
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                             </a>
                                             </center>
                                             <br><br><br><br>
                                             </td>
                                             </tr>';
<<<<<<< HEAD
=======
                                             
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                         }
                                         else{
                                         for ( $x=0; $x<$result->num_rows;$x++){
                                             $row=$result->fetch_assoc();
                                             $apponum=$row["apponum"];
                                             $pid=$row["pid"];
                                             $pname=$row["pname"];
                                             $ptel=$row["ptel"];
<<<<<<< HEAD
                                             echo '<tr style="text-align:center;">
                                                <td>'.substr($pid,0,15).'</td>
                                                 <td style="font-weight:600;padding:25px">'.substr($pname,0,25).'</td>
                                                 <td style="text-align:center;font-size:23px;font-weight:500; color: var(--btnnicetext);">'.$apponum.'</td>
                                                 <td>'.substr($ptel,0,25).'</td>
                                             </tr>';
                                         }
                                     }
                                    echo '</tbody>
=======
                                             
                                             echo '<tr style="text-align:center;">
                                                <td>
                                                '.substr($pid,0,15).'
                                                </td>
                                                 <td style="font-weight:600;padding:25px">'.
                                                 
                                                 substr($pname,0,25)
                                                 .'</td >
                                                 <td style="text-align:center;font-size:23px;font-weight:500; color: var(--btnnicetext);">
                                                 '.$apponum.'
                                                 
                                                 </td>
                                                 <td>
                                                 '.substr($ptel,0,25).'
                                                 </td>
                                                 
                                                 
                
                                                 
                                             </tr>';
                                             
                                         }
                                     }
                                          
                                     
                
                                    echo '</tbody>
                
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                                 </table>
                                 </div>
                                 </center>
                            </td> 
                         </tr>
<<<<<<< HEAD
=======

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
                        </table>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';  
    }
}
<<<<<<< HEAD
    ?>
    </div>
    <script>
    function toggleNotifications() {
        var dropdown = document.getElementById('notificationDropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    document.addEventListener('click', function(event) {
        var bell = document.querySelector('.notification-bell');
        var dropdown = document.getElementById('notificationDropdown');
        if (!bell.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    });
    </script>
=======
        
    ?>
    </div>

>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
</body>
</html>