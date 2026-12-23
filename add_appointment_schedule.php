<?php session_start();
header( 'Cache-Control: private, max-age=10800, pre-check=10800' );
include("header.php");
include("navigation.php");
error_reporting(0);
include_once ("AES.class.php");
$aes = new AES($_SESSION['ekey']);
$userId = $aes->decrypt($_SESSION['userId'] ?? '');
$locationId = $aes->decrypt($_SESSION['location_id'] ?? '');
if (!ctype_digit($userId) || (int)$userId <= 0 ||
    !preg_match('/^-?[0-9]+$/D', $locationId)) {
    echo '<div class="container">Your session has expired. <a href="index.php">Sign in again</a> and select your location before opening this form.</div>';
    exit;
}
?>
 <link rel="stylesheet" type="text/css" href="assets/css/style.css">
<link rel="stylesheet" href="webcamjs-modernizr/css/demo.css" />
<!-- <script src="webcamjs-modernizr/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script> -->
<style>



/*   CALENDAR  IMAGES   */      
input[type="date"]::-webkit-calendar-picker-indicator 
{
 background-image: url("images/calendar-line.png");
}
</style>
<?php

$fN_id = "13";
require_once("class.inputfilter_clean.php");
$myFilter = new InputFilter();
// process input
$_REQUEST = $myFilter->process($_REQUEST);


$r = rand(00000,99999);

$schedule_id = $aes->decrypt($_REQUEST['schedule_id']);
$locationId = $aes->decrypt($_SESSION['location_id']);


$appointmentDateM = explode('-',$_REQUEST['appointment_date']);
//echo $appointmentDateM;
$appointmentDate = $appointmentDateM[2]."-".$appointmentDateM[1]."-".$appointmentDateM[0];
// echo "<pre>";
// print_r($_REQUEST);
// echo "</pre>" ;
// echo $schedule_id;
// die; 
require_once('connectPDO.php');
//include("navigation.php");
if(isset($_SESSION['location_id'])){
    $locationId = $aes->decrypt($_SESSION['location_id']);
}

date_default_timezone_set($dateZone);
$date= date("Y-m-d H:i:s ");

//rfidnumber query
	//$rfidnoquery="select rf_id,rfid_no from rfid_master where rfid_status=0";
/* $rfidnoquery = "select rm.rf_id,rm.rfid_no,vli.rfid_check,vli.check_out_time,vli.check_in_time from rfid_master rm
					LEFT JOIN visitor_location_inout vli on (vli.rfid_no = rm.rfid_no and ISNULL(check_out_time) and CAST(check_in_time AS date) = CURRENT_DATE())
					where rfid_status=0 and rm.deleted = 0 and rm.location_id = ".$locationId." and vli.rfid_no is null
                    union
                    select rm.rf_id,rm.rfid_no,'','','' from rfid_master rm
                    join appointment_schedule ass on (ass.rf_id = rm.rf_id and ass.schedule_id =?)
					where rfid_status=0 and rm.deleted = 0 and rm.location_id = ".$locationId;
// 	 echo($rfidnoquery);die;
//$results=mysql_query($rfidnoquery) or die(mysql_error());

$results = $conn->prepare($rfidnoquery);
$results->execute(array($schedule_id));
    $count = 0;
	$rfidArray = array();
	while ($row = $results->fetch())
		{    
		    $rf_id=$row['rf_id'];
		    $rfidArray[$count]["rf_id"] = $row["rf_id"];
		    $rfidArray[$count]["rfid_no"] = $row["rfid_no"];
		    $count++;
		} */
/*    echo "<pre>";
	print_r($rfidArray);
	echo "</pre>";*/
		
	 $preview = $_REQUEST['preview'];
	 $firstname1 = ""; $middlename1 = "";
	// echo "========".$_REQUEST["schedule_id"];
if(strlen($schedule_id) > 0)
{
	$query =" select ass.employee_visitor
			 from appointment_schedule ass
		     where  ass.schedule_id=?";
		     
	$results = $conn->prepare($query);
	$results->execute(array($schedule_id));

	//$results = mysql_query($query) or die(mysql_error());
	if($row = $results->fetch())
  	{
  		$employee_visitor = $row['employee_visitor'];
  	}

  	if($aes->decrypt($_SESSION['location_id'])==9999)
	{
			$deptnameid ="";
			$departmentDummy ="";
		//$deptnameid = " ,dd.dept_id,dd.dept_name";
		//$departmentDummy = " LEFT OUTER JOIN department_dumy dd on (dd.dept_id =tmi.department_id )";
	}
	else
	{
		$deptnameid ="";
			$departmentDummy ="";
		//$deptnameid = " ,dd.dept_id,dd.dept_name";
		//$departmentDummy = " LEFT OUTER JOIN department dd on (dd.dept_id =tmi.department_id )";
	}
	
	if($employee_visitor!='E')
		{
		   
			$query1 =" select distinct(ass.schedule_id), ass.contact_id, ass.client_id, date_format(ass.appointment_date,'%Y-%m-%d') appointment_date, if(ass.appointment_date<date_format(?,'%d-%m-%Y'),date_format(?,'%Y-%m-%d'),date_format(ass.appointment_date,'%Y-%m-%d')) newvisitordate, ass.appointment_in_time, ass.appointment_out_time,
			 ass.appointment_note, ass.updated_time, ass.updated_by, ass.appointment_deleted, ass.host_id,ass.shopFloor,
			 ass.from_date, date_format(ass.to_date,'%Y-%m-%d') to_date, ass.barcode_number, ass.actual_in_time, ass.actual_out_time, ass.image, ass.location_id,ass.multiday,
			 cc.contact_id, cc.client_id, cc.first_name, cc.last_name, cc.email, cc.phone,
	         cc.address1, cc.address2, cc.city, cc.state, cc.zip, cc.country, cc.job_title,cc.laptop_details laptop,
	         cc.contact_deleted, cc.updated_by, cc.updated_time, cc.blacklist, cc.reason_blacklist, cc.middle_name,cs.client_id,
	         cs.client_name, cs.contact_name, cs.email emailC, cs.phone phoneC, cs.updated_by, cs.client_deleted, cs.city cityC, cs.state stateC,
	         cs.country countryC, cs.zipcode zipcodeC, cs.address1 address1C, cs.address2 address2C, cs.update_timestamp, cs.middle_name,
	          vlio.note, vlio.laptopcheck,vlio.phonecam,vlio.phonecamcheck,vlio.pendrive,vlio.pendrivecheck,vlio.cd,vlio.cdcheck,vlio.others,vlio.otherscheck,
         	 vlio.vehicle, vlio.schedule_id, vlio.breakfast, vlio.lunch, vlio.snacks, vlio.dinner,vlio.tools,vlio.toolscheck,vlio.baggegetcheck,vlio.depositetcheck,vlio.baggegetoken,vlio.depositetag,cc.middle_name,cc.mobile,cc.fax,cs.website,cs.fax faxC,
         	 cc.upload_photo_loc uploaded_photo_loc,ass.visitor_type_id,ass.employee_visitor,ass.ex_visitor,ass.forgot_lost,cc.mobile mobile1,vlio.authen_code,cc.country_of_origin,cc.passport, ifnull(ass.mvmlPassno,'') mvmlPassno ".$deptnameid.",
                 ass.rf_id,ass.rfid_no,ass.rfid_check,ass.project_id,ass.project_name,ass.user_otp
			 from appointment_schedule ass
		     join client_contacts cc on (cc.contact_id = ass.contact_id) and ass.schedule_id=?
		     left outer join clients cs on (ass.client_id = cs.client_id) and ass.schedule_id=? 
		     left outer join visitor_location_inout vlio on (vlio.schedule_id = ass.schedule_id and ass.schedule_id=? and vlio.deleted=0)
		     ".$departmentDummy."
		     where  ass.schedule_id=? and ass.deleted = 0 ";

			 	// echo $query1."   ".$date."   ".$schedule_id;die;

			$results = $conn->prepare($query1);
			$results->execute(array($date,$date,$schedule_id,$schedule_id,$schedule_id,$schedule_id));

	//echo("====================1"+$query);
		
	$data = "";
	if($row = $results->fetch())
  	{
  		$mvmlPassno = $row['mvmlPassno'];
  		$client_id = $row['client_id'];
  		$authenCode = $row['authen_code'];
  		if($_REQUEST['copy1']!='copy')
  		{
  			$appointment_dateV = $row['appointment_date'];
  			$uploadedphoto = $row['uploaded_photo_loc'];
  		}
  		else
  		{
  			$appointment_dateV = $row['newvisitordate'];
  			$AddVisitoruploadedphoto=1;
  		}
  	
  		$appointment_in_time = $row['appointment_in_time'];
  		$appointment_out_time = $row['appointment_out_time'];
  		$appointmentNote = $row['appointment_note'];
  		$barcode_number = $row['barcode_number'];
  		
  		//$uploadedphoto = 'dinesh';
  		$employee_visitor = $row['employee_visitor'];
  		$ex_visitor = $row['ex_visitor'];
  		$forgot_lost = $row['forgot_lost'];
  			//Client Data
		$clientname = $row['client_id'];
		$phoneC1 = $row['phoneC'];
		$countriesC1 = $row['countryC'];
		$zipcodeC1 = $row['zipcodeC'];
		$state_id = $row['state'];
		$stateC_id = $row['stateC'];
		$address1C1 = $row['address1C'];
		$address2C1 = $row['address2C'];
		$emailC1 = $row['emailC'];
		$cityC1 = $row['cityC'];
		$clientnameV1 = $row['client_name'];
		$website1 = $row['website'];
		$faxC1 = $row['faxC'];
		$tools1=$row['tools'];
		$toolscheck=$row['toolscheck'];
		$baggegetoken1=$row['baggegetoken'];
		$baggegetcheck=$row['baggegetcheck'];
		$depositetag1=$row['depositetag'];
		$depositetcheck=$row['depositetcheck'];
		$shopFloor = $row['shopFloor'];

		$project_name1 = $row['project_name'];
		$project_id1 = $row['project_id'];
		$user_otp = $row['user_otp'];

		//User Data
		if($_REQUEST['copy1']!='copy')
		{
			$visitorName = $row['contact_id'];
			$phone1 = $row['phone'];
			$countries1 = $row['country'];
			$zipcode1 = $row['zip'];
			$state_id = $row['state'];
			$address11 = $row['address1'];
			$address21 = $row['address2'];
			$email1 = $row['email'];
			$city1 = $row['city'];
			$firstname1 = $row['first_name'];
			$lastname1 = $row['last_name'];
			$jobtitle1 = $row['job_title'];
			$middlename1 = $row['middle_name'];
			$mobile1 = $row['mobile'];
			$fax1 = $row['fax'];
			$countryofOrigin1 = $row['country_of_origin'];
			$passport1 = $row['passport'];
			$vistor_type = $row['visitor_type_id'];
			$check=1;
		}
		
		$rfid=$row['rf_id'];
		$rfid_no1=$row['rfid_no'];
		$rfidcheck=$row['rfid_check'];
		$laptop1=$row['laptop'];
		$laptopcheck=$row['laptopcheck'];
		$phonecam1=$row['phonecam'];
		$phonecamcheck=$row['phonecamcheck'];
		$pendrive1=$row['pendrive'];
		$pendrivecheck=$row['pendrivecheck'];
		$cd1=$row['cd'];
		$cdcheck=$row['cdcheck'];
		$others1=$row['others'];
		$otherscheck=$row['otherscheck'];
  		$vehicle1=$row['vehicle'];
  		$lunch=$row['lunch'];
  		$snacks=$row['snacks'];
  		$dinner=$row['dinner'];
  		$breakfast=$row['breakfast'];
  		$multiday = $row['multiday'];
  		if($row['multiday']==1)
  		{ 
  		if($row['appointment_date']!='' && $_REQUEST['appointment_date']!='')
  			{ 
  			    $fromdate = $row['appointment_date'];
  			    $todate = $row['to_date'];
  			}else
  			{ 
  				$fromdate = $row['appointment_date'];
  				$todate = $row['to_date'];
  			}
  		}

  	}



  	}
  	
  
  	else
  {


      if($aes->decrypt($_SESSION['location_id'])==9999)
  	{
  		$departmentDummy = " left outer join department_dumy dp on (dp.dept_id = us.dept_id)";
  	}
	else
  	{
  		$departmentDummy = " left outer join department dp on (dp.dept_id = us.dept_id)";
  	}
  //	echo $employee_visitor;die;
  	//echo "<script>alert('Empployee Query')</script>";
  		$query4 =" select ass.schedule_id, ass.contact_id, ass.client_id, if(ass.appointment_date<date_format(?,'%Y-%m-%d'),date_format(?,'%Y-%m-%d'),date_format(ass.appointment_date,'%Y-%m-%d')) newvisitordate, date_format(ass.appointment_date,'%Y-%m-%d') appointment_date, ass.appointment_in_time,
				    ass.appointment_out_time, ass.appointment_note, ass.updated_time, ass.updated_by,
				    ass.appointment_deleted, ass.host_id, date_format(ass.from_date,'%Y-%m-%d') from_date,date_format(ass.to_date,'%Y-%m-%d') to_date, ass.barcode_number,
				    ass.actual_in_time, ass.actual_out_time, ass.image, ass.location_id, ass.multiday, ass.visitor_type_id, ass.employee_visitor,
				    us.user_id, us.user_name,  us.first_name, us.last_name, us.email,
				    us.phone, us.user_deleted, us.user_type, us.p_id, us.city, us.country,
				    us.updated_by, us.update_timestamp, us.state, us.code, us.manager,
				    us.job_title, us.dept_id, us.blood_group, us.emergency_number, us.employee_type,
				    us.address1, us.address2, us.subdept_id, us.fax,us.upload_photo_loc,ass.ex_visitor,ass.forgot_lost,'Mahindra & Mahindra' client_name1,'1' client_id1,ifnull(dept_name,'') dept_name,vli.authen_code,vli.baggegetoken,vli.depositetag,vli.tools,vli.toolscheck,vli.baggegetcheck,vli.depositetcheck
				    ,ass.rf_id,ass.rfid_no,ass.rfid_check
				    from appointment_schedule ass
				    join users us on (us.user_id = ass.contact_id) ".$departmentDummy."
				    join visitor_location_inout vli on (vli.schedule_id = ass.schedule_id and vli.deleted=0)
				    where  us.user_deleted = 0 and ass.schedule_id=? and ass.deleted=0 and ass.appointment_deleted = 0";
  		
  		

//   	echo "=====".$date."---".$date."----".$schedule_id."===============EMLOYEE====".$query4;die;
	$results = $conn->prepare($query4);
	$results->execute(array($date,$date,$schedule_id));
	
	$data = "";
	if($row =$results->fetch())
  	{
  		$client_id = $row['client_id'];
  		$authenCode = $row['authen_code'];
  		if($_REQUEST['copy1']!='copy')
  		{
  			$appointment_dateV = $row['appointment_date'];
  			$uploadedphoto = $row['upload_photo_loc'];
  			
  		}else
  		{
  			$appointment_dateV = $row['newvisitordate'];
  			$AddVisitoruploadedphoto=1;
  		}
  		
  		$department_name =$row['dept_name'];
  		$department_nameIDD =$row['dept_id'];
  		$appointment_in_time = $row['appointment_in_time'];
  		$appointment_out_time = $row['appointment_out_time'];
  		$appointmentNote = $row['appointment_note'];
  		$barcode_number = $row['barcode_number'];
  		
  		$employee_visitor = $row['employee_visitor'];
  		$ex_visitor = $row['ex_visitor'];
  		$forgot_lost = $row['forgot_lost'];
  		$departmentNameVa = $row['dept_name'];

		//client data
		$clientname = $row['client_id1'];
		$clientnameV1 = $row['client_name1'];

		//User Data
		if($_REQUEST['copy1']!='copy')
		{
			$visitorName = $row['contact_id'];
			$phone1 = '';//$row['phone'];
			$countries1 = $row['country'];
			$state1 = $row['state'];
			$address11 = $row['address1'];
			$address21 = $row['address2'];
			$email1 = $row['email'];
			$city1 = $row['city'];
			$firstname1 = $row['first_name'];
			$lastname1 = $row['last_name'];
			$jobtitle1 = $row['job_title'];
			$middlename1 = $row['middle_name'];
			
			$mobile1 = $row['phone'];
			$fax1 = $row['fax'];
			$vistor_type = $row['visitor_type_id'];
			$check=1;
		}
		$rfid=$row['rf_id'];
		$rfid_no1=$row['rfid_no'];
		$rfidcheck=$row['rfid_check'];
		$laptop1=$row['laptop'];
		$laptopcheck=$row['laptopcheck'];
		$phonecam1=$row['phonecam'];
		$phonecamcheck=$row['phonecamcheck'];
		$pendrive1=$row['pendrive'];
		$pendrivecheck=$row['pendrivecheck'];
		$cd1=$row['cd'];
		$cdcheck=$row['cdcheck'];
		$others1=$row['others'];
		$otherscheck=$row['otherscheck'];
  		$vehicle1=$row['vehicle'];
  		$lunch=$row['lunch'];
  		$snacks=$row['snacks'];
  		$dinner=$row['dinner'];
  		$breakfast=$row['breakfast'];
  		$multiday = $row['multiday'];
  		$tools1=$row['tools'];
		$toolscheck=$row['toolscheck'];
  		$baggegetoken1=$row['baggegetoken'];
		$baggegetcheck=$row['baggegetcheck'];
		$depositetag1=$row['depositetag'];
		$depositetcheck=$row['depositetcheck'];

  		if($row['multiday']==1)
  		{
  		    if($row['appointment_date']!='' && $_REQUEST['appointment_date']!='')
  		    {
  		        $fromdate = $row['appointment_date'];
  		        $todate = $row['to_date'];
  		    }else
  		    {
  		        $fromdate = $row['appointment_date'];
  		        $todate = $row['to_date'];
  		    }
  		}
  		
  	}

 
  //	echo "visitorName=".$employee_visitor;die;
 

  	}


  	if($aes->decrypt($_SESSION['location_id'])==9999)
		{
			$queryDept ="  select u.user_id,concat(u.first_name,' ',ifnull(u.last_name,''),' ','(',IFNULL(d.dept_name,''),'-',u.email,'-',ifnull(u.phone,''),')') name,d.dept_id,d.dept_name,tmi.purpose_id,u.email,u.phone,
	  			time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,tmi.meeting_room
	  			from to_meet_info tmi
			    left join department_dumy d on (d.dept_id = tmi.department_id)
			    join users u on (u.user_id = tmi.host_id)
			    where tmi.appointment_id = ? and tmi.deleted=0";

			    //echo $queryDept."ddddddddddddddd";	
			    $results = $conn->prepare($queryDept);
	$results->execute(array($schedule_id));
		}
		else
		{
			$queryDept ="  select u.user_id,concat(u.first_name,' ',ifnull(u.last_name,''),' ','(',IFNULL(d.dept_name,''),'-',u.email,'-',ifnull(u.phone,''),')') name,d.dept_id,d.dept_name,tmi.purpose_id,u.email,u.phone,
	  			time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,tmi.meeting_room
	  			from to_meet_info tmi
			    left join department d on (d.dept_id = tmi.department_id)
			    join users u on (u.user_id = tmi.host_id)
			    where tmi.appointment_id = ? and tmi.deleted=0";	
			    $results = $conn->prepare($queryDept);
	$results->execute(array($schedule_id));
		}
	//echo $queryDept;die;
	
		
	//$results = mysql_query($queryDept) or die(mysql_error());

	$count = 0;
$dataarray1 = array();
	$editDept = "";
	while($row = $results->fetch())
  	{
         $count++;
    $dataarray1[$count-1]["dept_id"] = $row['dept_id'];
    $dataarray1[$count-1]["dept_name"] = $row['dept_name'];
    $dataarray1[$count-1]["user_id"] = $row['user_id'];
    $dataarray1[$count-1]["name"] = $row['name'];
    $dataarray1[$count-1]["purpose_id"] = $row['purpose_id'];
    $dataarray1[$count-1]["dept_id"] = $row['dept_id'];
    $dataarray1[$count-1]["dept_name"] = $row['dept_name'];
    $dataarray1[$count-1]["email"] = $row['email'];
    $dataarray1[$count-1]["phone"] = $row['phone'];
    $dataarray1[$count-1]["to_meet_in_time"] = $row['to_meet_in_time'];
     $dataarray1[$count-1]["meeting_room"] = $row['meeting_room'];
    $dataarray1[$count-1]["to_meet_out_time"] = $row['to_meet_out_time'];
  	/*	$editDept = $row['dept_id']."@!".addslashes($row['dept_name'])."@!".$row['user_id']."@!".addslashes($row['name'])."@!".
  		$row['purpose_id']."@!".addslashes($row['email'])."@!".$row['phone']."@!".$row['to_meet_in_time']."@!".$row['to_meet_out_time']."@!".
  		$row['meeting_room']."##".$editDept;*/
		//echo $editDept;
  	}

	$_SESSION['visitor_id']=$visitorName;
  	$_SESSION['employee_visitor'] = $employee_visitor;
	$_SESSION['schedule_id']=$_REQUEST['schedule_id'];
	$_SESSION['uploaded_image'] = $row['upload_photo_loc'];
}
//echo "=====================================================";die;


//State DropDown
$get_state= "select state_id, state_option_name from vms_state";
//echo $get_state;
$result1 = $conn->prepare($get_state);
$result1->execute();

$visitorstate = "";
while($row = $result1->fetch())
//		while($row = mysql_fetch_array($results))
{
    $visitorstate = $row['state_id']."@!".$row['state_option_name']."#".$visitorstate;
    
}

$get_stateC= "select state_id, state_option_name from vms_state";
    //echo $get_state;
$resultC1 = $conn->prepare($get_stateC);
$resultC1->execute();

$visitorstateC = "";
while($row = $resultC1->fetch())
//		while($row = mysql_fetch_array($results))
{
    $visitorstateC = $row['state_id']."@!".$row['state_option_name']."#".$visitorstateC;
    
}



//To Meet Info Department Query
$dept_query ="select dept_id,dept_name from department";
$dept_results = $conn->prepare($dept_query);
$dept_results->execute();


//$dept = "";
// while($row = $dept_results->fetch())
// //		while($row = mysql_fetch_array($results))
// {
//    // $dept = $row['dept_id']."@!".$row['dept_name']."#".$dept;
    
// } 
//End DropDown    






$queryp =" select vp.purpose_id,vp.purpose_name from visitor_purpose vp where purpose_deleted=0 and location_id=?";
//$results = mysql_query($query) or die(mysql_error());
$resultsp = $conn->prepare($queryp);
$resultsp->execute(array($locationId));

	    $query =" select vp.purpose_id,vp.purpose_name from visitor_purpose vp where purpose_deleted=0 and location_id=".$locationId;
		//$results = mysql_query($query) or die(mysql_error());
		$results = $conn->prepare($query);
		$results->execute();
		
		$visitorPurpose = "";
		while($row = $results->fetch())
	  	{
	  		$visitorPurpose = $row['purpose_id']."@!".$row['purpose_name']."#".$visitorPurpose;
        }
        
        
       
//         echo "<pre>";
//         print_r($_REQUEST);
//         echo "</pre>";  
        
 /* Add ADDER Meeting Room Code */
 $meetingqueryM =" select mr.meeting_room_id,mr.meeting_room_name from meeting_room mr where meeting_room_deleted=0 and location_id=?";
 $resultsM = $conn->prepare($meetingqueryM);
 $resultsM->execute(array($locationId));
       
        
	  	$meetingquery =" select mr.meeting_room_id,mr.meeting_room_name from meeting_room mr where meeting_room_deleted=0 and location_id=".$locationId;

		//$results = mysql_query($meetingquery) or die(mysql_error());
		$results1 = $conn->prepare($meetingquery);
		$results1->execute();
	
		
		$meetingroom = "";
		while($row = $results1->fetch())
	  	{
	  		$meetingroom = $row['meeting_room_id']."@!".$row['meeting_room_name']."#".$meetingroom;

	  	}
	
	 $query =" select vt.visitor_type_id,vt.visitor_type_name from visitor_type vt where vt.vtype_deleted = 0 and location_id=".$locationId;


		//$results = mysql_query($query) or die(mysql_error());
		$results = $conn->prepare($query);
		$results->execute();
		$visitorType = "";

		while($row = $results->fetch())
	  	{
	  		$visitorType = $row['visitor_type_id']."@!".$row['visitor_type_name']."#".$visitorType;

	  	}

	  	
	  	
	  	
	  	$firstname="
                <div class='row'>
                      <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                            <label>First Name <b style ='color: red;' class='stared'> *</b></label>
                            <input type='text' name='firstname' id='firstname' class='form-control srchbox' value='$firstname1'/>
                      </div>";
	  	
        $middlename= "
                 <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Middle Name<b style ='color: red;' class='stared'> *</b></label>
		                <input type='text' class='form-control' name='middlename' id='middlename' width='60' value='$middlename1' />
					</div> ";
	  	
	  	$lastname="
                    <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                        <label>Last Name<b style ='color: red;' class='stared'> *</b></label>
		                <input type='text' name='lastname' id='lastname'  class='form-control srchbox' value='$lastname1'/>
		           </div>";

	  
	 	$visitortype="  <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Vistor Type<b style ='color: red;' class='stared'>*</b></label>
						 <select id='visitortype' name='visitortype' class='form-control select2'><option value='***'>Select Visitor Type</option></select>
					</div>";
	
	    $email="
            <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >Email<b style ='color: red;' class='stared'> *</b></label>
		         <input type='text' name='email' id='email' class='form-control srchbox' value='$email1'/>
			</div>";

	   $mobile="
                 <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Phone / Mobile<b style ='color: red;' class='stared'> *</b></label>
				 <input type='text' name='mobile' id='mobile' class='form-control srchbox' value='$mobile1'/>
              </div>";

