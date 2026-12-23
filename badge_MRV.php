<?php
session_start();
require_once('connectPDO.php');
unset($_SESSION["imagepath"]);
include_once ("AES.class.php");
$aes = new AES($_SESSION['ekey']);

$locationId = $aes->decrypt($_SESSION['location_id']);
$locationName = $_SESSION['location_name'];
$schedule_id = $aes->decrypt($_REQUEST['schedule_id']);

date_default_timezone_set($dateZone);
$date = date("Y-m-d H:i:s ");

$queryL = "SELECT location_id,location_name,badge_name from locations where location_id = ? ";

$resultL = $conn->prepare($queryL);
$resultL->execute(array($locationId));
while($rowL = $resultL->fetch())
{
    $badgename = $rowL['badge_name'];
}
// echo $locationName;die;

$lowerCase = strtolower($badgename);
?>
<html>
<head>
    <style type="text/css">
<!--
.style1 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000000;
}
.style2 {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 13px;
	color: #000000;
}
.style4 {	font-family: Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #000000;
	 font-weight: bold;
	}
-->
</style>
<script>

	self.onerror = function suppress()
	{
	return true;
	}

   	var delay = ( function() {
   	    var timer = 0;
   	    return function(callback, ms) {
   	        clearTimeout (timer);
   	        timer = setTimeout(callback, ms);
   	    };
   	})();


   	
   function printThis() {
        if (new URLSearchParams(window.location.search).get('preview') === '1') return;

		window.print();
		delay(function(){
		window.opener.location.href="http://<?php echo  $_SERVER['HTTP_HOST']?>/appointment.php";
		self.close();
		}, 500 );
		
		doprint();

	}
	function doprint() {


	 var h = factory.printing.header;
	  var f = factory.printing.footer;
	  //set header and footer to blank
	  factory.printing.header = "";
	  factory.printing.footer = "";
	  factory.printing.leftMargin = 0;
	  factory.printing.topMargin = 0;
	  factory.printing.rightMargin = 0;
	  //print page without prompt
	  factory.printing.Print(false);
	  //restore user's info
	  factory.printing.header = h;
	  factory.printing.footer = f;
	}

	//-->

	
   </script>
   </head>
   <body bottommargin="0" leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" onLoad="printThis();">
   <!-- MeadCo ScriptX -->
<object id="factory" viewastext style="display:none"
   classid="clsid:1663ed61-23eb-11d2-b92f-008048fdd814"
   codebase="scripts/smsx.cab#Version=6,6,440,26">
</object>
<?php

	$employeeType =  $_GET['employee'];
// 	require_once('Mail.php');
	//require_once('Mail/mime.php');
	require_once('smstohost.php');
    $row="";
    $query1="SELECT schedule_id,check_in_time from visitor_location_inout where schedule_id=? and  ((DATE_SUB(?, INTERVAL 5 MINUTE) <= check_in_time and DATE_FORMAT(check_in_time,'%Y-%m-%d') = date_format(?,'%Y-%m-%d')) or check_in_time is null)";
	      
	        $resultdata = $conn->prepare($query1 );
	        $resultdata ->execute(array($schedule_id,$date,$date));
           
            if($row1 = $resultdata->fetch()){
			$queryUpdate = " update visitor_location_inout set schedule_id=?, check_in_time= ?, check_out_time=?, updated_by=? where schedule_id=? and (check_in_time=? or check_in_time is null)";
		    $resultUpdate = $conn->prepare($queryUpdate);
		    $resultUpdate->execute(array($schedule_id,$date,null,$userId,$schedule_id,$row1['check_in_time']));
            }
            else{
				$query = "insert into visitor_location_inout (schedule_id,check_in_time) values(?,?)";
			     $result = $conn->prepare($query );
			     $result->execute(array($schedule_id,$date));
			}


     if($_GET['employee']!="E"){
    $contactQuery = "select cc.first_name,cc.last_name,upload_photo_loc from client_contacts cc" .
    		" join appointment_schedule ass on (cc.contact_id = ass.contact_id)" .
    		" where cc.contact_deleted = 0 and ass.schedule_id= ?";
     }
     else{
     	$contactQuery = "select us.first_name,us.last_name,upload_photo_loc from users us " .
    		" join appointment_schedule ass on (us.user_id = ass.contact_id)" .
    		" where ass.schedule_id= ?";

     }
