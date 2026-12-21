<?php session_start();
include("header.php");

$fN_id = "13";
include("navigation.php");
require_once('connectPDO.php');

include_once ("AES.class.php");
$aes = new AES($_SESSION['ekey']);

require_once ("class.inputfilter_clean.php");
$myFilter = new InputFilter();
$_REQUEST = $myFilter->process($_REQUEST);
error_reporting( 0 );
$r = rand(00000,99999);

date_default_timezone_set($dateZone);
$date= date("Y-m-d H:i:s ");

$schedule_id = $aes->decrypt($_REQUEST['schedule_id']);
$locationId = $aes->decrypt($_SESSION['location_id']);

$user_id= $aes->decrypt($_SESSION['userId']);


$appointmentDateM = explode('-',$_REQUEST['appointment_date']);
//echo $appointmentDateM;
$appointmentDate = $appointmentDateM[2]."-".$appointmentDateM[1]."-".$appointmentDateM[0];
?>

<script>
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
					document.getElementById("emailC").value=item.email;
					$("#emailC").parent().addClass("has-value");
				}
				if(document.getElementById("phoneC")){
					document.getElementById("phoneC").value=item.phone;
					$("#phoneC").parent().addClass("has-value");
				}
				if(document.getElementById("address1C")){						 									 
					document.getElementById("address1C").value=item.address1;
					$("#address1C").parent().addClass("has-value");
				}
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
											 									var x= document.getElementById("stateC").value=item.state;
								 									 		    $("#stateC").parent().addClass("has-value");
								 									 		    $('#stateC').val(x).trigger('change');;}
						 									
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

<link rel="stylesheet" href="styles/chosen.css" type="text/css" />
<?php
	 $preview = $_REQUEST['preview'];
// 	 $locationId = $_SESSION['location_id'];
	 $editDept = "";


	 $assistCon = "";
	 if($_SESSION['userGroupCode']!="AT"){
	 	$assistCon = " and  tmi.host_id = ".$user_id." ";
	 }

	 if(strlen($schedule_id) > 0){
		
		
	$query =" select distinct(ass.schedule_id), ass.contact_id, ass.client_id, date_format(ass.appointment_date,'%Y-%m-%d') appointment_date, time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,
			 ass.appointment_note, ass.updated_time, ass.updated_by, ass.appointment_deleted, ass.host_id,ass.shopFloor, date_format(ass.appointment_date,'%Y-%m-%d') appointment_date,
			 date_format(ass.to_date,'%Y-%m-%d') to_date, ass.barcode_number, ass.actual_in_time, ass.actual_out_time, ass.image, ass.location_id,ass.multiday,ass.passEmp,
			 cc.contact_id, cc.client_id, cc.first_name, cc.last_name, cc.email, cc.phone,
	         cc.address1, cc.address2, cc.city, cc.state, cc.zip, cc.country, cc.job_title,cc.laptop_details laptop,
	         cc.contact_deleted, cc.updated_by, cc.updated_time, cc.blacklist, cc.reason_blacklist, cc.middle_name,cs.client_id,
	         cs.client_name, cs.contact_name, cs.email emailC, cs.phone phoneC, cs.updated_by, cs.client_deleted, cs.city cityC, cs.state stateC,
	         cs.country countryC, cs.zipcode zipcodeC, cs.address1 address1C, cs.address2 address2C, cs.update_timestamp, cs.middle_name,
	         cc.middle_name,cc.mobile,cc.fax,cs.website,cs.fax faxC,
         	 cc.upload_photo_loc,cc.aadhar_number,tmi.purpose_id,ass.visitor_type_id,vlio.vehicle,
         	 vlio.breakfast, vlio.lunch, vlio.snacks, vlio.dinner, vlio.laptopcheck,vlio.phonecam,vlio.phonecamcheck,vlio.pendrive,vlio.pendrivecheck,vlio.cd,vlio.cdcheck,vlio.others,vlio.otherscheck,group_concat(tmi.meeting_room) meeting_room,
			 ass.ex_visitor,cc.country_of_origin,cc.passport,tmi.department_id,vlio.tools,vlio.toolscheck,vlio.baggegetcheck,vlio.depositetcheck,vlio.baggegetoken,vlio.depositetag,ass.project_id,ass.project_name,ass.requesting_department,ass.project_area
			 from appointment_schedule ass
		     join client_contacts cc on (cc.contact_id = ass.contact_id)
		     left outer join clients cs on (ass.client_id = cs.client_id)
		     join to_meet_info tmi on (tmi.appointment_id = ass.schedule_id and tmi.deleted=0 )
		     left outer join visitor_location_inout vlio on (vlio.schedule_id = ass.schedule_id and vlio.deleted=0 )
		     where  ass.schedule_id=?  ".$assistCon." ";

	//echo "=========".$query."    ".$schedule_id;die;
//	$results = mysql_query($query) or die(mysql_error());
	$results = $conn->prepare($query);
	$results->execute(array($schedule_id));
	$data = "";
	//$value = array();
	$inc = 0;
	//$row = mysql_fetch_array($results);
	//mysql_fetch_array($results)
	/*while($row1= $row)
  	{

  		$value[$inc] = $row1['meeting_room'];
		$inc++;*/
		if($row = $results->fetch())
//	if($row = mysql_fetch_array($results))
  	{
  	    $meetV = $row['meeting_room'];
  	    $client_id = $row['client_id'];
  	    
  	    $passEmp = $row['passEmp'];
  		
  		$appointment_dateV=$row['appointment_date'];
  		$appointment_in_time = $row['to_meet_in_time'];
  		$appointment_out_time = $row['to_meet_out_time'];
  		$appointmentNote = $row['appointment_note'];
  		$barcode_number = $row['barcode_number'];
  		$uploadedphoto = $row['upload_photo_loc'];
  		$ex_visitor = $row['ex_visitor'];
  			//Client Data
		$clientname = $row['client_id'];
		$phoneC1 = $row['phoneC'];
		$countriesC1 = $row['countryC'];
		$zipcodeC1 = $row['zipcodeC'];
		$stateC1 = $row['stateC'];
		$address1C1 = $row['address1C'];
		$address2C1 = $row['address2C'];
		$emailC1 = $row['emailC'];
		$cityC1 = $row['cityC'];
		$clientnameV1 = $row['client_name'];
		$website1 = $row['website'];
		$faxC1 = $row['faxC'];
		$aadhar_number = $row['aadhar_number'];
		$shopFloor = $row['shopFloor'];
		
		
		$project_name1 = $row['project_name'];
		$project_id1 = $row['project_id'];
		$requesting_department1 = $row['requesting_department'];
		$project_area1 = $row['project_area'];

		if($_REQUEST['copy1']!='copy')
		{
		//User Data
		$visitorName = $row['contact_id'];
		$phone1 = $row['phone'];
		$countries1 = $row['country'];
		$zipcode1 = $row['zip'];
		$state1 = $row['state'];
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
		}
		$electronics=$row['electronics'];
  		$vehicle1=$row['vehicle'];
  		$lunch=$row['lunch'];
  		$snacks=$row['snacks'];
  		$dinner=$row['dinner'];
  		$breakfast=$row['breakfast'];
  		$multiday = $row['multiday'];
  		$purpose_id = $row['purpose_id'];
  		$state_id = $row['state'];
  		$stateC_id = $row['stateC'];
  		$editmeetroom = $row['meeting_room'];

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
		$dept_id = $row['department_id'];
		$tools1=$row['tools'];
		$toolscheck=$row['toolscheck'];
		$baggegetoken1=$row['baggegetoken'];
		$baggegetcheck=$row['baggegetcheck'];
		$depositetag1=$row['depositetag'];
		$depositetcheck=$row['depositetcheck'];
		if($multiday==1){
// 		    $todate = $appointmentDate;
// 		    $fromdate = $appointmentDate;
		    $todate = $row['to_date'];
		    $fromdate = $row['appointment_date'];
  		}

  	}
  	
//   	echo $schedule_id."---".$query."+++stateC==".$stateC."+++state1==".$state1."---state==".$state."---stateID==".$state_id."---stateC1==".$stateC1."--stateCID==".$stateC_id;die;

  	$value = explode(",",$meetV);
//	echo $meetV."------------------";
	//print_r($value);
	//}
	$queryDept ="  select u.user_id,concat(first_name,' ',last_name,' ','(',d.dept_name,')') name,d.dept_id,d.dept_name,tmi.purpose_id,u.email,u.phone,
  			time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,tmi.meeting_room
  			from to_meet_info tmi
		    join department d on (d.dept_id = tmi.department_id)
		    join users u on (u.user_id = tmi.host_id)
		    where tmi.appointment_id =? and tmi.deleted=0";
	//echo $queryDept;
			//$results = mysql_query($queryDept) or die(mysql_error());
	$results = $conn->prepare($queryDept);
	$results->execute(array($schedule_id));
	
	while($row = $results->fetch())
//			while($row = mysql_fetch_array($results))
		  	{
		  		$editDept = $row['dept_id']."@!".$row['dept_name']."@!".$row['user_id']."@!".$row['name']."@!".$row['purpose_id']."@!".$row['email']."@!".$row['phone']."@!".$row['to_meet_in_time']."@!".$row['to_meet_out_time']."@!".$row['meeting_room']."#".$editDept;

		  	}
	}

 	$meetingquery =" select mr.meeting_room_id,mr.meeting_room_name from meeting_room mr where meeting_room_deleted=0 and location_id=?";
	//echo $meetingquery; die;