//         $fax="
//                 <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
//                          <label >Fax<b style ='color: red;' class='stared'> *</b></label>
// 				<input type='text' name='fax' id='fax' class='form-control srchbox' value='$fax1'/>
// 		   </div>";


        $address1="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >Address 1<b style ='color: red;' class='stared'> *</b></label>
				<input type='text' name='address1' id='address1' class='form-control srchbox' value='$address11'/>
		   </div>";

    $address2="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >Address 2<b style ='color: red;' class='stared'> *</b></label>
				<input type='text' name='address2' id='address2' class='form-control srchbox' value='$address21'/>
		   </div>";

	$zipcode="<div class='col-lg-4  col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >Zip Code<b style ='color: red;' class='stared'> *</b></label>
				<input type='text' name='zipcode' id='zipcode' class='form-control srchbox' value='$zipcode1'/>
		   </div>";

	$city="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >City<b style ='color: red;' class='stared'> *</b></label>
				<input type='text' name='city' id='city' class='form-control srchbox' autocomplete='off' value='$city1'/>
		   </div>";

	$state="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >State<b style ='color: red;' class='stared'> *</b></label>
                 <select name='state' id='state' class='form-control select2' value='$state1' ></select>
				
		   </div>";
	


	$countries="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >Country<b style ='color: red;' class='stared'> *</b></label>
		        <select id='countries' name='countries' class='form-control select2'>
					<option value='Afghanistan'>Afghanistan</option>
					<option value='ï¿½land Islands'>ï¿½land Islands</option>
					<option value='Albania'>Albania</option>
					<option value='Algeria'>Algeria</option>
					<option value='American Samoa'>American Samoa</option>
					<option value='Andorra'>Andorra</option>
					<option value='Angola'>Angola</option>
					<option value='Anguilla'>Anguilla</option>
					<option value='Antarctica'>Antarctica</option>
					<option value='Antigua and Barbuda'>Antigua and Barbuda</option>
					<option value='Argentina'>Argentina</option>
					<option value='Armenia'>Armenia</option>
					<option value='Aruba'>Aruba</option>
					<option value='Australia'>Australia</option>
					<option value='Austria'>Austria</option>
					<option value='Azerbaijan'>Azerbaijan</option>
					<option value='Bahamas'>Bahamas</option>
					<option value='Bahrain'>Bahrain</option>
					<option value='Bangladesh'>Bangladesh</option>
					<option value='Barbados'>Barbados</option>
					<option value='Belarus'>Belarus</option>
					<option value='Belgium'>Belgium</option>
					<option value='Belize'>Belize</option>
					<option value='Benin'>Benin</option>
					<option value='Bermuda'>Bermuda</option>
					<option value='Bhutan'>Bhutan</option>
					<option value='Bolivia'>Bolivia</option>
					<option value='Bosnia and Herzegovina'>Bosnia and Herzegovina</option>
					<option value='Botswana'>Botswana</option>
					<option value='Bouvet Island'>Bouvet Island</option>
					<option value='Brazil'>Brazil</option>
					<option value='British Indian Ocean Territory'>British Indian Ocean Territory</option>
					<option value='Brunei Darussalam'>Brunei Darussalam</option>
					<option value='Bulgaria'>Bulgaria</option>
					<option value='Burkina Faso'>Burkina Faso</option>
					<option value='Burundi'>Burundi</option>
					<option value='Cambodia'>Cambodia</option>
					<option value='Cameroon'>Cameroon</option>
					<option value='Canada'>Canada</option>
					<option value='Cape Verde'>Cape Verde</option>
					<option value='Cayman Islands'>Cayman Islands</option>
					<option value='Central African Republic'>Central African Republic</option>
					<option value='Chad'>Chad</option>
					<option value='Chile'>Chile</option>
					<option value='China'>China</option>
					<option value='Christmas Island'>Christmas Island</option>
					<option value='Cocos (Keeling) Islands'>Cocos (Keeling) Islands</option>
					<option value='Colombia'>Colombia</option>
					<option value='Comoros'>Comoros</option>
					<option value='Congo'>Congo</option>
					<option value='Congo, The Democratic Republic of The'>Congo, The Democratic Republic of The</option>
					<option value='Cook Islands'>Cook Islands</option>
					<option value='Costa Rica'>Costa Rica</option>
					<option value='Cote D'ivoire'>Cote D'ivoire</option>
					<option value='Croatia'>Croatia</option>
					<option value='Cuba'>Cuba</option>
					<option value='Cyprus'>Cyprus</option>
					<option value='Czech Republic'>Czech Republic</option>
					<option value='Denmark'>Denmark</option>
					<option value='Djibouti'>Djibouti</option>
					<option value='Dominica'>Dominica</option>
					<option value='Dominican Republic'>Dominican Republic</option>
					<option value='Ecuador'>Ecuador</option>
					<option value='Egypt'>Egypt</option>
					<option value='El Salvador'>El Salvador</option>
					<option value='Equatorial Guinea'>Equatorial Guinea</option>
					<option value='Eritrea'>Eritrea</option>
					<option value='Estonia'>Estonia</option>
					<option value='Ethiopia'>Ethiopia</option>
					<option value='Falkland Islands (Malvinas)'>Falkland Islands (Malvinas)</option>
					<option value='Faroe Islands'>Faroe Islands</option>
					<option value='Fiji'>Fiji</option>
					<option value='Finland'>Finland</option>
					<option value='France'>France</option>
					<option value='French Guiana'>French Guiana</option>
					<option value='French Polynesia'>French Polynesia</option>
					<option value='French Southern Territories'>French Southern Territories</option>
					<option value='Gabon'>Gabon</option>
					<option value='Gambia'>Gambia</option>
					<option value='Georgia'>Georgia</option>
					<option value='Germany'>Germany</option>
					<option value='Ghana'>Ghana</option>
					<option value='Gibraltar'>Gibraltar</option>
					<option value='Greece'>Greece</option>
					<option value='Greenland'>Greenland</option>
					<option value='Grenada'>Grenada</option>
					<option value='Guadeloupe'>Guadeloupe</option>
					<option value='Guam'>Guam</option>
					<option value='Guatemala'>Guatemala</option>
					<option value='Guernsey'>Guernsey</option>
					<option value='Guinea'>Guinea</option>
					<option value='Guinea-bissau'>Guinea-bissau</option>
					<option value='Guyana'>Guyana</option>
					<option value='Haiti'>Haiti</option>
					<option value='Heard Island and Mcdonald Islands'>Heard Island and Mcdonald Islands</option>
					<option value='Holy See (Vatican City State)'>Holy See (Vatican City State)</option>
					<option value='Honduras'>Honduras</option>
					<option value='Hong Kong'>Hong Kong</option>
					<option value='Hungary'>Hungary</option>
					<option value='Iceland'>Iceland</option>
					<option value='India' selected=true>India</option>
					<option value='Indonesia'>Indonesia</option>
					<option value='Iran, Islamic Republic of'>Iran, Islamic Republic of</option>
					<option value='Iraq'>Iraq</option>
					<option value='Ireland'>Ireland</option>
					<option value='Isle of Man'>Isle of Man</option>
					<option value='Israel'>Israel</option>
					<option value='Italy'>Italy</option>
					<option value='Jamaica'>Jamaica</option>
					<option value='Japan'>Japan</option>
					<option value='Jersey'>Jersey</option>
					<option value='Jordan'>Jordan</option>
					<option value='Kazakhstan'>Kazakhstan</option>
					<option value='Kenya'>Kenya</option>
					<option value='Kiribati'>Kiribati</option>
					<option value='Korea, Democratic People's Republic of'>Korea, Democratic People's Republic of</option>
					<option value='Korea, Republic of'>Korea, Republic of</option>
					<option value='Kuwait'>Kuwait</option>
					<option value='Kyrgyzstan'>Kyrgyzstan</option>
					<option value='Lao People's Democratic Republic'>Lao People's Democratic Republic</option>
					<option value='Latvia'>Latvia</option>
					<option value='Lebanon'>Lebanon</option>
					<option value='Lesotho'>Lesotho</option>
					<option value='Liberia'>Liberia</option>
					<option value='Libyan Arab Jamahiriya'>Libyan Arab Jamahiriya</option>
					<option value='Liechtenstein'>Liechtenstein</option>
					<option value='Lithuania'>Lithuania</option>
					<option value='Luxembourg'>Luxembourg</option>
					<option value='Macao'>Macao</option>
					<option value='Macedonia, The Former Yugoslav Republic of'>Macedonia, The Former Yugoslav Republic of</option>
					<option value='Madagascar'>Madagascar</option>
					<option value='Malawi'>Malawi</option>
					<option value='Malaysia'>Malaysia</option>
					<option value='Maldives'>Maldives</option>
					<option value='Mali'>Mali</option>
					<option value='Malta'>Malta</option>
					<option value='Marshall Islands'>Marshall Islands</option>
					<option value='Martinique'>Martinique</option>
					<option value='Mauritania'>Mauritania</option>
					<option value='Mauritius'>Mauritius</option>
					<option value='Mayotte'>Mayotte</option>
					<option value='Mexico'>Mexico</option>
					<option value='Micronesia, Federated States of'>Micronesia, Federated States of</option>
					<option value='Moldova, Republic of'>Moldova, Republic of</option>
					<option value='Monaco'>Monaco</option>
					<option value='Mongolia'>Mongolia</option>
					<option value='Montenegro'>Montenegro</option>
					<option value='Montserrat'>Montserrat</option>
					<option value='Morocco'>Morocco</option>
					<option value='Mozambique'>Mozambique</option>
					<option value='Myanmar'>Myanmar</option>
					<option value='Namibia'>Namibia</option>
					<option value='Nauru'>Nauru</option>
					<option value='Nepal'>Nepal</option>
					<option value='Netherlands'>Netherlands</option>
					<option value='Netherlands Antilles'>Netherlands Antilles</option>
					<option value='New Caledonia'>New Caledonia</option>
					<option value='New Zealand'>New Zealand</option>
					<option value='Nicaragua'>Nicaragua</option>
					<option value='Niger'>Niger</option>
					<option value='Nigeria'>Nigeria</option>
					<option value='Niue'>Niue</option>
					<option value='Norfolk Island'>Norfolk Island</option>
					<option value='Northern Mariana Islands'>Northern Mariana Islands</option>
					<option value='Norway'>Norway</option>
					<option value='Oman'>Oman</option>
					<option value='Pakistan'>Pakistan</option>
					<option value='Palau'>Palau</option>
					<option value='Palestinian Territory, Occupied'>Palestinian Territory, Occupied</option>
					<option value='Panama'>Panama</option>
					<option value='Papua New Guinea'>Papua New Guinea</option>
					<option value='Paraguay'>Paraguay</option>
					<option value='Peru'>Peru</option>
					<option value='Philippines'>Philippines</option>
					<option value='Pitcairn'>Pitcairn</option>
					<option value='Poland'>Poland</option>
					<option value='Portugal'>Portugal</option>
					<option value='Puerto Rico'>Puerto Rico</option>
					<option value='Qatar'>Qatar</option>
					<option value='Reunion'>Reunion</option>
					<option value='Romania'>Romania</option>
					<option value='Russian Federation'>Russian Federation</option>
					<option value='Rwanda'>Rwanda</option>
					<option value='Saint Helena'>Saint Helena</option>
					<option value='Saint Kitts and Nevis'>Saint Kitts and Nevis</option>
					<option value='Saint Lucia'>Saint Lucia</option>
					<option value='Saint Pierre and Miquelon'>Saint Pierre and Miquelon</option>
					<option value='Saint Vincent and The Grenadines'>Saint Vincent and The Grenadines</option>
					<option value='Samoa'>Samoa</option>
					<option value='San Marino'>San Marino</option>
					<option value='Sao Tome and Principe'>Sao Tome and Principe</option>
					<option value='Saudi Arabia'>Saudi Arabia</option>
					<option value='Senegal'>Senegal</option>
					<option value='Serbia'>Serbia</option>
					<option value='Seychelles'>Seychelles</option>
					<option value='Sierra Leone'>Sierra Leone</option>
					<option value='Singapore'>Singapore</option>
					<option value='Slovakia'>Slovakia</option>
					<option value='Slovenia'>Slovenia</option>
					<option value='Solomon Islands'>Solomon Islands</option>
					<option value='Somalia'>Somalia</option>
					<option value='South Africa'>South Africa</option>
					<option value='South Georgia and The South Sandwich Islands'>South Georgia and The South Sandwich Islands</option>
					<option value='Spain'>Spain</option>
					<option value='Sri Lanka'>Sri Lanka</option>
					<option value='Sudan'>Sudan</option>
					<option value='Suriname'>Suriname</option>
					<option value='Svalbard and Jan Mayen'>Svalbard and Jan Mayen</option>
					<option value='Swaziland'>Swaziland</option>
					<option value='Sweden'>Sweden</option>
					<option value='Switzerland'>Switzerland</option>
					<option value='Syrian Arab Republic'>Syrian Arab Republic</option>
					<option value='Taiwan, Province of China'>Taiwan, Province of China</option>
					<option value='Tajikistan'>Tajikistan</option>
					<option value='Tanzania, United Republic of'>Tanzania, United Republic of</option>
					<option value='Thailand'>Thailand</option>
					<option value='Timor-leste'>Timor-leste</option>
					<option value='Togo'>Togo</option>
					<option value='Tokelau'>Tokelau</option>
					<option value='Tonga'>Tonga</option>
					<option value='Trinidad and Tobago'>Trinidad and Tobago</option>
					<option value='Tunisia'>Tunisia</option>
					<option value='Turkey'>Turkey</option>
					<option value='Turkmenistan'>Turkmenistan</option>
					<option value='Turks and Caicos Islands'>Turks and Caicos Islands</option>
					<option value='Tuvalu'>Tuvalu</option>
					<option value='Uganda'>Uganda</option>
					<option value='Ukraine'>Ukraine</option>
					<option value='United Arab Emirates'>United Arab Emirates</option>
					<option value='United Kingdom'>United Kingdom</option>
					<option value='United States'>United States</option>
					<option value='United States Minor Outlying Islands'>United States Minor Outlying Islands</option>
					<option value='Uruguay'>Uruguay</option>
					<option value='Uzbekistan'>Uzbekistan</option>
					<option value='Vanuatu'>Vanuatu</option>
					<option value='Venezuela'>Venezuela</option>
					<option value='Viet Nam'>Viet Nam</option>
					<option value='Virgin Islands, British'>Virgin Islands, British</option>
					<option value='Virgin Islands, U.S.'>Virgin Islands, U.S.</option>
					<option value='Wallis and Futuna'>Wallis and Futuna</option>
					<option value='Western Sahara'>Western Sahara</option>
					<option value='Yemen'>Yemen</option>
					<option value='Zambia'>Zambia</option>
					<option value='Zimbabwe'>Zimbabwe</option>
				</select>
		        	</div>";

		        	$countryofOrigin="<div class=' col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                         <label >Country Of Origin <b style ='color: red;' class='stared'> *</b></label>
							        <select id='countryofOrigin' name='countryofOrigin' class='form-control select2'>
										<option value='Afghanistan'>Afghanistan</option>
										<option value='ï¿½land Islands'>ï¿½land Islands</option>
										<option value='Albania'>Albania</option>
										<option value='Algeria'>Algeria</option>
										<option value='American Samoa'>American Samoa</option>
										<option value='Andorra'>Andorra</option>
										<option value='Angola'>Angola</option>
										<option value='Anguilla'>Anguilla</option>
										<option value='Antarctica'>Antarctica</option>
										<option value='Antigua and Barbuda'>Antigua and Barbuda</option>
										<option value='Argentina'>Argentina</option>
										<option value='Armenia'>Armenia</option>
										<option value='Aruba'>Aruba</option>
										<option value='Australia'>Australia</option>
										<option value='Austria'>Austria</option>
										<option value='Azerbaijan'>Azerbaijan</option>
										<option value='Bahamas'>Bahamas</option>
										<option value='Bahrain'>Bahrain</option>
										<option value='Bangladesh'>Bangladesh</option>
										<option value='Barbados'>Barbados</option>
										<option value='Belarus'>Belarus</option>
										<option value='Belgium'>Belgium</option>
										<option value='Belize'>Belize</option>
										<option value='Benin'>Benin</option>
										<option value='Bermuda'>Bermuda</option>
										<option value='Bhutan'>Bhutan</option>
										<option value='Bolivia'>Bolivia</option>
										<option value='Bosnia and Herzegovina'>Bosnia and Herzegovina</option>
										<option value='Botswana'>Botswana</option>
										<option value='Bouvet Island'>Bouvet Island</option>
										<option value='Brazil'>Brazil</option>
										<option value='British Indian Ocean Territory'>British Indian Ocean Territory</option>
										<option value='Brunei Darussalam'>Brunei Darussalam</option>
										<option value='Bulgaria'>Bulgaria</option>
										<option value='Burkina Faso'>Burkina Faso</option>
										<option value='Burundi'>Burundi</option>
										<option value='Cambodia'>Cambodia</option>
										<option value='Cameroon'>Cameroon</option>
										<option value='Canada'>Canada</option>
										<option value='Cape Verde'>Cape Verde</option>
										<option value='Cayman Islands'>Cayman Islands</option>
										<option value='Central African Republic'>Central African Republic</option>
										<option value='Chad'>Chad</option>
										<option value='Chile'>Chile</option>
										<option value='China'>China</option>
										<option value='Christmas Island'>Christmas Island</option>
										<option value='Cocos (Keeling) Islands'>Cocos (Keeling) Islands</option>
										<option value='Colombia'>Colombia</option>
										<option value='Comoros'>Comoros</option>
										<option value='Congo'>Congo</option>
										<option value='Congo, The Democratic Republic of The'>Congo, The Democratic Republic of The</option>
										<option value='Cook Islands'>Cook Islands</option>
										<option value='Costa Rica'>Costa Rica</option>
										<option value='Cote D'ivoire'>Cote D'ivoire</option>
										<option value='Croatia'>Croatia</option>
										<option value='Cuba'>Cuba</option>
										<option value='Cyprus'>Cyprus</option>
										<option value='Czech Republic'>Czech Republic</option>
										<option value='Denmark'>Denmark</option>
										<option value='Djibouti'>Djibouti</option>
										<option value='Dominica'>Dominica</option>
										<option value='Dominican Republic'>Dominican Republic</option>
										<option value='Ecuador'>Ecuador</option>
										<option value='Egypt'>Egypt</option>
										<option value='El Salvador'>El Salvador</option>
										<option value='Equatorial Guinea'>Equatorial Guinea</option>
										<option value='Eritrea'>Eritrea</option>
										<option value='Estonia'>Estonia</option>
										<option value='Ethiopia'>Ethiopia</option>
										<option value='Falkland Islands (Malvinas)'>Falkland Islands (Malvinas)</option>
										<option value='Faroe Islands'>Faroe Islands</option>
										<option value='Fiji'>Fiji</option>
										<option value='Finland'>Finland</option>
										<option value='France'>France</option>
										<option value='French Guiana'>French Guiana</option>
										<option value='French Polynesia'>French Polynesia</option>
										<option value='French Southern Territories'>French Southern Territories</option>
										<option value='Gabon'>Gabon</option>
										<option value='Gambia'>Gambia</option>
										<option value='Georgia'>Georgia</option>
										<option value='Germany'>Germany</option>
										<option value='Ghana'>Ghana</option>
										<option value='Gibraltar'>Gibraltar</option>
										<option value='Greece'>Greece</option>
										<option value='Greenland'>Greenland</option>
										<option value='Grenada'>Grenada</option>
										<option value='Guadeloupe'>Guadeloupe</option>
										<option value='Guam'>Guam</option>
										<option value='Guatemala'>Guatemala</option>
										<option value='Guernsey'>Guernsey</option>
										<option value='Guinea'>Guinea</option>
										<option value='Guinea-bissau'>Guinea-bissau</option>
										<option value='Guyana'>Guyana</option>
										<option value='Haiti'>Haiti</option>
										<option value='Heard Island and Mcdonald Islands'>Heard Island and Mcdonald Islands</option>
										<option value='Holy See (Vatican City State)'>Holy See (Vatican City State)</option>
										<option value='Honduras'>Honduras</option>
										<option value='Hong Kong'>Hong Kong</option>
										<option value='Hungary'>Hungary</option>
										<option value='Iceland'>Iceland</option>
										<option value='India' selected=true>India</option>
										<option value='Indonesia'>Indonesia</option>
										<option value='Iran, Islamic Republic of'>Iran, Islamic Republic of</option>
										<option value='Iraq'>Iraq</option>
										<option value='Ireland'>Ireland</option>
										<option value='Isle of Man'>Isle of Man</option>
										<option value='Israel'>Israel</option>
										<option value='Italy'>Italy</option>
										<option value='Jamaica'>Jamaica</option>
										<option value='Japan'>Japan</option>
										<option value='Jersey'>Jersey</option>
										<option value='Jordan'>Jordan</option>
										<option value='Kazakhstan'>Kazakhstan</option>
										<option value='Kenya'>Kenya</option>
										<option value='Kiribati'>Kiribati</option>
										<option value='Korea, Democratic People's Republic of'>Korea, Democratic People's Republic of</option>
										<option value='Korea, Republic of'>Korea, Republic of</option>
										<option value='Kuwait'>Kuwait</option>
										<option value='Kyrgyzstan'>Kyrgyzstan</option>
										<option value='Lao People's Democratic Republic'>Lao People's Democratic Republic</option>
										<option value='Latvia'>Latvia</option>
										<option value='Lebanon'>Lebanon</option>
										<option value='Lesotho'>Lesotho</option>
										<option value='Liberia'>Liberia</option>
										<option value='Libyan Arab Jamahiriya'>Libyan Arab Jamahiriya</option>
										<option value='Liechtenstein'>Liechtenstein</option>
										<option value='Lithuania'>Lithuania</option>
										<option value='Luxembourg'>Luxembourg</option>
										<option value='Macao'>Macao</option>
										<option value='Macedonia, The Former Yugoslav Republic of'>Macedonia, The Former Yugoslav Republic of</option>
										<option value='Madagascar'>Madagascar</option>
										<option value='Malawi'>Malawi</option>
										<option value='Malaysia'>Malaysia</option>
										<option value='Maldives'>Maldives</option>
										<option value='Mali'>Mali</option>
										<option value='Malta'>Malta</option>
										<option value='Marshall Islands'>Marshall Islands</option>
										<option value='Martinique'>Martinique</option>
										<option value='Mauritania'>Mauritania</option>
										<option value='Mauritius'>Mauritius</option>
										<option value='Mayotte'>Mayotte</option>
										<option value='Mexico'>Mexico</option>
										<option value='Micronesia, Federated States of'>Micronesia, Federated States of</option>
										<option value='Moldova, Republic of'>Moldova, Republic of</option>
										<option value='Monaco'>Monaco</option>
										<option value='Mongolia'>Mongolia</option>
										<option value='Montenegro'>Montenegro</option>
										<option value='Montserrat'>Montserrat</option>
										<option value='Morocco'>Morocco</option>
										<option value='Mozambique'>Mozambique</option>
										<option value='Myanmar'>Myanmar</option>
										<option value='Namibia'>Namibia</option>
										<option value='Nauru'>Nauru</option>
										<option value='Nepal'>Nepal</option>
										<option value='Netherlands'>Netherlands</option>
										<option value='Netherlands Antilles'>Netherlands Antilles</option>
										<option value='New Caledonia'>New Caledonia</option>
										<option value='New Zealand'>New Zealand</option>
										<option value='Nicaragua'>Nicaragua</option>
										<option value='Niger'>Niger</option>
										<option value='Nigeria'>Nigeria</option>
										<option value='Niue'>Niue</option>
										<option value='Norfolk Island'>Norfolk Island</option>
										<option value='Northern Mariana Islands'>Northern Mariana Islands</option>
										<option value='Norway'>Norway</option>
										<option value='Oman'>Oman</option>
										<option value='Pakistan'>Pakistan</option>
										<option value='Palau'>Palau</option>
										<option value='Palestinian Territory, Occupied'>Palestinian Territory, Occupied</option>
										<option value='Panama'>Panama</option>
										<option value='Papua New Guinea'>Papua New Guinea</option>
										<option value='Paraguay'>Paraguay</option>
										<option value='Peru'>Peru</option>
										<option value='Philippines'>Philippines</option>
										<option value='Pitcairn'>Pitcairn</option>
										<option value='Poland'>Poland</option>
										<option value='Portugal'>Portugal</option>
										<option value='Puerto Rico'>Puerto Rico</option>
										<option value='Qatar'>Qatar</option>
										<option value='Reunion'>Reunion</option>
										<option value='Romania'>Romania</option>
										<option value='Russian Federation'>Russian Federation</option>
										<option value='Rwanda'>Rwanda</option>
										<option value='Saint Helena'>Saint Helena</option>
										<option value='Saint Kitts and Nevis'>Saint Kitts and Nevis</option>
										<option value='Saint Lucia'>Saint Lucia</option>
										<option value='Saint Pierre and Miquelon'>Saint Pierre and Miquelon</option>
										<option value='Saint Vincent and The Grenadines'>Saint Vincent and The Grenadines</option>
										<option value='Samoa'>Samoa</option>
										<option value='San Marino'>San Marino</option>
										<option value='Sao Tome and Principe'>Sao Tome and Principe</option>
										<option value='Saudi Arabia'>Saudi Arabia</option>
										<option value='Senegal'>Senegal</option>
										<option value='Serbia'>Serbia</option>
										<option value='Seychelles'>Seychelles</option>
										<option value='Sierra Leone'>Sierra Leone</option>
										<option value='Singapore'>Singapore</option>
										<option value='Slovakia'>Slovakia</option>
										<option value='Slovenia'>Slovenia</option>
										<option value='Solomon Islands'>Solomon Islands</option>
										<option value='Somalia'>Somalia</option>
										<option value='South Africa'>South Africa</option>
										<option value='South Georgia and The South Sandwich Islands'>South Georgia and The South Sandwich Islands</option>
										<option value='Spain'>Spain</option>
										<option value='Sri Lanka'>Sri Lanka</option>
										<option value='Sudan'>Sudan</option>
										<option value='Suriname'>Suriname</option>
										<option value='Svalbard and Jan Mayen'>Svalbard and Jan Mayen</option>
										<option value='Swaziland'>Swaziland</option>
										<option value='Sweden'>Sweden</option>
										<option value='Switzerland'>Switzerland</option>
										<option value='Syrian Arab Republic'>Syrian Arab Republic</option>
										<option value='Taiwan, Province of China'>Taiwan, Province of China</option>
										<option value='Tajikistan'>Tajikistan</option>
										<option value='Tanzania, United Republic of'>Tanzania, United Republic of</option>
										<option value='Thailand'>Thailand</option>
										<option value='Timor-leste'>Timor-leste</option>
										<option value='Togo'>Togo</option>
										<option value='Tokelau'>Tokelau</option>
										<option value='Tonga'>Tonga</option>
										<option value='Trinidad and Tobago'>Trinidad and Tobago</option>
										<option value='Tunisia'>Tunisia</option>
										<option value='Turkey'>Turkey</option>
										<option value='Turkmenistan'>Turkmenistan</option>
										<option value='Turks and Caicos Islands'>Turks and Caicos Islands</option>
										<option value='Tuvalu'>Tuvalu</option>
										<option value='Uganda'>Uganda</option>
										<option value='Ukraine'>Ukraine</option>
										<option value='United Arab Emirates'>United Arab Emirates</option>
										<option value='United Kingdom'>United Kingdom</option>
										<option value='United States'>United States</option>
										<option value='United States Minor Outlying Islands'>United States Minor Outlying Islands</option>
										<option value='Uruguay'>Uruguay</option>
										<option value='Uzbekistan'>Uzbekistan</option>
										<option value='Vanuatu'>Vanuatu</option>
										<option value='Venezuela'>Venezuela</option>
										<option value='Viet Nam'>Viet Nam</option>
										<option value='Virgin Islands, British'>Virgin Islands, British</option>
										<option value='Virgin Islands, U.S.'>Virgin Islands, U.S.</option>
										<option value='Wallis and Futuna'>Wallis and Futuna</option>
										<option value='Western Sahara'>Western Sahara</option>
										<option value='Yemen'>Yemen</option>
										<option value='Zambia'>Zambia</option>
										<option value='Zimbabwe'>Zimbabwe</option>
									</select>
							        	</div>";

	$passport=" <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>    
                <label >Passport<b style ='color: red;' class='stared'> *</b></label>
					<input type='text' name='passport' id='passport' class='form-control srchbox' autocomplete='off' value='$passport1'/>
		           </div>";

	$clientnameV="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels typeahead'> 
                        <label>Company Name<b style ='color: red;' class='stared'> *</b></label>
			    <input type='text' name='clientnameV' id='clientnameV' class='form-control srchbox' value='$clientnameV1'/>
				<input type='hidden' id='clientname' name='clientname' value='$clientname'>
				</div>";

	$emailC="  <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                            <label >Email<b style ='color: red;' class='stared'> *</b></label>
		                     <input type='text' name='emailC' id='emailC' class='form-control srchbox' autocomplete='off' value='$emailC1'/>
			            </div>";

	$website="     <div class=' col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Website<b style ='color: red;' class='stared'> *</b></label>
					     <input type='text' name='website' id='website' class='form-control srchbox' value='$website1'/>
			       </div>";
	

	$phoneC="      <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'> 
                        <label >Phone<b style ='color: red;' class='stared'> *</b></label>
		  		        <input type='text' name='phoneC' id='phoneC' class='form-control srchbox' value='$phoneC1'/>
                  </div>
                 ";
	