// 	$results = mysql_query($contactQuery) or die(mysql_error());
     $results = $conn->prepare($contactQuery);
     $results->execute(array($schedule_id));
     
     while($row = $results->fetch())
	{
		$firstname = $row['first_name'];
		$lastname = $row['last_name'];
		$upload_photo_loc = $row['upload_photo_loc'];
	}
    //echo "test".$_SESSION['location_id'];
    $querySRNO = "select badge_id,YEAR(?) fyear from ".$lowerCase."_badge where location_id=?  and schedule_id=?";
//     $results = mysql_query($querySRNO) or die(mysql_error());
    $results = $conn->prepare($querySRNO);
    $results->execute(array($date,$locationId ,$schedule_id));
    
    if($row = $results->fetch()){
    	$badgeNo = $row['badge_id'];
    	$badgeNo = sprintf('%05d',$badgeNo)."/".$row['fyear'];

    }
    else{
    	$querySRNO = "insert into ".$lowerCase."_badge(location_id,schedule_id) values(?,?)";
//     	$results = mysql_query($querySRNO) or die(mysql_error());
    	$results = $conn->prepare($querySRNO);
    	$results->execute(array($locationId ,$schedule_id));
    	
    	$badgeNo = $conn->lastInsertId();
    	$today = getdate();

    	$fyear = date("Y");

    	$badgeNo = sprintf('%05d',$badgeNo)."/".$fyear;
    }


  if($_GET['employee']!="E"){
    $query = "select concat(cc.first_name,' ',cc.last_name) visname ,cc.job_title,date_format(aps.appointment_date,'%d-%m-%Y')appointment_date,date_format(aps.to_date, '%d-%m-%Y') to_date, aps.appointment_note,l.location_add1,l.location_add2,l.location_city,l.location_zipcode,l.logos,
				c.client_name,aps.barcode_number, group_concat(distinct(concat(u.first_name,' ',u.last_name))) hostname,
				time_format(appointment_in_time,'%h:%i') appointment_in_time,time_format(appointment_out_time,'%h:%i') appointment_out_time ,
				vli.laptop,vli.baggegetoken,l.location_code,cc.upload_photo_loc,group_concat(distinct(vp.purpose_name)) purpose_name,vt.visitor_type_name,
				concat(vli.laptopcheck,'@#',ifnull(vli.laptop,'')) laptopcheck,concat(vli.pendrivecheck,'@#',ifnull(vli.pendrive,'')) pendrivecheck,
                concat(vli.baggegetcheck,'@#',ifnull(vli.baggegetoken,'')) baggegetcheck,
				concat(vli.phonecamcheck,'@#',ifnull(vli.phonecam,'')) phonecamcheck,concat(vli.cdcheck,'@#',ifnull(vli.cd,'')) cdcheck,
				concat(vli.otherscheck,'@#',ifnull(vli.others,'')) otherscheck,aps.multiday, vli.laptop laptop1,vli.phonecam,vli.pendrive,vli.cd,vli.others,vli.vehicle,vli.depositetag,vli.baggegetoken,vli.tools
				from appointment_schedule aps
				join to_meet_info tmi on (tmi.appointment_id = aps.schedule_id and tmi.deleted=0 and aps.schedule_id = ? )
				join users u on tmi.host_id = u.user_id
				join client_contacts cc  on cc.contact_id = aps.contact_id and aps.schedule_id = ?  
				join visitor_location_inout vli on ( vli.schedule_id = aps.schedule_id and date_format(vli.check_in_time,'%Y-%m-%d') = date_format('".$date."','%Y-%m-%d') and aps.schedule_id= ? and vli.deleted=0 )
				join locations l on (l.location_id = aps.location_id and l.location_deleted = 0 and aps.schedule_id = ?)
				join visitor_purpose vp on vp.purpose_id = tmi.purpose_id
				left outer join  clients c on c.client_id = cc.client_id
				join visitor_type vt on (vt.visitor_type_id = aps.visitor_type_id)
				where aps.schedule_id= ?  and aps.appointment_deleted = 0 ";
   }else{
    	 $query = "select concat(us.first_name,' ',us.last_name) visname,ass.schedule_id, ass.contact_id, ass.client_id, ass.appointment_in_time,
				    ass.appointment_out_time, ass.appointment_note, ass.updated_time, ass.updated_by,
				    ass.appointment_deleted, ass.host_id, ass.from_date,date_format(ass.appointment_date, '%d-%m-%Y') appointment_date,
					date_format(ass.to_date, '%d-%m-%Y') to_date, ass.barcode_number,
				    ass.actual_in_time, ass.actual_out_time, ass.image, ass.location_id, ass.multiday, ass.visitor_type_id, ass.employee_visitor,
				    us.user_id, us.user_name,  us.first_name, us.last_name, us.email,
				    us.phone, us.user_deleted, us.user_type, us.p_id, us.city, us.country,
				    us.updated_by, us.update_timestamp, us.state, us.code, us.manager,
				    us.job_title, us.dept_id, us.blood_group, us.emergency_number, us.employee_type,
				    us.address1, us.address2, us.subdept_id, us.fax,'Employee' visitor_type_name,us.upload_photo_loc,l.logos,l.location_add1,l.location_add2,l.location_city,l.location_zipcode,location_code,

				    concat(vli.laptopcheck,'@#',ifnull(vli.laptop,'')) laptopcheck,concat(vli.pendrivecheck,'@#',ifnull(vli.pendrive,'')) pendrivecheck,
					concat(vli.phonecamcheck,'@#',ifnull(vli.phonecam,'')) phonecamcheck,concat(vli.cdcheck,'@#',ifnull(vli.cd,'')) cdcheck,
					concat(vli.otherscheck,'@#',ifnull(vli.others,'')) otherscheck, group_concat(distinct(concat(us.first_name,' ',us.last_name))) hostname,group_concat(distinct(vp.purpose_name)) purpose_name,ass.multiday, vli.laptop laptop1,vli.phonecam,vli.pendrive,vli.cd,vli.others,vli.vehicle,vli.depositetag,vli.baggegetoken,vli.tools
				    from appointment_schedule ass
				    join to_meet_info tmi on (tmi.appointment_id = ass.schedule_id and tmi.deleted=0)
				    join users us on (us.user_id = ass.contact_id)
				    join visitor_location_inout vli on ( vli.schedule_id = ass.schedule_id and date_format(vli.check_in_time,'%Y-%m-%d') = date_format('".$date."','%Y-%m-%d') and vli.deleted=0 )
				    join locations l on (l.location_id = ass.location_id and l.location_deleted = 0)
				    join visitor_purpose vp on vp.purpose_id = tmi.purpose_id
				    where us.user_deleted = 0  and  ass.schedule_id= ? and ass.appointment_deleted = 0 ";
    }