//	$results = mysql_query($meetingquery) or die(mysql_error());
	$results = $conn->prepare($meetingquery);
	$results->execute(array($locationId));

	$meetingroom = "";
	while($row = $results->fetch())
    {
  	
  	    $meetingroom = $meetingroom."<option id='meetR_".$row['meeting_room_id']."' value='".$row['meeting_room_id']."' >".$row['meeting_room_name']."</option>";
  		
  	}

 	$query ="select dept_id ,dept_name  from department_dumy where dept_deleted = 0";

		//$results = mysql_query($query) or die(mysql_error());
		$results = $conn->prepare($query);
	$results->execute();
		
		$userdepartment = "";
		while($row = $results->fetch())
//		while($row = mysql_fetch_array($results))
	  	{
	  		$userdepartment = $row['dept_id']."@!".$row['dept_name']."#".$userdepartment;

	  	}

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

	$query =" select vp.purpose_id,vp.purpose_name from visitor_purpose vp where purpose_deleted=0 and location_id=?";

		//$results = mysql_query($query) or die(mysql_error());
		$results = $conn->prepare($query);
		$results->execute(array($locationId));
		
		$visitorPurpose = "";
		while($row = $results->fetch())
//		while($row = mysql_fetch_array($results))
	  	{
	  		$visitorPurpose = $row['purpose_id']."@!".$row['purpose_name']."#".$visitorPurpose;

	  	}
	   $query =" select vt.visitor_type_id,vt.visitor_type_name from visitor_type vt where vt.vtype_deleted = 0 and location_id=?";

		//$results = mysql_query($query) or die(mysql_error());
		$results = $conn->prepare($query);
		$results->execute(array($locationId));
		
		
		$visitorType = "";
		while($row = $results->fetch())
//		while($row = mysql_fetch_array($results))
	  	{
	  		$visitorType = $row['visitor_type_id']."@!".$row['visitor_type_name']."#".$visitorType;

	  	}
	        
	$mobile="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>Phone / Mobile <b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='mobile' id='mobile' class='form-control srchbox' value='$mobile1'/>
			          </div>";

    $jobtitle="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>Job Title <b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='jobtitle' id='jobtitle' class='form-control srchbox' value='$jobtitle1'/>
			            </div>";
			            

    $address1="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
             <label>Address 1 <b style ='color: red;' class='stared'>*</b></label>
		    <input type='text' name='address1' id='address1' class='form-control srchbox' value='$address11'/>
			 </div>";

    $address2="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
               <label>Address 2 <b style ='color: red;' class='stared'>*</b></label>
		      <input type='text' name='address2' id='address2' class='form-control srchbox' value='$address21'/>
			   </div>";

	$zipcode="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
				<label>Zipcode <b style ='color: red;' class='stared'>*</b></label>
		        <input type='text' name='zipcode' id='zipcode' class='form-control srchbox' value='$zipcode1'/>
			     </div>";

	$city="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
            <label>City <b style ='color: red;' class='stared'>*</b></label>
		    <input type='text' name='city' id='city' class='form-control srchbox' value='$city1'/>
			</div>";

	$state="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>State <b style ='color: red;' class='stared'>*</b></label>
		     <select name='state' id='state' class='form-control select2' ></select>
		     </div>";

	$countries="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
				<label>Country <b style ='color: red;' class='stared'>*</b></label>
		        
		        <select id='countries' name='countries' class='form-control select2'>
					<option value='Afghanistan'>Afghanistan</option>
					<option value=' land Islands'> land Islands</option>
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
				
		        	$countryofOrigin="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
		        					<label>Country of Origin <b style ='color: red;' class='stared'>*</b></label>
		        							
							        <select id='countryofOrigin' name='countryofOrigin' class='form-control select2'>
										<option value='Afghanistan'>Afghanistan</option>
										<option value=' land Islands'> land Islands</option>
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

						$passport="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>Passport <b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='passport' id='passport' class='form-control srchbox' value='$passport1'/>
			            </div>";
		  

	$clientnameV="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels typeahead'>
             <label>Company Name <b style ='color: red;' class='stared'>*</b></label>
			<input type='text' name='clientnameV' id='clientnameV' class='form-control srchbox' value='$clientnameV1'/>
			<input type='hidden' id='clientname' name='clientname' value='$clientname'>
			</div>";

	$emailC="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>Email <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='emailC' id='emailC' class='form-control stared' value='$emailC1'/>
			 </div>";

	$website="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels typeahead'>
              <label>Website <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='website' id='website' class='form-control stared' value='$website1'/>
			 </div>";

	$phoneC="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>Phone <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='phoneC' id='phoneC' class='form-control stared' value='$phoneC1'/>
			 </div>";

    $address1C="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>Address 1 <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='address1C' id='address1C' class='form-control stared' value='$address1C1'/>
			</div>";

    $address2C="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>Address 2 <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='address2C' id='address2C' class='form-control stared' value='$address2C1'/>
			  </div>";

	$zipcodeC="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>Zipcode <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='zipcodeC' id='zipcodeC' class='form-control stared' value='$zipcodeC1'/>
			</div>";

	$cityC="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>City <b style ='color: red;' class='stared'>*</b></label>
		     <input type='text' name='cityC' id='cityC' class='form-control stared' value='$cityC1'/>
			</div>";

	$stateC="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
              <label>State <b style ='color: red;' class='stared'>*</b></label>
		     <select name='stateC' id='stateC' class='form-control select2' ></select>
			  </div>";

	$countriesC="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
				<label>Country <b style ='color: red;' class='stared'>*</b></label>
		        <select id='countriesC' name='countriesC' class='form-control select2'>
					<option value='Afghanistan'>Afghanistan</option>
					<option value=' land Islands'> land Islands</option>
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

	$firstname="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>First Name<b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='firstname' id='firstname' class='form-control srchbox' value='$firstname1'/>
			            </div>";

	$middlename="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>Middle Name <b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='middlename' id='middlename' class='form-control srchbox' value='$middlename1'/>
			            </div>";

	$lastname="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>Last Name <b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='lastname' id='lastname' class='form-control srchbox' value='$lastname1'/>
			           </div>";

	$visitortype="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                 <label>Visitor Type<b style ='color: red;' class='stared'>*</b></label>
                 <select id='visitortype' name='visitortype' class='form-control select2'><option value='0'>Select Visitor Type</option></select>
		         </div>";
		         
	$email="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                            <label>Email <b style ='color: red;' class='stared'>*</b></label>
		                     <input type='text' name='email' id='email' class='form-control srchbox' value='$email1'/>
			            </div>";

