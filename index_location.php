<?php
session_start();
// echo "<pre>";
// print_r($_SESSION);
// echo "<pre>";

// echo "<BR>+++++<BR>";
//header( 'Location: /MRVChennai/index.php' ) ;
require_once('connectPDO.php');
include("header.php");
include("navigation.php");
 
//  ini_set('display_errors', 1);
//  ini_set('display_startup_errors', 1);
//  error_reporting(E_ALL);


date_default_timezone_set($dateZone);
$date= date("d-m-Y");

// echo "<pre>";
//  print_r($_SESSION);
// echo "<pre>";die;

/*if (isset($_SESSION['userId'])) {
 session_destroy();
 }*/
$pageType = $aes->encrypt("1");;
$errmsg = "";
if (isset($_SESSION['errmsg'])) {
    $errmsg = $_SESSION['errmsg'];
}



$query = "select a.* from (select u.last_location location_id,l.location_name,'selected' as flag from users u
          join locations l on (l.location_id = u.last_location and l.location_deleted = 0)
          where u.deleted = 0 and u.user_id = ? 
          UNION
          select l.location_id,l.location_name,'' as flag from locations l where l.location_deleted = 0)a group by a.location_id order by a.location_name asc";
//echo $query;die;
//$results = mysql_query($query);
$results = $conn->prepare($query);
$results->execute(array($aes->decrypt($_SESSION['userId'])));

?>
<!-- 
<center><b style="font-size:28px;color:#000;">*** SITE UNDER MAINTENANCE ***</b></center>
 -->
<?php 
// die;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<script src="app-assets/js/scripts/forms/select/form-select2.min.js"></script>
<html>

<head>


    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/selects/select2.min.css">
    <!-- END: Vendor CSS-->



    <style>


    </style>
    <title>VMS</title>
</head>


<body>
<link rel="stylesheet" href="assets/css/appointment-schedule.css?v=1.2" type="text/css" />
<div class="vms-appt vms-loc">
	<form name="BasicForm" id="BasicForm" class="form" action="setlocation.php" method="post">
		<div class="vms-card vms-loc-card">
			<h1 class="vms-loc-title">Welcome to the VMS System</h1>

			<?php if ($date == '22-04-2024') { ?>
			<?php if ($_SESSION['userGroupCode'] == 'RU' || $_SESSION['userGroupCode'] == 'MR' ) { ?>
			<div class="vms-info">Effective from Monday 22nd April 2024 6.00pm the login process of VMS system will be changed to OTP based login. You will get a OTP on your mobile number linked to the email id which you are using to login. This is part of security mandate activity. If you have any concerns regarding the same you can email the same to anuradha@zekisolutions.com.</div>
			<?php } }?>
	<!-- <label><b style ="color: blue; font-size : 20px" class="stared">Add Visitor 
	<img src='images/Add_visitor.png'  border="0" height="60"> option from apointment list will not be working till 20th Dec 2023.  </b></label>
	-->

			<div class="vms-loc-body">
				<div class="form-group floating-label ld-label vms-loc-field">
					<select id="category" class="form-control select2" style="width:100%">
                            <?php 
                            while ($row = $results->fetch()) {
                            ?>
                                <option  value="<?php echo $row['location_id']; ?>" <?php echo $row['flag']; ?>> <?php echo $row['location_name']; ?> </option>
                               
                            <?php } ?>
					</select>
					<input type="hidden" id="locName" name="locName" value="<?php echo $row['location_name']; ?>" />
				</div>

				<button class="btn btn-red vms-btn vms-btn-primary vms-btn-block" type="button" onClick = "formsubmit()">Proceed</button>

				<div class="vms-or"><span>OR</span></div>

				<button class="btn btn-red vms-btn vms-btn-outline vms-btn-block" type="button" onClick="javascript:loc();">All Locations</button>
			</div>
		</div>
	</form>
<!-- .vms-appt is intentionally left open: the original markup also left one wrapper (.card) open at this point. -->

<script type="text/javascript">
  

function loc()
{
	var pagetype = '<?php echo $pageType; ?>'
	 window.location.href="index5.php?pageType="+pagetype;
}

<?php if ($aes->decrypt($_SESSION["location_id"]) !=""){ ?>
  $("#category").val(<?php echo $aes->decrypt($_SESSION["location_id"]);?>);
<?php } ?>
   function validation(){
   	
   	location11 =  new LiveValidation( category,{wait : 500}); 
	location11.add( Validate.Exclusion, { within: [ '-1' ], partialMatch: false , failureMessage: "Please Select Valid Location" } );
   } 
    
function formsubmit(){

	validation();
	var areAllValid = LiveValidation.massValidate( [location11] )
	
	//alert(areAllValid);
	if(areAllValid){
	sendLocation(areAllValid);	
	}
}    
function sendLocation(areAllValid){

    var loc = document.getElementById('category').value;
    document.BasicForm.action="setlocation.php?location_id="+loc;
	document.BasicForm.submit();
}


    
</script>


    <!-- BEGIN: Page JS-->
    <script src="../../../app-assets/js/scripts/forms/select/form-select2.min.js"></script>
    <!-- END: Page JS-->
    <script src="../../../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="../../../app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <!-- END: Page Vendor JS-->

  
</body>

<style>
    .card-body {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>