//     echo $query;die;

    if($_GET['employee']!="E"){
        $results = $conn->prepare($query);
        $results->execute(array($schedule_id,$schedule_id,$schedule_id,$schedule_id,$schedule_id));
    }else{
        $results = $conn->prepare($query);
        $results->execute(array($schedule_id));
    }
    
    $row = $results->fetch();

?>
  <table width="400" border="0" align="center" cellpadding="2" cellspacing="2" style="border:2px solid #000000">
  <tr>
    <td><TABLE width="410" border="0" align="center" cellpadding="0" cellspacing="0" bordercolor="black" bgcolor="#FFFFFF">


<tr>
<td colspan=5 align=center>

<table width="100%" border="0" cellspacing="0" cellpadding="1">
  <tr>
  <td ><b style='font-family:sans-serif;'>S<?php echo htmlspecialchars($badgeNo) ?></b><br>&nbsp;<img src="<?php echo htmlspecialchars($row['logos']) ?>" id="logos"  border="0" height="15"></td>
	<td width="35%" valign="top"><div align="center"><center>
    <?php if($_REQUEST['employee'] =='E'){ ?>
    	 <img src="images/employeepass.JPG" id="employeepass" height="20"><span class="style2"><br>
    <?php } else { ?>
    	<?php if($row['visitor_type_name']=='Temporary'){?>
    		<img src="images/temppass.jpg" id="temppass" height="20"><span class="style2"><br>
    	<?php } else { ?>
    	<img src="images/visitorpass.JPG" id="visitorpass" height="20"><span class="style2"><br>
    <?php }} ?>
    <br>
      <?php echo htmlspecialchars($row['location_code']) ?></center></span></div></td>
    <td width="42%"><div align="left"><span class="style1">

<?php echo htmlspecialchars($row['location_add1']) ?><br>
<?php echo htmlspecialchars($row['location_add2']) ?><br>
<?php echo htmlspecialchars($row['location_city'])." ". htmlspecialchars($row['location_zipcode']) ?>
</span></div></td>
  </tr>
</table>
</td>
</tr>