// 	$phone="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
//                             <label>Phone <b style ='color: red;' class='stared'>*</b></label>
// 		                     <input type='text' name='phone' id='phone' class='form-control srchbox' value='$phone1'/>
// 			            </div>";

	
	if($locationId==9999)
		{
			$department ="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                    <label>Department <b style ='color: red;' class='stared'>*</b></label>
                    <select id='department' name='department' class='form-control select2'> <option value='***'>Select Department</option></select>
		            </div>";

	}

	
	$purpose = "<div class='col-md-4 form-group floating-label textfield-box textfield-labels'>
               <label>Meeting Purpose<b style ='color: red;' class='stared'>*</b></label>
               <select id='purpose' name='purpose' class='form-control select2' > </select>
		       </div>";
	
	
	
	$floorVisit = "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                    <label>Shop Floor Visit Confirmation<b style ='color: red;' class='stared'>*</b></label>
                        <select id='floorVisit' name='floorVisit' onchange='javascript:shopFloor();' class='form-control select2'>
        				    <option value='***'>Select Option</option>
        				    <option value='1'>Yes</option>
        				    <option value='0'>No</option>
                        </select>
                    </div>";
	
	
	$meetingselect ="<div class='col-md-4 form-group floating-label textfield-box textfield-labels'>
    				<label>Meeting Room<b style ='color: red;' class='stared'>*</b></label>
					<select name='meetRoom[]' id='meetRoom' class='select2 form-control'>$meetingroom</select>
    				</div>";
	
	

	$vehicle="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                    <label>Vehicle <b style ='color: red;' class='stared'>*</b></label>
                    <input type='text' id='vehicle' name='vehicle' class='form-control srchbox' value='".$vehicle."'></>
		           </div>";

		$userGroup = $_SESSION['userGroupCode'];


	 $project_name = "
<div class='col-lg-4 form-group floating-label textfield-box textfield-labels typeahead'>
    <label>Project Name <b style ='color: red;' class='stared'>*</b></label>
    <input type='text' id='project_name' name='project_name' class='form-control srchbox' autocomplete='off' value='$project_name1'>
    <input type='hidden' id='project_id' name='project_id' value='".$project_id1."'>
</div>";

   $requesting_department = "
<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
    <label>Department <b style ='color: red;' class='stared'>*</b></label>
    <input type='text' id='requesting_department' name='requesting_department' class='form-control srchbox'
           value='".$requesting_department1."'>
</div>";

   $project_area = "
<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
    <label>Project Area <b style ='color: red;' class='stared'>*</b></label>
    <input type='text' id='project_area' name='project_area'class='form-control srchbox'
           value='".$project_area1."'>
</div>";

 ?>

<title>Appointment Scheduler</title>
<?php
$bcpath = "home/masters/appointment/addappointmentschedulehost";
?>

<link rel="stylesheet" href="styles/jquery-ui-1.8.13.custom.css" type="text/css" />
 <link rel="stylesheet" href="styles/jquery-ui-timepicker.css?v=0.2.2" type="text/css" />
 

<link rel="stylesheet" href="assets/css/appointment-schedule.css?v=1.0" type="text/css" />
<?php $isEditMode = (strlen($schedule_id) > 0 && $_REQUEST['copy1'] != 'copy'); ?>

<div class="vms-appt">
<div class="content-body">

<form name="addappointmentschedulehost" action="insertappointmentschedulehost.php" method="post" autocomplete="off">

	<!-- ================= PAGE HEADER ================= -->
	<div class="vms-page-head">
		<div>
			<h1 class="vms-page-title">Visitor Management System</h1>
			<p class="vms-page-sub"><?php echo $isEditMode ? 'Update a visitor appointment' : 'Schedule a new visitor appointment'; ?></p>
		</div>
		<div class="vms-breadcrumb">
			<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 2 11.5h3V21h5.5v-5.5h3V21H19v-9.5h3z"/></svg>
			<span>Home</span>
			<span class="vms-bc-sep">&rsaquo;</span>
			<a href="appointment.php">Appointments</a>
			<span class="vms-bc-sep">&rsaquo;</span>
			<span class="vms-bc-current"><?php echo $isEditMode ? 'Edit Appointment' : 'New Appointment'; ?></span>
		</div>
	</div>

	<div class="vms-card">

	<!-- ================= SEARCH VISITOR + HOST ================= -->
	<div class="vms-split">

		<section class="vms-section">
			<div class="vms-section-head">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				<span>Search Visitor</span>
			</div>
			<div class="vms-section-body">
				<div class="row">
					<div class="col-12 form-group floating-label textfield-box textfield-labels typeahead" id="myAutoComplete1"><?php if(strlen($schedule_id) > 0){?>
						<label>Returning Visitor Mobile Number</label>
						<input type=text name='visitorNameV' ID='visitorNameV' value="" class="form-control srchbox" autocomplete='off' placeholder="Enter 10-digit mobile number">
						<input type='hidden' ID='visitorNameV_id' name='visitorNameV_id' value='0'>
					<?php }else{?>
						<label>Returning Visitor Mobile Number</label>
						<input type=text name='visitorNameV' ID='visitorNameV' value="" class="form-control " autocomplete='off' placeholder="Enter 10-digit mobile number">
						<input type='hidden' ID='visitorNameV_id' name='visitorNameV_id' value='0'>
					<?php }?>
					</div>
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
						 						          return url.replace("%QUERY",encodeURIComponent(uriEncodedQuery)) + '&ran=<?php  echo $r?>'
						 						      }
						 						      
						 						    }
						 						  });
						 						
						 						  $('#visitorNameV').typeahead({
						 						    hint: false,
						 						    highlight: true,
						 						    minLength: 10,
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
						 						

						 						$('#visitorNameV').on('typeahead:selected', function(evt, item) {

						 										if(document.getElementById("visitorNameV")!=null){
						 				               			document.getElementById("visitorNameV").value =item.visitor_name;
						 									 		    $("#visitorNameV").parent().addClass("has-value");
						 									 		  if(document.getElementById("email")){
						 				               		 document.getElementById("email").value=item.email;
						 									 		    $("#email").parent().addClass("has-value");}

						 									 		  if(document.getElementById("aadharnumber")){
										 				               		 document.getElementById("aadharnumber").value=item.aadhar_number;
										 									 		    $("#aadharnumber").parent().addClass("has-value");}
						 									 		    
// 						 									 document.getElementById("phone").value=item.phone;
// 						 									 		    $("#phone").parent().addClass("has-value");
						 									 		  if(document.getElementById("mobile")){
						 									 document.getElementById("mobile").value=item.mobile;
						 									 		    $("#mobile").parent().addClass("has-value");}
						 									 		  if(document.getElementById("firstname")){
						 									document.getElementById("firstname").value=item.first_name;
						 									 		    $("#firstname").parent().addClass("has-value");}
						 									 		  if(document.getElementById("middlename")){
						 									document.getElementById("middlename").value=item.middle_name;
						 									 		    $("#middlename").parent().addClass("has-value");}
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
						 									 		  if(document.getElementById("zipcode")){
						 									document.getElementById("zipcode").value=item.zip;
						 									 		    $("#zipcode").parent().addClass("has-value");}
						 									 		  if(document.getElementById("website")){
						 									document.getElementById("website").value=item.website;
						 									 		    $("#website").parent().addClass("has-value");}
						 									 		  if(document.getElementById("city")){
						 									document.getElementById("city").value=item.city;
						 									 		    $("#city").parent().addClass("has-value");}
						 									 		  if(document.getElementById("state")){
										 									var x= document.getElementById("state").value=item.state;
							 									 		    $("#state").parent().addClass("has-value");
							 									 		    $('#state').val(x).trigger('change');}
						 									 		  if(document.getElementById("passport")){
						 									document.getElementById("passport").value=item.passport;
						 									 		    $("#passport").parent().addClass("has-value");
						 									 		}
						 									if(document.getElementById("countries")){
							var countries = document.getElementById("countries");
							for(var i=0; i<countries.length; i++){
							if(countries[i].value == item.country1){
								countries.selectedIndex = i;
							}
							}
							}



// 								alert(item.aadhar_number);
							if(document.getElementById("aadharnumber1")){
// 								alert(item.aadhar_number);
						document.getElementById("aadharnumber1").value=item.aadhar_number;
							$("#aadharnumber1").parent().addClass("has-value");
							}
						 	
							if(document.getElementById("countryofOrigin")){
							var countryofOrigin = document.getElementById("countryofOrigin");
							for(var i=0; i<countryofOrigin.length; i++){
							if(countryofOrigin[i].value == item.country_of_origin){
								countryofOrigin.selectedIndex = i;
							}
							}
							}
							
							if(document.getElementById("clientname")){
						if(item.client_id1!=null && document.getElementById("clientname").value==0){
							if(document.getElementById("clientname")){
							document.getElementById("clientname").value=item.client_id1;
						 		$("#clientname").parent().addClass("has-value");}
							if(document.getElementById("phoneC")){
			    	       	document.getElementById("phoneC").value=item.phone1;
						 		$("#phoneC").parent().addClass("has-value");}
			    	       	if(document.getElementById("zipcodeC")){
							document.getElementById("zipcodeC").value=item.zipcode1;
						 		$("#zipcodeC").parent().addClass("has-value");}
							if(document.getElementById("clientnameV")){
							document.getElementById("clientnameV").value=item.client_name1;
						 		$("#clientnameV").parent().addClass("has-value");}

							if(document.getElementById("countriesC")){
							var countries = document.getElementById("countriesC");
							for(var i=0; i<countries.length; i++){
							if(countries[i].value == item.country1){
								countries.selectedIndex = i;
							}
							}
							}
								if(document.getElementById("stateC")){
							document.getElementById("stateC").value=item.state1;
						 		$("#stateC").parent().addClass("has-value");}
								if(document.getElementById("address1C")){
							document.getElementById("address1C").value=item.address11;
						 		$("#address1C").parent().addClass("has-value");}
								if(document.getElementById("address2C")){
							document.getElementById("address2C").value=item.address21;
					 		$("#address2C").parent().addClass("has-value");}
								if(document.getElementById("website")){
							document.getElementById("website").value=item.website;
						 		$("#website").parent().addClass("has-value");}
								if(document.getElementById("emailC")){
							document.getElementById("emailC").value=item.email1;
						 		$("#emailC").parent().addClass("has-value");}
								if(document.getElementById("cityC")){
							document.getElementById("cityC").value=item.city1;
						 		$("#cityC").parent().addClass("has-value");
								}
								}
	        	      }
							
							$.get(item.upload_photo_loc)
						    .done(function() { 
						    	//alert('IMAGE ');
						        // Do something now you know the image exists.
								document.getElementById("captureiframe").style.display="block";
								document.getElementById("captureiframe").src=item.upload_photo_loc;

						    }).fail(function() { 
						        // Image doesn't exist - do something else.
						    	document.getElementById("captureiframe").style.display="none";
						    	//alert('NO IMAGE');

						    })
							
							
						 				    	          		document.getElementById("visitorName").value=item.contact_id;
						 									
						 				               		 
						 				             		}
						 				        						             		if(document.getElementById("visitorNameV_id")!=null){
						 				               			document.getElementById("visitorNameV_id").value =item.mobile;
						 				               			
						 				             		}
						 				        //	getPendingOrders()							    
						 							return true;	
						 						})

												$('#visitorNameV').on('input', function () {
                                                this.value = this.value.replace(/\D/g, '');

                                                if (this.value.length > 10) {
                                                    this.value = this.value.slice(0, 10);
                                                }
                                                
                                            });
											
						 						$('#visitorNameV').keyup(function (evt, item) {  
						 														        			document.getElementById("visitorNameV_id").value ="";
						 						        							  
						 							})

						 						$('#visitorNameV').focusout(function (evt, item) { 
						 															        		 if(document.getElementById("visitorNameV_id").value ==""){
						 							        		    	$('#visitorNameV').typeahead('val','');
						 							        		    }
						 							             						  
						 								})							  						  
						 				
						 				});

					</script>
					<?php $query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='1' order by order_id";
					  	  //$results = mysql_query($query1) or die(mysql_error());
					  	  $results = $conn->prepare($query1);
					  	  $results->execute(array($locationId));
		