// 	$faxC="  <div class=' col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
//                              <label >Fax<b style ='color: red;' class='stared'> *</b></label>
// 				             <input type='text' name='faxC' id='faxC' class='form-control srchbox' value='$faxC1'/>
//                          </div>";
	
	
	$address1C=" <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Address 1<b style ='color: red;' class='stared'> *</b></label>
				        <input type='text' name='address1C' id='address1C' class='form-control srchbox' value='$address1C1'/>
		            </div>";
	
	
	$address2C="   <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Address 2<b style ='color: red;' class='stared'> *</b></label>
				        <input type='text' name='address2C' id='address2C' class='form-control srchbox' value='$address2C1'/>
		              </div>";
	
	$zipcodeC=" 
                    <div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                        <label >Zip Code<b style ='color: red;' class='stared'> *</b></label>
				        <input type='text' name='zipcodeC' id='zipcodeC' class='form-control srchbox' value='$zipcodeC1'/>
		          </div>";

	
	
	$cityC="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >City<b style ='color: red;' class='stared'> *</b></label>
				    <input type='text' name='cityC' id='cityC' class='form-control srchbox' value='$cityC1'/>   
		         </div>";

	$stateC="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >State<b style ='color: red;' class='stared'> *</b></label>
                            <select name='stateC' id='stateC' class='form-control select2' value='$stateC1'></select>
			
		   </div>";

	$countriesC="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Country<b style ='color: red;' class='stared'> *</b></label>
		        <select id='countriesC' name='countriesC' class='form-control select2'>
					<option value='Afghanistan'>Afghanistan</option>
					<option value='ï¿½land Islands'>ï¿½land Islands</option>
					<option value='Albania'>Albania</option>
					<option value='Algeria'>Algeria</option>
					<option value='American Samoa'>American Samoa</option>
					<option value='Andorra'>Andorra</option>
					<option value='Angola'>Angola</option>
					<option value='Anguilla'>Anguilla</option>
					<option value='Antarctica'>Antarctica</option>
					<option value='Antigua and Barbuda'>Antigua and Barbuda</option>
					<option value='Argentina'>Argentina</option>
					<option value='Armenia'>Armenia</option>
					<option value='Aruba'>Aruba</option>
					<option value='Australia'>Australia</option>
					<option value='Austria'>Austria</option>
					<option value='Azerbaijan'>Azerbaijan</option>
					<option value='Bahamas'>Bahamas</option>
					<option value='Bahrain'>Bahrain</option>
					<option value='Bangladesh'>Bangladesh</option>
					<option value='Barbados'>Barbados</option>
					<option value='Belarus'>Belarus</option>
					<option value='Belgium'>Belgium</option>
					<option value='Belize'>Belize</option>
					<option value='Benin'>Benin</option>
					<option value='Bermuda'>Bermuda</option>
					<option value='Bhutan'>Bhutan</option>
					<option value='Bolivia'>Bolivia</option>
					<option value='Bosnia and Herzegovina'>Bosnia and Herzegovina</option>
					<option value='Botswana'>Botswana</option>
					<option value='Bouvet Island'>Bouvet Island</option>
					<option value='Brazil'>Brazil</option>
					<option value='British Indian Ocean Territory'>British Indian Ocean Territory</option>
					<option value='Brunei Darussalam'>Brunei Darussalam</option>
					<option value='Bulgaria'>Bulgaria</option>
					<option value='Burkina Faso'>Burkina Faso</option>
					<option value='Burundi'>Burundi</option>
					<option value='Cambodia'>Cambodia</option>
					<option value='Cameroon'>Cameroon</option>
					<option value='Canada'>Canada</option>
					<option value='Cape Verde'>Cape Verde</option>
					<option value='Cayman Islands'>Cayman Islands</option>
					<option value='Central African Republic'>Central African Republic</option>
					<option value='Chad'>Chad</option>
					<option value='Chile'>Chile</option>
					<option value='China'>China</option>
					<option value='Christmas Island'>Christmas Island</option>
					<option value='Cocos (Keeling) Islands'>Cocos (Keeling) Islands</option>
					<option value='Colombia'>Colombia</option>
					<option value='Comoros'>Comoros</option>
					<option value='Congo'>Congo</option>
					<option value='Congo, The Democratic Republic of The'>Congo, The Democratic Republic of The</option>
					<option value='Cook Islands'>Cook Islands</option>
					<option value='Costa Rica'>Costa Rica</option>
					<option value='Cote D'ivoire'>Cote D'ivoire</option>
					<option value='Croatia'>Croatia</option>
					<option value='Cuba'>Cuba</option>
					<option value='Cyprus'>Cyprus</option>
					<option value='Czech Republic'>Czech Republic</option>
					<option value='Denmark'>Denmark</option>
					<option value='Djibouti'>Djibouti</option>
					<option value='Dominica'>Dominica</option>
					<option value='Dominican Republic'>Dominican Republic</option>
					<option value='Ecuador'>Ecuador</option>
					<option value='Egypt'>Egypt</option>
					<option value='El Salvador'>El Salvador</option>
					<option value='Equatorial Guinea'>Equatorial Guinea</option>
					<option value='Eritrea'>Eritrea</option>
					<option value='Estonia'>Estonia</option>
					<option value='Ethiopia'>Ethiopia</option>
					<option value='Falkland Islands (Malvinas)'>Falkland Islands (Malvinas)</option>
					<option value='Faroe Islands'>Faroe Islands</option>
					<option value='Fiji'>Fiji</option>
					<option value='Finland'>Finland</option>
					<option value='France'>France</option>
					<option value='French Guiana'>French Guiana</option>
					<option value='French Polynesia'>French Polynesia</option>
					<option value='French Southern Territories'>French Southern Territories</option>
					<option value='Gabon'>Gabon</option>
					<option value='Gambia'>Gambia</option>
					<option value='Georgia'>Georgia</option>
					<option value='Germany'>Germany</option>
					<option value='Ghana'>Ghana</option>
					<option value='Gibraltar'>Gibraltar</option>
					<option value='Greece'>Greece</option>
					<option value='Greenland'>Greenland</option>
					<option value='Grenada'>Grenada</option>
					<option value='Guadeloupe'>Guadeloupe</option>
					<option value='Guam'>Guam</option>
					<option value='Guatemala'>Guatemala</option>
					<option value='Guernsey'>Guernsey</option>
					<option value='Guinea'>Guinea</option>
					<option value='Guinea-bissau'>Guinea-bissau</option>
					<option value='Guyana'>Guyana</option>
					<option value='Haiti'>Haiti</option>
					<option value='Heard Island and Mcdonald Islands'>Heard Island and Mcdonald Islands</option>
					<option value='Holy See (Vatican City State)'>Holy See (Vatican City State)</option>
					<option value='Honduras'>Honduras</option>
					<option value='Hong Kong'>Hong Kong</option>
					<option value='Hungary'>Hungary</option>
					<option value='Iceland'>Iceland</option>
					<option value='India' selected=true>India</option>
					<option value='Indonesia'>Indonesia</option>
					<option value='Iran, Islamic Republic of'>Iran, Islamic Republic of</option>
					<option value='Iraq'>Iraq</option>
					<option value='Ireland'>Ireland</option>
					<option value='Isle of Man'>Isle of Man</option>
					<option value='Israel'>Israel</option>
					<option value='Italy'>Italy</option>
					<option value='Jamaica'>Jamaica</option>
					<option value='Japan'>Japan</option>
					<option value='Jersey'>Jersey</option>
					<option value='Jordan'>Jordan</option>
					<option value='Kazakhstan'>Kazakhstan</option>
					<option value='Kenya'>Kenya</option>
					<option value='Kiribati'>Kiribati</option>
					<option value='Korea, Democratic People's Republic of'>Korea, Democratic People's Republic of</option>
					<option value='Korea, Republic of'>Korea, Republic of</option>
					<option value='Kuwait'>Kuwait</option>
					<option value='Kyrgyzstan'>Kyrgyzstan</option>
					<option value='Lao People's Democratic Republic'>Lao People's Democratic Republic</option>
					<option value='Latvia'>Latvia</option>
					<option value='Lebanon'>Lebanon</option>
					<option value='Lesotho'>Lesotho</option>
					<option value='Liberia'>Liberia</option>
					<option value='Libyan Arab Jamahiriya'>Libyan Arab Jamahiriya</option>
					<option value='Liechtenstein'>Liechtenstein</option>
					<option value='Lithuania'>Lithuania</option>
					<option value='Luxembourg'>Luxembourg</option>
					<option value='Macao'>Macao</option>
					<option value='Macedonia, The Former Yugoslav Republic of'>Macedonia, The Former Yugoslav Republic of</option>
					<option value='Madagascar'>Madagascar</option>
					<option value='Malawi'>Malawi</option>
					<option value='Malaysia'>Malaysia</option>
					<option value='Maldives'>Maldives</option>
					<option value='Mali'>Mali</option>
					<option value='Malta'>Malta</option>
					<option value='Marshall Islands'>Marshall Islands</option>
					<option value='Martinique'>Martinique</option>
					<option value='Mauritania'>Mauritania</option>
					<option value='Mauritius'>Mauritius</option>
					<option value='Mayotte'>Mayotte</option>
					<option value='Mexico'>Mexico</option>
					<option value='Micronesia, Federated States of'>Micronesia, Federated States of</option>
					<option value='Moldova, Republic of'>Moldova, Republic of</option>
					<option value='Monaco'>Monaco</option>
					<option value='Mongolia'>Mongolia</option>
					<option value='Montenegro'>Montenegro</option>
					<option value='Montserrat'>Montserrat</option>
					<option value='Morocco'>Morocco</option>
					<option value='Mozambique'>Mozambique</option>
					<option value='Myanmar'>Myanmar</option>
					<option value='Namibia'>Namibia</option>
					<option value='Nauru'>Nauru</option>
					<option value='Nepal'>Nepal</option>
					<option value='Netherlands'>Netherlands</option>
					<option value='Netherlands Antilles'>Netherlands Antilles</option>
					<option value='New Caledonia'>New Caledonia</option>
					<option value='New Zealand'>New Zealand</option>
					<option value='Nicaragua'>Nicaragua</option>
					<option value='Niger'>Niger</option>
					<option value='Nigeria'>Nigeria</option>
					<option value='Niue'>Niue</option>
					<option value='Norfolk Island'>Norfolk Island</option>
					<option value='Northern Mariana Islands'>Northern Mariana Islands</option>
					<option value='Norway'>Norway</option>
					<option value='Oman'>Oman</option>
					<option value='Pakistan'>Pakistan</option>
					<option value='Palau'>Palau</option>
					<option value='Palestinian Territory, Occupied'>Palestinian Territory, Occupied</option>
					<option value='Panama'>Panama</option>
					<option value='Papua New Guinea'>Papua New Guinea</option>
					<option value='Paraguay'>Paraguay</option>
					<option value='Peru'>Peru</option>
					<option value='Philippines'>Philippines</option>
					<option value='Pitcairn'>Pitcairn</option>
					<option value='Poland'>Poland</option>
					<option value='Portugal'>Portugal</option>
					<option value='Puerto Rico'>Puerto Rico</option>
					<option value='Qatar'>Qatar</option>
					<option value='Reunion'>Reunion</option>
					<option value='Romania'>Romania</option>
					<option value='Russian Federation'>Russian Federation</option>
					<option value='Rwanda'>Rwanda</option>
					<option value='Saint Helena'>Saint Helena</option>
					<option value='Saint Kitts and Nevis'>Saint Kitts and Nevis</option>
					<option value='Saint Lucia'>Saint Lucia</option>
					<option value='Saint Pierre and Miquelon'>Saint Pierre and Miquelon</option>
					<option value='Saint Vincent and The Grenadines'>Saint Vincent and The Grenadines</option>
					<option value='Samoa'>Samoa</option>
					<option value='San Marino'>San Marino</option>
					<option value='Sao Tome and Principe'>Sao Tome and Principe</option>
					<option value='Saudi Arabia'>Saudi Arabia</option>
					<option value='Senegal'>Senegal</option>
					<option value='Serbia'>Serbia</option>
					<option value='Seychelles'>Seychelles</option>
					<option value='Sierra Leone'>Sierra Leone</option>
					<option value='Singapore'>Singapore</option>
					<option value='Slovakia'>Slovakia</option>
					<option value='Slovenia'>Slovenia</option>
					<option value='Solomon Islands'>Solomon Islands</option>
					<option value='Somalia'>Somalia</option>
					<option value='South Africa'>South Africa</option>
					<option value='South Georgia and The South Sandwich Islands'>South Georgia and The South Sandwich Islands</option>
					<option value='Spain'>Spain</option>
					<option value='Sri Lanka'>Sri Lanka</option>
					<option value='Sudan'>Sudan</option>
					<option value='Suriname'>Suriname</option>
					<option value='Svalbard and Jan Mayen'>Svalbard and Jan Mayen</option>
					<option value='Swaziland'>Swaziland</option>
					<option value='Sweden'>Sweden</option>
					<option value='Switzerland'>Switzerland</option>
					<option value='Syrian Arab Republic'>Syrian Arab Republic</option>
					<option value='Taiwan, Province of China'>Taiwan, Province of China</option>
					<option value='Tajikistan'>Tajikistan</option>
					<option value='Tanzania, United Republic of'>Tanzania, United Republic of</option>
					<option value='Thailand'>Thailand</option>
					<option value='Timor-leste'>Timor-leste</option>
					<option value='Togo'>Togo</option>
					<option value='Tokelau'>Tokelau</option>
					<option value='Tonga'>Tonga</option>
					<option value='Trinidad and Tobago'>Trinidad and Tobago</option>
					<option value='Tunisia'>Tunisia</option>
					<option value='Turkey'>Turkey</option>
					<option value='Turkmenistan'>Turkmenistan</option>
					<option value='Turks and Caicos Islands'>Turks and Caicos Islands</option>
					<option value='Tuvalu'>Tuvalu</option>
					<option value='Uganda'>Uganda</option>
					<option value='Ukraine'>Ukraine</option>
					<option value='United Arab Emirates'>United Arab Emirates</option>
					<option value='United Kingdom'>United Kingdom</option>
					<option value='United States'>United States</option>
					<option value='United States Minor Outlying Islands'>United States Minor Outlying Islands</option>
					<option value='Uruguay'>Uruguay</option>
					<option value='Uzbekistan'>Uzbekistan</option>
					<option value='Vanuatu'>Vanuatu</option>
					<option value='Venezuela'>Venezuela</option>
					<option value='Viet Nam'>Viet Nam</option>
					<option value='Virgin Islands, British'>Virgin Islands, British</option>
					<option value='Virgin Islands, U.S.'>Virgin Islands, U.S.</option>
					<option value='Wallis and Futuna'>Wallis and Futuna</option>
					<option value='Western Sahara'>Western Sahara</option>
					<option value='Yemen'>Yemen</option>
					<option value='Zambia'>Zambia</option>
					<option value='Zimbabwe'>Zimbabwe</option>
				</select>
		        	</div>";


	$jobtitle="<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Job Title<b style ='color: red;' class='stared'> *</b></label>
					<input type='text' name='jobtitle' id='jobtitle' class='form-control srchbox' value='$jobtitle1'/>
		   	</div>";
	
	

		$tomeetinfo='<div class="row">
                        <div class="col-md-2">
                        	<LEGEND >To Meet Info</LEGEND>
                        </div>
		   	    
                        <div class="col-md-3" style="margin: 24px 8px 16px 0;">
						      <button type="button" onclick="addDeptRow();" class="btn btn-red" id="addSchl"><img src="images/add-box-fill@3x.png" width="20px">&nbsp;ADD</button>
                        </div>
                    </div>

<div id="oTBody0"></div>';


	$vehicle="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                    <label>Vehicle<b style ='color: red;' class='stared'> *</b></label>
                    <input type='text' id='vehicle' name='vehicle' class='form-control srchbox' value='".$vehicle."'></></div>";


	 $project_name = "
<div class='col-lg-4 form-group floating-label textfield-box textfield-labels typeahead'>
    <label>Project Name <b style ='color: red;' class='stared'>*</b></label>
    <input type='text' id='project_name' name='project_name' class='form-control srchbox' autocomplete='off' value='$project_name1'>
    <input type='hidden' id='project_id' name='project_id' value='".$project_id1."'>
</div>";

	//$xemp = "<input type='checkbox' id='xemp' name='xemp' onclick='check();' value='0'/>&nbsp;<label id='xemp1'>Ex-Employee</label>";

	if($aes->decrypt($_SESSION['location_id'])==9999)
   {
  	 $deparmentQuery="SELECT dept_id,dept_name FROM department_dumy  order by dept_name";

   }else
   {
  	 $deparmentQuery="SELECT dept_id,dept_name FROM department  order by dept_name";
	}
	$departmentResult = $conn->prepare($deparmentQuery);
	$departmentResult->execute();
	
	
	
	
	
	
	
	
	
	
	if($aes->decrypt($_SESSION['location_id'])==9999)
	{
	    $deparmentQuery1="SELECT dept_id,dept_name FROM department_dumy  order by dept_name";
	    
	}else
	{
	    $deparmentQuery1="SELECT dept_id,dept_name FROM department  order by dept_name";
	}
	$departmentResult1 = $conn->prepare($deparmentQuery1);
	$departmentResult1->execute();
  //$departmentResult=mysql_query($deparmentQuery) or die(mysql_error()) ;
  

  
  $departmentOptions="<option value='-999'>Select Department</option>";
  while($departmentRow=$departmentResult->fetch())
  {
		  	$departmentOptions.="<option value='".$departmentRow['dept_id']."'>".$departmentRow['dept_name']."</option>";
  }
 ?>

<title>Appointment Scheduler</title>