<tr>
<td  align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4"><span class="style7"> &nbsp;Name:</span></td>
<td width="400" align="left" valign="top" class="style4" colspan="3">
<span class="style5"> <?php echo htmlspecialchars($row['visname']) ?> &nbsp;-&nbsp; <?php echo htmlspecialchars($row['client_name']) ?>&nbsp;-&nbsp; <?php echo htmlspecialchars($row['job_title']) ?></span>
  </td>

<td rowspan=3 align="center" valign=top class="style4">

<?php if($row['upload_photo_loc']!=""){?>
<img src=" <?php echo htmlspecialchars($row['upload_photo_loc']) ?>" alt="visitor image" id="uploadedImageVal" height="70" border="1">
<?php } ?>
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

								document.getElementById("visitorpass").style.display="block";
								document.getElementById("visitorpass").style.visibility="visible";

								document.getElementById("temppass").style.display="block";
								document.getElementById("temppass").style.visibility="visible";

								document.getElementById("employeepass").style.display="block";
								document.getElementById("employeepass").style.visibility="visible";

								document.getElementById("logos").style.display="block";
								document.getElementById("logos").style.visibility="visible";


								
</script>



</td>
</tr>

<tr>
<td align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4">&nbsp;Type:</td>
<td  align="left" valign="top" class="style4"> <?php echo htmlspecialchars($row['visitor_type_name']) ?></td>
<td>&nbsp;</td><td>&nbsp;</td>
</tr>
<?php if($row['multiday']==0)
{
?>
	<tr>
		<td align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4">&nbsp;Date:</td>
		<td align="left" valign="top" class="style4"> <?php echo htmlspecialchars($row['appointment_date']) ?></td>
	</tr>
<?php } else { ?>
	<tr>
		<td align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4">&nbsp;From Date:</td>
		<td align="left" valign="top" class="style4"> <?php echo htmlspecialchars($row['appointment_date']) ?></td>
		<td align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4">&nbsp;To Date:</td>
		<td align="left" valign="top" class="style4"> <?php echo htmlspecialchars($row['to_date']) ?></td>
	</tr>
<?php } ?>
<tr>
<td colspan="5" class="style4" valign="top">
<table width="100%" cellpadding=0 cellspacing=0 border=0>
<tr>
<th  align="left" width="60%" valign="top" nowrap bgcolor="#F0F0F0" class="style4">&nbsp;&nbsp;&nbsp;To Meet</th>
<th  align="center"  valign="top" nowrap bgcolor="#F0F0F0" class="style4" width="60">&nbsp;&nbsp;&nbsp;Department</th>
<th align="center" valign="top" nowrap bgcolor="#F0F0F0" class="style4" width="100">&nbsp;Time</th>
<th  valign="top" nowrap bgcolor="#F0F0F0" class="style4" width="60">&nbsp;Purpose&nbsp;&nbsp;</th>
<th  valign="top" nowrap bgcolor="#F0F0F0" class="style4" width="60">&nbsp;Meeting Room&nbsp;&nbsp;</th>

</tr>
<?php

if($locationId ==9999){

	$department="join department_dumy d on (d.dept_id = tmi.department_id)";
}else{
	$department="join department d on (d.dept_id = tmi.department_id)";
}
	$query="select u.user_id,concat(first_name,' ',last_name) name,d.dept_id,d.dept_name,tmi.purpose_id,u.email,u.phone,u.code,
			time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,tmi.meeting_room,mr.meeting_room_name,vp.purpose_name
			from to_meet_info tmi
			".$department."
			join users u on (u.user_id = tmi.host_id)
			left outer join visitor_purpose vp on(vp.purpose_id = tmi.purpose_id)
			left outer join meeting_room mr on (mr.meeting_room_id = tmi.meeting_room)
			where tmi.appointment_id = ? and tmi.deleted=0";