//					if($row = $results->fetch()) {
//
//						<?php if($ex_visitor=="1"  ){
//	                			<input type='checkbox' id='xemp' name='xemp' checked="checked" onclick='check();' value="0"/>&nbsp;<b id="xemp1">Ex-Employee</b>
//	                		<?php }else{
//	                			<input type='checkbox' id='xemp' name='xemp' onclick='check();' value="0"/>&nbsp;<b id="xemp1">Ex-Employee</b>
//	                		<?php }
//	                		<?php }else{
//								<input type='checkbox' id='xemp' name='xemp' onclick='check();' value="0" style="display:none"/>&nbsp;<b id="xemp1" style="display:none">Ex-Employee</b>
//
//					<?php }?>
				</div>
				<p class="vms-hint">Details of a returning visitor are filled in automatically once you pick them from the list.</p>
				<div class="vms-photo">
				<?php if(strlen($uploadedphoto)>0){
					if($_REQUEST['copy1']!='copy')
					       {  
					           if(file_exists($uploadedphoto)==1)
					               {?>
								   		<img src='<?php echo $uploadedphoto?>' alt="visitor image" WIDTH="100" HEIGHT="100" border="1"  id="captureiframe">
								   <?php }?>
								   
								   
					<?php }else{?>
					<img  alt="visitor image" WIDTH="100" HEIGHT="100" border="1"  id="captureiframe" style="display:none">
					<?php }?>
				<?php }else{?>
					<img  alt="visitor image" WIDTH="100" HEIGHT="100" border="1"  id="captureiframe" style="display:none">
				<?php }?>
				</div>
			</div>
		</section>

		<section class="vms-section">
			<div class="vms-section-head">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>
				<span>Host Details</span>
			</div>
			<div class="vms-section-body">
				<?php 
				
				$hostquerry="select phone from users where user_id=? ";
// 				echo "$user_id";die;
				$results = $conn->prepare($hostquerry);
				$results->execute(array($user_id));
				while($row = $results->fetch()){ 
				   $phone=$row["phone"];
				}


				?>
				<div class="row">
					<div class="col-md-6 form-group vms-static-group">
						<label>Host Name</label>
						<div class="vms-static"><?php echo htmlspecialchars($_SESSION['userName']); ?></div>
					</div>
					<div class="col-md-6 form-group floating-label textfield-box textfield-labels">
						<label>My Mobile Number <b style ='color: red;' class='stared'>*</b></label>
						<input type=text name='host_no' ID='host_no' value="<?php echo $phone ?>" class="form-control srchbox" autocomplete='off'>
					</div>
				</div>
			</div>
		</section>

	</div>

	<!-- ================= VISITOR INFORMATION ================= -->
	<section class="vms-section">
		<div class="vms-section-head">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
			<span>Visitor Information</span>
		</div>
		<div class="vms-section-body">
			<div class='row'>
					<?php
						$query="select mandatory,field_name from location_asso_access where location_id=? and section_id='4'  order by order_id";
						//$results = mysql_query($query) or die(mysql_error());
						 $results = $conn->prepare($query);
						 $results->execute(array($locationId));
						$i=0;
						$j=0;
						?>
						<script>jj=0;</script>
						<?php	//print_r($results);
						$checkval1 = "";
						$k=0;
						while($row = $results->fetch())
//						while($row = mysql_fetch_array($results))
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
							
							<?php if( $row['field_name']=='email'){?>
							eval('check' + jj + '.add( Validate.Email )');
							eval('check' + jj + '.add( Validate.Presence )');
							<?php }?>	

							<?php //if($row['field_name']=='mobile' || $row['field_name']=='zipcode' ){?>
							//eval('check' + jj + '.add( Validate.Numericality )');
							<?php //}?>
							
							<?php if($row['field_name']=='zipcode' ){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							<?php }?>

							<?php if($row['field_name']=='mobile'){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							eval('check' + jj + '.add(Validate.Length, { minimum: 10, maximum : 10	,tooShortMessage  : "please enter 10 digits " ,tooLongMessage :"please enter 10 digits" } )');
							<?php }?>
							
							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php }else{

							$checkval1 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');
							
							
							<?php if( $row['field_name']=='email'){?>
							eval('check' + jj + '.add( Validate.Email )');
							<?php }?>	

							<?php //if($row['field_name']=='mobile' || $row['field_name']=='zipcode' ){?>
							//eval('check' + jj + '.add( Validate.Numericality )');
							<?php //}?>
							
							<?php if($row['field_name']=='zipcode' ){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							<?php }?>

							<?php if($row['field_name']=='mobile'){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							eval('check' + jj + '.add(Validate.Length, { minimum: 10, maximum : 10	,tooShortMessage  : "please enter 10 digits " ,tooLongMessage :"please enter 10 digits" } )');
							<?php }?>
							
							jj=jj+1;
							</script>
							<?php }
						}
					?>
			</div>
		</div>
	</section>

	<!-- ================= COMPANY INFORMATION ================= -->
	<section class="vms-section">
		<div class="vms-section-head">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h.01M15 7h.01M9 11h.01M15 11h.01M9 15h.01M15 15h.01M10 21v-3h4v3"/></svg>
			<span>Company Information</span>
		</div>
		<div class="vms-section-body">
			<div class='row'>
					<?php
			  			$query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='5'  order by order_id ";
						//$results = mysql_query($query1) or die(mysql_error());
					 	$results = $conn->prepare($query1);
					 	$results->execute(array($locationId));
						 $i=0;
						$j=0;

						while($row = $results->fetch())
