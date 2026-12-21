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
<?php
// Read the locations once so the list and the location count use the same rows.
$locRows = $results->fetchAll();
$row = false; // keeps the hidden locName value exactly as before (empty)
?>
<style>
/* ===== Location portal (index_location.php) - light theme, page only ===== */
.vms-portal {
  position: relative; overflow: hidden;
  display: grid; grid-template-columns: minmax(0, 1fr); gap: 32px; align-items: center;
  padding: 48px 40px; border: 1px solid #eceef2; border-radius: 12px;
  background:
    radial-gradient(900px 420px at 100% 0%, rgba(227,24,55,.10), transparent 60%),
    radial-gradient(700px 380px at 0% 100%, rgba(227,24,55,.06), transparent 60%),
    linear-gradient(135deg, #ffffff 0%, #fbfbfc 55%, #fff4f5 100%);
  box-shadow: 0 1px 3px rgba(16,24,40,.06);
}
@media (min-width: 992px) {
  .vms-portal { grid-template-columns: minmax(0, 1.15fr) minmax(340px, 420px); gap: 64px; padding: 64px 72px; }
}
@media (max-width: 575px) { .vms-portal { padding: 28px 18px; } }

.vms-live {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 5px 14px; border: 1px solid #f3b5bf; border-radius: 999px; background: #fff5f6;
  color: #e31837; font-family: "Saira-Bold", "Saira-Regular", sans-serif;
  font-size: 11px; letter-spacing: 1.2px; text-transform: uppercase;
}
.vms-live i { width: 7px; height: 7px; border-radius: 50%; background: #e31837; box-shadow: 0 0 0 0 rgba(227,24,55,.5); animation: vmsPulse 2s infinite; }
@keyframes vmsPulse { 0% { box-shadow: 0 0 0 0 rgba(227,24,55,.45); } 70% { box-shadow: 0 0 0 8px rgba(227,24,55,0); } 100% { box-shadow: 0 0 0 0 rgba(227,24,55,0); } }
@media (prefers-reduced-motion: reduce) { .vms-live i { animation: none; } }

.vms-portal-title {
  margin: 18px 0 16px; font-family: "Saira-Bold", "Saira-Regular", sans-serif;
  font-size: clamp(30px, 4vw, 44px); line-height: 1.12; color: #111;
}
.vms-portal-title span { color: #e31837; }
.vms-portal-intro, .vms-portal-side { min-width: 0; }
.vms-portal-lead { max-width: 480px; margin: 0 0 28px; font-size: 16px; line-height: 1.6; color: #4b5563; }

.vms-stats { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 14px; max-width: 480px; }
.vms-stat {
  display: flex; align-items: center; gap: 14px; padding: 16px 18px;
  background: rgba(255,255,255,.85); border: 1px solid #eceef2; border-radius: 8px;
}
.vms-stat-icon {
  width: 34px; height: 34px; flex: none; border-radius: 8px; background: #fff0f2; color: #e31837;
  display: inline-flex; align-items: center; justify-content: center;
}
.vms-stat-icon svg { width: 18px; height: 18px; }
.vms-stat strong { display: block; font-family: "Saira-Bold", "Saira-Regular", sans-serif; font-size: 22px; line-height: 1.1; color: #111; }
.vms-stat small { display: block; margin-top: 2px; font-size: 11px; letter-spacing: .6px; text-transform: uppercase; color: #6b7280; }

.vms-portal-card {
  background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;
  box-shadow: 0 12px 32px rgba(16,24,40,.08), 0 2px 6px rgba(16,24,40,.04);
}
.vms-portal-card-body { display: flex; flex-direction: column; gap: 14px; padding: 24px 22px 22px; }
.vms-portal-label {
  margin: 0 0 -6px; font-family: "Saira-Bold", "Saira-Regular", sans-serif;
  font-size: 11px; letter-spacing: 1.2px; text-transform: uppercase; color: #6b7280;
}
.vms-portal .vms-loc-field { margin: 0; }
.vms-appt .vms-portal-card .vms-btn.vms-btn-block {
  width: 100%; height: 46px; margin: 0; gap: 10px;
  font-family: "Saira-Bold", "Saira-Regular", sans-serif; font-size: 13px; letter-spacing: 1px; text-transform: uppercase;
}
.vms-appt .btn-red.vms-btn-outline-red { background-color: #fff !important; border: 1px solid #e31837 !important; color: #e31837; }
.vms-appt .btn-red.vms-btn-outline-red:hover { background-color: #fff5f6 !important; color: #c8102e; }
.vms-portal-card .vms-or { font-size: 11px; letter-spacing: 1px; color: #9ca3af; }
.vms-portal-card .vms-info { margin: 0; }
.vms-portal-card-foot { padding: 14px 22px; background: #fff7f8; border-top: 1px solid #f6dfe3; }
.vms-portal-card-foot strong {
  display: block; font-family: "Saira-Bold", "Saira-Regular", sans-serif;
  font-size: 11px; letter-spacing: 1.2px; text-transform: uppercase; color: #6b7280;
}
.vms-portal-card-foot span { display: block; margin-top: 2px; font-size: 13px; color: #1f2328; }
.vms-portal-copy { margin: 16px 0 0; text-align: center; font-size: 12px; color: #9ca3af; }
</style>

<div class="vms-portal-wrap">
<div class="vms-appt vms-portal">

	<!-- ================= LEFT: INTRO ================= -->
	<div class="vms-portal-intro">
		<span class="vms-live"><i></i>Live System</span>
		<h1 class="vms-portal-title">Welcome to <span>VMS</span> Portal</h1>
		<p class="vms-portal-lead">Centralized workforce visibility across all Mahindra plant locations. Manage access passes, manpower requests, and security compliance in one place.</p>

		<div class="vms-stats">
			<div class="vms-stat">
				<span class="vms-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s7-6.3 7-12a7 7 0 0 0-14 0c0 5.7 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
				<div><strong><?php echo count($locRows); ?></strong><small>Plant Locations</small></div>
			</div>
		</div>
	</div>

	<!-- ================= RIGHT: LOCATION CARD ================= -->
	<div class="vms-portal-side">
	<form name="BasicForm" id="BasicForm" class="form" action="setlocation.php" method="post">
		<div class="vms-portal-card">
			<div class="vms-portal-card-body">

				<?php if ($date == '22-04-2024') { ?>
				<?php if ($_SESSION['userGroupCode'] == 'RU' || $_SESSION['userGroupCode'] == 'MR' ) { ?>
				<div class="vms-info">Effective from Monday 22nd April 2024 6.00pm the login process of VMS system will be changed to OTP based login. You will get a OTP on your mobile number linked to the email id which you are using to login. This is part of security mandate activity. If you have any concerns regarding the same you can email the same to anuradha@zekisolutions.com.</div>
				<?php } }?>
	<!-- <label><b style ="color: blue; font-size : 20px" class="stared">Add Visitor
	<img src='images/Add_visitor.png'  border="0" height="60"> option from apointment list will not be working till 20th Dec 2023.  </b></label>
	-->

				<label class="vms-portal-label" for="category">Plant / Location</label>
				<div class="form-group floating-label ld-label vms-loc-field">
					<select id="category" class="form-control select2" style="width:100%">
						<?php foreach ($locRows as $locRow) { ?>
							<option  value="<?php echo $locRow['location_id']; ?>" <?php echo $locRow['flag']; ?>> <?php echo $locRow['location_name']; ?> </option>
						<?php } ?>
					</select>
					<input type="hidden" id="locName" name="locName" value="<?php echo $row['location_name']; ?>" />
				</div>

				<button class="btn btn-red vms-btn vms-btn-primary vms-btn-block" type="button" onClick = "formsubmit()">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
					<span>Proceed to Portal</span>
				</button>

				<div class="vms-or"><span>OR</span></div>

				<button class="btn btn-red vms-btn vms-btn-outline-red vms-btn-block" type="button" onClick="javascript:loc();">View All Locations</button>
			</div>
		</div>
	</form>
	<p class="vms-portal-copy">&copy; <?php echo date('Y'); ?> Mahindra &amp; Mahindra Ltd. &middot; Secure Access</p>
	</div>

</div>
<!-- .vms-portal-wrap is intentionally left open: the original markup also left one wrapper open at this point. -->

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