<?php
$bcpath = "home/masters/appointment/addappointmentschedule";
?>


	
<script>
function iprint()
{  
	var randomnumber=Math.floor(Math.random()*100000000);   
	<?php if($locationId==29){?>	
		window.open("/badge4.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==55){?>
		window.open("/badgeMT.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==46){?>
		window.open("/badgenew1.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==1){?>
		window.open("/badgeMRV.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==25){?>   
		window.open("/badge-asnsk.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
    <?php } else if($locationId==39){?>
		window.open("/badgenew.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==54){?>   
		window.open("/badge_jaipur.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
    <?php } else if($locationId==83){?>
		window.open("/mana_badge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==84){?>
		window.open("/magna_badge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==53){?>
		window.open("/badge5.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==38 || $locationId== 51 || $locationId==65 || $locationId==66 || $locationId==42 || $locationId==43 || $locationId==92 || $locationId==44){?>
		window.open("/accelobadge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==34){?>
		window.open("/badgeFESRDP.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } else if($locationId==36){?>
		<?php if($mvmlPassno == ""){?>
			mvmlPassnoPopup();
		<?php } else {?>
			window.open("/MVMLCHAKANbadge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=550,width=1500,scrollbars=0,resizable='disallow'");
		<?php } ?>
	<?php } else if($locationId==64){?>
		<?php if($mvmlPassno == ""){?>
			mvmlPassnoPopup();
		<?php } else {?>
		<?php } ?>
	<?php }else if($locationId==85){?>
		<?php if($mvmlPassno == ""){?>
			mvmlPassnoPopup();
		<?php } else {?>
		<?php } ?>
	<?php }else if($locationId==56){?>	
		<?php if($mvmlPassno == ""){?>
			mvmlPassnoPopup();
		<?php } else {?>
		<?php } ?>
	<?php } else if($locationId==61 || $locationId==62){?>
		<?php if($mvmlPassno == ""){?>
			mvmlPassnoPopup();
		<?php } else {?>
		<?php }?>
	<?php } else if($locationId==5){?>
			window.open("badgeasknd.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&uploadedphoto=<?php echo htmlspecialchars($upload_photo_loc) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
    <?php } else{?>
			window.open("badge1.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
	<?php } ?>

}

</script>

<link rel="stylesheet" href="styles/jquery-ui-1.8.13.custom.css" type="text/css" />
 <link rel="stylesheet" href="styles/jquery-ui-timepicker.css?v=0.2.2" type="text/css" />

    <script type="text/javascript" src="scripts/jquery-1.5.1.min.js"></script>
    <script type="text/javascript" src="scripts/jquery.ui.core.js"></script>
	
    <script type="text/javascript" src="scripts/jquery.ui.timepicker.js?v=0.2.2"></script>

    
 <script type="text/javascript" src="scripts/chosen.jquery.js"></script>
<link rel="stylesheet" href="styles/chosen.css" type="text/css" />
    
 <form name="addappointmentschedule" action="insertappointmentschedule.php" method="post" enctype="multipart/form-data" autocomplete="off"  onsubmit="return validateTime()" >  
<div class="">
<div class="content-body">
<div class="card">
	<span class="Good-Afternoon-Mahe">
  Visitor Management System
</span>
  <div class="Red-tab"><span class="Tab">
  Appointments
</span></div>
<div class="Line-75"></div>
<div class="Line-29"></div>
		<div class="card-header">
		
				<legend class="leftmargin">Appointment Scheduler</legend>
			</div>
			

<div id="mvmlPassNo" align="center" style="display:none;">
		<div class="hd" style="padding: 2px;"><center >Visitor Pass No</center></div>
		<div class="bd" style="padding: 0px;"></div>
</div>
<div id="searchClient" align="center" style="display:none;">
		<div class="hd" style="padding: 2px;"><center >Select Client</center></div>
		<div class="bd" style="padding: 0px;"></div>
</div>
<div id="searchcontactperson" align="center" style="display:none;">
		<div class="hd" style="padding: 2px;"><center >Select Contact Person</center></div>
		<div class="bd" style="padding: 0px;"></div>
</div>
<div id="printbadge" align="center" style="display:none;">
		<div class="hd" style="padding: 2px;" ><center >Print Badge</center></div>
		<div class="bd" style="padding: 0px;"></div>
</div>


	
  				<div class="card-body card-body-add">

<!-- <div class="sysform"> -->
<!-- <form name="addappointmentschedule" action="insertappointmentschedule.php" method="post" > -->
	
	
<div id="newiframe" value="0" style="display: none;float:right;margin-top:45px;" class="col-lg-5">  
	<div id="captureiframe"  value="0"  style="border:2px solid red; width:100%;height:285px;" frameborder="0">
		<div id="video1" style="width:100%;height:100%;">
			<video id="videoTag" src="" autoplay  muted class="view--video__video"  style="display:none;height:100%;"></video>
			<canvas id="canvasTag" class="d-none view--snapshot__canvas" style="display:none";></canvas> 
				<?php  if(file_exists($uploadedphoto)==1)
			                 {  
			                     if($uploadedphoto !=''){  ?>
								<img src='<?php echo htmlspecialchars($uploadedphoto) ?>' id="uploadedImageVal" style=" width:100%;height:280px;display:block"/>							
								<?php }
								else{?>
								    <img src='images/Black.jpg' id="uploadedImageVal" style=" width:100%;height:280px;display:block"/>
								    <?php }?>
								    
							<?php } else {?>
			    <img src="images/Black.jpg" style=" width:100%;height:280px;"  id="uploadedImageVal" value=0/> 
			<?php }?>
		</div>
		
		<img src="images/Black.jpg" width="100%"  style="display: none;" id = "img_test" value=0/> 
	</div>
<?php if(strlen($uploadedphoto)>0){
					if($_REQUEST['copy1']!='copy'){
					    
					    
					?>
					
					<img src='<?php echo htmlspecialchars($uploadedphoto) ?>' id="uploadedImageVal" style="display:none;" />
					<script>
								var imgEl = document.getElementsByTagName('img');
								for (var i=0; i<imgEl.length; i++) {
								    if(imgEl[i].getAttribute('data-cfsrc')) {
								       imgEl[i].setAttribute('src',imgEl[i].getAttribute('data-cfsrc'));
								       imgEl[i].removeAttribute('data-cfsrc'); //use only if you need to remove data-src attribute after setting src
								    }
								}
								document.getElementById("uploadedImageVal").style.display="block";
								document.getElementById("uploadedImageVal").style.visibility="visible";
								document.getElementById("uploadedImageVal").style.width="100%";
								document.getElementById("uploadedImageVal").style.height="100%";
								document.getElementById("img_test").style.visibility="visible";
								document.getElementById("captureiframe").style.visibility="visible";
								
								
							
								
								</script>	
				<div class="card-header">
				
							<button type="button" class="btn btn-red" id="newImage" onclick="javascript:enableiFrame();" style=" margin:10px 0px;">New Picture</button>
					
						
							<button type="button" class="btn btn-red" id="snapshot" style="margin:10px 0px;" onClick="take_snapshot('img_test')">Take Snapshot</button>
						
							<button type="button"	 id="print" class="btn btn-red" onclick="javascript:iprint();" style=" margin:10px 0px;" data-toggle='modal' data-target='#exampleModal'  value="Print Badge">Print Badge</button>
								
							<button type="button" id="adivis" class="btn btn-red" onclick="parent.addNewVis();"  style=" margin:10px 0px;" value="Add Visitor">Add Visitor</button>
					
					<input type="button" id="checkin" onclick="return formSubmit();" style="display:none" value="Check In"/>
				</div>
			
				<?php } } else{ ?>
				<div class="card-header" id="new">
					<button type="button" class="btn btn-red" id="newImage" onclick="javascript:enableiFrame();" style="margin:10px 0px;">New Picture</button>
					<button type="button" class="btn btn-red" id="snapshot" style="margin:10px 0px;" onClick="take_snapshot('img_test')">Take Snapshot</button>
					<button type="button"	 id="print" class="btn btn-red" onclick="javascript:iprint();" style="display:none;margin:10px 0px;"   data-toggle='modal' data-target='#exampleModal' value="Print Badge">Print Badge</button>
					<button type="button" id="adivis" class="btn btn-red" onclick="parent.addNewVis();"  style="display:none;margin:10px 0px;" value="Add Visitor">Add Visitor</button>
					
					<input type="button" id="print" onclick="javascript:iprint();"  data-toggle="modal" data-target="#exampleModal" style="display:none;" value="Print Badge"/>
					<input type="button" id="adivis" onclick="javascript:addNewVis();" style="display:none; margin:10px 0px;" value="Add Visitor"/>
					<input type="button" id="checkin" onclick="return formSubmit();" style="display:none; margin:10px 0px;" value="Check In"/>
				</div>
				
				
				
			<?php }?>
</div>

<script>

var appointment_dateV = '<?php echo htmlspecialchars($appointment_dateV) ?>';
var fromdateV = '<?php echo htmlspecialchars($fromdate) ?>';
var todateV = '<?php echo htmlspecialchars($todateV) ?>';
var userGroup = '<?php echo htmlspecialchars($userGroup) ?>';

</script>
	
<script language="JavaScript">

var myModal = document.getElementById('myModal')
var myInput = document.getElementById('myInput')

// myModal.addEventListener('shown.bs.modal', function () {
//   myInput.focus()
// })
 								var btn = document.getElementById('newImage');
								btn.addEventListener('click', function() {
	  								//document.location.href = 'http://mssgvms.localhost:82/captureimage1.php';
	  								//window.location.pathname = 'captureimage1.php';
	  								//window.location.href = "captureimage1.php";
	  								//document.getElementById("img_test").style.display = "none";
	  								
								});
								
								function take_snapshot(field){


									var firstname=document.getElementById("firstname").value;
									var lastname=document.getElementById("lastname").value;
									var mobile=document.getElementById("mobile").value;

									if(firstname=="")
									{
										alert("Please Enter First Name");
										return false;
									}

									if(lastname=="")
									{
										alert("Please Enter Last Name");
										return false;
									}

									if(mobile=="")
									{
										alert("Please Enter Mobile Number");
										return false;
									}

									
									document.getElementById("img_test").style.display = "block";
								
									var snap = snapShot();
							
									//alert(snap);
									//$("#img_"+field).attr('src',snap);
									//$("#img_test").attr('src',snap);
									document.getElementById("img_test").setAttribute("src", snap);
									document.getElementById("img_test").style.height = "100%"; 
									document.getElementById("img_test").style.width = "100%"; 
									var request  = new XMLHttpRequest();
									request.onreadystatechange = function() {
										
									if (this.readyState == 4 && this.status == 200) {
										  document.getElementById(field).value = this.responseText;
											$('#print').show();
											
											<?php if($locationId != 86 && $locationId != 87 && $locationId != 88 && $locationId != 91){?>
												$('#adivis').show();		
											<?php }?>			
																			  
										  //alert("response");
										}
									};
									request.open("POST","uploadimage.php",true);
									//document.getElementById("print").style.display="block";
									//document.getElementById("adivis").style.display="block";
									var data = new FormData();
									//alert(data);
									data.append("image",snap);
									data.append("contact_id",document.getElementById("visitorName").value);
									
									data.append("first_name",document.getElementById("firstname").value);
									data.append("last_name",document.getElementById("lastname").value);
									data.append("mobile",document.getElementById("mobile").value);

									
									request.send(data);
									document.getElementById("video1").style.display = "none";	
									//document.getElementById("print").style.display = "block";
									//document.getElementById("img_test").style.display = "none";								
									
									
									/*
										xhttp.open("GET", "ajax_info.txt", true);
										xhttp.send();
									*/
									//document.getElementById("<?php //echo $fieldNData?>").value = msg;
								
								}
								function my_completion_handler<?php echo $fieldNData?>(msg) {

 									
								}
							
							</script>








<script>


function hello(opt)
{
	//alert("Add Adder open="+opt);
//alert(opt);


$(document).ready(function () {
	//SET TIME FOR ADD ADDER(To MEET INFO)
	
	var loc = <?php echo $locationId ?>;
// 	var timeZone = new Date();

//	var timeZone = new Date((typeof date === "string" ? new Date(date) : date).toLocaleString('en-US', { timeZone: '<?php //echo $dateZone ?>', hour24: true }));

	var appointment_in_time='<?php echo $appointment_in_time?>';
	var appointment_out_time='<?php echo $appointment_out_time?>';
		
		hh = date.getHours();
		mm = date.getMinutes();
		if (hh < 10){
			hh = '0'+hh.toString();
		}
		
		if (mm < 10){
			mm = '0'+mm.toString();
		}
// 		alert(("0" + date.getHours().slice(-2)))
// 		alert(hh)
	 
	 if(appointment_in_time == "")
	 { 
	 	  $('#toMeetInTime'+opt).val(hh+":"+ mm);
	      $("#toMeetInTime"+opt).parent().addClass("has-value");
	 }
	 if(appointment_out_time == "")
	 { 
	 	  $('#toMeetOutTime'+opt).val(hh+":"+ mm);
	      $("#toMeetOutTime"+opt).parent().addClass("has-value");
	 }


     $("#purposeName"+opt).parent().addClass("has-value");
     $("#purposeName"+opt).select2();
     
     $("#departmentName"+opt).parent().addClass("has-value");
     $("#departmentName"+opt).select2();

     
     $("#meetRoom"+opt).parent().addClass("has-value");
     $("#meetRoom"+opt).select2();



var states = new Bloodhound({    
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
   
    remote: {
      url: 'searchhost.php?query=%QUERY',
      wildcard: '%QUERY',
      replace: function(url, uriEncodedQuery) {
      	//document.getElementById("itemNameValue"+ttllength).value="";
//           return url.replace("%QUERY",uriEncodedQuery)
          return url.replace("%QUERY",encodeURIComponent(uriEncodedQuery)) + '&ran=<?php  echo $r?>'
      }
      
    }
});


$('#departmentName'+opt).on('change', function() {
	 var drop_id= this.value;
	 document.getElementById("departmentId"+opt).value=drop_id;

	});

$('#employeeName'+opt).typeahead({
    hint: false,
    highlight: true,
    minLength: 2,
    limit: 10,
    },
    {
    display: 'name',
    source: states,
    templates: {
        
      empty: [
        '<div class="empty-message">',
          'Please Select Other',
        '</div>'
      ].join('\n')
      //suggestion: Handlebars.compile('<div><strong>{{value}}</strong> - <em>{{year}}</em></div>')
    }
    

    });



	$('#employeeName'+opt).on('typeahead:selected', function(evt, item) {	
		//alert(document.getElementById("employeeName"+opt));
			if(document.getElementById("employeeName"+opt)!=null){
				
				if(document.getElementById("employeeName"+opt)){
					document.getElementById("employeeName"+opt).value =item.name;
				 		    $("#employeeName"+opt).parent().addClass("has-value");}
				 	document.getElementById("employee"+opt).value =item.user_id;	    


		 		    
				 	if(document.getElementById("phone_t"+opt)){
					 	var x=document.getElementById("phone_t"+opt).value=item.phone;
					 	if(x=='')
					 	{
					 		$("#phone_t"+opt).val('0')
					 	}
				 		    $("#phone_t"+opt).parent().addClass("has-value");}


			 		   
				 	if(document.getElementById("email_t"+opt)){
					 	var x= document.getElementById("email_t"+opt).value=item.email;
					 	if(x=='')
					 	{
					 		$("#email_t"+opt).val('-')
					 	
						}
					 	$("#email_t"+opt).parent().addClass("has-value");
					 	 
				 		    }
				 	

				 	if(document.getElementById("departmentName"+opt)){
					 	
				 		document.getElementById("departmentName"+opt).value=item.dept_name;
				 		var id=document.getElementById("departmentId"+opt).value =item.dept_id;
					 	$("#departmentName"+opt).val(id).trigger("change");
					 	
						$("#departmentName"+opt).parent().addClass("has-value");
						
				 		    }
		 		    
					document.getElementById("departmentId"+opt).value =item.dept_id;
					//alert(drop_id);


					
					//$("#departmentId"+opt).val(id).trigger("change");
					// $("#departmentId"+opt).val(id).change();	
					// $('#departmentId'+opt).val(id).trigger('change');


				 		//var departmentName = [];
				/* 	var departmentName = $("#departmentName"+opt).val();
						
						for(var i=0;i<departmentName.length;i++)
						{
							
							 
								if(departmentName[i]==item.dept_name)
									{
									//alert(departmentName[i]);
									departmentName.selectedIndex = i;
										
									}
						} */ 
						 // $('#departmentName'+opt).val(departmentName).trigger('change');
						
				
        		 
      		}
						    
		return true;	
	});


	$('#employeeName'+opt).keyup(function (evt, item) {  
 		//	document.getElementById("visitorNameV_id").value ="";

})

$('#employeeName'+opt).focusout(function (evt, item) { 
     	/*	 if(document.getElementById("visitorNameV_id").value ==""){
$('#visitorNameV').typeahead('val','');
}*/
	  
})	


});


}

//hello(0);



//This is for Image Button
$(document).ready(function (){

	$('#mobile').on('input', function () {
    this.value = this.value.replace(/\D/g, '');

    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
    
});

	$('#phoneC').on('input', function () {
    this.value = this.value.replace(/\D/g, '');

    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
    
});
	
	var loc = <?php echo $locationId ?>;
// 	var dateZone = new Date();

//	var dateZone = new Date((typeof date === "string" ? new Date(date) : date).toLocaleString('en-US', { timeZone: '<?php //echo $dateZone ?>' }));	
			
// 		var date = new Date();
	    var month = date.getMonth()+1;
	    var day = date.getDate();
	    var year = date.getFullYear();


	    if(month == 12){
	    	maxMonth = '01';
	    	maxYear = year+1;
	    }else{
	    	maxMonth = month+1;
	    	maxYear= year;
	    }

//	     alert(month+'  '+maxMonth+'  '+day)
	    if(month < 10){
	        month = '0' + month.toString();
	        maxMonth = '0' + maxMonth.toString();
	    }
	    if(day < 10){
	        day = '0' + day.toString();
	    }


	    var minDate = year + '-' + month + '-' + day;
	    var maxDate = maxYear + '-' + maxMonth + '-' + day

	    if(appointment_dateV == ""){
	    $('#startdate').attr('min', minDate);
	    }else{
	    	 $('#startdate').attr('min', minDate);
	    }
	    $('#startDateDD').attr('min', minDate);
	    $('#todate').attr('min', minDate);
	    $('#todate').attr('max', maxDate);



	$('#newImage').click(function () {
		$('#snapshot').show();
		$('#videoTag').show();
		$('#video1').show();
		

		$('#print').hide();
		$('#adivis').hide();
		$('#img_test').hide();
		$('#uploadedImageVal').hide();
		




		const webcamElement = document.getElementById('videoTag');
		const canvasElement = document.getElementById('canvasTag');
		const snapSoundElement = document.getElementById('snapSound');
		const webcam = new Webcam(webcamElement, 'user', canvasElement, snapSoundElement);


		webcam.start()
		  .then(result =>{
		    console.log("webcam started");
		  })
		  .catch(err => {
		    console.log(err);
		});

		

		});


	$('#snapshot').click(function (){
		//$('#print').show();
		//$('#adivis').show();		



		});





	
});
</script>
<div class="card-border">
<div class="card-body  card-body-add">
<div class="card-header">
					<legend class="leftmargin">Visitor Type</legend>
					<div class="row">
				<div class="col-md-4">
			<?php 
				if($employee_visitor=="E"  ){?>
		<input type="radio" name="visitorR" id="visitorR"  onclick="javascript:selectVisitorEmlp(this);" disabled="disabled" value="V"/><label class="text-dark">Visitor&nbsp;</label>
	    <input type="radio" id="employeeR" name="employeeR" checked="checked" onclick="javascript:selectVisitorEmlp(this);" disabled="disabled" value="E"/><b>Employee</b>
		<?php if($forgot_lost=="F"  ){?>
	                			<div id="forgotl" ><input type="radio" name="forgot" id="forgot"  checked="checked" onclick="javascript:selectPassForgot(this);"  value="F"/><b>Forgot&nbsp;Badge</b>
	                			<input type="radio" id="lost" name="lost"  onclick="javascript:selectPassForgot(this);" value="L"/><b>Lost&nbsp;Badge</b></div>

	                		<?php } else { ?>
	                			<div id="forgotl" ><input type="radio" name="forgot" id="forgot"   onclick="javascript:selectPassForgot(this);"  value="F"/><b>Forgot&nbsp;Badge</b>
	                			<input type="radio" id="lost" name="lost" checked="checked" onclick="javascript:selectPassForgot(this);" value="L"/><b>Lost&nbsp;Badge</b></div>

	                		<?php } ?>
			            <?php }elseif($employee_visitor=="V"){ ?>
			        		<input type="radio" name="visitorR" id="visitorR"  checked="checked" onclick="javascript:selectVisitorEmlp(this);" disabled="disabled" value="V"/><b>Visitor&nbsp;</b>
	                		<input type="radio" id="employeeR" name="employeeR"  onclick="javascript:selectVisitorEmlp(this);" disabled="disabled" value="E"/><b>Employee</b>
	                		&nbsp;&nbsp;&nbsp;&nbsp;
				<?php $query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='1' order by order_id";
					 /// $results = mysql_query($query1) or die(mysql_error());
					   $results = $conn->prepare($query1);
					  // echo $query1;die;
					   $results->execute(array($aes->decrypt($_SESSION['location_id'])));
	               if($row = $results->fetch()){?>
	                		<?php if($ex_visitor=="1" ){?>
	                			<!--  <input type='checkbox' id='xemp' name='xemp' checked="checked" onclick='check();' value="0"/>&nbsp;<label id="xemp1">Ex-Employee</label>-->
	                		<?php } else{?>
	                		<!-- 	<input type='checkbox' id='xemp' name='xemp' onclick='check();' value="0"/>&nbsp;<label id="xemp1">Ex-Employee</label>-->
	                		<?php } ?>

				<?php } ?>
	                		<!-- <div id="forgotl" ><input type="radio" name="forgot" id="forgot"  checked="checked" onclick="javascript:selectPassForgot(this);"  value="F"/><label>&nbsp;Forgot Badge</label>
	                		<input type="radio" id="lost" name="lost"  onclick="javascript:selectPassForgot(this);" value="L"/><label>&nbsp;Lost Badge</label></div>  -->


			            <?php } else { ?>
	        		        <input type="radio" name="visitorR" id="visitorR" checked="checked" onclick="javascript:selectVisitorEmlp(this);" value="V"/><label class="text-dark">&nbsp;Visitor&nbsp;</label>
			                <input type="radio" id="employeeR" name="employeeR"  onclick="javascript:selectVisitorEmlp(this);" value="E"/><label class="text-dark">&nbsp;Employee</label>
							<?php
							 $query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='1' order by order_id";
					 		// $results1 = mysql_query($query1) or die(mysql_error());
					 		$results1 = $conn->prepare($query1);
					 		$results1->execute(array($aes->decrypt($_SESSION['location_id'])));
					 		
					 		
							if($row =$results1->fetch()){?>

			           			    <!--  &nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' id='xemp' name='xemp'  onclick='check();'/>&nbsp;<label  id="xemp1">&nbsp;Ex-Employee</label>-->

							<?php } ?>
			                		<div id="forgotl" style="display:none"><input type="radio" name="forgot" id="forgot"  checked="checked"   onclick="javascript:selectPassForgot(this);"  value="F"/><label>&nbsp;Forgot Badge</label>
	                				<input type="radio" id="lost" name="lost"  onclick="javascript:selectPassForgot(this);" value="L"/><label>&nbsp;Lost Badge</label></div>

	        		    	 <?php } ?>
	
	                  </div>
	        		    	 </div>
	        		    	

	
	<?php
			  		$query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='2' order by order_id";
					//$results = mysql_query($query1) or die(mysql_error());
					$results = $conn->prepare($query1);
					$results->execute(array($aes->decrypt($_SESSION['location_id'])));
					//echo $query1;die;
					
			  if($row = $results->fetch())
			  {?>
</div>
</div>



<div class="card-body  card-body-add">
						<div class="card-header">
							<span> <?php if($employee_visitor=="E"){?>
					  		<legend class="leftmargin" id="emp">Authenticate Employee</legend>
			  				<?php } else { ?>
			  				<legend class="leftmargin" id="emp">Authenticate Visitor</legend>
			  				<?php } ?> </span></div>
				<div class="row">
				<div class="col-md-4 input-effect">
					<input type="text" class="form-control" name="authcode" id="authcode" value='<?php echo $authenCode?>' >
					<input type="hidden"  name="sendsms" id="sendsms" value="N" onclick="sendsmsAuth();"/>
				</div>
				<div class="col-md-4 input-effect">
					<button type="button" class="btn btn-red"  name="sendsms1" id="sendsms1" onclick="sendsmsAuth();"  style="margin:10px 0;">Send SMS</button>
				</div>
					</div>
						<?php } ?>
</div>



	<div class="card-body  card-body-add">
		<div class="card-header">
							<span> <?php if($employee_visitor=="E"){?>
							<legend class="leftmargin" id="searchV"></legend>
							<?php } else{?>
							<legend id="searchV">For revisitor</legend>
							<legend class="leftmargin" id="searchV">Search Visitor With Mobile Number</legend>
							<?php } ?> </span>
						</div>
				
						<div class="row">
							<div class="col-md-4 form-group floating-label textfield-box textfield-labels typeahead">
											<?php if(strlen($_REQUEST["schedule_id"]) > 0){?>
												<label>For Revisitor</label>
												<input type="text" id="visitorNameV" name="visitorNameV" class="form-control" value="<?php echo $firstname1.' '.$lastname1?>" style="border-color:red">
											<?php } else{?>
												<label>For Revisitor</label>
												<input type="text" id="visitorNameV" name="visitorNameV" class="form-control" value="" style="border-color:red">
											<?php } ?>
							</div>
						<!-- </div>
							
						<div class="row">  -->
							<?php if($locationId == 64){
								// echo "SCHEDULE ID : ". $_REQUEST["schedule_id"];die;
								?>
								<div class="input-effect">
									<button type="button" class="btn btn-red"  name="sendlink" id="sendlink" onclick="sendSafetyLink();"  style="margin:10px 10px;">Send Link</button>
								</div>

								<div class="input-effect">
									<button type="button" class="btn btn-red"  name="sendotp" id="sendotp" onclick="sendOTP();"  style="margin:10px 10px;">Send OTP</button>
								</div>
							<?php }?>
						</div>


<!--										<?php if($employee_visitor=="E"){ ?>
											<b id="searchMsg" style="color:maroon">For&nbsp;Adding&nbsp;Employee,&nbsp;please&nbsp;use&nbsp;search&nbsp;box.</b>
										<?php } else{?>
											<b id="searchMsg" style="color:maroon">For&nbsp;revisitors,&nbsp;please&nbsp;use&nbsp;mobile&nbsp;no&nbsp;to&nbsp;search.</b>
										<?php } ?>-->
											<input type="hidden" id="visitorName" name="visitorName" class="srchbox" value='<?php echo $visitorName?>'>
											<script>


					 $(document).ready(function () {
											
						 						 var states = new Bloodhound({
						 						    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
						 						    queryTokenizer: Bloodhound.tokenizers.whitespace,
						 						   
						 						    remote: {
						 						      url: 'searchvisitorproxy.php?query=%QUERY',
						 						      wildcard: '%QUERY',
						 						      replace: function(url, uriEncodedQuery) {
						 						          return url.replace("%QUERY",encodeURIComponent(uriEncodedQuery)) + '&employee='+document.getElementById("employeeRadioValue").value + '&ran=<?php  echo $r?>' 
						 						      }
						 						      
						 						    }
						 						  });
						 						
						 						  $('#visitorNameV').typeahead({
						 						    hint: false,
						 						    highlight: true,
						 						    minLength: 2,
						 						    limit: 10,
						 						  },
						 						  {
						 						    
						 						    display: 'visitor_name',
						 						    source: states,
						 						    templates: {
						 						      empty: [
						 						        '<div class="empty-message">',
						 						          'No Record Found',
						 						        '</div>'
						 						      ].join('\n')
						 						      //suggestion: Handlebars.compile('<div><strong>{{value}}</strong> - <em>{{year}}</em></div>')
						 						    }
						 						  });
						 						

						 						 // alert('kkkkkkkkkkkkk');
						 						$('#visitorNameV').on('typeahead:selected', function(evt, item) {
							 						
						 				


						 						 
						 								if(document.getElementById("visitorNameV")!=null){
						 									/*	document.getElementById("department_nameID").value =item.dept_id;
			 									 		    $("#department_nameID").parent().addClass("has-value"); */
			 									 		    //alert(document.getElementById("department_nameID").value);

						 									if(document.getElementById("department_nameID")){
						 										 document.getElementById("department_nameID").value =item.dept_id;
						 										 	$("#department_nameID").parent().addClass("has-value");}	
						 									if(document.getElementById("depart_name"))	{								
						 										document.getElementById("depart_name").value=item.dept_name;
						 										 	$("#depart_name").parent().addClass("has-value");	}
			 									 		    
						 				               			document.getElementById("visitorNameV").value =item.visitor_name;
						 									 		    $("#visitorNameV").parent().addClass("has-value");
						 									 		    if(document.getElementById("email")){
						 				               		 document.getElementById("email").value=item.email;
						 									 		    $("#email").parent().addClass("has-value");}
						 									 		  if(document.getElementById("phone")){
						 									 document.getElementById("phone").value=item.phone;
						 									 		    $("#phone").parent().addClass("has-value");}
						 									 		  if(document.getElementById("mobile")){
						 									 document.getElementById("mobile").value=item.mobile;
						 									 		    $("#mobile").parent().addClass("has-value");}
						 									 		  if(document.getElementById("firstname")){
						 									document.getElementById("firstname").value=item.first_name;
						 									 		    $("#firstname").parent().addClass("has-value");}
						 									 		 if(document.getElementById("lastname")){
						 									document.getElementById("lastname").value=item.last_name;
						 									 		    $("#lastname").parent().addClass("has-value");}
						 									 		 if(document.getElementById("jobtitle")){
						 									document.getElementById("jobtitle").value=item.job_title;
						 									 		    $("#jobtitle").parent().addClass("has-value");}
						 									 		 if(document.getElementById("address1")){
						 									document.getElementById("address1").value=item.address1;
						 									 		    $("#address1").parent().addClass("has-value");}
						 									 		 if(document.getElementById("address2")){
						 									document.getElementById("address2").value=item.address2;
						 									 		    $("#address2").parent().addClass("has-value");}
						 									 		 if(document.getElementById("city")){
						 									document.getElementById("city").value=item.city;
						 									 		    $("#city").parent().addClass("has-value");}
						 									 		 if(document.getElementById("state")){
						 									var x= document.getElementById("state").value=item.state;
						 									 		    $("#state").parent().addClass("has-value");
						 									 		    $('#state').val(x).trigger('change');}

						 									 		if(document.getElementById("laptop")){
									 						document.getElementById("laptop").value=item.laptop_details;
									 									$("#laptop").parent().addClass("has-value");}



						 									 		  if(item.upload_photo_loc!=""){
						 													document.getElementById("captureiframe").style.display="block";
						 													document.getElementById("img_test").src=item.upload_photo_loc;
						 												}
						 												else{
						 													document.getElementById("captureiframe").style.display="none";
						 												}

							 								
						 	
						 									

						 									 
						 																 									
						 				    	          				
						 																		if(document.getElementById("countries")){
							var countries = document.getElementById("countries");
							for(var i=0; i<countries.length; i++){
							if(countries[i].value == item.country1){
								countries.selectedIndex = i;
							}
							}
							}


						 	//alert("ok");											
							if(document.getElementById("clientname")){
						if(item.client_id1!=null && document.getElementById("clientname").value==0){
							if(document.getElementById("clientname"))
							document.getElementById("clientname").value=item.client_id1;
						 		$("#clientname").parent().addClass("has-value");
							if(document.getElementById("phoneC"))
			    	       	document.getElementById("phoneC").value=item.phone1;
						 		$("#phoneC").parent().addClass("has-value");
			    	       	if(document.getElementById("zipcodeC"))
							document.getElementById("zipcodeC").value=item.zipcode1;
						 		$("#zipcodeC").parent().addClass("has-value");
							if(document.getElementById("clientnameV"))
							document.getElementById("clientnameV").value=item.client_name1;
						 		$("#clientnameV").parent().addClass("has-value");
						 		
						 	if(document.getElementById("countriesC")){
							var countries = document.getElementById("countriesC");
							for(var i=0; i<countries.length; i++){
							if(countries[i].value == item.country1){
								countries.selectedIndex = i;
							}
							}
							}
								if(document.getElementById("stateC"))
							document.getElementById("stateC").value=item.state1;
						 		$("#stateC").parent().addClass("has-value");
								if(document.getElementById("address1C"))
							document.getElementById("address1C").value=item.address11;
						 		$("#address1C").parent().addClass("has-value");
								if(document.getElementById("address2C"))
							document.getElementById("address2C").value=item.address21;
						 		$("#address2C").parent().addClass("has-value");
								if(document.getElementById("emailC"))
							document.getElementById("emailC").value=item.email1;
						 		$("#emailC").parent().addClass("has-value");
								if(document.getElementById("cityC"))
							document.getElementById("cityC").value=item.city1;
						 		$("#cityC").parent().addClass("has-value");
// 							document.getElementById("department_name").value=item.first_name;
// 							 	$("#department_name").parent().addClass("has-value");
							
						}
	        	      }
							
							if(item.upload_photo_loc!=""){
							document.getElementById("captureiframe").style.display="block";
							document.getElementById("img_test").src=item.upload_photo_loc;
						}
						else{
							document.getElementById("captureiframe").style.display="none";
						}
							
						 				    	          		document.getElementById("visitorName").value=item.contact_id;
						 									//alert(item.contact_id)

// alert(empchecked);
						 				 	        	       if(empchecked==1){
// 							 				 	        	       alert ("employeedata");
						 				 	        	             	  getEmpManager();

						 				 	        	      }	 				 									
						 									 				               		 
						 				             		}
						 				        						             	/*	if(document.getElementById("visitorNameV_id")!=null){
						 				               			document.getElementById("visitorNameV_id").value =item.mobile;
						 				               			
						 				             		}*/
						 				        //	getPendingOrders()							    
						 							return true;	
						 						})


												$('#visitorNameV').on('input', function () {
                                                this.value = this.value.replace(/\D/g, '');

                                               /* if (this.value.length > 10) {
                                                    this.value = this.value.slice(0, 10);
                                                }*/
                                                
                                            });

											$('#visitorNameV').keyup(function (evt, item) {  
						 														        		//	document.getElementById("visitorNameV_id").value ="";
						 						        							  
						 							})

						 						$('#visitorNameV').focusout(function (evt, item) { 
						 															        	/*	 if(document.getElementById("visitorNameV_id").value ==""){
						 							        		    	$('#visitorNameV').typeahead('val','');
						 							        		    }*/
						 							             						  
						 								})							  						  
						 				
						 				});


					</script>
		  				</div>

		</div>
	
		
<div class="card-border">
<div class="card-body  card-body-add">
					<div class="card-header">

							<span> <?php if($employee_visitor=="E"){?>
							<LEGEND class="leftmargin" id="searchVI">Employee Info</LEGEND>
    							<?php } else{?>
    								<LEGEND class="leftmargin" id="searchVI">Visitor Info</LEGEND>
    							<?php } ?> </span>
    							</div>
		
					<div class="row">
							<?php if($employee_visitor=="E"){ ?>
								<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'  >
                        				<label >Department Name</label>
		                				<input type='text' class='form-control' name='depart_name' id='depart_name'  disabled autocomplete="off" value='<?php echo $department_name; ?>' />
										<input type="hidden" name="department_name" id="department_nameID"/>
								</div>

								
								<?php } else if($employee_visitor=="V"){  ?>
									<div   class='col-lg-4 form-group floating-label textfield-box textfield-labels' id="deptInfo"> 
											<label>Department Name</label>
												<div id="department_name" name="department_name" autocomplete="off" value='<?php echo $department_name; ?>'  >	
										</div>
										</div>
											<?php } else{?>
									
                    						<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'  id="deptInfo" >
                        						 <label >Department Name</label>
		                						 <input type='text' class='form-control' name='depart_name' id='depart_name' disabled  autocomplete="off" value='<?php echo $department_name; ?>' />
												<input type="hidden" name="department_name" id="department_nameID"/>
											</div>
									
											<?php } ?>
								</div>
								
								
								
								
							
									
					
			<?php
			$query="select mandatory,field_name from location_asso_access where location_id=? and section_id='4'  order by order_id";
				//$results = mysql_query($query) or die(mysql_error());
				$results = $conn->prepare($query);
				$results->execute(array($aes->decrypt($_SESSION['location_id'])));
			
						
				$i=0;
				$j=0;?>
				<script>jj=0;</script>
	
				<?php	//print_r($results);
				$checkval1 = "";
				$checkval2 = "";
				$k=0;
				while($row = $results->fetch())
				{
					//print_r( $row);
					if($row['mandatory']=='y'){
					$field_name = ${$row['field_name']};
					}else{
					$field_name=str_replace("*","",${$row['field_name']});
					}
					if($i%3==0){
					if($j==0){
					echo $field_name;
					}
					else{
					echo $field_name;
					}
					}else{
					echo $field_name;
					}
					$i++;
					$j++;
					if($row['field_name']=='countries'){
					?>

					<script>
					var countries = document.getElementById("countries");
					for(var i=0; i<countries.length; i++){
					if(countries[i].value == '<?php echo $countries1?>'){
					countries.selectedIndex = i;
					}
					}
					</script>

					<?php }
					if($row['mandatory']=='y'){
				
					$checkval1 .= ",check".$k++;
					?><script>
					eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');
					<?php if($row['field_name']=='mobile' || $row['field_name']=='fax' || $row['field_name']=='zipcode' || $row['field_name']=='phone'){?>
					eval('check' + jj + '.add( Validate.Numericality )');
					<?php } ?>
					eval('check' + jj + '.add( Validate.Presence )');
					jj=jj+1;
					</script>
					<?php } else { ?>

					<?php if($row['field_name']=='fax' || $row['field_name']=='zipcode' || $row['field_name']=='phone'){
					$checkval1 .= ",check".$k++;
					?>
					<script>
					eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');
					eval('check' + jj + '.add( Validate.Numericality )');
					jj=jj+1;
					
					</script>
					<?php  } } } ?>
					</div>
					</div>
				</div>




	<?php $query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='5'  order by order_id ";
//						$results = mysql_query($query1) or die(mysql_error());
//						$num_rows = mysql_num_rows($results);
						$results = $conn->prepare($query1);
						$results->execute(array($aes->decrypt($_SESSION['location_id'])));
						$num_rows = $results->rowCount();
												
						if($num_rows>0){?>

<div class="card-border" id="newclientInfo">
<div class="card-body  card-body-add"  >
						<div class="card-header"  >
				
						
						
								<LEGEND class="leftmargin">Company Info</LEGEND>
								</div>
									<div class='row'>
										<?php
					 					 $i=0;
										$j=0;

						while($row = $results->fetch())
						{
							//print_r( $row);
							if($row['mandatory']=='y'){
								$field_name = ${$row['field_name']};
							}else{
								$field_name=str_replace("*","",${$row['field_name']});
							}
							if($i%3==0){
								if($j==0){
									echo $field_name;
								}
								else{
								echo $field_name;
								}
							}else{
								echo $field_name;
							}
							$i++;
							$j++;

							if($row['field_name']=='countriesC'){
								?>

								<script>
								var countriesC = document.getElementById("countriesC");
								for(var i=0; i<countriesC.length; i++){
								if(countriesC[i].value == '<?php echo $countriesC1?>'){
									countriesC.selectedIndex = i;
								}
								}
								</script>

							<?php }
						if($row['mandatory']=='y'){


						 
							$checkval2 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');

							<?php if($row['field_name']=='faxC' || $row['field_name']=='zipcodeC' || $row['field_name']=='phoneC'){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							<?php } ?>
							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php }else{
								?>



								<?php if($row['field_name']=='faxC' || $row['field_name']=='zipcodeC' || $row['field_name']=='phoneC'){
									$checkval2 .= ",check".$k++;
									?>
									<script>
								eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');
								eval('check' + jj + '.add( Validate.Numericality )');


								jj=jj+1;
							</script>
							<?php } ?>
							<?php }
						}
					?>
			
				<?php } ?>
				

</div>
</div>
</div>

<?php
// ******************* Project Details  ***********************************************
// Show only for Visitor

if($employee_visitor != 'E')
{

    $queryProject = "SELECT mandatory, field_name
                     FROM location_asso_access
                     WHERE location_id = ?
                     AND section_id = '8'
                     AND field_name NOT IN ('requesting_department', 'project_area')
                     ORDER BY order_id";

    $resultsProject = $conn->prepare($queryProject);
    $resultsProject->execute(array($aes->decrypt($_SESSION['location_id'])));
    $numProjectRows = $resultsProject->rowCount();

   
   

    if($numProjectRows > 0) {
    ?>

    <div class="card-border" id="projectDetails">
        <div class="card-body card-body-add">
            <div class="card-header">
                <LEGEND class="leftmargin">Project Details</LEGEND>
            </div>

            <div class="row">
                <?php

					$checkval2 = "";
					$k=0;

                while($row = $resultsProject->fetch()) {

                    if($row['mandatory'] == 'y') {
                        $field_name = ${$row['field_name']};
                    } else {
                        $field_name = str_replace("*", "", ${$row['field_name']});
                    }

                    // echo $field_name;

					if($i % 3 == 0) {
						if($j == 0) {
							echo $field_name;
						} else {
							echo $field_name;
						}
					} else {
						echo $field_name;
					}

					$i++;
					$j++;

                    if($row['mandatory'] == 'y') {

        				$checkval1 .= ",check".$k;
						?>

						<script>
							eval('check' + <?php echo $k; ?> + ' = new LiveValidation("<?php echo $row['field_name']; ?>", {wait: 500, onlyOnSubmit: true})');

							eval('check' + <?php echo $k; ?> + '.add(Validate.Presence)');
						</script>

						<?php
					}else {

						$checkval1 .= ",check".$k;
						?>

						<script>
							eval('check' + <?php echo $k; ?> +
								' = new LiveValidation("<?php echo $row['field_name']; ?>", {wait: 500, onlyOnSubmit: true})');
						</script>

						<?php
    				}
	  				$k++;
                }
                ?>
            </div>
        </div>
    </div>

    <?php
    }
}
?>

<script>
$(document).ready(function () {

    var projectList = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('project_name'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,

        remote: {
            url: 'searchProjects.php?query=%QUERY',
            wildcard: '%QUERY',
            replace: function(url, uriEncodedQuery) {
                return url.replace('%QUERY', encodeURIComponent(uriEncodedQuery));
            }
        }
    });

    $('#project_name').typeahead({
        hint: false,
        highlight: true,
        minLength: 2,
        limit: 10
    },
    {
        display: 'project_name',
        source: projectList,
        templates: {
            empty: [
                '<div class="empty-message">',
                'No Record Found',
                '</div>'
            ].join('\n')
        }
    });

    // Clear old selection when user types a new project name
    $('#project_name').on('keyup', function() {
        $('#project_id').val('');
        $('#department').val('');
    });

    // Fill details after selecting a project
    $('#project_name').on('typeahead:selected', function(evt, item) {

	
        $('#project_name').val(item.project_name);
        $('#project_id').val(item.project_id);

        $('#project_name').parent().addClass('has-value');

    });

});
</script>


<div class="card-border">
<div class="card-body  card-body-add">
						<div class="card-header">
       		    <?php
    	        	echo $tomeetinfo;
    	        ?>
						</div></div>
						</div>
				
		<div class="card-border">
		<div class="card-body  card-body-add">
				<div class="card-header">		
				
				<LEGEND class="leftmargin">Appointment Schedule</LEGEND>
				</div>
						
						<?php if($multiday==1){ ?>
						
							
						<div class="row">
						<div class="col-md-6 form-group">
						<input type="radio" name="singleday" id="singleday"  onclick="javascript:selectAppointmnetDay(this);" value="Y"/><label>Single Day&nbsp;</label>
	                    <input type="radio" id="multiday" name="multiday" checked="checked" onclick="javascript:selectAppointmnetDay(this);" value=""/><label>Multiple Days</label>
			            </div>
						</div>
						
						
						<div class="row" id="appointmentSingleDay" style="display: none">
						<div class="col-md-3 form-group floating-label textfield-box textfield-labels" >
						<label>Appointment Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="startdate"  id="startdate"  class="form-control" value="<?php echo htmlspecialchars($appointment_dateV) ?>" >
			     		</div>
						</div>
						
						<div class="row " id="appointmentMultiDay">
						
						<div class="col">
						<div class="row">
						<div class="col-md-3 form-group floating-label textfield-box textfield-labels" >
						<label>From Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="startdateD"  id="startDateDD"class="form-control" value="<?php echo htmlspecialchars($fromdate) ?>" >
						</div>
						
						<div class="col-md-3 form-group floating-label textfield-box textfield-labels" >
						<label>To Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="todate"  id="todate"  class="form-control" value="<?php echo htmlspecialchars($todate) ?>" >
						</div>
						</div>
						</div>
						</div>
						
						

						<?php }else{ ?>
							
						<div class="row">
						<div class="col-md-6 form-group">
						<input type="radio" name="singleday" id="singleday" checked="checked" onclick="javascript:selectAppointmnetDay(this);" value="Y"/><label>&nbsp;Single Day&nbsp;&nbsp;</label>
	                    <input type="radio" id="multiday" name="multiday"  onclick="javascript:selectAppointmnetDay(this);" value=""/><label>&nbsp;Multiple Days</label>
			            </div>
						</div>
						
						<div class="row" id="appointmentSingleDay">
						<div class="col-md-3 form-group floating-label textfield-box textfield-labels">
						<label>Appointment Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="startdate"  id="startdate"  class="form-control" value="<?php echo htmlspecialchars($appointment_dateV) ?>" >
			     		</div>
						</div>
						
						<div class="row " id="appointmentMultiDay" style="display: none ">
						
						<div class="col">
						<div class="row">
						
						
						<div class="col-md-3 form-group floating-label textfield-box textfield-labels">
						<label>From Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="startdateD"  id="startDateDD" class="form-control" value="<?php echo htmlspecialchars($fromdate) ?>" >
						</div>
						
						<div class="col-md-3 form-group floating-label textfield-box textfield-labels">
						<label>To Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="todate"  id="todate"  class="form-control" value="<?php echo htmlspecialchars($todate) ?>" >
						</div>
						</div>
						</div>
						</div>
						
						
							<?php }?>					
				
				<?php if($locationId==56 || $locationId==64){?>
				
					<div class='col-lg-3 form-group floating-label textfield-box textfield-labels'>
                    	<label>Shop Floor Visit Confirmation<b style ='color: red;' class='stared'>*</b></label>
                        <select id='floorVisit' name='floorVisit' onchange='javascript:shopFloor();' class='form-control select2'> 
        				    <option value='***'>Select Option</option>
        				    <option value='1'>Yes</option>
        				    <option value='0'>No</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-9 mt-2 form-group textfield-labels"> 
                        <label style = "font-size :18px;" id="passEmp1"><b>Note : Host has been confirmed that visitor will not perform any work on visitor pass.</b></label>
                    </div> 
				
				<?php }?>
					
				
				<?php $query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='7' order by order_id";
				//echo($query1);
						//$results = mysql_query($query1) or die(mysql_error());
						$resultsO = $conn->prepare($query1);
						$resultsO->execute(array($aes->decrypt($_SESSION['location_id'])));
						$num_rows = $resultsO->rowCount();
						
					
						
						if($num_rows>0){
				?>
				
		
	</div>											
</div>


			<div class="card-border" id="otherdetails">
			<div class="card-body  card-body-add" >
				<div class="card-header" >		
					<LEGEND class="leftmargin">Other Details</LEGEND>
				</div>
		
				<div class='row'>
		    		<?php

						

									
									$pendrive.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='pendrivecheck' name='pendrivecheck' checked='checked' onclick='check();'>-->
                    							<label>Pen Drive<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='pendrive' name='pendrive' class='form-control srchbox' value='".$pendrive1."'></>
		            							</div>";

									$phonecam.="
												<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='phonecamcheck' name='phonecamcheck' checked='checked' onclick='check();'>-->
                    							<label>Phone with Camera<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='phonecam' name='phonecam' class='form-control srchbox' value='".$phonecam1."'></>
		            							</div>";

									$cd.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='cdcheck' name='cdcheck' checked='checked' onclick='check();'>-->
                    							<label>CD/DVD<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='cd' name='cd' class='form-control srchbox' value='".$cd1."'></>
		            							</div>";

								   $others.="
												<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='otherscheck' name='otherscheck' checked='checked' onclick='check();'>-->
                    							<label>Other<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='others' name='others' class='form-control srchbox' value='".$others1."'></>
		            							</div>";

								$baggegetoke.="
												<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='baggegetcheck' name='baggegetcheck' checked='checked' onclick='check();'>-->
                    							<label>Baggage Token No<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='baggegetoke' name='baggegetoke' class='form-control srchbox' value='".$baggegetoken1."'></>
		            							</div>";

								$depositeta.="
												<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='depositetcheck' name='depositetcheck' checked='checked' onclick='check();'>-->
                    							<label>Visitor Belongings <b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='depositeta' name='depositeta' class='form-control srchbox' value='".$depositetag1."'></>
		            							</div>";
		            							

									$tools.="
												<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='toolscheck' name='toolscheck' checked='checked' onclick='check();'>-->
                    							<label>Tools<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='tools' name='tools' class='form-control srchbox' value='".$tools1."'></>
		            							</div></div>";
									
									$laptop.="  <div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='laptopcheck' name='laptopcheck' checked='checked' onclick='check();'>-->
                    							<label>Laptop/Tab<b style ='color: red;' class='stared'> *</b></label>
                    							<input type='text' id='laptop' name='laptop' class='form-control srchbox' value='".$laptop1."'></>
		            							</div>";
									


						while($row = $resultsO->fetch())
						{
							if($row['mandatory']=='y'){
								$field_name = ${$row['field_name']};
							}else{
								$field_name=str_replace("*","",${$row['field_name']});
								//echo $row['field_name'];
							}

							//echo("==============".$rfid_no1."==========="+$row['field_name']);
							echo $field_name;
							if($row['field_name']=='vehicle'){
								?>
								<script>
									document.getElementById("vehicle").value='<?php echo $vehicle1?>';
								</script>
								<?php
							}elseif($row['field_name']=='baggegetoken'){
								?>
								<script>
									document.getElementById("baggegetoken").value='<?php echo $baggegetoken?>';
									
								</script>
								<?php
							}elseif($row['field_name']=='depositetag'){
								?>
								<script>
								
									document.getElementById("depositetag").value='<?php echo $depositetag?>';
								</script>
								<?php
							}elseif($row['field_name']=='laptop'){?>
								<script>
									document.getElementById("laptop").value='<?php echo $laptop1?>';
									
								</script>
								<?php
							}//elseif($row['field_name']=='rfid_no'){
								//if($rfid_no1!=""){
								?>
								<script>
									//document.getElementById("rfid_no").value='<?php //echo $rfid_no1?>';
								</script>
								<?php
							//}}
							if($row['mandatory']=='y' && $row['field_name']!="coupond"){
 


							$checkval2 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');

							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php }
							

						}

				?>
				
	
				<?php } ?>
			</div>
			</div>
			</div>
			
			
<!--................................................CHECK IN BUTTON................................  -->

			
			
</div>
			
				</div>
				
				
		
<div class="row">
        			<div class="col-md-6 form-group">
        			<label>Note: Visitor should carry valid Identity Proof and must be shown to pass section on demand.</label>
        			</div>
        			<div class="col-md-6 form-group">
        				<button type="submit"   id="submit1" onclick="return formSubmit();"  class="btn btn-red" style="float: right;">CHECK IN</button>
        				<button type="submit" id="save1"  onclick="return formSubmit();" style="display:none;float: right;" class="btn btn-red">CHECK IN</button>
        				<button type="submit" id="edit1" onclick="javascript:enableall();" style="display:none;float: right;margin-right: 10px;" class="btn btn-red">edit</button>
         				<a class="btn btn-red" href="appointment.php" style="float: right;margin-right: 10px;border: 1px solid #e31837;color: #e31837;background-color: transparent !important;">Cancel</a> 
     	 			</div>
     			</div>		
</div>

<div class="sysform">
		
		<input type="hidden"  name="clientId" id="clientId" value=0  />
		<input type="hidden"  name="breakfast1" id="breakfast1" value=0 />
		<input type="hidden"  name="lunch1" id="lunch1" value=0 />
		<input type="hidden"  name="snacks1" id="snacks1" value=0 />
		<input type="hidden"  name="dinner1" id="dinner1" value=0 />
		
		<?php if($_REQUEST['copy1']!='copy' ){ 
            if($_REQUEST["schedule_id"] != ''){?>
                
                <input type="hidden"  name="schedule_id" value= "<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>" />
        <?php }else{ ?>
            <input type="hidden"  name="schedule_id" value="<?php echo htmlspecialchars($aes->encrypt(0)) ?>" />
        <?php }?>
        
        <?php } else{ ?>
            
            <input type="hidden"  name="copy" value="<?php echo htmlspecialchars($_REQUEST["copy1"]) ?>" />
            <input type="hidden"  name="schedule_id" value="<?php echo htmlspecialchars($aes->encrypt(0)) ?>" />
            
        <?php } ?>
		<input type="hidden"  name="barcode_number" value="<?php echo htmlspecialchars($barcode_number) ?>"  />
		<input type="hidden" id="uploadIg"  name="uploadIg" value=0  />
		<input type="hidden" id="employeeRadioValue"  name="employeeRadioValue" value=0  />
		<input type="hidden"  name="laptopcheck1" id="laptopcheck1" value=0 />
		<input type="hidden"  name="pendrivecheck1" id="pendrivecheck1" value=0 />
		<input type="hidden"  name="cdcheck1" id="cdcheck1" value=0 />
		<input type="hidden"  name="deptDATA" id="deptDATA" value=0 />
		
		<input type="hidden"  name="phonecamcheck1" id="phonecamcheck1" value=0 />
		<input type="hidden"  name="otherscheck1" id="otherscheck1" value=0 />
		<input type="hidden"  name="previewchk" id="previewchk" value=<?php echo htmlspecialchars($_REQUEST['preview']) ?> />
		<input type="hidden" id="blacklist"  name="blacklist" value=0/>
		<input type="hidden"  name="toolscheck1" id="toolscheck1" value=0 />
		<input type="hidden"  name="baggegetcheck1" id="baggegetcheck1" value=0 />
		<input type="hidden"  name="depositetcheck1" id="depositetcheck1" value=0 />
		<input type="hidden"  name="rfidcheck1" id="rfidcheck1" value=0 />
		<input type="hidden"  name="userotp" id="userotp" value=<?php echo htmlspecialchars($user_otp) ?> />
		<?php if($forgot_lost!=0){?>
			<input type="hidden"  name="forgotlost" id="forgotlost" value='<?php echo htmlspecialchars($forgot_lost) ?>' />
		<?php } else{?>
			<input type="hidden"  name="forgotlost" id="forgotlost" value='0' />
		<?php } ?>
		<input type="hidden" name="uploadedphoto" id="uploadedphoto" value='<?php echo htmlspecialchars($uploadedphoto) ?>'>


</div>
</div>

<!-- Visitor Pass No MODAL -->
<?php if($locationId==61 || $locationId==62 || $locationId==36  || $locationId==64 || $locationId==56 || $locationId==85){?>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content" >
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Visitor Pass No</h5>
        
        </button>
      </div>
      <div class="modal-body">
      
       <?php if($aes->decrypt($_SESSION['location_id'])==36){?>
			
				MVML Pass No : <input type="text" id="mvmlPassNo1" name="mvmlPassNo" />
		<?php }else{?>
				<?php echo $_SESSION['location_name']?> Badge No : <input type="text"   id="mvmlPassNo1" name="mvmlPassNo" />
		<?php }?>
      
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-red" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-red" onclick="javascript:insertMVMLPassno1();">Click me</button>
      </div>
    
    </div>
  </div>
</div>
<?php }?>


<!-- -------------END Visitor Pass No MODAL-------------  -->


  </div>
</div>

</form>



<script>
function insertMVMLPassno1()
{
//alert( document.getElementById("mvmlPassNo1").value);


if(document.getElementById("visitorName").value != '')
{
	var contactId = document.getElementById("visitorName").value;
}else
{
	var contactId = '<?php echo $contact_id; ?>';
}

var a= '<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>';
//alert(a);
var randomnumber=Math.floor(Math.random()*100000000); 
var mvmlPassNo = document.getElementById("mvmlPassNo1").value;


if(mvmlPassNo==""){
	alert("Please enter Pass No.");
	return false;
}else{
	$.ajax({
				url: 'updateMvmlPassno.php',
				type: 'POST',
		 		data: {
				     contact_id : contactId,
		 			schedule_id:"<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>",
		 			employee :"<?php echo htmlspecialchars($employee_visitor) ?>",
		 			mvmlPassNo : document.getElementById("mvmlPassNo1").value
		 		},
				complete: function()
				{
					<?php if($aes->decrypt($_SESSION['location_id'])==36){?>
					window.location.replace("/MVMLCHAKANbadge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&mvmlPassNo="+mvmlPassNo, "mywindow","status=0,toolbar=0,height=500,width=890,scrollbars=0,resizable='disallow'");
					<?php }else if($aes->decrypt($_SESSION['location_id'])==56){?>
					window.open("mhelbadge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"])?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&mvmlPassNo="+mvmlPassNo, "mywindow","status=0,toolbar=0,height=500,width=890,scrollbars=0,resizable='disallow'");
					<?php }else if($aes->decrypt($_SESSION['location_id'])==85){?>
					window.open("stcbadge.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&mvmlPassNo="+mvmlPassNo, "mywindow","status=0,toolbar=0,height=500,width=890,scrollbars=0,resizable='disallow'");
					<?php }else if($aes->decrypt($_SESSION['location_id'])==64){?>
					window.open("badge1.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&mvmlPassNo="+mvmlPassNo+"&contact_id="+contactId, "mywindow","status=0,toolbar=0,height=500,width=890,scrollbars=0,resizable='disallow'");
					<?php }else{?>
					window.open("badgevemtchakan.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&mvmlPassNo="+mvmlPassNo, "mywindow","status=0,toolbar=0,height=500,width=890,scrollbars=0,resizable='disallow'");
					<?php }?>

				},
				error: function(xhr, ajaxOptions, thrownError) {
					alert("Error");
				}
		});
}

}
</script>



<script type='text/javascript'>
function insertMVMLPassno()
{
}
</script>



<script>

shopfloorvalidation = true;

function floorVisitConf(){
						
    var selectedVals  = 0;
    var select= document.getElementById('floorVisit');
//     alert(select)
    var len=select.length;
//     alert("length   "+len)
    for (var i=0; i<len; i++)
    {
//         alert(select.options[i])
//         alert(select.options[i].selected.value)
    	if(select.options[i].selected){
//         	alert('vvvvvv');
//         	alert(select.options[i].value)
        	if(select.options[i].value != "***"){
//             	alert("TRUE")
        		shopfloorvalidation = true;
        	}else{
//             	alert("FALSE")
        		shopfloorvalidation = false;
        		alert("Please Confirm access for Shop Floor");
        	}
    	}
    }
}


<?php if($locationId==56 || $locationId==64 ){?>
var editShopFloor = '<?php echo $shopFloor?>';
if(editShopFloor != ''){
	document.getElementById("floorVisit").value = editShopFloor;
}else{
	document.getElementById("floorVisit").value ="***";
}
<?php }?>

 function shopFloor(){

 	var shopFloor = document.getElementById("floorVisit").value;
 	if(shopFloor == 1){
 		alert('In case Visitor needs to visit shop floor, I will accompany him throughout his stay & ensure to issue required PPEs.');
 		
 	}else{
 		 let text = "Are you sure? Visitor will not allow to visit shop floor?";
 		  if (confirm(text) == true) {
 			  } else {
 			    $("#floorVisit").parent().addClass("has-value");
 			    $('#floorVisit').val(1).trigger('change');
 			  } 
 	}

 }

 
var date = new Date();
var date = new Date((typeof date === "string" ? new Date(date) : date).toLocaleString('en-US', { timeZone: '<?php echo $dateZone ?>', hour24: true }));

if(appointment_dateV == "")
{ 
var currentDate = date.getFullYear() + "-" + ('0' + (date.getMonth()+1)).slice(-2) + "-" +  ('0' + date.getDate()).slice(-2);
document.getElementById('startdate').value = currentDate;
}
if(fromdateV == "" && todateV == "")
{
	var currentDate =  date.getFullYear() + "-" + ('0' + (date.getMonth()+1)).slice(-2) + "-" +  ('0' + date.getDate()).slice(-2);
	document.getElementById('startDateDD').value = currentDate;
	document.getElementById('todate').value = currentDate;
}	



// var tmRowLen=-1;

// var tmRowArray=new Array();


if(document.getElementById("sendsms"))
document.getElementById("sendsms").checked=false;


function preview1(){
	window.location.reload();
}


function visitortypeD(){
	var visitorType = '<?php echo $visitorType?>'.split('#');
	var editvisitor = '<?php echo $vistor_type?>';
	var visitorName = document.getElementById("visitortype");

	var count =0;
	var tempCount=0;
	//visitorName[0] = new Option("Select Visitor",0);
	for(var i=0;i<(visitorType.length-1);i++){
		var vName = visitorType[i].split('@!');
		visitorName[i] = new Option(vName[1],vName[0]);
		if(editvisitor==""){
			if(document.getElementById('employeeR').checked){
				if("Employee"==vName[1]){
				count = i;
				//alert(count)
			}
			}else{
				if("Regular"==vName[1]){
				count = i;
				//alert(count)
			}
			}


		}
		else{
			if(editvisitor==vName[0]){
				count = i;
			}
		}
	}
	//alert(count)
	visitorName.selectedIndex = count;
	}
visitortypeD();

function preview(){
var locCam = <?php echo $locationId;?>; 
	var preview = '<?php echo htmlspecialchars($_REQUEST['preview']) ?>';
	var schedule_id= <?php echo strlen($_REQUEST["schedule_id"])?>;
	if(schedule_id==0){
		schedule_idD = 0
	}
	else{
	/*	if(locCam ==60 || locCam ==39){
		preview = 1;
		}*/
		schedule_idD ='<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>';
	}
//preview = 1;
//uploadlen = 1;
	if(preview==1){
		var visitor_id ='<?php echo htmlspecialchars($visitorName) ?>'//'<?php echo htmlspecialchars($_REQUEST["visitor_id"]) ?>';
		document.getElementById("captureiframe").style.display="block";
//		document.getElementById("edit").style.display="none";


		if(document.getElementById("submit1")){
		document.getElementById("submit1").style.display="none";
		}
		
		if(document.getElementById("save1")){
			document.getElementById("save1").style.display="none";
		}
				

		
		var uploadlen = '<?php echo  strlen($uploadedphoto)?>';
		/*if(locCam ==60  || locCam ==39 || locCam ==56){
		uploadlen = 1;
		}*/	
		disableall();
		if(uploadlen>0){
			//if(locCam ==60  || locCam ==39 || locCam ==56){
		
			//}else{
				document.getElementById('uploadedImageVal').style.display='block';
				document.getElementById('uploadedImageVal').style.width='300px';
				
				
			//}	
		
			document.getElementById('newImage').style.display='inline';
			document.getElementById('snapshot').style.display='inline';
	
			
			document.getElementById('print').style.display='inline';
			//document.getElementById('printB').style.display='inline';
			<?php if($employee_visitor!='E'){?>
				document.getElementById('adivis').style.display='inline';
				document.getElementById('adivis').disabled=false;
				
			<?php } ?>
			document.getElementById('checkin').style.display='inline';
			document.getElementById("captureiframe").style.display="none";
			document.getElementById('newImage').disabled=false;
			document.getElementById('print').disabled=false;
			//document.getElementById('printB').disabled=false;
			document.getElementById('checkin').disabled=true;
			

			document.getElementById('newImage').style.display='none';
			document.getElementById('captureiframe').style.display='none';
			document.getElementById('adivis').style.display='none';
			document.getElementById('print').style.display='none';
		
		}else{
			document.getElementById('captureiframe').src = 'captureimage1.php';

		}
		//document.getElementById("save").style.display="none";
		//document.getElementById("img_test").style.display="none";
		//document.getElementById("badge").style.display="block";
		//document.getElementById("badge").src="badge1.php?&schedule_id="+schedule_idD+"&employee="+'<?php echo $employee_visitor?>';



	}
	else if(schedule_id>0){
		var visitor_id ='<?php echo $visitorName?>';
		var uploadphotolen = <?php echo strlen($uploadedphoto)?>;
			if(uploadphotolen==0){
			<?php if($_REQUEST['copy1']!='copy'){?>
			document.getElementById("captureiframe").style.display="block";
			document.getElementById('captureiframe').src = 'captureimage1.php';
			<?php } ?>
		}
		else{
			<?php if($_REQUEST['copy1']!='copy'){?>
			
				//document.getElementById('uploadedImageVal').style.display='block';
				document.getElementById('uploadedImageVal').style.width='600px';
				document.getElementById('uploadedImageVal').style.height='350px';
				//document.getElementById('uploadedImageVal').style.display = "";	
				//document.getElementById('video1').style.display = "none";
				//document.getElementById('img_test').style.display = "none";
				document.getElementById('img_test').src='<?php echo $uploadedphoto?>'
				//document.getElementById('uploadedImageVal').style.display = "none";	
			
			
				
				//document.getElementById('uploadedImageVal').style.margin-top ="10px";
		  		document.getElementById('newImage').style.display='inline';
		  		document.getElementById('snapshot').style.display='inline';
		  		
		  		document.getElementById('print').style.display='inline';
		  		//document.getElementById('printB').style.display='none';
		  		document.getElementById('adivis').style.display='none';
		  		//document.getElementById('checkin').style.display='inline';


		  		
	  		<?php } ?>
	    }
		//document.getElementById("save").style.display="inline";
		//document.getElementById("badge").style.display="block";
	//	document.getElementById("preview").style.display="none";
		//document.getElementById("badge").src="badge1.php?&schedule_id="+schedule_idD+"&employee="+'<?php echo $employee_visitor?>';
			

	}
	else{
		//document.getElementById("edit").style.display="none";
	}
	
}
preview();
function enableiFrame(){
// 	document.getElementById("captureiframe").style.display="block";
// 	document.getElementById('captureiframe').src = 'captureimage1.php';
// 	document.getElementById("captureiframe").style.height="520px";
// 	document.getElementById('uploadedImageVal').style.display='none';
// 	document.getElementById('newImage').style.display='none';
// 	document.getElementById('print').style.display='none';
// 	document.getElementById('printB').style.display='none';
// 	document.getElementById('adivis').style.display='none';
// 	document.getElementById('checkin').style.display='none';


	}

function selectAppointmnetDay(temp)
{
//alert("hii")

	if(temp.id=="singleday")
	{
		document.getElementById("multiday").checked = false;
		document.getElementById("multiday").value = 'N';
		document.getElementById("singleday").value = 'Y';
		document.getElementById("startDateDD").value = "";
		document.getElementById("todate").value = "";
		if(appointment_dateV=="")
		{
			document.getElementById("startdate").value = currentDate;
		}
		document.getElementById("appointmentSingleDay").style.display='inline';
		document.getElementById("appointmentMultiDay").style.display='none';

		startdate = new LiveValidation( 'startdate',{wait : 500,onlyOnSubmit:true});
		startdate.add( Validate.Presence );

	}
	else
	{
		
		document.getElementById("startdate").value = "";
		document.getElementById("singleday").checked = false;
		document.getElementById("multiday").value = 'Y';
		document.getElementById("singleday").value = 'N';
		document.getElementById("appointmentMultiDay").style.display='inline';
		document.getElementById("appointmentSingleDay").style.display='none';
		if(fromdateV=="" && todateV=="")
		{
			document.getElementById("startDateDD").value = currentDate;
			document.getElementById("todate").value = currentDate;
		}

		startDateDD = new LiveValidation( 'startDateDD',{wait : 500,onlyOnSubmit:true});
		startDateDD.add( Validate.Presence );

		todate = new LiveValidation( 'todate',{wait : 500,onlyOnSubmit:true});
		todate.add( Validate.Presence );

	}
}
empchecked = 0;
function selectVisitorEmlp(temp){


	if(temp.id=="visitorR")
	{
// 		alert('visitor');

		
		empchecked = 0;
		if(document.getElementById("clientnameV"))
		document.getElementById("clientnameV").value="";
		if(document.getElementById("visitorNameV"))
		document.getElementById("visitorNameV").value="";
		refreshClient();
		refreshVisitor();
		//document.getElementById("to_meet_data").style.display = 'block';
		//addDeptRow();
		if(document.getElementById("employeeR"))
		document.getElementById("employeeR").checked = false;
		if(document.getElementById("employeeRadioValue"))
		document.getElementById("employeeRadioValue").value = 0;
		var visitor_type = document.getElementById("visitortype");
		//visitor_type[0] = new Option("Select Visitor","0");
		visitortypeD();
		//visitor_type.selectedIndex = 0
		if(document.getElementById("emp"))
		document.getElementById("emp").innerHTML="Authenticate Visitor";
		if(document.getElementById("xemp"))
		{
			document.getElementById("xemp").style.display="inline";
			document.getElementById("xemp1").style.display="inline";
		}
		document.getElementById("forgotl").style.display="none";
		document.getElementById("forgotlost").value="0";
		if(document.getElementById("couponL"))
		document.getElementById("couponL").style.display="inline";
		if(document.getElementById("couponC"))
		document.getElementById("couponC").style.display="inline";

		document.getElementById("deptInfo").style.display='none';
		<?php if($num_rows>0){?>
		document.getElementById("newclientInfo").style.display='';
		<?php } ?>


		if(document.getElementById("searchVI"))
		document.getElementById("searchVI").innerHTML="Visitor Info";
		if(document.getElementById("searchV"))
		document.getElementById("searchV").innerHTML="";
		if(document.getElementById("searchMsg"))
		document.getElementById("searchMsg").innerHTML="For&nbsp;revisitors,&nbsp;please&nbsp;use&nbsp;search&nbsp;box.";
		if(document.getElementById("meetroomL"))
		document.getElementById("meetroomL").style.display="";//table-cell

		<?php if($num_rows>0){?>
		document.getElementById("otherdetails").style.display="";
		<?php } ?>
		for(var i=0;i<=tmRowLen;i++){
		if(tmRowArray[i]==0)
			{
			//document.getElementById("mRoom"+i).style.display="";//table-cell
			}
		}
		document.getElementById("toMeetOutTime0").value="";
		if(document.getElementById("visitoraddB"))
		document.getElementById("visitoraddB").style.display="inline";
	
			if(document.getElementById("projectDetails"))
    document.getElementById("projectDetails").style.display = "";
	}
	else
	{
// 		alert("employee");
		empchecked=1;
		if(document.getElementById("clientnameV"))
		document.getElementById("clientnameV").value="";
		if(document.getElementById("visitorNameV"))
		document.getElementById("visitorNameV").value="";
		refreshClient();
		refreshVisitor();
		var visitor_type = document.getElementById("visitortype");
		visitortypeD();
		if(document.getElementById("visitorR"))
		document.getElementById("visitorR").checked = false;
		if(document.getElementById("employeeRadioValue"))
		document.getElementById("employeeRadioValue").value = 1;
		if(document.getElementById("emp"))
		document.getElementById("emp").innerHTML="Authenticate Employee";
		if(document.getElementById("xemp"))
		{
			document.getElementById("xemp").style.display="none";
			document.getElementById("xemp1").style.display="none";
		}
		if(document.getElementById("couponL"))
		document.getElementById("couponL").style.display="none";
		if(document.getElementById("couponC"))
		document.getElementById("couponC").style.display="none";
		document.getElementById("forgotl").style.display="inline";
		if(document.getElementById("lost").checked == true){
			document.getElementById("forgotlost").value="L";
		}
		else{
			document.getElementById("forgotlost").value="F";
		}
		if(document.getElementById("breakfast"))
		document.getElementById("breakfast").checked = false;

		if(document.getElementById("lunch"))
		document.getElementById("lunch").checked = false;

		if(document.getElementById("snacks"))
		document.getElementById("snacks").checked = false;

		if(document.getElementById("dinner"))
		document.getElementById("dinner").checked = false;

		if(document.getElementById("deptInfo"))
		document.getElementById("deptInfo").style.display='';//table-row

		if(document.getElementById("newclientInfo"))
		document.getElementById("newclientInfo").style.display='none';

		


		
		if(document.getElementById("searchVI"))
		document.getElementById("searchVI").innerHTML="Employee Info";
		if(document.getElementById("searchV"))
		document.getElementById("searchV").innerHTML="";
		if(document.getElementById("searchMsg"))
		document.getElementById("searchMsg").innerHTML="For&nbsp;Adding&nbsp;Employee,&nbsp;please&nbsp;use&nbsp;search&nbsp;box.";
		if(document.getElementById("otherdetails"))
		document.getElementById("otherdetails").style.display="none";
		if(document.getElementById("meetroomL"))
		document.getElementById("meetroomL").style.display="none";
		if(document.getElementById("visitoraddB"))
		document.getElementById("visitoraddB").style.display="none";

		for(var i=0;i<=tmRowLen;i++){
		if(tmRowArray[i]==0)
			{
			//document.getElementById("mRoom"+i).style.display="none";
			}
		}
		document.getElementById("toMeetOutTime0").value="18:00";

		
if(document.getElementById("projectDetails"))
    document.getElementById("projectDetails").style.display = "none";

			}


}
function selectPassForgot(temp){
	if(temp.id=="forgot")
	{
		document.getElementById("forgotlost").value="F";
		document.getElementById("lost").checked=false;
	}
	else
	{
		document.getElementById("forgotlost").value="L";
		document.getElementById("forgot").checked=false;
	}

}

function validateTime(){
// 	alert('bbbbbbbbbbbb')

		var departmentflg = true;
		var departmentNameflg = true;
		var employeeflg = true;
		var flag = true;
		var checkRowFlag = true;
		var sameuser = true;
		var timeflag = true;
		var meetRoomflg = true;
		var DeptDATA=new Array();
		var insertLen=0;
		var deptEmpData="";
		var clientnameV ="";
		if(document.getElementById("clientnameV"))
		var clientnameV = document.getElementById("clientnameV").value;

		var purposeNameflg = true;
		var multiflag = true;
		var authenflag = true;
		var noRecordsFoundFlag=true;
		var displayDropDownFlag=true;


		if(clientnameV!="" ){
			document.getElementById("clientId").value=1;
		}



	
		for(var i=0;i<=tmRowLen;i++)
		{
// 			alert("Row length="+tmRowLen);
		
			if(tmRowArray[i]==0)
			{

				
				checkRowFlag = false;
				
				var department = document.getElementById("departmentName"+i);
				var employee = document.getElementById("employeeName"+i);
				var employeeId = document.getElementById("employee"+i);
				var purposeName = document.getElementById("purposeName"+i);
				var departmentName = document.getElementById("departmentName"+i);
				//alert("gggggggggg1");
				
				var toMeetInTime = document.getElementById("toMeetInTime"+i);
				var toMeetOutTime = document.getElementById("toMeetOutTime"+i);
				var meetRoom = document.getElementById("meetRoom"+i);
				//var displayDropDown=document.getElementById("displayDropDown"+i);
				var email=document.getElementById("email_t"+i);
				
				var phone=document.getElementById("phone_t"+i);
				//alert("gggggggggg2");


					/* if(employeeId.value=="0"){

						if(displayDropDown.value=="-999"){
							displayDropDownFlag=false;
							//displayDropDown.style.backgroundColor = '#FFCC99';

						}else{
							displayDropDownFlag=true;
							//displayDropDown.style.background = '#ffffff';
						}
				} */


//alert("hhhhhhhi"+employee.value)

				if(employee.value!="0"){
				
//					alert("ttttttttttttt");
					
					
					//department.style.background = '#ffffff';
					var email=document.getElementById("email_t"+i).value;
					var phone=document.getElementById("phone_t"+i).value;
					//alert("departmentValue"+department.value);
					deptEmpData+= document.getElementById("departmentId"+i).value+"!!"+employeeId.value+"!!"+purposeName.value+"!!"+email+"!!"+phone+"!!"+toMeetInTime.value+"!!"+toMeetOutTime.value+"!!"+meetRoom.value+"!!"+document.getElementById("employeeName"+i).value+"!!"+0+"##";
					//alert("kkkkkkkkkkkkkk");
					//alert(deptEmpData);
                    deptEmpData = deptEmpData.substring(0,deptEmpData.length);
                    document.getElementById("deptDATA").value = deptEmpData;
                    
//                    alert("--------"+document.getElementById("deptDATA").value)
					//return false;
				}
				else{
					//department.style.backgroundColor = '#FFCC99';
					department.focus();
					departmentflg = false;
				}
				if(purposeName.value!="0"){
					//purposeName.style.background = '#ffffff';
				}
				else{
					//purposeName.style.backgroundColor = '#FFCC99';
					purposeName.focus();
					purposeNameflg = false;
				}

            <?php if ($locationId == 5 ){?>
				if(departmentName.value!="0"){
					//purposeName.style.background = '#ffffff';
				}
				else{
					//purposeName.style.backgroundColor = '#FFCC99';
					departmentName.focus();
					departmentNameflg = false;
				}
	       <?php } ?>
				
				if(meetRoom.value!="***"){
					//meetRoom.style.background = '#ffffff';
				}
				else{
					//meetRoom.style.backgroundColor = '#FFCC99';
					meetRoom.focus();
					meetRoomflg = false;
				}
				if(employeeId.value!="" ){
					//employee.style.background = '#ffffff';
				 if( employeeId.value!=0){
				//	employee.style.background = '#ffffff';
				}
					else{
					/////////////SWETA
						//employeeflg = false;
					}

				}
				else{
				//	employee.style.backgroundColor = '#FFCC99';
					//employee.focus();
					
					employeeflg = true;
				}


		//alert('time validation call');
		var inTime = document.getElementById("toMeetInTime"+i).value;
		var outTime = document.getElementById("toMeetOutTime"+i).value;
		var flag=true;
		var inTimeValue = inTime.split(":");
		var outTimeValue = outTime.split(":");
		//if((inTimeValue[0]!="" || inTimeValue[0]!="00") && (inTimeValue[1]!="" || inTimeValue[1]!="00")){
		if((inTimeValue[0]!="") && (inTimeValue[1]!="")){
		if((inTimeValue[0]>24) || (inTimeValue[1]>59) || (inTimeValue[2]>59) || ((inTimeValue[0] == 24) && ((inTimeValue[1]>00) || (inTimeValue[2]>00))))
		{
			//toMeetInTime.style.backgroundColor = '#FFCC99';
			alert("In Time Not Proper")
			timeflag=false;
		}
		else{
			timeflag=true;
		}
		}
		else{
			//toMeetInTime.style.backgroundColor = '#FFCC99';
			timeflag=false;
			//return false;
		}
		//if((outTimeValue[0]!="" || outTimeValue[0]!="00") && (outTimeValue[1]!="" || outTimeValue[1]!="00")){
		if((outTimeValue[0]!="") && (outTimeValue[1]!="")){
		if((outTimeValue[0]>24) || (outTimeValue[1]>59) || (outTimeValue[2]>59) || ((outTimeValue[0] == 24) && ((outTimeValue[1]>00) || (outTimeValue[2]>00))))
		{
			//toMeetOutTime.style.backgroundColor = '#FFCC99';
		    alert("Out Time Not Proper")
			timeflag=false;
			
		}
		else
		{
		var inTimeV = new Date("1/1/2007 " + inTime);
		var outTimeV = new Date("1/1/2007 " + outTime);

// 		alert(inTimeV+'     -    '+outTimeV)
		difference_in_milliseconds = outTimeV - inTimeV;
		if(difference_in_milliseconds<0){
		//toMeetInTime.style.backgroundColor = '#FFCC99';
		//toMeetOutTime.style.backgroundColor = '#FFCC99';
			alert("Out time is before In time!");
			
			timeflag= false;  
			
			 
			
		}
		else{
			//toMeetInTime.style.backgroundColor = '#FFFFFF';
			//toMeetOutTime.style.backgroundColor = '#FFFFFF';
			timeflag= true;
		}
		}
		}
		else{
			//toMeetOutTime.style.backgroundColor = '#FFCC99';
		    timeflag=false;
		}
			}
		}
		if(checkRowFlag){
			addDeptRow();
			return false;
		}
		//alert(timeflag+"------"+sameuser+"------"+ employeeflg+"------"+ purposeNameflg +"------"+departmentflg+"------"+authenflag+"------"+meetRoomflg+"------"+noRecordsFoundFlag+"------"+displayDropDownFlag)
		//////SWETA
// 		alert(departmentNameflg)
		flag = timeflag && sameuser &&  employeeflg &&  purposeNameflg && departmentNameflg && departmentflg && authenflag && meetRoomflg && noRecordsFoundFlag && displayDropDownFlag

		if(flag==false){
			//alert("Please Fill the Highlighted Fields")
			 timeflag=false;
			return false;
		}
		else{


		}
		
return flag;
		//return false;//flag;

}


var tmRowLen=-1;
var  tmRowArray=new Array();
function addDeptRow()//add dept row
{
	var loc = <?php echo $locationId ?>;
    tmRowLen = tmRowLen+1;
    tmRowArray[tmRowLen]=0;																																																																						
    var newid = tmRowLen;
    

      $("#oTBody0").append('<div class="row Main mt-2">'+
    	    '                                                           <div class="col-md-2 floating-label textfield-box textfield-labels form-group typeahead" id="hasvalue"><label>   Employee Name <b style ="color: red;" class="stared"> *</b></label><input type="text" class="form-control"  name="employeeName'+tmRowLen+'" id="employeeName'+tmRowLen+'" />                <input type="hidden" name="employee'+tmRowLen+'" id="employee'+tmRowLen+'"/>'+
	    	'<div id="tok'+tmRowLen+'" Class="error"></div></div>       <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>   		   Phone    	 <b style ="color: red;" class="stared"> *</b></label><input type="text" class="form-control"  name="phone_t'+tmRowLen+'" id="phone_t'+tmRowLen+'"  onkeyup="emailvalidation();"  />                        <input type="hidden" name="phone'+tmRowLen+'" id="phone'+tmRowLen+'"/>'+
	    	'<div id="tok'+tmRowLen+'" Class="error"></div></div>       <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>	 		   Email		 <b style ="color: red;" class="stared"> *</b></label><input type="text" class="form-control"  name="email_t'+tmRowLen+'" id="email_t'+tmRowLen+'"  onkeyup="emailvalidation();"  autocomplete="off"/>	  <input type="hidden" name="email_t'+tmRowLen+'" id="email_t'+tmRowLen+'"/>'+
	   	    
	   	    '<div id="tok'+tmRowLen+'" Class="error"></div></div>       <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>   		   Department <?php if($locationId == 5){?>  <b style ="color: red;" class="stared"> *</b> <?php } ?></label><select class="form-control select2"  name="departmentName'+tmRowLen+'" id="departmentName'+tmRowLen+'" ><option value="0" >Select Department</option><?php while($row= $dept_results->fetch()){?>    <option value="<?php echo $row['dept_id'];?>"><?php echo str_replace('\'','',str_replace('"','',$row['dept_name']));?></option>	<?php } ?></select>  <input type="hidden" name="departmentId'+tmRowLen+'" id="departmentId'+tmRowLen+'"/>'+
	   	    		
	   	 	 		
	 	    		
	    	'<div id="tok'+tmRowLen+'" Class="error"></div></div>       <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>	 		   Purpose		 <b style ="color: red;" class="stared"> *</b></label><select   name="purposeName'+tmRowLen+'" class="form-control select2" value="" id="purposeName'+tmRowLen+'" autocomplete="off"><option value="0" >Select PurposeName</option><?php while($row=$resultsp->fetch()){?>    <option value="<?php echo $row['purpose_id'];?>"><?php echo $row['purpose_name'];?></option>	<?php } ?></select>'+
	    	'<div id="nameEE'+tmRowLen+'"Class="error"></div></div>     <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>			   Meeting Room	 <b style ="color: red;" class="stared"> *</b></label><select   name="meetRoom'+tmRowLen+'" class="form-control select2"  id="meetRoom'+tmRowLen+'" placeholder="" autocomplete="off" value=""><option value="0">Select MeetingRoom</option><?php while($row=$resultsM->fetch()){?>    <option value="<?php echo $row['meeting_room_id'];?>"><?php echo $row['meeting_room_name'];?></option>	<?php } ?></select>'+
						'<div id="meetRoom'+tmRowLen+'"Class="error"></div></div>   <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>				 		   In Time		 <b style ="color: red;" class="stared"> *</b></label><input type="time" value="" name="toMeetInTime'+tmRowLen+'" class="form-control" id="toMeetInTime'+tmRowLen+'" placeholder="" autocomplete="off" />'+
    		'<div id="dept'+tmRowLen+'" Class="error"></div></div>      <div class="col-md-2 floating-label textfield-box textfield-labels form-group"><label>			 		   Out time      <b style ="color: red;" class="stared"> *</b></label><input type="time" name="toMeetOutTime'+tmRowLen+'" class="form-control"  id="toMeetOutTime'+tmRowLen+'"  placeholder="" autocomplete="off" /> '+
	    	'</div> <div class="col-md-2 mt-1"><button type="image"  id="delete" onclick="tmRemove('+tmRowLen+');" class="btn btn-white" style="margin-top:-11px;border-color:red;"><img src="images/delete-bin-6-line.png"></button></div> </div></div></fieldset></div>');
     // validate(tmRowLen);
 hello(tmRowLen);


}

	
function getDepartmentId(departmentVal,tmRowLen){
	//alert('okkkkk');

	document.getElementById("department"+tmRowLen).value=departmentVal;
	document.getElementById("email_t"+tmRowLen).value;
	document.getElementById("phone_t"+tmRowLen).value;
}
function emptyEmployee(rowNo){
	document.getElementById("employeeName"+rowNo).value="";
	document.getElementById("employee"+rowNo).value=0;
	document.getElementById("department"+rowNo).value=0;
	document.getElementById("departmentName"+rowNo).innerHTML='';
	document.getElementById("email"+rowNo).value="";
	document.getElementById("email"+rowNo).innerHTML='';
	document.getElementById("phone"+rowNo).value="";
	document.getElementById("phone"+rowNo).innerHTML='';
}
function fillDept(rowId,deptuser,purposeedit,meetRoom){


	var purpose = '<?php echo $visitorPurpose?>'.split('#');
	var meetroomData = '<?php echo $meetingroomM?>'.split('#');
	var purposeName = document.getElementById("purposeName"+rowId);
	var meetName = document.getElementById("meetRoom"+rowId);
	var count =0;
	var tempCount=0;
	purposeName[0] = new Option("Select Purpose",0);

	for(var i=1;i<=(purpose.length-1);i++){
		var pName = purpose[i-1].split('@!');
		purposeName[i] = new Option(pName[1],pName[0]);

		if(purposeedit!=0){
			if(purpose!=0){
			if(pName[0]==purposeedit){
				 purposeName.selectedIndex = i;
			}

			}
		}
		else
		{
			if(pName[1]=='Official')
			{
				purposeName.selectedIndex = i;
			}
		}
	}




	for(var ii=1;ii<=(meetroomData.length-1);ii++){
		var mName = meetroomData[ii-1].split('@!');
		meetName[ii] = new Option(mName[1],mName[0]);

		if(meetRoom!=0){
			if(meetroomData!=0){
				if(mName[0]==meetRoom){
					 meetName.selectedIndex = ii;
				}
			}

		}
		else
		{
			if(mName[1]=='Default'){
				meetName.selectedIndex = ii;
			}
		}
	}


}
function editData(){
//alert ("bbbbb");
	<?php if($preview == 1){?>

	document.getElementById("submit1").style.display="none";
	document.getElementById("save1").style.display="none";
	document.getElementById("checkin").style.display="none";
	<?php }else{?>
	document.getElementById("submit1").style.display="none";
	document.getElementById("save1").style.display="inline";
	<?php }?>
	
	//document.getElementById("submit1").style.display="none";
	//document.getElementById("save1").style.display="inline";
	
	
	<?php if( $AddVisitoruploadedphoto==1){  ?>
	document.getElementById("newiframe").style.display="none";
	<?php }else{?>
	
	document.getElementById("newiframe").style.display="block";
	<?php }?>
	

<?php  for($ii=0;$ii<count((array)$dataarray1);$ii++){?>
        var c = '<?php echo $dataarray1[$ii]['meeting_room'] ?>';
		/*************************************************************************************************************/

addDeptRow();
//alert("kkkkkk"+'<?php echo $dataarray1[$ii]['dept_id'] ?>');
			document.getElementById("employeeName<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['name'] ?>';
			document.getElementById("employee<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['user_id'] ?>';
			document.getElementById("purposeName<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['purpose_id']?>';
			document.getElementById("meetRoom<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['meeting_room'] ?>';
			document.getElementById("phone_t<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['phone'] ?>';
			document.getElementById("email_t<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['email'] ?>';
			document.getElementById("departmentName<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['dept_id'] ?>';
			document.getElementById("departmentId<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['dept_id'] ?>';
			document.getElementById("toMeetInTime<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['to_meet_in_time'] ?>';
			document.getElementById("toMeetOutTime<?php echo $ii ?>").value='<?php echo $dataarray1[$ii]['to_meet_out_time'] ?>';


			<?php if($preview == 1){?>
			document.getElementById("employeeName<?php echo $ii ?>").readOnly = true;
			document.getElementById("employee<?php echo $ii ?>").readOnly = true;
			document.getElementById("purposeName<?php echo $ii ?>").readOnly = true;
			document.getElementById("meetRoom<?php echo $ii ?>").readOnly = true;
			document.getElementById("phone_t<?php echo $ii ?>").readOnly = true;
			document.getElementById("email_t<?php echo $ii ?>").readOnly = true;
			document.getElementById("departmentName<?php echo $ii ?>").readOnly = true;
			document.getElementById("departmentId<?php echo $ii ?>").readOnly = true;
			document.getElementById("toMeetInTime<?php echo $ii ?>").readOnly = true;
			document.getElementById("toMeetOutTime<?php echo $ii ?>").readOnly = true;
			<?php } ?>

			
   <?php  } ?>	
}


var pkId= '<?php echo htmlspecialchars($aes->decrypt($_REQUEST['schedule_id'])); ?>';
//alert (pkId+'   uuuu');
function validate(){
	//alert('validate');
	
var a= '<?php echo htmlspecialchars($aes->decrypt($_REQUEST['schedule_id'])); ?>';
//	alert('iiiiiiii'+a);
	if(a>0){
		editData()
	}

	<?php if(strlen($schedule_id) > 0){ ?>
//alert($_REQUEST["schedule_id"]);
	<?php } else{?>//alert('in add');
		addDeptRow();
	<?php } ?>
	<?php if($employee_visitor=='E'){?>
//alert('This is Employee Page');

if(document.getElementById("firstname"))
	document.getElementById("firstname").value="<?php echo $firstname1;?>"

	if(document.getElementById("department_nameID"))
			document.getElementById("department_nameID").value="<?php echo $department_nameIDD;?>"
		
		if(document.getElementById("department_name"))
			document.getElementById("department_name").style.display="none";
		
		if(document.getElementById("couponL"))
		document.getElementById("couponL").style.display="none";
		if(document.getElementById("couponC"))
		document.getElementById("couponC").style.display="none";
		if(document.getElementById("breakfast"))
		document.getElementById("breakfast").checked = false;
		if(document.getElementById("lunch"))
		document.getElementById("lunch").checked = false;
		if(document.getElementById("snacks"))
		document.getElementById("snacks").checked = false;
		if(document.getElementById("dinner"))
		document.getElementById("dinner").checked = false;
		if(document.getElementById("forgotl"))
		document.getElementById("forgotl").style.display="inline";
		if(document.getElementById("employeeRadioValue"))
		document.getElementById("employeeRadioValue").value = 1;

		if(document.getElementById("newclientInfo"))
		document.getElementById("newclientInfo").style.display='none';
		if(document.getElementById("deptInfo"))
		document.getElementById("deptInfo").style.display='inline';//table-row
	//	document.getElementById("meetroomL").style.display='none';



		document.getElementById("searchVI").innerHTML="Employee Info";
		document.getElementById("searchV").innerHTML="";

		if(document.getElementById("otherdetails"))
		document.getElementById("otherdetails").style.display="none";

		if(document.getElementById("visitoraddB"))
		document.getElementById("visitoraddB").style.display="none";

	<?php } else{?>
		if(document.getElementById("couponL"))
		document.getElementById("couponL").style.display="inline";

		if(document.getElementById("couponC"))
		document.getElementById("couponC").style.display="inline";


		if(document.getElementById("forgotl"))
		document.getElementById("forgotl").style.display="none";
		document.getElementById("employeeRadioValue").value = 0;

		if(document.getElementById("newclientInfo"))
		document.getElementById("newclientInfo").style.display='';

		if(document.getElementById("newclientInfo"))
		document.getElementById("newclientInfo").style.display='';

		if(document.getElementById("deptInfo"))
		document.getElementById("deptInfo").style.display='none';

		if(document.getElementById("meetroomL"))
		document.getElementById("meetroomL").style.display=""; //table-cell

		if(document.getElementById("searchVI"))
		document.getElementById("searchVI").innerHTML="Visitor Info";

		if(document.getElementById("searchV"))
		document.getElementById("searchV").innerHTML=" ";



		if(document.getElementById("otherdetails"))
		document.getElementById("otherdetails").style.display="";

		if(document.getElementById("visitoraddB"))
		document.getElementById("visitoraddB").style.display="inline";

	<?php } ?>

	firstname = new LiveValidation( 'firstname',{wait : 500});
	firstname.add( Validate.Presence );
	firstname.add(Validate.Format, {pattern: /^[a-zA-Z]+$/,failureMessage: "Special characters and Numbers are Not allowed"});
		
	
	<?php if($multiday==1){?>
	//alert("multiday");
		document.getElementById("multiday").value = 'Y';
		document.getElementById("singleday").value = 'N';
		startDateDD = new LiveValidation( 'startDateDD',{wait : 500,onlyOnSubmit:true});
		startDateDD.add( Validate.Presence );

		todate = new LiveValidation( 'todate',{wait : 500,onlyOnSubmit:true});
		todate.add( Validate.Presence );
	<?php } else{?>
//	alert("singleday");
		document.getElementById("multiday").value = 'N';
		document.getElementById("singleday").value = 'Y';
		//alert("asdasda")
		
	<?php } ?>

	//	visitortype =  new LiveValidation( 'visitortype',{wait : 500,onlyOnSubmit:true});
	//	visitortype.add( Validate.Exclusion, { within: [ '-1' ], partialMatch: true , failureMessage: "Please Select Visitor Type" } );


	if (document.getElementById("multiday").checked == false){
		startdate = new LiveValidation( 'startdate',{wait : 500,onlyOnSubmit:true});
        startdate.add( Validate.Presence );
	}



}
validate();


function formSubmit()
{

	//editData();
var location = <?php echo $locationId ?>;

	validation();
	<?php if($locationId==56 || $locationId==64){?>
	floorVisitConf();
	<?php }?>
	
	var employeeName=new Array();
	var phone_t=new Array();
	var email_t=new Array();
	var purposeName=new Array();
	var departmentName=new Array();
	var meetRoom=new Array();
	var toMeetInTime=new Array();
	var toMeetOutTime=new Array();

	var employeeFlag1 = true;

	//alert('inside form submit==='+document.getElementById("clientname").value);
	for(var i=0;i<=eval(tmRowLen);i++)
	{
	//alert("For Loop");
		 if(tmRowArray[i]==0 ){
			 //alert(tmRowArray+' DELETE');
			 employeeName.push("employeeName"+i);
			 phone_t.push("phone_t"+i);
			 email_t.push("email_t"+i);
			 purposeName.push("purposeName"+i);
			 departmentName.push("departmentName"+i);
			 meetRoom.push("meetRoom"+i);
			 toMeetInTime.push("toMeetInTime"+i);
			 toMeetOutTime.push("toMeetOutTime"+i);
// alert(location);
	       if(location == 5){ 
				var EmployeeValid = LiveValidation.massValidate( [eval("employeeName"+i),eval("phone_t"+i),eval("email_t"+i),eval("purposeName"+i),eval("departmentName"+i),eval("meetRoom"+i),eval("toMeetInTime"+i),eval("toMeetOutTime"+i)] );
	       }else{ 
				var EmployeeValid = LiveValidation.massValidate( [eval("employeeName"+i),eval("phone_t"+i),eval("email_t"+i),eval("purposeName"+i),eval("meetRoom"+i),eval("toMeetInTime"+i),eval("toMeetOutTime"+i)] );
	       } 

				if(EmployeeValid == false){
					employeeFlag1 = false;
			 	}
		 }
		 
	}
//	alert("Employee Name="+employeeName.toString());

		// alert("employeeName="+employeeName.toString());
	//var EmployeeValid = LiveValidation.massValidate( [eval(employeeName.toString()),eval(phone_t.toString()),eval(email_t.toString()),eval(purposeName.toString()),eval(meetRoom.toString()),eval(toMeetInTime.toString()),eval(toMeetOutTime.toString())] );//, lname,phonenum,city,job_title,address
	//alert("DINESH="+EmployeeValid);
	
//eval(employeeName.toString()),eval(phone_t.toString()),eval(email_t.toString()),eval(purposeName.toString()),eval(meetRoom.toString()),eval(toMeetInTime.toString()),eval(toMeetOutTime.toString())]
	//myvalidation(tmRowLen);
	
	//alert('okp');
 if(clientnameV!="" ){
			document.getElementById("clientId").value=1;
		}

	if(document.getElementById("singleday").checked){
//		alert("singleday")
		
		//check0,check1,check2,check3,check4,check5,check6,check7
		if(document.getElementById("employeeR").checked)
			//alert("inside singleday")
		var areAllValid = LiveValidation.massValidate( [startdate<?php echo $checkval1?>] );
		else
		var areAllValid = LiveValidation.massValidate( [startdate<?php echo $checkval1?><?php echo $checkval2?>] );

	//	alert("singledayend")
	}
	else{
		//alert("multiday")
		
		if(document.getElementById("employeeR").checked)
		var areAllValid = LiveValidation.massValidate( [startDateDD,todate<?php echo $checkval1?>] );
		else
		var areAllValid = LiveValidation.massValidate( [startDateDD,todate<?php echo $checkval1?><?php echo $checkval2?>] );

	  //alert("multidayend")

	}
//	alert("areAllValid===="+areAllValid+"==="+areAllValidFlag+"==="+EmployeeValid);
	//var areAllValid = LiveValidation.massValidate( [email,phone] );
	//alert(EmployeeValid + "  "+ employeeFlag1);
	if(areAllValid && areAllValidFlag && employeeFlag1 && shopfloorvalidation){
		
//			alert("hiiformsubmitif");
    	if(validateTime() ){

		<?php if($locationId==56 || $locationId==61 || $locationId==62 || $locationId==64){ ?>
    		if(document.getElementById("visitorName").value != '')
    		{
    			var contactId = document.getElementById("visitorName").value;
    		}else
    		{
    			var contactId = '<?php echo $contact_id; ?>';
    		}
    		var firstname=document.getElementById("firstname").value;
    		var lastname=document.getElementById("lastname").value;
    			$.ajax({
    				url: 'clientCount.php',
    				data: {
    					contact_id: contactId,
    					host_id:'<?php echo $host_id;?>',
    			 		randomNum : Math.random()
    					},
    					success: function(returndata) 
    					{
    						if(returndata>5){
    							alert(firstname+" "+lastname+" is visiting for the "+returndata+"th time in this month.");
    						}else{
    						}     
    					},
    					error: function(xhr, ajaxOptions, thrownError) {
    					}
    				});
				
    		<?php }?>

    		document.addappointmentschedule.submit();
    
    		 $("#submit1").attr("disabled", true);
    	}
		
	}else{
		//alert("hiiformsubmitelse")
		return false;
	}

}






function refreshClient(){
	

	//if(document.getElementById("clientnameV").value=="") {

// 		if(document.getElementById("department_name"))
// 		document.getElementById("department_name").innerHTML="&nbsp;";

		if(document.getElementById("phoneC"))
		document.getElementById("phoneC").value="";
		if(document.getElementById("zipcodeC"))
		document.getElementById("zipcodeC").value="";
		if(document.getElementById("clientname"))
		document.getElementById("clientname").value=0;
		if(document.getElementById("stateC"))
		document.getElementById("stateC").value="";
		if(document.getElementById("address1C"))
		document.getElementById("address1C").value="";
		if(document.getElementById("address2C"))
		document.getElementById("address2C").value="";
		if(document.getElementById("emailC"))
		document.getElementById("emailC").value="";
		if(document.getElementById("cityC"))
		document.getElementById("cityC").value="";
		if(document.getElementById("clientnameV"))
		//document.getElementById("clientnameV").value="";
		if(document.getElementById("faxC"))
		document.getElementById("faxC").value="";
		if(document.getElementById("website"))
		document.getElementById("website").value="";


	//}

}

function refreshVisitor(){


		if(document.getElementById("email"))
		document.getElementById("email").value="";
		if(document.getElementById("phone"))
		document.getElementById("phone").value="";
		if(document.getElementById("jobtitle"))
		document.getElementById("jobtitle").value="";
		if(document.getElementById("zipcode"))
		document.getElementById("zipcode").value="";

		if(document.getElementById("state"))
		document.getElementById("state").value="";
		if(document.getElementById("address1"))
		document.getElementById("address1").value="";
		if(document.getElementById("address2"))
		document.getElementById("address2").value="";
		if(document.getElementById("city"))
		document.getElementById("city").value="";
		if(document.getElementById("firstname"))
		document.getElementById("firstname").value="";
		if(document.getElementById("lastname"))
		document.getElementById("lastname").value="";
		if(document.getElementById("visitorName"))
		document.getElementById("visitorName").value="";
		if(document.getElementById("mobile"))
		document.getElementById("mobile").value="";
		if(document.getElementById("fax"))
		document.getElementById("fax").value="";
		if(document.getElementById("middlename"))
		document.getElementById("middlename").value="";


		for(var i=0;i<=tmRowLen;i++){
		if(tmRowArray[i]==0)
			{
				document.getElementById("employeeName"+i).value="";
				if(document.getElementById("department"+i))
		    		//document.getElementById("department"+i).innerHTML="";
				if(document.getElementById("department"+i))
	    	        	document.getElementById("department"+i).value="";
		    	      document.getElementById("employee"+i).value="";
		    	      document.getElementById("phone_t"+i).value="";
		    	      document.getElementById("email_t"+i).value="";

			}
		}

refreshClient();


}




function refreshClient(){
	//if(document.getElementById("clientnameV").value=="") {

// 		if(document.getElementById("department_name"))
// 		document.getElementById("department_name").innerHTML="&nbsp;";

		if(document.getElementById("phoneC"))
		document.getElementById("phoneC").value="";
		if(document.getElementById("zipcodeC"))
		document.getElementById("zipcodeC").value="";
		if(document.getElementById("clientname"))
		document.getElementById("clientname").value=0;
		if(document.getElementById("stateC"))
		document.getElementById("stateC").value="";
		if(document.getElementById("address1C"))
		document.getElementById("address1C").value="";
		if(document.getElementById("address2C"))
		document.getElementById("address2C").value="";
		if(document.getElementById("emailC"))
		document.getElementById("emailC").value="";
		if(document.getElementById("cityC"))
		document.getElementById("cityC").value="";
		if(document.getElementById("clientnameV"))
		//document.getElementById("clientnameV").value="";
		if(document.getElementById("faxC"))
		document.getElementById("faxC").value="";
		if(document.getElementById("website"))
		document.getElementById("website").value="";


	//}

}

function refreshVisitor(){


		if(document.getElementById("email"))
		document.getElementById("email").value="";
		if(document.getElementById("phone"))
		document.getElementById("phone").value="";
		if(document.getElementById("jobtitle"))
		document.getElementById("jobtitle").value="";
		if(document.getElementById("zipcode"))
		document.getElementById("zipcode").value="";

		if(document.getElementById("state"))
		document.getElementById("state").value="";
		if(document.getElementById("address1"))
		document.getElementById("address1").value="";
		if(document.getElementById("address2"))
		document.getElementById("address2").value="";
		if(document.getElementById("city"))
		document.getElementById("city").value="";
		if(document.getElementById("firstname"))
		document.getElementById("firstname").value="";
		if(document.getElementById("lastname"))
		document.getElementById("lastname").value="";
		if(document.getElementById("visitorName"))
		document.getElementById("visitorName").value="";
		if(document.getElementById("mobile"))
		document.getElementById("mobile").value="";
		if(document.getElementById("fax"))
		document.getElementById("fax").value="";
		if(document.getElementById("middlename"))
		document.getElementById("middlename").value="";


		for(var i=0;i<=tmRowLen;i++){
		if(tmRowArray[i]==0)
			{
				document.getElementById("employeeName"+i).value="";
				if(document.getElementById("department"+i))
		    		//document.getElementById("department"+i).innerHTML="";
				if(document.getElementById("department"+i))
	    	        	document.getElementById("department"+i).value="";
		    	      document.getElementById("employee"+i).value="";
		    	      document.getElementById("phone_t"+i).value="";
		    	      document.getElementById("email_t"+i).value="";

			}
		}

refreshClient();


}




function check(){

	if(document.getElementById("laptopcheck"))
	{
		var laptopcheck =document.getElementById("laptopcheck");
		if(laptopcheck.checked==true){
		
			document.getElementById('laptopcheck1').value=1;
			document.getElementById('laptop').style.display = "inline";
		}else{
			
			document.getElementById('laptopcheck1').value=0;
			document.getElementById('laptop').style.display = "none";
			document.getElementById('laptop').value = "";
		}
	}
	if(document.getElementById("phonecamcheck"))
	{
			var phonecamcheck=document.getElementById("phonecamcheck");
			if(phonecamcheck.checked==true)
			{
				document.getElementById('phonecamcheck1').value=1;
				document.getElementById('phonecam').style.display = "inline";
			}else
			{
				document.getElementById('phonecamcheck1').value=0;
				document.getElementById('phonecam').style.display = "none";
				document.getElementById('phonecam').value = "";
			}
	}
	if(document.getElementById("pendrivecheck"))
	{
			var pendrivecheck=document.getElementById("pendrivecheck");
			if(pendrivecheck.checked==true){
				document.getElementById('pendrivecheck1').value=1;
				document.getElementById('pendrive').style.display = "inline";
			}else{
				document.getElementById('pendrivecheck1').value=0;
				document.getElementById('pendrive').style.display = "none";
				document.getElementById('pendrive').value = "";
			}
	}
	if(document.getElementById("cdcheck"))
	{
			var cdcheck=document.getElementById("cdcheck");
			if(cdcheck.checked==true){
				document.getElementById('cdcheck1').value=1;
				document.getElementById('cd').style.display = "inline";
			}else{
				document.getElementById('cdcheck1').value=0;
				document.getElementById('cd').style.display = "none";
				document.getElementById('cd').value = "";
			}
	}
	if(document.getElementById("otherscheck"))
	{
			var otherscheck=document.getElementById("otherscheck");
			if(otherscheck.checked==true){
				document.getElementById('otherscheck1').value=1;
				document.getElementById('others').style.display = "inline";
			}else{
				document.getElementById('otherscheck1').value=0;
				document.getElementById('others').style.display = "none";
				document.getElementById('others').value = "";
			}
	}


    if(document.getElementById("baggegetcheck"))
	{
			var baggegetcheck=document.getElementById("baggegetcheck");
			if(baggegetcheck.checked==true){
				document.getElementById('baggegetcheck1').value=1;
				document.getElementById('baggegetoke').style.display = "inline";
			}else{
				document.getElementById('baggegetcheck1').value=0;
				document.getElementById('baggegetoke').style.display = "none";
				document.getElementById('baggegetoke').value = "";
			}
	}

	if(document.getElementById("depositetcheck"))
	{
			var depositetcheck=document.getElementById("depositetcheck");
			if(depositetcheck.checked==true){
				document.getElementById('depositetcheck1').value=1;
				document.getElementById('depositeta').style.display = "inline";
			}else{
				document.getElementById('depositetcheck1').value=0;
				document.getElementById('depositeta').style.display = "none";
				document.getElementById('depositeta').value = "";
			}
	}
	if(document.getElementById("toolscheck"))
	{
			var toolscheck=document.getElementById("toolscheck");
			if(toolscheck.checked==true){
				document.getElementById('toolscheck1').value=1;
				document.getElementById('tools').style.display = "inline";
			}else{
				document.getElementById('toolscheck1').value=0;
				document.getElementById('tools').style.display = "none";
				document.getElementById('tools').value = "";
			}
	}

	if(document.getElementById('breakfast'))
	{
		var breakfast=document.getElementById('breakfast');
		if(breakfast.checked==true){
			document.getElementById('breakfast1').value=1;
		}else
		{
			document.getElementById('breakfast1').value=0;

		}
	}
	if(document.getElementById('lunch')){
		var lunch=document.getElementById('lunch');
		if(lunch.checked==true){
			document.getElementById('lunch1').value=1;
		}else{
			document.getElementById('lunch1').value=0;
		}
	}
	if(document.getElementById('snacks')){
		var snacks=document.getElementById('snacks');
		if(snacks.checked==true){
			document.getElementById('snacks1').value=1;
		}else
		{
			document.getElementById('snacks1').value=0;
		}
	}
	if(document.getElementById('dinner'))
	{
		var dinner=document.getElementById('dinner');
		if(dinner.checked==true){
			document.getElementById('dinner1').value=1;
		}else{
			document.getElementById('dinner1').value=0;
		}
	}

	if(document.getElementById('employeeRadioValue').value==0)
	{
		if(document.getElementById('xemp'))
		{
			var exemp = document.getElementById('xemp');
			if(exemp.checked == true){
				document.getElementById('xemp').value="1";
			}
			else
			{
				document.getElementById('xemp').value="0";
			}
		}
	}
}


function disableall(){

A= document.getElementsByTagName('input');
for(i=0;i<A.length;i++){
	if(A[i].getAttribute('type') == 'text'){
		A[i].readOnly = true;
	}else{
		A[i].disabled = true;
	}
}
A= document.getElementsByTagName('textarea');
for(i=0;i<A.length;i++){
	A[i].readOnly = true;
}

A= document.getElementsByTagName('select');
for(i=0;i<A.length;i++){
	A[i].disabled = true;
}

}


function enableall(){

document.getElementById("edit").style.display="none";
document.getElementById("save").style.display="inline";

A= document.getElementsByTagName('input');
for(i=0;i<A.length;i++){
	if(A[i].getAttribute('type') == 'text'){
		A[i].readOnly = false;
	}else{
		A[i].disabled = false;
	}
}
A= document.getElementsByTagName('textarea');
for(i=0;i<A.length;i++){
	A[i].readOnly = false;
}

A= document.getElementsByTagName('select');
for(i=0;i<A.length;i++){
	A[i].disabled = false;
}
}


function sendsmsAuth(){

	var phone = trim(document.getElementById('mobile').value);

	if(phone != ""){
	if (window.XMLHttpRequest){
				// code for IE7+, Firefox, Chrome, Opera, Safari
		  		xmlhttp=new XMLHttpRequest();
		  	}
			else{
				// code for IE6, IE5
		  		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		  	}
			xmlhttp.onreadystatechange=function(){
		  		if(xmlhttp.readyState==4 && xmlhttp.status==200){
		    		//editdata = xmlhttp.responseText;

		    			//edit(editdata);
		    		}

		    	}

		  	randval = randomFromTo(1000,9999);
		  	document.getElementById('sendsms').value = "S";
		  	document.getElementById('authcode').value = randval;

		  	var message = "Your Unique Visitor Authentication key is "+randval+". Please share it with the Receptionist.";
		  	
		  	xmlhttp.open("GET","authenticate_code_sms.php?&phoneauthon="+phone+"&randval="+randval,true);
			
			//xmlhttp.open("GET","smstohostbut.php?&phoneauthon="+phone+"&message="+message,true);
				xmlhttp.send();
	}
	else
	{
		alert("Mobile Number Can not be Empty");
	}
}


function sendOTP(){

	var phone = trim(document.getElementById('mobile').value);

	if(phone != ""){

		$.ajax({
			url: 'send_otp.php',
			type: 'POST',
			dataType: 'json',
			data: {
				schedule_id: '<?php echo htmlspecialchars($schedule_id)?>',
				location_id: '<?php echo htmlspecialchars($locationId)?>',
				phone_no: document.getElementById('mobile').value,
				randomNum : Math.random()
			},
			
			success: function (result) {
				// alert("GGGGGG");
				// console.log("PHP response:", result);

				if (result.success) {
					// alert("IF");
					alert(result.message);
				} else {
					// alert("ELSE");
					alert(result.message);
				}
			},
			error: function(xhr, ajaxOptions, thrownError) {
			}
		});
	}else{
		alert("Mobile Number Can not be Empty");
	}
}

function sendSafetyLink(){

	var phone = trim(document.getElementById('mobile').value);

	if(phone != ""){

		$.ajax({
			url: 'send_safety_link.php',
			type: 'POST',
			dataType: 'json',
			data: {
				schedule_id: '<?php echo htmlspecialchars($schedule_id)?>',
				location_id: '<?php echo htmlspecialchars($locationId)?>',
				phone_no: document.getElementById('mobile').value,
				randomNum : Math.random()
			},
			
			success: function (result) {
				// alert("GGGGGG");
				// console.log("PHP response:", result);

				if (result.success) {
					// alert("IF");
					alert(result.message);
				} else {
					// alert("ELSE");
					alert(result.message);
				}
			},
			error: function(xhr, ajaxOptions, thrownError) {
			}
		});
	}else{
		alert("Mobile Number Can not be Empty");
	}
}


function randomFromTo(from, to){
       return Math.floor(Math.random() * (to - from + 1) + from);
    }
    
function getEmpManager()
{	
	var emp = trim(document.getElementById('visitorName').value);

// 	alert("emp function"+emp);

	$.ajax({
 		url:'getsearchhostdata.php',
//  		type:'post',
		dataType: "json",
 		data:{
//  			scheme_grp_id:scheme_grp_id
 			emp:emp
 		},

 		
 		success:function(response){
//  			alert(response);

 			if(response!="")
    		{
 	    		//alert("if");
    			 rowData = response.split("//");
//     			 alert(rowData);
    			document.getElementById("employeeName"+0).value=rowData[0];
    			
    			var element = document.getElementById("hasvalue");
    			  element.classList.add("has-value"); 
    			
				//$("#employeeName"+0).parent().addClass("has-value");
				
				
    	      	document.getElementById("employee"+0).value=rowData[1];
    	      	document.getElementById("phone_t"+0).value=rowData[5];
// 				$("#phone_t"+0).parent().addClass("has-value");
				if(rowData[5]=='')
			 	{
			 		$("#phone_t"+0).val('0')
			 	}else{
		 		    $("#phone_t"+0).parent().addClass("has-value");}
    	      	document.getElementById("email_t"+0).value=rowData[4]; 
// 				$("#email_t"+0).parent().addClass("has-value");
				if(rowData[4]=='')
			 	{
			 		$("#email_t"+0).val('-')
			 	
				}else{
			 	$("#email_t"+0).parent().addClass("has-value");
			 	 
		 		    }
    			
    	      	document.getElementById("departmentName"+0).value=rowData[3];
		 		var id=document.getElementById("departmentId"+0).value = rowData[2];
			 	$("#departmentName"+0).val(id).trigger("change");
			 	
				$("#departmentName"+0).parent().addClass("has-value");
				
    		}else{
        		//alert("else");
    			 document.getElementById("employeeName"+0).value="";
    			document.getElementById("departmentName"+0).value="";
// 	          	document.getElementById("department"+0).value="";
    	      	document.getElementById("employee"+0).value="";
    	      	document.getElementById("phone_t"+0).value="";
    	      	document.getElementById("email_t"+0).value=""; 

		}

 		},
 		error:function(response){
 			$("#result").text(response);
 		} 
 	
 	}); 
		
}

check();
function addNewVis(){
	document.addappointmentschedule.action="addappointmentschedule.php?schedule_id=<?php echo htmlspecialchars($schedule_id)?>&copy1=copy"
	document.addappointmentschedule.submit();
}


function blankAutocomplete(runningLen){
if(document.getElementById("employeeName"+runningLen).value=='')
{

	
	document.getElementById("employee"+runningLen).value = 0;
	}
}

	if(document.getElementById("countryofOrigin")){
		var country_of_origin = document.getElementById("countryofOrigin");
		for(var i=0; i<country_of_origin.length; i++){
		if(country_of_origin[i].value == '<?php echo $countryofOrigin1?>'){
			country_of_origin.selectedIndex = i;
		}
		}
	}
	
	function EnableDisableRFIDdropdown(rfidcheck) {
// 	alert('In enable/disable');
        var rfid_no = document.getElementById("rfid_no");
       rfid_no.disabled = rfidcheck.checked ? false : true;
        if (!rfid_no.disabled) {
        
            //rfid_no.focus();
            document.getElementById("rfid_no").style.display='block';
            document.getElementById('rfidcheck1').value=1;
            document.getElementById('txtBox').disabled = true;
		 }
        if(!rfidcheck.checked)
        {
        //alert('text box');
           //textbox--able
           document.getElementById('rfidcheck1').value=0;
		   document.getElementById('txtBox').disabled = false;
		   document.getElementById("rfid_no").style.display="none";
		   document.getElementById("txtBox").style.display="block";
        }
		
   }
  
  
  
	function disabletxtBox(s)
	{
	//alert('In disabletxtBox');
	    var txt =  document.getElementById('rfid_no').value;
	    if(txt == '***'){
	    	txtBox.value = "";
	    }else{
	    	txtBox.value = txt;
	    }
       if(rfidcheck.checked)
          {
             //alert ("check");
             //textbox--unable
             document.getElementById("txtBox").style.display="block";
             //document.getElementById('txtBox').readOnly=true;
         }
       	document.getElementById("rf_id").value = s[s.selectedIndex].id;
//        	alert(document.getElementById("rf_id").value);
//        	alert("----"+txt);
    	
	}
	

</script>



<!-- FOR ADD ADDER DELETE FUNCTION  -->
<script>

function tmRemove(iLen){
	tmRowArray[iLen]=1;
	$(document).on('click', '#delete', function () {
    	$(this).closest('.Main').remove();
						});
}

</script>





<script>

//-------------------###########################      COMPANY NAME AUTO COMPLETE        ############################--------------------------

										 $(document).ready(function () {
							
						 						 var states = new Bloodhound({
						 						    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
						 						    queryTokenizer: Bloodhound.tokenizers.whitespace,
						 						   
						 						    remote: {
						 						      url: 'searchClientproxy.php?query=%QUERY',
						 						      wildcard: '%QUERY',
						 						      replace: function(url, uriEncodedQuery) {
						 						          return url.replace("%QUERY",encodeURIComponent(uriEncodedQuery)) + '&ran=<?php  echo $r?>'
						 						      }
						 						      
						 						    }
						 						  });
						 						
						 						  $('#clientnameV').typeahead({
						 						    hint: false,
						 						    highlight: true,
						 						    minLength: 2,
						 						    limit: 10,
						 						  },
						 						  {
						 						    
						 						    display: 'client_name',
						 						    source: states,
						 						    templates: {
						 						      empty: [
						 						        '<div class="empty-message">',
						 						          'No Record Found',
						 						        '</div>'
						 						      ].join('\n')
						 						      //suggestion: Handlebars.compile('<div><strong>{{value}}</strong> - <em>{{year}}</em></div>')
						 						    }
						 						  });
						 						

						 						$('#clientnameV').on('typeahead:selected', function(evt, item) {

						 										if(document.getElementById("clientnameV")!=null){
						 											//alert(item.client_id);
						 											 document.getElementById("clientname").value=item.client_id;
						 									 		    $("#clientname").parent().addClass("has-value");
						 				               			
						 				               			document.getElementById("clientnameV").value =item.client_name;
						 									 		    $("#clientnameV").parent().addClass("has-value");
						 									 		    
							 									 		  if(document.getElementById("emailC")){
							 									 			var x= document.getElementById("emailC").value=item.email;
							 									 			if(x=='')
							 									 			{
								 									 			$("#emailC").val('-')
								 									 		}
						 									 		    $("#emailC").parent().addClass("has-value");
						 									 		    }
							 									 		    
							 									 		  if(document.getElementById("phoneC")){
						 									 document.getElementById("phoneC").value=item.phone;
						 									 		    $("#phoneC").parent().addClass("has-value");}
							 									 		  if(document.getElementById("address1C")){						 									 
						 									document.getElementById("address1C").value=item.address1;
						 									 		    $("#address1C").parent().addClass("has-value");}
							 									 		  if(document.getElementById("address2C")){
						 									document.getElementById("address2C").value=item.address2;
						 									 		    $("#address2C").parent().addClass("has-value");}
							 									 		  if(document.getElementById("website")){
						 									document.getElementById("website").value=item.website;
						 									 		    $("#website").parent().addClass("has-value");}
							 									 		  if(document.getElementById("zipcodeC")){
						 									document.getElementById("zipcodeC").value=item.zipcode;
						 									 		    $("#zipcodeC").parent().addClass("has-value");}
							 									 		  if(document.getElementById("cityC")){
						 									document.getElementById("cityC").value=item.city;
						 									 		    $("#cityC").parent().addClass("has-value");}
							 									 		  if(document.getElementById("stateC")){
						 									var x=document.getElementById("stateC").value=item.state;
						 									 		    $("#stateC").parent().addClass("has-value");
						 									 		    $('#stateC').val(x).trigger('change');}
						 									
						 									if(document.getElementById("countriesC")){
						var countries1 = document.getElementById("countriesC");
						for(var i=0; i<countries1.length; i++){
							if(countries1[i].value == item.country){
								countries1.selectedIndex = i;
							}
						}
						}
						 									
						 	}
						 	else
						 	{
						 	document.getElementById("clientname").value=0;
						 	 $("#clientname").parent().addClass("has-value");
						 	}
						 				
						 				        //	getPendingOrders()							    
						 							return true;	
						 						})
						 						
						 				});

</script>



<script>

//EMAIL AND PHONE LIVE VALIDATION IN ADD ADDER

function  emailvalidation(){
		
		for(var ii=0;ii<=tmRowLen;ii++){

		
				email= new LiveValidation( 'email_t'+ii,{wait : 500});
			
				email.add( Validate.Presence );
				email.add( Validate.Email );
				//alert ("====="+tmRowLen);
				phone = new LiveValidation( 'phone_t'+ii,{wait : 500});
				phone.add( Validate.Presence );
				phone.add( Validate.Numericality );
				//pattern='^\d{10}$';
			
			
			
				
		}
	} 
</script>
    <script src="webcamjs-modernizr/js/vendor/bootstrap.min.js"></script>
    <script src="webcamjs-modernizr/js/UserMedia.js"></script>
    
    
    
   
    
 <script type="text/javascript">
<!--State DropDown Function //-->
function state(){
	if(document.getElementById("state")){
	var state = '<?php echo $visitorstate?>'.split('#');
	var editstate = '<?php echo $state_id?>';

	var stateName = document.getElementById("state");
	var count =0;
	var tempCount=0;
	stateName[0] = new Option("Select State",0);
	for(var i=1;i<=(state.length-1);i++){
		var sName = state[i-1].split('@!');
		stateName[i] = new Option(sName[1],sName[0]);
		if(editstate!="")
		{
			if(editstate==sName[0]){
				stateName.selectedIndex = i;
			}
		}
		else
		{
			if(sName[1]=='Official')
			{
				stateName.selectedIndex = i;
			}
		}
	}

	}
}

state();
stateC();

function stateC(){
	if(document.getElementById("stateC")){
	var stateC = '<?php echo $visitorstateC?>'.split('#');
	var editstateC = '<?php echo $stateC_id?>';

	var stateCName = document.getElementById("stateC");
	var count =0;
	var tempCount=0;
	stateCName[0] = new Option("Select State",0);
	for(var i=1;i<=(stateC.length-1);i++){
		var sCName = stateC[i-1].split('@!');
		stateCName[i] = new Option(sCName[1],sCName[0]);
		if(editstateC!="")
		{
			if(editstateC==sCName[0]){
				stateCName.selectedIndex = i;
			}
		}
		else
		{
			if(sCName[1]=='Official')
			{
				stateCName.selectedIndex = i;
			}
		}
	}

	}
}


</script>   

<script>
var areAllValidFlag = true;
function myvalidation(i)
{
	

//	alert('Add-Adder Validation');

	var employeeFlag=true;
	var phone=true;
	var email=true;
	var purpose=true;
	var meetingroom=true;
	var intime=true;
	var outtime=true;



	var inTimeValue = document.getElementById("toMeetInTime"+i).value.split(":");
	var outTimeValue = document.getElementById("toMeetOutTime"+i).value.split(":");





	if((inTimeValue[0]!="") && (inTimeValue[1]!="")){
		if((inTimeValue[0]>24) || (inTimeValue[1]>59) || (inTimeValue[2]>59) || ((inTimeValue[0] == 24) && ((inTimeValue[1]>00) || (inTimeValue[2]>00))))
		{
			//toMeetInTime.style.backgroundColor = '#FFCC99';
			alert("In Time Not Proper")
			timeflag=false;
		}
		else{
			timeflag=true;
		}
		}
	else
		{
			//toMeetInTime.style.backgroundColor = '#FFCC99';
			timeflag=false;
			//return false;
		}
		//if((outTimeValue[0]!="" || outTimeValue[0]!="00") && (outTimeValue[1]!="" || outTimeValue[1]!="00")){
		if((outTimeValue[0]!="") && (outTimeValue[1]!=""))
			{
				if((outTimeValue[0]>24) || (outTimeValue[1]>59) || (outTimeValue[2]>59) || ((outTimeValue[0] == 24) && ((outTimeValue[1]>00) || (outTimeValue[2]>00))))
					{
						//toMeetOutTime.style.backgroundColor = 'white';
		    			alert("Out Time Not Proper")
						timeflag=false;
					}
			}


	
	for(var i = 0; i <= tmRowLen ; i++)
	{
		if(document.getElementById("employeeName"+i).value == "")
		{
			//document.getElementById("employeeName"+i).style.backgroundColor = "white";
//			valFlag = false;
			
			employeeFlag=false;
			areAllValidFlag = false;
			
		}
		else
			{
			//document.getElementById("employeeName"+i).style.backgroundColor = "white";
			employeeFlag = true;
//				valFlag = true;
		}



		if(document.getElementById("phone_t"+i).value == "")
		{
			//document.getElementById("phone_t"+i).style.backgroundColor = "white";
//			valFlag = false;
			phone=false;
			areAllValidFlag = false;
		}
		else
			{
			//document.getElementById("phone_t"+i).style.backgroundColor = "white";
			phone=true;
//				valFlag = true;
		}


		if(document.getElementById("email_t"+i).value == "")
		{
			//document.getElementById("email_t"+i).style.backgroundColor = "white";
//			valFlag = false;
			email=false;
			areAllValidFlag = false;
		}
		else
			{
			//document.getElementById("email_t"+i).style.backgroundColor = "white";
			email=true;
//				valFlag = true;
		}


		if(document.getElementById("purposeName"+i).value == "***")
		{
			//document.getElementById("purposeName"+i).style.backgroundColor = "white";
//			valFlag = false;
			purposename=false;
			areAllValidFlag = false;
		}
		else
			{
			//document.getElementById("purposeName"+i).style.backgroundColor = "white";
			purposename=true;
//				valFlag = true;
		}

		//meetRoom0

		if(document.getElementById("meetRoom"+i).value == "")
		{
			document.getElementById("meetRoom"+i).style.backgroundColor = "white";
//			valFlag = false;
meetingroom=false;
			areAllValidFlag = false;
		}
		else
			{
			document.getElementById("meetRoom"+i).style.backgroundColor = "white";
			meetingroom=true;
//				valFlag = true;
		}

		
	}
//alert(outtime+"==="+email+"==="+phone+"==="+intime+"==="+meetingroom+"==="+employeeFlag+"==="+purposename)
	if(outtime && email && phone && intime && meetingroom && employeeFlag && purposename){
		areAllValidFlag = true;
	}else{
		
		areAllValidFlag = false;
	}
	

}


</script>


<script>


function  validation(){
	

	var loc = <?php echo $locationId ?>;
// 	alert(loc);
		for(var ii=0;ii<=eval(tmRowLen);ii++){
		      //  alert('This is from validation');
			//alert(rowArray[ii].lenght);
		//alert("dfdsf");
       //  alert("Row Length="+tmRowLen);
	 if(tmRowArray[ii]==0 ){
			

		        eval("employeeName"+ii+"= new LiveValidation( 'employeeName"+ii+"',{wait : 500})");
                eval("employeeName"+ii+".add( Validate.Presence )");
                
                eval("phone_t"+ii+"= new LiveValidation( 'phone_t"+ii+"',{wait : 500})");
                eval("phone_t"+ii+".add( Validate.Presence )");

                eval("email_t"+ii+"= new LiveValidation( 'email_t"+ii+"',{wait : 500})");
                eval("email_t"+ii+".add( Validate.Presence )");

                eval("purposeName"+ii+"= new LiveValidation( 'purposeName"+ii+"',{wait : 500})");
                eval("purposeName"+ii+".add( Validate.Exclusion,{ within: ['0'],  partialMatch: false ,failureMessage: 'Select PurposeName'  } )"); 

                <?php if($locationId == 5) { ?>
                eval("departmentName"+ii+"= new LiveValidation( 'departmentName"+ii+"',{wait : 500})");
                eval("departmentName"+ii+".add( Validate.Exclusion,{ within: ['0'],  partialMatch: false ,failureMessage: 'Select DepartmentName'  } )");   
                <?php } ?>

                eval("meetRoom"+ii+"= new LiveValidation( 'meetRoom"+ii+"',{wait : 500})");
                eval("meetRoom"+ii+".add( Validate.Exclusion,{ within: ['0'],  partialMatch: false ,failureMessage: 'Select PurposeName'  } )"); 

                eval("toMeetInTime"+ii+"= new LiveValidation( 'toMeetInTime"+ii+"',{wait : 500})");
                eval("toMeetInTime"+ii+".add( Validate.Presence )");

                eval("toMeetOutTime"+ii+"= new LiveValidation( 'toMeetOutTime"+ii+"',{wait : 500})");
                eval("toMeetOutTime"+ii+".add( Validate.Presence )");
                

               // alert('toMeetOutTime'+ii);

		 
			
		}	
		       
				
		}
	} 
</script>

<script>

document.addEventListener("DOMContentLoaded", () => {
  var but = document.getElementById("newImage");
  var video = document.getElementById("videoTag");
  var mediaDevices = navigator.mediaDevices;
  
  but.addEventListener("click", () => { 

    // Accessing the user camera and video.
    mediaDevices
      .getUserMedia({
        video: true,
        audio: true,
      })
      .then((stream) => {

        // Changing the source of video to current stream.
        video.srcObject = stream;
        video.addEventListener("loadedmetadata", () => {
          video.play();
        });
      })
       .catch(alert); 
  });
});

</script>
			
			

<?php 
//mysql_close($con);
$conn=null;

	include("footer.php"); ?>