//						while($row = mysql_fetch_array($results))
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

							$checkval1 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');

							<?php if( $row['field_name']=='emailC'){?>
							eval('check' + jj + '.add( Validate.Email )');
							eval('check' + jj + '.add( Validate.Presence )');
							<?php }?>	
							
							<?php //if( $row['field_name']=='zipcodeC' || $row['field_name']=='phoneC'){?>
							//eval('check' + jj + '.add( Validate.Numericality )');
							<?php //}?>
							
							<?php if($row['field_name']=='zipcodeC' ){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							<?php }?>

							<?php if($row['field_name']=='phoneC'){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							eval('check' + jj + '.add(Validate.Length, { minimum: 10, maximum : 10	,tooShortMessage  : "please enter 10 digits " ,tooLongMessage :"please enter 10 digits" } )');
							<?php }?>
							
							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php }else{

							$checkval1 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');

							<?php if( $row['field_name']=='emailC'){?>
							eval('check' + jj + '.add( Validate.Email )');
							
							<?php }?>	
							
							<?php //if( $row['field_name']=='zipcodeC' || $row['field_name']=='phoneC'){?>
							//eval('check' + jj + '.add( Validate.Numericality )');
							<?php //}?>
							
							<?php if($row['field_name']=='zipcodeC' ){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							<?php }?>

							<?php if($row['field_name']=='phoneC'){?>
							eval('check' + jj + '.add( Validate.Numericality )');
							eval('check' + jj + '.add(Validate.Length, { minimum: 10, maximum : 10	,tooShortMessage  : "please enter 10 digits " ,tooLongMessage :"please enter 10 digits" } )');
							<?php }?>
							
							jj=jj+1;
							</script>
							<?php }
						} ?>
			</div>
		</div>
	</section>

	<!-- ================= PROJECT DETAILS (only if configured) ================= -->
<?php
// Project Details

$queryProject = "SELECT mandatory, field_name FROM location_asso_access
                 WHERE location_id = ? AND section_id = '8' ORDER BY order_id";

$resultsProject = $conn->prepare($queryProject);
$resultsProject->execute(array($locationId));

$numProjectRows = $resultsProject->rowCount();


if($numProjectRows > 0) {
?>
	<section class="vms-section" id="projectDetails">
		<div class="vms-section-head">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
			<span>Project Details</span>
		</div>
		<div class="vms-section-body">
			<div class="row">
            <?php
            $checkval1 = "";
						$k=0;
            while($row = $resultsProject->fetch()) {
				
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
							
						if($row['mandatory']=='y'){



							$checkval1 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');
							
							

							
						

						
							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php }else{

							$checkval1 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');
							
							
								

						

						
							
							jj=jj+1;
							</script>
							<?php }
						
			}
            ?>
			</div>
		</div>
	</section>
<?php
}
?>

<script>
$(document).ready(function () {

    var projectList = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('project_name'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,
        remote: {
            url: 'searchProjects.php?query=%QUERY',
            wildcard: '%QUERY'
        }
    });

    $('#project_name').typeahead({
        hint: false,
        highlight: true,
        minLength: 2,
        limit: 10
    }, {
        display: 'project_name',
        source: projectList
    });

    $('#project_name').on('typeahead:selected', function(evt, item) {
        $('#project_name').val(item.project_name);
        $('#project_id').val(item.project_id);
        $('#requesting_department').val(item.requesting_department);
        $('#project_area').val(item.project_area);

        $('#project_name').parent().addClass('has-value');
        $('#requesting_department').parent().addClass('has-value');
        $('#project_area').parent().addClass('has-value');
    });

});
</script>

	<?php if($userGroup != "AT"){ ?>
	<!-- ================= MEETING DETAILS ================= -->
	<section class="vms-section">
		<div class="vms-section-head">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14.8c2.4.6 4 2.3 4 5.2"/></svg>
			<span>Meeting Details</span>
		</div>
		<div class="vms-section-body">
			<div class="row">
			<?php
				echo $purpose;
				if($locationId==9999){
					echo $department;
				}
				echo $meetingselect;
			?>
			</div>
		</div>
	</section>
	<?php } ?>

	<!-- ================= APPOINTMENT SCHEDULE ================= -->
	<section class="vms-section">
		<div class="vms-section-head">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
			<span>Appointment Schedule</span>
		</div>
		<div class="vms-section-body">
			<div class="vms-sched-grid">

				<div class="vms-day-toggle">
					<label class="vms-radio"><input type="radio" name="singleday" id="singleday" <?php if($multiday!=1){ echo 'checked="checked"'; } ?> onclick="javascript:selectAppointmnetDay(this);" value="Y"/><span>Single Day</span></label>
					<label class="vms-radio"><input type="radio" id="multiday" name="multiday" <?php if($multiday==1){ echo 'checked="checked"'; } ?> onclick="javascript:selectAppointmnetDay(this);" value=""/><span>Multiple Days</span></label>
				</div>

				<div class="vms-date-group" id="appointmentSingleDay" <?php if($multiday==1){ echo 'style="display: none"'; } ?>>
					<div class="form-group floating-label textfield-box textfield-labels">
						<label>Appointment Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="startdate" id="startdate" class="form-control" value="<?php echo htmlspecialchars($appointment_dateV) ?>" >
					</div>
				</div>

				<div class="vms-date-group vms-date-group-2" id="appointmentMultiDay" <?php if($multiday!=1){ echo 'style="display: none"'; } ?>>
					<div class="form-group floating-label textfield-box textfield-labels">
						<label>From Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="startdateD" id="startDateDD" class="form-control" value="<?php echo htmlspecialchars($fromdate) ?>" >
					</div>
					<div class="form-group floating-label textfield-box textfield-labels">
						<label>To Date<b style ='color: red;' class='stared'>*</b></label>
						<input type="date" name="todate" id="todate" class="form-control" value="<?php echo htmlspecialchars($todate) ?>" >
					</div>
				</div>

				<?php if($userGroup != "AT"){ ?>
				<div class="vms-time-group form-group floating-label textfield-box textfield-labels">
					<label>In Time<b style ='color: red;' class='stared'>*</b></label>
					<input type="time" name="appointmentInTime" id="appointmentInTime" class="form-control" value="<?php echo htmlspecialchars($appointment_in_time) ?>" />
				</div>
				<div class="vms-time-group form-group floating-label textfield-box textfield-labels">
					<label>Out Time<b style ='color: red;' class='stared'>*</b></label>
					<input type="time" name="appointmentOutTime" id="appointmentOutTime" class="form-control" value="<?php echo htmlspecialchars($appointment_out_time) ?>" />
				</div>
				<?php
					if($locationId==56 || $locationId==64){
						echo $floorVisit;
					}
				} ?>
			</div>

			<?php if($locationId==56 || $locationId==64){ ?>
			<div class="vms-check" id="visPass">
				<input type='checkbox' id='passEmp' name='passEmp' onclick='check();' value= <?php echo $passEmp;?> />
				<label for="passEmp" id="passEmp1">I confirm that visitors will not perform any work on visitor pass.</label>
			</div>
			<?php } ?>
		</div>
	</section>

	<!-- ================= OTHER DETAILS (only if configured) ================= -->
				<?php
				$query1="select mandatory,field_name from location_asso_access where location_id=? and section_id='7' order by order_id";
						//$results = mysql_query($query1) or die(mysql_error());
						$results = $conn->prepare($query1);
						$results->execute(array($locationId));
						