// 		$results = mysql_query($query) or die(mysql_error());
	$results = $conn->prepare($query);
	$results->execute(array($schedule_id));
	
		$barcode= $row['barcode_number'];
		while($row1 = $results->fetch())
	{
?>
<tr>
<td width="50%" align="center" valign="top" class="style4"><font class='style4'> <?php echo htmlspecialchars($row1['name']) ?>-<?php echo htmlspecialchars($row1['phone']) ?>-<?php echo htmlspecialchars($row1['code']) ?></font></td>
<td align="center" valign="top" class="style4"><font class='style4'> <?php echo htmlspecialchars($row1['dept_name']) ?></font></td>
<td align="center" valign="top" class="style4"> <?php echo htmlspecialchars($row1['to_meet_in_time']) ?>- <?php echo htmlspecialchars($row1['to_meet_out_time']) ?>&nbsp;&nbsp;&nbsp;</td>
<td align="center" valign="top" class="style4"> <?php echo htmlspecialchars($row1['purpose_name']) ?></td>
<td align="center" valign="top" class="style4"> <?php echo htmlspecialchars($row1['meeting_room_name']) ?></td>

</tr>
<?php } ?>
</table>
</td>
</tr>
<tr><td>&nbsp;</td></tr>
<tr>
<td align="center" valign="top" nowrap class="style4" colspan="5" align="center"><img src="barcode.php?barcode=<?php echo htmlspecialchars($barcode) ?>"></td>

</tr>
<tr><td>&nbsp;</td></tr>
<tr><td align=right style='font-size:10;' colspan=5><script>var currentTime = new Date()
var month = currentTime.getMonth() + 1;
var day = currentTime.getDate();
var year = currentTime.getFullYear();
var currentTime = new Date()
var hours = currentTime.getHours();
var minutes = currentTime.getMinutes();
document.write(month + "/" + day + "/" + year+ " " +hours + ":" + minutes)</script></td>

</tr>
</TABLE></td><td style="border-left:2px dotted #000000" valign=top><TABLE width="410" border="0" align="center" cellpadding="2" cellspacing="2" bordercolor="black" bgcolor="#FFFFFF">





<tr>
<td align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4" colspan="3">Materials:</td>
</tr>


<?php
$material = array("laptopcheck","pendrivecheck","phonecamcheck","cdcheck","otherscheck");
$materialnames = array("Laptop","Pen Drive","Phone With Camera","CD/DVD","Others");
$materialstr = "";

