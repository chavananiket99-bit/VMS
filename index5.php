<?php session_start(); 
header( 'Cache-Control: private, max-age=10800, pre-check=10800' );
//include("header.php");
include("navigation.php");

include_once ("AES.class.php");
$aes = new AES($_SESSION['ekey']);

	
	$query = "select * from locations where location_deleted=0 and location_id != -1 order by location_id asc";

	//$results = mysql_query($query);
	$results=$conn->prepare($query);
	$results->execute();

?>
		<link href="styles/default.css" rel="stylesheet" type="text/css" />
		<script type="text/javascript" src="scripts/validate.js"></script>
		<style>
			.buttonstyle{
				width:100px;
				height:50px;
				color:#FFF;
				background-color:#E31837;
			}
.searchbarl {
 background-repeat: no-repeat;
    background-color: #E31837 !important;
    height: auto;
        font-size: 28px;
}
table {
    border-color: #FFFFFf;
}
.plsq
{
	color:black !important;
}
}
		</style>	
		<script>
				
			           function myFunction(loc) {
                         window.location="setlocation.php?location_id="+loc;
                        }

				</script>

<link rel="stylesheet" href="assets/css/appointment-schedule.css?v=1.3" type="text/css" />

<div class="vms-appt vms-loc vms-loc-wide">
<form name="BasicForm" id="BasicForm" class="form" action="setlocation.php" method="GET">
	<div class="vms-card vms-loc-card">
		<h1 class="vms-loc-title">Welcome to the VMS System</h1>

		<div style="border:1px solid #fffff; background-color: #EEEEEE; width: 100%; padding: 5px; color:red; display: none; font-weight: bold; font-size: 12px; margin-bottom: 14px;" id="errbdy"></div>
		<div class="errorMsg"><?php echo $errmsg; ?></div>

		<p class="vms-loc-sub">Please Select Your Location</p>

		<div class="vms-loc-grid">
		<?php $counter=0;
		while($row = $results->fetch()) {
			$counter++;
			if($counter < 6){
				$btnId = 'location1';
			}else{
				$btnId = 'location2';
				$counter=1;
			}
		?>
			<input type="button" class="buttonstyle btn-red vms-loc-btn" id="<?php echo $btnId; ?>" name="<?php echo $row['location_id'] ?>" onClick="myFunction(<?php echo $row['location_id'] ?>)" value="<?php echo $row['location_code']?>">
		<?php }?>
		</div>
	</div>
</form>
</div>
	