//						$num_rows1 = mysql_num_rows($results);
						$num_rows1 = $results->rowCount();
						if($num_rows1>0){
				 ?>				 
	<section class="vms-section vms-other">
		<div class="vms-section-head">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>
			<span>Other Details</span>
		</div>
		<div class="vms-section-body">
			<div class='row'>
	<?php

									$laptop.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='laptopcheck' name='laptopcheck' checked='checked' onclick='check();'>-->
                    							<label>Laptop/Tab <b style ='color: red;' class='stared'>*</b></label>
                   										
                    							<input type='text' id='laptop' name='laptop' class='form-control srchbox' value='".$laptop1."'></>
		            							</div>";

									$pendrive.="
											<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='pendrivecheck' name='pendrivecheck' checked='checked' onclick='check();'>-->
                    							<label>Pen Drive <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='pendrive' name='pendrive' class='form-control srchbox' value='".$pendrive1."'></>
		            							</div>";

									$phonecam.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='phonecamcheck' name='phonecamcheck' checked='checked' onclick='check();'>-->
                    							<label>Phone with Camera <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='phonecam' name='phonecam' class='form-control srchbox' value='".$phonecam1."'></>
		            							</div>";

									$cd.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='cdcheck' name='cdcheck' checked='checked' onclick='check();'>-->
                    							<label>CD/DVD <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='cd' name='cd' class='form-control srchbox' value='".$cd1."'></>
		            							</div>";

								$others.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='otherscheck' name='otherscheck' checked='checked' onclick='check();'>-->
                    							<label>Other <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='others' name='others' class='form-control srchbox' value='".$others1."'></>
		            							</div>";

								$baggegetoke.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='baggegetcheck' name='baggegetcheck' checked='checked' onclick='check();'>-->
                    							<label>Baggage Token No <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='baggegetoke' name='baggegetoke' class='form-control srchbox' value='".$baggegetoken1."'></>
		            							</div>";

								$depositeta.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='depositetcheck' name='depositetcheck' checked='checked' onclick='check();'>-->
                    							<label>Visitor Belongings <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='depositeta' name='depositeta' class='form-control srchbox' value='".$depositetag1."'></>
		            							</div>";

									$tools.="<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='toolscheck' name='toolscheck' checked='checked' onclick='check();'>-->
                    							<label>Tools <b style ='color: red;' class='stared'>*</b></label>
                    							<input type='text' id='tools' name='tools' class='form-control srchbox' value='".$tools1."'></>
		            							</div>";

								
								while($row = $results->fetch())
//						while($row = mysql_fetch_array($results))
						{
							if($row['mandatory']=='y'){
								$field_name = ${$row['field_name']};
							}else{
								$field_name=str_replace("*","",${$row['field_name']});
							}


							echo $field_name;
							if($row['field_name']=='vehicle'){
								?>
								<script>
									document.getElementById("vehicle").value='<?php echo $vehicle1?>';
								</script>
								<?php
							}else if($row['field_name']=='laptop'){?>
								<script>
									document.getElementById("laptop").value='<?php echo $laptop1?>';
								</script>
								<?php
							}
							if($row['mandatory']=='y' && $row['field_name']!="coupond"){



							$checkval1 .= ",check".$k++;
							?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');

							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php }

						}

				?>
			</div>
		</div>
	</section>
	<?php }?>

					<?php if($locationId == 29) { ?>
<!-- 				<div id="aadharCard"  style="display: none "> -->
				<div id="aadharCard" style="display: none " 
				
				class='col-md-4 form-group floating-label textfield-box textfield-labels' >
                   	<label>Aadhar Number<b style ='color: red;' class='stared'>*</b></label>
    				<input type="text" name="aadharnumber"  id="aadharnumber" class="form-control" >
		       	</div>
		       	<script>
									document.getElementById("aadharnumber").value='<?php echo $aadhar_number?>';
								</script>
		       <!-- 	</div> -->
		       	<?php } ?>

	<!-- ================= ACTIONS ================= -->
	<div class="vms-actions">
		<p class="vms-note">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
			<span>Note: Visitor should carry valid Identity Proof and must be shown to pass section on demand.</span>
		</p>
		<div class="vms-actions-btns">
			<a class="vms-btn vms-btn-outline" href="appointment.php">Cancel</a>
			<button type="submit" onclick="javascript:enableall();" style="display:none" class="btn btn-danger">edit</button>
			<button type="button" id="check_in" onclick="return formSubmit();" class="btn btn-red vms-btn vms-btn-primary">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M12 14v4M10 16h4"/></svg>
				<span><?php echo $isEditMode ? 'Update Appointment' : 'Schedule Appointment'; ?></span>
			</button>
		</div>
	</div>

	</div><!-- /.vms-card -->

	<div class="sysform">
		<input type="hidden"  name="clientId" id="clientId" value=0 />
		<input type="hidden"  name="deptDATA" id="deptDATA" value=0 />
		<input type="hidden"  name="breakfast1" id="breakfast1" value=0 />
		<input type="hidden"  name="lunch1" id="lunch1" value=0 />
		<input type="hidden"  name="snacks1" id="snacks1" value=0 />
		<input type="hidden"  name="dinner1" id="dinner1" value=0 />
		<?php if($_REQUEST['copy1']!='copy'){?>
			<input type="hidden"  name="schedule_id" id="schedule_id"  value="<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>" />
		<?php }else{?>
			<input type="hidden"  name="schedule_id" value=0  />
		<?php }?>
		<input type="hidden"  name="barcode_number" value="<?php echo htmlspecialchars($barcode_number) ?>"  />
		<input type="hidden" id="uploadIg"  name="uploadIg" value="0"/>
		<input type="hidden" id="uploadImg"  name="uploadImg" value=0/>
		<input type="hidden" id="blacklist"  name="blacklist" value=0/>
		<input type="hidden"  name="laptopcheck1" id="laptopcheck1" value=0 />
		<input type="hidden"  name="pendrivecheck1" id="pendrivecheck1" value=0 />
		<input type="hidden"  name="cdcheck1" id="cdcheck1" value=0 />
		<input type="hidden"  name="phonecamcheck1" id="phonecamcheck1" value=0 />
		<input type="hidden"  name="otherscheck1" id="otherscheck1" value=0 />
		<input type="hidden"  name="toolscheck1" id="toolscheck1" value=0 />
		<input type="hidden"  name="baggegetcheck1" id="baggegetcheck1" value=0 />
		<input type="hidden"  name="depositetcheck1" id="depositetcheck1" value=0 />
		<input type="hidden"  name="aadharnumber1" id="aadharnumber1" value=0 />
	</div>

</form>
</div><!-- /.content-body -->
</div><!-- /.vms-appt -->

<!-- The original page closed these three wrappers opened in navigation.php
     (.content-wrapper, .app-content, .todaySectionBg) here; kept so footer.php lands in the same place. -->
</div>
</div>
</div>



<script>

<?php if($locationId==56 || $locationId==64 ){?>
var editShopFloor = '<?php echo $shopFloor?>';
if(editShopFloor != ''){
	document.getElementById("floorVisit").value = editShopFloor;
}else{
	document.getElementById("floorVisit").value ="***";
}

var passEmp = '<?php echo $passEmp?>';
if(passEmp == 1){
	document.getElementById("passEmp").checked = true;
}else{
	document.getElementById("passEmp").checked = false;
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


var appointment_dateV = '<?php echo htmlspecialchars($appointment_dateV) ?>';
var fromdateV = '<?php echo htmlspecialchars($fromdate) ?>';
var todateV = '<?php echo htmlspecialchars($todateV) ?>';
var userGroup = '<?php echo htmlspecialchars($userGroup) ?>';

if(appointment_dateV == "")
{ 
// var date = new Date();
var currentDate = date.getFullYear() + "-" + ('0' + (date.getMonth()+1)).slice(-2) + "-" +  ('0' + date.getDate()).slice(-2);
document.getElementById('startdate').value = currentDate;
}
if(fromdateV == "" && todateV == "")
{
// 	var date = new Date();
	var currentDate =  date.getFullYear() + "-" + ('0' + (date.getMonth()+1)).slice(-2) + "-" +  ('0' + date.getDate()).slice(-2);
	document.getElementById('startDateDD').value = currentDate;
	document.getElementById('todate').value = currentDate;
}	
	
var InTime = '<?php echo htmlspecialchars($appointment_in_time) ?>';
var OutTime = '<?php echo htmlspecialchars($appointment_out_time) ?>';

if(InTime == "" && OutTime == "")
	 { 
// 	 	var date = new Date();
	 	//alert(date);

		hh = date.getHours();
		mm = date.getMinutes();
		if (hh < 10){
			hh = '0'+hh.toString();
		}
		
		if (mm < 10){
			mm = '0'+mm.toString();
		}
	 	var currentTime = hh + ":" + mm;
	 	//alert(currentTime);
	 	document.getElementById('appointmentInTime').value = currentTime;
	 	document.getElementById('appointmentOutTime').value = currentTime;
	 }		
    
var tmRowLen=-1;

var tmRowArray=new Array();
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
		if("Regular"==vName[1]){
			visitorName.selectedIndex = i;
		}
		}
		else{
		if(editvisitor==vName[0]){
			visitorName.selectedIndex = i;
		}
		}
	}
	}
	visitortypeD();