for($i = 0; $i < count($material); $i++){
	$materialND = explode("@#",$row[$material[$i]]);
	if($materialND[0] == 1){
		$materialstr.= $materialnames[$i].", ";
		echo "<tr><td align='left' valign='top' class='style4' width='40%' colspan='1'>".$materialnames[$i]." : <u>".$materialND[1]."</u></td></tr> ";
	}
}
if($materialstr!=""){
  		$materialstr = substr($materialstr,0,strlen($materialstr)-2);
}
if($row['vehicle'] !='' || $row['vehicle'] != null){
    echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Vehicle : <u>".$row['vehicle']."</u></td></tr> ";}
    if($row['tools'] !='' || $row['tools'] != null){
        echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Tools : <u>".$row['tools']."</u></td></tr> ";}
        if($row['pendrive'] !='' || $row['pendrive'] != null){
            echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Pen Drive : <u>".$row['pendrive']."</u></td></tr> ";}
            if($row['cd'] !='' || $row['cd'] != null){
                echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>CD/DVD : <u>".$row['cd']."</u></td></tr> ";}
                if($row['phonecam'] !='' || $row['phonecam'] != null){
                    echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Phone with Camera : <u>".$row['phonecam']."</u></td></tr> ";}
                    if($row['others'] !='' || $row['others'] != null){
                        echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Others : <u>".$row['others']."</u></td></tr> ";}
                        if($row['baggegetoken'] !='' || $row['baggegetoken'] != null){
                            echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Baggage Token No : <u>".$row['baggegetoken']."</u></td></tr> ";}
                            if($row['laptop1'] !='' || $row['laptop1'] != null){
                                echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Laptop : <u>".$row['laptop1']."</u></td></tr> ";}
                                if($row['depositetag'] !='' || $row['depositetag'] != null){
                                    echo "<tr><td align='left' valign='top' bgcolor='#F0F0F0' class='style4' width='40%' colspan='1'>Visitor Belongings : <u>".$row['depositetag']."</u></td></tr> ";}
?>


</tr>

<tr><td></td></tr>
<tr>
<td colspan="5" class="style4" valign="top">
<table width="100%" cellpadding=0 cellspacing=0 border=0>
<tr>
<th  align="left" width="30%" valign="top" nowrap bgcolor="#F0F0F0" class="style4">&nbsp;&nbsp;&nbsp;To Meet</th>
<th  align="left"  valign="top" nowrap bgcolor="#F0F0F0" class="style4" >&nbsp;&nbsp;&nbsp;Release&nbsp;Time</th>
<th  valign="top" nowrap bgcolor="#F0F0F0" class="style4" >Sign&nbsp;of&nbsp;Host</th>
</tr>
<?php

if($locationId ==9999){

	$department="join department d on (d.dept_id = tmi.department_id)";
}else{
	$department="join department d on (d.dept_id = tmi.department_id)";
}

	$query="select u.user_id,concat(first_name,' ',last_name) name,d.dept_id,d.dept_name,tmi.purpose_id,u.email,u.phone,
			time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,tmi.meeting_room,mr.meeting_room_name,vp.purpose_name
			from to_meet_info tmi
			".$department."
			join users u on (u.user_id = tmi.host_id)
			left outer join visitor_purpose vp on(vp.purpose_id = tmi.purpose_id)
			left outer join meeting_room mr on (mr.meeting_room_id = tmi.meeting_room)
			where tmi.appointment_id =? and tmi.deleted=0";
// 		$results = mysql_query($query) or die(mysql_error());
	$results = $conn->prepare($query);
	$results->execute(array($schedule_id));
	
		$barcode= $row['barcode_number'];
		while($row1 = $results->fetch())
	{
?>
<tr>
<td width="50%" align="left" valign="top" class="style4"><font class='style4'> <?php echo htmlspecialchars( $row1['name'])?>-<?php echo htmlspecialchars($row1['phone']) ?></font></td>
<td align="left" valign="top" class="">__________</td>
<td align="left" valign="top" class="">__________</td>
</tr>
<?php } ?>
</table>
</td>
</tr>


<tr> <td></td> </tr>

	<tr>
    	<td class="style4" colspan="6">&nbsp;The personal information in VMS is collected with your consent via email received from you or by telephone or in person and is solely used by our company for safety & security purposes.
		We do not share your information with other individuals and any third parties.</td>
	</tr>
	
<tr> <td></td> </tr>

<tr>
<?php if($locationId ==1){?>
	<td class="style4" colspan="3">&nbsp;In case of Emergency please contact your host and/or security on 67039000</td>
<?php }else if($locationId ==5){?>
	<td class="style4" colspan="3">&nbsp;In case of Emergency please contact your host and/or security on 9892101000</td>
	<?php } ?>
</tr>
<tr><td></td></tr>

<tr>
<td align="left" valign="top" class="style4" colspan="3"> Time taken to Generate Visitor Pass:</td>
</tr>
<tr>
<td align="left" valign="top" nowrap bgcolor="#F0F0F0" class="style4" colspan="3">
<span style='border:1px solid #000000' width=4 height=2>&nbsp;&nbsp;&nbsp;</span> &lt;2min&nbsp;&nbsp;&nbsp;&nbsp;
<span style='border:1px solid #000000' width=4 height=2>&nbsp;&nbsp;&nbsp;</span> <3min&nbsp;&nbsp;&nbsp;&nbsp;
<span style='border:1px solid #000000' width=4 height=2>&nbsp;&nbsp;&nbsp;</span> <4min&nbsp;&nbsp;&nbsp;&nbsp;
<span style='border:1px solid #000000' width=4 height=2>&nbsp;&nbsp;&nbsp;</span> &gt;4min&nbsp;&nbsp;
</td>
</tr>

<tr><td></td></tr>

<tr>
<th align="right" valign="top" nowrap bgcolor="#F0F0F0" class="style4" >Sign&nbsp;of&nbsp;Visitor&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
</tr>

<tr>
<td align="right" valign="top" class="">____________&nbsp;&nbsp;&nbsp;</td>
</tr>

</table>

<table width="100%" cellpadding=0 cellspacing=0 border=0>

</table>

<table align="center" id="printtable"><tr><td>
<?php if(strlen($_GET["print"])>0){?>
	<img border="0" src="images/print.jpg" alt="print" id="print" onclick="printdata();" >
	<?php } ?>
</td></tr></table></td>
  </tr>

</table>

<table align="center" id="printtable"><tr><td>
<?php if(strlen($_GET["print"])>0){?>
	<img border="0" src="images/print.jpg" alt="print" id="print" onclick="printdata();" >
	<?php } ?>
</td></tr></table>

<script>
function printdata(){
	<?php if(strlen($_GET["print"])>0){?>
	document.getElementById("printtable").style.display = "none";
	window.print();
	<?php } ?>
}
<?php if(strlen($_GET["print"])>0){?>

	document.getElementById("printtable").style.display = "none";
	window.print();
	<?php }
	$conn=null;
	?>


</script>
</body></html>
