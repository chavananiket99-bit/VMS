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
    	 <form name="BasicForm" id="BasicForm" class="form" action="setlocation.php" method="post">
        <div class="card text-center  ">
            <div class="card-header " style="font-size:28px;color:#000;">
                <b style="color:#d32f2f;">Welcome to the VMS System</b>
            </div>
            
            <?php if ($date == '22-04-2024') { ?>
            <?php if ($_SESSION['userGroupCode'] == 'RU' || $_SESSION['userGroupCode'] == 'MR' ) { ?>
      <label> <b style ="color: blue; font-size : 20px" class="stared">Effective from Monday 22nd April 2024 6.00pm the login process of VMS system will be changed to OTP based login. You will get a OTP on your mobile number linked to the email id which you are using to login. This is part of security mandate activity. If you have any concerns regarding the same you can email the same to anuradha@zekisolutions.com.</b></label>   
      <?php } }?>
	<!-- <label><b style ="color: blue; font-size : 20px" class="stared">Add Visitor 
	<img src='images/Add_visitor.png'  border="0" height="60"> option from apointment list will not be working till 20th Dec 2023.  </b></label>
	-->
            <div class="card-content collapse show">
            <div class="card-body">
            
            <div class="form-body">
            
                <div class="row">
                
                    <div class="form-group floating-label ld-label">
                        <select id="category" class="form-control select2" style="width:300px">
                       
                            <?php 
                            while ($row = $results->fetch()) {
                            ?>
                                <option  value="<?php echo $row['location_id']; ?>" <?php echo $row['flag']; ?>> <?php echo $row['location_name']; ?> </option>
                               
                            <?php } ?>
						<input type="hidden" id="locName" name="locName" value="<?php echo $row['location_name']; ?>" />  
                        </select>
                        <div></div>
                        <div>
                     </div>   
                  
                  

                    	<div class="form-group floating-label textfield-box textfield-labels" >
                    	<button class="btn btn-red " type="button"  onClick = "formsubmit()" style="margin:10px">Proceed</button>
	                    </div>
	                    
	                    <h6 style="margin-top:-20px; margin-bottom:0px">OR</h6>
	                    
                    	<div class="form-group floating-label textfield-box textfield-labels" >
                    	<button class="btn btn-red" type="button" onClick="javascript:loc();" style="margin:10px">All Locations</button>
                    	
                    </div>
            </div>
        </div>
</div>
    </div>
</form>
</div>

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

<?php include("footer.php"); ?>