function purpose(){
	var purpose = '<?php echo $visitorPurpose?>'.split('#');
	var editpurpose = '<?php echo $purpose_id?>';

	var purposeName = document.getElementById("purpose");
	var count =0;
	var tempCount=0;
	purposeName[0] = new Option("Select Purpose",0);
	for(var i=1;i<=(purpose.length-1);i++){
		var pName = purpose[i-1].split('@!');
		purposeName[i] = new Option(pName[1],pName[0]);
		if(editpurpose!="")
		{
			if(editpurpose==pName[0]){
				purposeName.selectedIndex = i;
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

	}
	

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


function department(){
	var department = '<?php echo $userdepartment?>'.split('#');
	var editdepartment = '<?php echo $dept_id?>';
	var departmentName = document.getElementById("department");
	var count =0;
	var tempCount=0;
	departmentName[0] = new Option("Select Department",0);
	for(var i=1;i<=(department.length-1);i++){
		var dName = department[i-1].split('@!');
		departmentName[i] = new Option(dName[1],dName[0]);
		if(editdepartment!="")
		{
			if(editdepartment==dName[0]){
				departmentName.selectedIndex = i;
			}
		}
		else
		{
			if(dName[1]=='Official')
			{
				departmentName.selectedIndex = i;
			}
		}
	}

	}

if(userGroup!="AT"){
		purpose();

	<?php if($locationId==9999){?>
		department();
		<?php }?>
	}

function preview(){
	var preview = '<?php echo htmlspecialchars( $_REQUEST['preview']) ?>';
	if(preview==1){
//		document.getElementById("captureiframe").style.display="block";
//		document.getElementById("edit").style.display="inline";
		document.getElementById("check_in").style.display="none";
		disableall();
	}
	else{
		//document.getElementById("edit").style.display="none";
	}

}
preview();


$(document).ready(function () {  
		
	$('#mobile').on('input', function () {
        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
        
    });

		$("#phoneC").on("input", function () {
			this.value = this.value.replace(/\D/g, '');
	        //this.value = this.value.replace(/[^0-9]/g, '');

	        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
	    });

// 	var date = new Date();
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

//     alert(month+'  '+maxMonth+'  '+day)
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

});




<?php if($multiday==1){?>
	selectAppointmnetDay("multiday")
<?php }?>
function selectAppointmnetDay(temp)
{

    
	
	if(temp.id=="singleday")
	{ 
		document.getElementById("multiday").checked = false;
		document.getElementById("multiday").value = 'N';
		document.getElementById("singleday").value = 'Y';
		document.getElementById("startDateDD").value = "";
		document.getElementById("todate").value = "";

		document.getElementById("appointmentSingleDay").style.display='';
		document.getElementById("appointmentMultiDay").style.display='none';
		if(document.getElementById("aadharCard")){ document.getElementById("aadharCard").style.display='none'; }
		if(appointment_dateV=="")
		{ 
			document.getElementById("startdate").value = currentDate;
			
		}

		startdate = new LiveValidation( 'startdate',{wait : 500,onlyOnSubmit:true});
		startdate.add( Validate.Presence );


	}
	else
	{
		var location_id = <?php echo $locationId; ?>

		document.getElementById("startdate").value = "";
		document.getElementById("singleday").checked = false;
		document.getElementById("multiday").value = 'Y';
		document.getElementById("singleday").value = 'N';
		document.getElementById("appointmentMultiDay").style.display='';
		document.getElementById("appointmentSingleDay").style.display='none';

		if(location_id ==29){
			
		document.getElementById("aadharCard").style.display='none';
		}

		if(fromdateV=="" && todateV=="")
		{
			document.getElementById("startDateDD").value = currentDate;
			document.getElementById("todate").value = currentDate;
		}

		if(document.getElementById("startDateDD").value=="undefined" && document.getElementById("todate").value=="undefined")
		{
			document.getElementById("startDateDD").value = "";
			document.getElementById("todate").value = "";
		}

		startDateDD = new LiveValidation( 'startDateDD',{wait : 500,onlyOnSubmit:true});
		startDateDD.add( Validate.Presence );

		todate = new LiveValidation( 'todate',{wait : 500,onlyOnSubmit:true});
		todate.add( Validate.Presence );


	}
}




function validateTime(){

		var departmentflg = true;
		var employeeflg = true;
		var flag = true;
		var checkRowFlag = false;
		var sameuser = true;
		var timeflag = true;
		var meetRoomflg = true;
		var DeptDATA=new Array();
		var clientnameV ="";
		var deptEmpData="";
		if(document.getElementById("clientnameV"))
		var clientnameV = document.getElementById("clientnameV").value;
		var purposeNameflg = true;
		var multiflag = true;

		if(clientnameV!="" ){
			document.getElementById("clientId").value=1;
		}


		if(userGroup != 'AT'){
	
		var inTime = document.getElementById("appointmentInTime").value;
		var outTime = document.getElementById("appointmentOutTime").value;
		var flag=true;
		var inTimeValue = inTime.split(":");
		var outTimeValue = outTime.split(":");

		if((inTimeValue[0]>24) || (inTimeValue[1]>59) || (inTimeValue[2]>59) || ((inTimeValue[0] == 24) && ((inTimeValue[1]>00) || (inTimeValue[2]>00))))
		{
			alert("In Time Not Proper")
			timeflag=false;
		}
		if((outTimeValue[0]>24) || (outTimeValue[1]>59) || (outTimeValue[2]>59) || ((outTimeValue[0] == 24) && ((outTimeValue[1]>00) || (outTimeValue[2]>00))))
		{
		    alert("Out Time Not Proper")
			timeflag=false;
		}
		else
		{
		var inTimeV = new Date("1/1/2007 " + inTime);
		var outTimeV = new Date("1/1/2007 " + outTime);
		difference_in_milliseconds = outTimeV - inTimeV;
		if(difference_in_milliseconds<0){
			alert("Out time is before In time!");
			timeflag= false;
		}
		}
		flag = timeflag
		}



		if(checkRowFlag){
			addDeptRow();
			return false;
		}
		
		return flag;

}


validate();

function validate(){
//alert("ggg");
	<?php
	if($userGroup == "AT"){
	    if(strlen($schedule_id) > 0){?>

		editData();

	<?php } else{?>
		addDeptRow();
	<?php }}?>

	<?php if($multiday==1){?>
		document.getElementById("multiday").value = 'Y';
		document.getElementById("singleday").value = 'N';
	<?php }else{?>
		document.getElementById("multiday").value = 'N';
		document.getElementById("singleday").value = 'Y';
	<?php }?>


	firstname = new LiveValidation( 'firstname',{wait : 500});
	firstname.add( Validate.Presence );
	firstname.add(Validate.Format, {pattern: /^[a-zA-Z]+$/,failureMessage: "Special characters and Numbers are Not allowed"});

	visitortype =  new LiveValidation( 'visitortype',{wait : 500});
	visitortype.add( Validate.Exclusion, { within: [ '0' ], partialMatch: false, failureMessage: "Please Select Visitor Type" } );

	
	host_no = new LiveValidation( 'host_no',{wait : 500});
	host_no.add( Validate.Presence );
	host_no.add(Validate.Length, { minimum: 10, maximum : 10	,tooShortMessage  : "Must Be Number " ,tooLongMessage :"please enter 10 digits"});
	host_no.add(Validate.Numericality, { onlyInteger: true, notAnIntegerMessage: "Not Valid" });

	if (document.getElementById("multiday").checked == false){
	startdate = new LiveValidation( 'startdate',{wait : 500,onlyOnSubmit:true});
	startdate.add( Validate.Presence );
	}

	if(userGroup != "AT"){
		purpose =  new LiveValidation( 'purpose',{wait : 500});
		purpose.add( Validate.Exclusion, { within: [ '0' ], partialMatch: false , failureMessage: "Please Select Purpose" } );
	
		
		appointmentInTime= new LiveValidation( 'appointmentInTime',{wait : 500,onlyOnSubmit:true});
		appointmentInTime.add( Validate.Presence );


 <?php if($locationId==9999){?>
		department =  new LiveValidation( 'department',{wait : 500});
		department.add( Validate.Exclusion, { within: [ '0' ], partialMatch: false , failureMessage: "Please Select Department" } );
		<?php }?>

		appointmentOutTime= new LiveValidation( 'appointmentOutTime',{wait : 500,onlyOnSubmit:true});
		appointmentOutTime.add( Validate.Presence );

		}

}



function check(){
    var passemp = document.getElementById('passEmp');
    if(passemp.checked == true){
    	document.getElementById('passEmp').value="1";
    }else{
    	document.getElementById('passEmp').value="0";
    }
}


function formSubmit(){


 if(clientnameV!="" ){
			document.getElementById("clientId").value=1;
		}

	

	//alert("meetRoom => "+ $('#meetRoom').find(":selected").text()+" ---- "+$("#meetRoom option").each(function(){$(this).attr('selected', true)}));
	if(userGroup != "AT"){
	
	 <?php if($locationId==9999){?>
	 
	 	if(document.getElementById("singleday").checked){
					var areAllValid = LiveValidation.massValidate( [ startdate, department,appointmentInTime,appointmentOutTime,purpose,visitortype,host_no<?php echo $checkval1?>] );
					
				}
				else{
					var areAllValid = LiveValidation.massValidate( [  startDateDD,department,todate,appointmentInTime,appointmentOutTime,purpose,visitortype,host_no<?php echo $checkval1?>] );
		}
	 <?php }else{?>
	 	if(document.getElementById("singleday").checked){
	 			var areAllValid = LiveValidation.massValidate( [ startdate,appointmentInTime,appointmentOutTime,purpose,visitortype,host_no<?php echo $checkval1?>] );
	 		} else{

            <?php if($locationId==29){?>
	 			var areAllValid = LiveValidation.massValidate( [ startDateDD,todate,appointmentInTime,appointmentOutTime,purpose,visitortype,host_no<?php echo $checkval1?>] );
	 			<?php }else {?>
	 			var areAllValid = LiveValidation.massValidate( [ startDateDD,todate,appointmentInTime,appointmentOutTime,purpose,visitortype,host_no<?php echo $checkval1?>] );
	 			<?php }?>
		}
	 <?php }?>

	}else{
		if(document.getElementById("singleday").checked){
			var areAllValid = LiveValidation.massValidate( [ startdate, visitortype,host_no<?php echo $checkval1?>] );
		}
		else{
			var areAllValid = LiveValidation.massValidate( [  startDateDD,todate,visitortype,host_no<?php echo $checkval1?>] );
		}

	}


<?php if($locationId==56 || $locationId==64 ){?>
floorVisitConf();
<?php }?>
selectMeetroom();
	if(areAllValid && multiselectvalidation && shopfloorvalidation){
	if(validateTime()){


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
    				url: 'clientCounthost.php',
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
		
		if(document.getElementById('xemp'))
		{
			if (document.getElementById('xemp').checked==false){
				YAHOO.example.container.simpledialog1.show();
			}else{
			  document.addappointmentschedulehost.submit();
				 $("#check_in").attr("disabled", true);
			}
		}else{

			<?php if($locationId==56 || $locationId==64){ ?>
				if(document.getElementById('passEmp').checked == true){
					document.addappointmentschedulehost.submit();
					$("#check_in").attr("disabled", true);
				}else{
					alert("Please, Confirm that visitor will not perform any work on visitor pass.");
				}
			<?php }else{ ?>
				document.addappointmentschedulehost.submit();
				$("#check_in").attr("disabled", true);
			<?php } ?>

		}
	return true;
		
	}

	
	}else
	{
		return false;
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

function init5() {

	// Define various event handlers for Dialog
	var handleYes = function() {
	<?php if($locationId==36){?>
		if(confirm("I declare that the above mentioned details are true and filled correctly")){
			document.addappointmentschedulehost.submit();
			 $("#check_in").attr("disabled", true);
			}
	<?php }else{?>
			document.addappointmentschedulehost.submit();
			 $("#check_in").attr("disabled", true);
	<?php }?>
		this.hide();
	};
	var handleNo = function() {
			if(document.getElementById('xemp'))
			{
				document.getElementById('xemp').checked=true;
			}
			check();
			document.addappointmentschedulehost.submit();
			 $("#check_in").attr("disabled", true);
		this.hide();
	};

	// Instantiate the Dialog
	
}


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

multiselectvalidation = true;

function selectMeetroom()
						{
						
							var selectedVals  = 0;
							var select= document.getElementById('meetRoom');
							var len=select.length;
							for (var i=0; i<len; i++)
							{
								if(select.options[i].selected){
									selectedVals++;
								}
							}
							if('Validate.Presence' == "Validate.Presence"){
								
									if(selectedVals>0){ 
									multiselectvalidation = true;
									document.getElementById('meetRoom').style.backgroundColor = '#FFFFFF';
									
									
								}else{
									multiselectvalidation = false;
									document.getElementById('meetRoom').style.backgroundColor = '#cc0000';
									alert("Please Select Meeting Room");
									
								}
							}
						}




function fillDept(rowId,deptuser,purposeedit,meetRoom){

	var department = '<?php echo $userdepartment?>'.split('#');
	var purpose = '<?php echo $visitorPurpose?>'.split('#');
	//var meetroomData = '<?php echo $meetingroom?>'.split('#');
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


}

	if(userGroup == "AT"){
		hello(0);
	}


	function tmRemove(iLen){
		var oTBody0 = document.getElementById("oTBody0");
		var id = document.getElementById("oRowtm"+iLen).rowIndex;
		oTBody0.deleteRow(id-1);
		tmRowArray[iLen]=-1;

	}

	function editData(){
		var editDept='<?php echo $editDept?>'.split("#");
		for(var i=0;i<(editDept.length-1);i++){
		editDeptRow(editDept[i]);
		
	}
	}

function editData(){
		var editDept='<?php echo $editDept?>'.split("#");
		for(var i=0;i<(editDept.length-1);i++){
		editDeptRow(editDept[i]);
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

<?php if(count((array)$value)>0){
						for($ii=0;$ii<count((array)$value);$ii++){?>
						<?php if($userGroup=="AT" ){?>
							document.getElementById("meetRoom<?php echo $ii?>").value = <?php echo $value[$ii]?>;
						<?php }else{?>
							document.getElementById("meetR_<?php echo $value[$ii]?>").selected = true;
							<?php }?>
					<?php }}else{ if($defaultMeetingR!=""){?>
						if(document.getElementById("meetR_<?php echo $defaultMeetingR?>")){
					      document.getElementById("meetR_<?php echo $defaultMeetingR?>").selected = true;
						}
				    <?php }}?>



// Reinitialize Select2 for all select elements after DOM is ready
$(document).ready(function() {
	// Debug logging
	console.log('Document ready, initializing Select2');
	console.log('jQuery version:', $.fn.jquery);
	console.log('Select2 available:', typeof $.fn.select2);
	console.log('Number of select2 elements:', $('.select2').length);
	
	// Initialize Select2 for all elements with select2 class
	try {
		$('.select2').select2({
			dropdownAutoWidth: true,
			width: '100%',
			allowClear: true
		});
		console.log('All Select2 elements initialized successfully');
	} catch(e) {
		console.error('Error initializing Select2:', e);
	}
	
	// Special handling for multi-select meeting room dropdown
	try {
		if ($('#meetRoom').length) {
			$('#meetRoom').select2({
				dropdownAutoWidth: true,
				width: '100%',
				placeholder: 'Select Meeting Room',
				allowClear: true
			});
			console.log('Meeting room dropdown initialized');
		}
	} catch(e) {
		console.error('Error initializing meeting room:', e);
	}
});

</script>




