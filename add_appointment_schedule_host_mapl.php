<?php
/*
 * Created on May 4, 2015
 *
 * To change the template for this generated file go to
 * Window - Preferences - PHPeclipse - PHP - Code Templates
 */
session_start();
include ("header.php");
include ("navigation.php");

$fN_id = "13";
require_once ('connectPDO.php');
require_once ("class.inputfilter_clean.php");
include_once ("AES.class.php");
$aes = new AES($_SESSION['ekey']);

//  echo "<pre>";
//  print_r($_SESSION);
//  echo "</pre>";die;
$myFilter = new InputFilter();
$_REQUEST = $myFilter->process($_REQUEST);

$preview = $_REQUEST['preview'];
$editpage = $_REQUEST["editpage"];
$schedule_id = $aes->decrypt($_REQUEST['schedule_id']);
$locationId = $aes->decrypt($_SESSION['location_id']);
$editDept = "";

$countryK = " select country_id,country_name,isitar from country where deleted = 0";
$resultK = $conn->prepare($countryK);
$resultK->execute();

$countryQ = " select country_id,country_name,isitar from country where deleted = 0";
$result = $conn->prepare($countryQ);
$result->execute();

// $results = mysql_query($countryQ) or die(mysql_error());
$country = "";
while ($row = $result->fetch()) {
    
    $country = $row['country_id'] . "@!" . $row['country_name'] . "@!" . $row['isitar'] . "#" . $country;
}

$assistCon = "";
if ($_SESSION['userGroupCode'] != "AT") {
    $assistCon = " and  tmi.host_id = " . $aes->decrypt($_SESSION['userId']) . " ";
}
if (strlen($_REQUEST["schedule_id"]) > 0) {
    
    $query = " select distinct(ass.schedule_id), ass.contact_id, ass.client_id, date_format(ass.appointment_date,'%Y-%m-%d') appointment_date, time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,
			 ass.appointment_note, ass.updated_time, ass.updated_by, ass.appointment_deleted, ass.host_id,
			 ass.from_date, date_format(ass.to_date,'%Y-%m-%d') to_date, ass.barcode_number, ass.actual_in_time, ass.actual_out_time, ass.image, ass.location_id,ass.multiday,
			 cc.contact_id, cc.client_id, cc.first_name, cc.last_name, cc.email, cc.phone,
	         cc.address1, cc.address2, cc.city, cc.state, cc.zip, cc.country, cc.job_title,
	         cc.contact_deleted, cc.updated_by, cc.updated_time, cc.blacklist, cc.reason_blacklist, cc.middle_name,cs.client_id,
	         cs.client_name, cs.contact_name, cs.email emailC, cs.phone phoneC, cs.updated_by, cs.client_deleted, cs.city cityC, cs.state stateC,
	         cs.country countryC, cs.zipcode zipcodeC, cs.address1 address1C, cs.address2 address2C, cs.update_timestamp, cs.middle_name,
	         cc.middle_name,cc.mobile,cc.fax,cs.website,cs.fax faxC,
         	 cc.upload_photo_loc,tmi.purpose_id,ass.visitor_type_id,
         	 vlio.breakfast, vlio.lunch, vlio.snacks, vlio.dinner, vlio.laptop,vlio.laptopcheck,vlio.phonecam,vlio.phonecamcheck,vlio.pendrive,vlio.pendrivecheck, vlio.tools,vlio.toolscheck,vlio.cd,vlio.cdcheck,vlio.others,vlio.otherscheck,tmi.meeting_room,ass.ex_visitor,cc.country_of_origin,cc.passport,cc.earlier_visited
			 from appointment_schedule ass
		     join client_contacts cc on (cc.contact_id = ass.contact_id)
		     left outer join clients cs on (ass.client_id = cs.client_id)
		     join to_meet_info tmi on (tmi.appointment_id = ass.schedule_id and tmi.deleted=0)
		     left outer join visitor_location_inout vlio on (vlio.schedule_id = ass.schedule_id and vli.deleted=0 ))
		     where  ass.schedule_id=?  " . $assistCon . " ";
    
    // echo "----------".$query."===";
    // $results = mysql_query($query) or die(mysql_error());
    $result1 = $conn->prepare($query);
    $result1->execute(array($schedule_id));
    
    $data = "";
    if ($row = $result->fetch()) {
        $client_id = $row['client_id'];
        
        $appointment_dateV = $row['appointment_date'];
        $appointment_in_time = $row['to_meet_in_time'];
        $appointment_out_time = $row['to_meet_out_time'];
        $appointmentNote = $row['appointment_note'];
        $barcode_number = $row['barcode_number'];
        $uploadedphoto = $row['upload_photo_loc'];
        $ex_visitor = $row['ex_visitor'];
        // Client Data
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
        
        if ($_REQUEST['copy1'] != 'copy') {
            // User Data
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
            $earlier_visited = $row['earlier_visited'];
            $vistor_type = $row['visitor_type_id'];
        }
        $electronics = $row['electronics'];
        $vehicle = $row['vehicle'];
        $lunch = $row['lunch'];
        $snacks = $row['snacks'];
        $dinner = $row['dinner'];
        $breakfast = $row['breakfast'];
        $multiday = $row['multiday'];
        $purpose_id = $row['purpose_id'];
        $editmeetroom = $row['meeting_room'];
        
        $laptop1 = $row['laptop'];
        $laptopcheck = $row['laptopcheck'];
        $phonecam1 = $row['phonecam'];
        $phonecamcheck = $row['phonecamcheck'];
        $pendrive1 = $row['pendrive'];
        $pendrivecheck = $row['pendrivecheck'];
        $cd1 = $row['cd'];
        $cdcheck = $row['cdcheck'];
        $others1 = $row['others'];
        $otherscheck = $row['otherscheck'];
        $tools1 = $row['tools'];
        $toolscheck = $row['toolscheck'];
        
        if ($row['multiday'] == 1) {
            $todate = $row['to_date'];
            $fromdate = $row['appointment_date'];
        }
    }
    
    $queryDept = "  select u.user_id,concat(first_name,' ',last_name,' ','(',d.dept_name,')') name,d.dept_id,d.dept_name,tmi.purpose_id,u.email,u.phone,
  			time_format(tmi.to_meet_in_time,'%H:%i') to_meet_in_time,time_format(tmi.to_meet_out_time,'%H:%i') to_meet_out_time,tmi.meeting_room
  			from to_meet_info tmi
		    join department d on (d.dept_id = tmi.department_id)
		    join users u on (u.user_id = tmi.host_id)
		    where tmi.appointment_id = ? and tmi.deleted=0";
    // echo $queryDept;
    // $results = mysql_query($queryDept) or die(mysql_error());
    
    $result = $conn->prepare($queryDept);
    $result->execute(array($schedule_id));
    while ($row = $result->fetch()) {
        $editDept = $row['dept_id'] . "@!" . $row['dept_name'] . "@!" . $row['user_id'] . "@!" . $row['name'] . "@!" . $row['purpose_id'] . "@!" . $row['email'] . "@!" . $row['phone'] . "@!" . $row['to_meet_in_time'] . "@!" . $row['to_meet_out_time'] . "@!" . $row['meeting_room'] . "#" . $editDept;
    }
}

$meetingquery = " select mr.meeting_room_id,mr.meeting_room_name from meeting_room mr where meeting_room_deleted=0 and location_id=?";
// echo $meetingquery;die;
// $results = mysql_query($meetingquery) or die(mysql_error());
$result = $conn->prepare($meetingquery);
$result->execute(array($locationId));
$meetingroom = "";
while ($row = $result->fetch()) {
    $meetingroom = $row['meeting_room_id'] . "@!" . $row['meeting_room_name'] . "#" . $meetingroom;
}

$query = " select vp.purpose_id,vp.purpose_name from visitor_purpose vp where purpose_deleted=0 and location_id=?";

// $results = mysql_query($query) or die(mysql_error());

$result = $conn->prepare($query);
$result->execute(array($locationId));

$visitorPurpose = "";
while ($row = $result->fetch()) {
    $visitorPurpose = $row['purpose_id'] . "@!" . $row['purpose_name'] . "#" . $visitorPurpose;
}
$query = " select vt.visitor_type_id,vt.visitor_type_name from visitor_type vt where vt.vtype_deleted = 0 and location_id=?";

// $results = mysql_query($query) or die(mysql_error());
$result = $conn->prepare($query);
$result->execute(array($locationId));
$visitorType = "";
while ($row = $result->fetch()) {
    $visitorType = $row['visitor_type_id'] . "@!" . $row['visitor_type_name'] . "#" . $visitorType;
}

$address1 = "<div class='col-lg-4 col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Address 1</label>
				<input type='text' name='address1' id='address1' class='form-control srchbox' value='$address11'/>
		   </div>";

// $ttemp = explode("</td>",$countries);
// echo $ttemp[1];
$countryofOrigin = "<div class='col-md-3 form-group floating-label textfield-box textfield-labels'>
                         <label >Country Of Origin</label>
							        <select id='countryofOrigin' name='countryofOrigin' class='form-control select2'>
										<option value='Afghanistan'>Afghanistan</option>
										<option value='�land Islands'>�land Islands</option>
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

$passport = " <div class='col-md-3 form-group floating-label textfield-box textfield-labels'>
                <label >Password</label>
					<input type='text' name='passport' id='passport' class='form-control srchbox' value='$passport1'/>
		           </div>";

// echo $clientname."---yyyyy----";
$clientnameV = "<td><b style ='color: red;' class='stared'>*</b><b>Company&nbsp;Name:</b></td>
				<td valign='bottom' ><div id='myAutoComplete'><input type='text' name='clientnameV' id='clientnameV' class='srchbox' onchange='refreshClient();' value='$clientnameV1'/>
				<div id='myContainer'></div></div><input type='hidden' id='clientname' name='clientname' value='$clientname'></td><td><img alt='Add'  hspace='8' style='cursor: pointer; display:inline;' src='images/add_small_01.png'
								onclick='javascript:YAHOO.com.thecodecentral.searchClient.show();'>
				</td>";

$firstname = "<td align=left width=100 ><b style ='color: red;' class='stared'>*</b><b>First&nbsp;Name:</b></td>
             <td align=left>
					<input type='text' name='firstname' id='firstname' class='srchbox' value='$firstname1'/>
			</td>";

$lastname = "<td align=left ><b style ='color: red;' class='stared'>*</b><b>Last&nbsp;Name:</b></td>
                    <td align=left>
		                <input type='text' name='lastname' id='lastname'  class='srchbox' value='$lastname1'/>
		           </td>";

$vehicle = "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                    <label>Vehicle</label>
                    <input type='text' id='vehicle' name='vehicle' class='form-control srchbox' value='" . $vehicle . "'></>
		           </div>";

$visitortype = "<div class='row'>
				<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
                 <label><b style ='color: red;' class='stared'>*</b>Visitor Type</label>
                 <select id='visitortype' name='visitortype' class='form-control select2'>
                    <option value='0'>Select Visitor Type</option>
                 </select>
		         </div>";

$purpose = "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
               <label><b style ='color: red;' class='stared'>*</b>Reason for Visit</label>
               <select id='purpose' name='purpose' class='form-control select2'> <option value='***'>Select Purpose</option></select>
		       </div>";

$meetingselect = " <div class='row'>
			<div class='col-md-3 form-group floating-label textfield-box textfield-labels'>
    				<label>Area To Be Visited <b style='color: red;' class='stared'>*</b></label>
					<select name='meetRoom' id='meetRoom' class='form-control select2'><option value='***'>Area To Be Visited</option></select>
    				</div></div>";

$tomeetinfo = '<tr id="to_meet_data">
				 	<td  align="left" ><FIELDSET>
					<LEGEND>&nbsp;&nbsp;&nbsp;To Meet Info&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										&nbsp;&nbsp;<a href="javascript:addDeptRow();"
										onmouseover="over(\'addSchl\',\'add2over.gif\')"
										onmouseout="over(\'addSchl\',\'add2over.gif\')"><img alt="Add"  style="cursor: pointer; display:inline;"
										border="0" src="images/add2.gif" id="addSchl"></a></LEGEND>
    
					<table width="100%" align="center" cellspacing="1" cellpadding="5"	border="0" bgcolor="#999">
						<tr class="silverhead">
							<td align="center" width="30%">Employee</td>
							<td align="center">Department</td>
							<td align="center"  >Purpose&nbsp;Name</td>
							<td align="center"  id="meetroomL">Meeting&nbsp;Room</td>
							<td align="center">Appointment&nbsp;Time&nbsp;</td>
							<td align="center" width="2%">Delete</td>
						</tr>
						<TBODY ID="oTBody0" class="filterbg" align="center"></TBODY>
					</table></fieldset>
				</td></tr>';

$visitorInfo = '<div class="row">
                        <div class="col-md-2"">
                        	<LEGEND>Visitor Info</LEGEND>
                        </div>
    
                        <div class="col-md-3 mt-2 card-header">
						      <button type="button" onclick="javascript:addvisitor();" class="btn btn-red" id="addSchl"><img src="images/add-box-fill@3x.png" width="20px">&nbsp;ADD</button>
                        </div>
                    </div>
                <div id="oTBodyVisitorsInfo"></div>';

$userGroup = $_SESSION['userGroupCode'];

?>

<title>Appointment Scheduler</title>
<?php
$bcpath = "home/masters/appointment/addappointmentschedulehostmapl";
?>
<script>


$(document).ready(function tmRemove(iLen){

	$(document).on('click', '#delete', function () {
   	$(this).closest('.Main').remove();
					});
});
</script>

<link rel="stylesheet" href="styles/jquery-ui-1.8.13.custom.css"
	type="text/css" />
<link rel="stylesheet" href="styles/jquery-ui-timepicker.css?v=0.2.2"
	type="text/css" />

<script type="text/javascript" src="scripts/json2.js"></script>
<script type="text/javascript" src="scripts/jquery-1.5.1.min.js"></script>
<script type="text/javascript" src="scripts/jquery.ui.core.js"></script>
<script type="text/javascript"
	src="scripts/jquery.ui.timepicker.js?v=0.2.2"></script>


<div id="searchClient" align="center" style="display: none;">
	<div class="hd" style="padding: 2px;">
		<center>Select Client</center>
	</div>
	<div class="bd" style="padding: 0px;"></div>
</div>
<div id="searchcontactperson" align="center" style="display: none;">
	<div class="hd" style="padding: 2px;">
		<center>Select Contact Person</center>
	</div>
	<div class="bd" style="padding: 0px;"></div>
</div>

<div class="sysform">
	<form name="addappointmentschedulehostmapl"
		action="insertappointmentschedulehostmapl.php" method="post"
		return="false">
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


			<div class="card-border">
				<div class="card-body card-body-add">
				<div class="card-header">
		
				<legend class="leftmargin">Appointment Scheduler</legend>
			</div>
				<?php
    echo $visitortype;
    ?>
    	        
    	        <?php
            echo $purpose;
            ?>
    	        
				</div>

			</div>
		</div>


		
			<div class="card-border">
				<div class="card-body card-body-add">
				<?php
    echo $visitorInfo;
    ?>
     		</div>
			</div>
		
			<div class="card-border">
				<div class="card-body card-body-add">
					<div class="card-header">
				<legend class="leftmargin">Appointment Schedule</legend>
			</div>
						
					<?php if($multiday==1){?>
						<div class="row">
						<div class="col-md-6 form-group">
							<input type="radio" name="singleday" id="singleday"
								onclick="javascript:selectAppointmnetDay(this);" value="Y" /><label>&nbsp;Single
								Day&nbsp;&nbsp;</label> <input type="radio" id="multiday"
								name="multiday" checked="checked"
								onclick="javascript:selectAppointmnetDay(this);" value="" /><label>&nbsp;Multiple
								Days</label>
						</div>
					</div>


					<div class="row" id="appointmentSingleDay" style="display: none">
						<div
							class="col-md-3 form-group floating-label textfield-box textfield-labels">
							<label><b style='color: red;' class='stared'>*</b>Appointment
								Date</label> <input type="date" name="startdate" id="startdate"
								class="form-control" value="<?php echo htmlspecialchars($appointment_dateV) ?>">
						</div>
					</div>

					<div class="row " id="appointmentMultiDay">
						<div class="col">
							<div class="row">


								<div
									class="col-md-3 form-group floating-label textfield-box textfield-labels">
									<label><b style='color: red;' class='stared'>*</b>From Date</label>
									<input type="date" name="startdateD" id="startDateDD"
										class="form-control" value="<?php echo htmlspecialchars($fromdate) ?>">
								</div>

								<div
									class="col-md-3 form-group floating-label textfield-box textfield-labels">
									<label><b style='color: red;' class='stared'>*</b>To Date</label>
									<input type="date" name="todate" id="todate"
										class="form-control" value="<?php echo htmlspecialchars($todate) ?>">
								</div>
							</div>
						</div>
					</div>
						
						<?php }else{ ?>
							
						<div class="row">
						<div class="col-md-6 form-group">
							<input type="radio" name="singleday" id="singleday"
								checked="checked"
								onclick="javascript:selectAppointmnetDay(this);" value="Y" /><label>&nbsp;Single
								Day&nbsp;&nbsp;</label> <input type="radio" id="multiday"
								name="multiday" onclick="javascript:selectAppointmnetDay(this);"
								value="" /><label>&nbsp;Multiple Days</label>
						</div>
					</div>

					<div class="row" id="appointmentSingleDay">
						<div
							class="col-md-3 form-group floating-label textfield-box textfield-labels">
							<label>Appointment
								Date <b style='color: red;' class='stared'>*</b></label> <input type="date" name="startdate" id="startdate"
								class="form-control" value="<?php echo htmlspecialchars($appointment_dateV) ?>">
						</div>
					</div>

					<div class="row " id="appointmentMultiDay" style="display: none">
						<div class="col">
							<div class="row">


								<div
									class="col-md-3 form-group floating-label textfield-box textfield-labels">
									<label>From Date <b style='color: red;' class='stared'>*</b></label>
									<input type="date" name="startdateD" id="startDateDD"
										class="form-control" value="<?php echo htmlspecialchars($fromdate) ?>">
								</div>

								<div
									class="col-md-3 form-group floating-label textfield-box textfield-labels">
									<label>To Date <b style='color: red;' class='stared'>*</b></label>
									<input type="date" name="todate" id="todate"
										class="form-control" value="<?php echo htmlspecialchars($todate) ?>">
								</div>
							</div>
						</div>
					</div>
						

							<?php } ?>

					<?php if($userGroup != "AT"){?>
						
			    	
			    	<div class="col form-group">
						<label>Appointment Time</label>
					</div>
					<div class="row">
						<div
							class="col-md-3 form-group floating-label textfield-box textfield-labels">
							<label>FROM <b style='color: red;' class='stared'>*</b></label> <input
								type="time" name="appointmentInTime" id="appointmentInTime"
								class="form-control" value="<?php echo htmlspecialchars($appointment_in_time) ?>" />
						</div>
						<div
							class="col-md-3 form-group floating-label textfield-box textfield-labels">
							<label>TO <b style='color: red;' class='stared'>*</b></label> <input
								type="time" class="form-control" name="appointmentOutTime"
								id="appointmentOutTime"
								value="<?php echo htmlspecialchars($appointment_out_time) ?>" />
						</div>
					</div>

					<div>
					
			    	<?php
    
}
    echo $meetingselect;
    
    ?>

			    	</div>
			    	
				<?php
    
$query1 = "select mandatory,field_name from location_asso_access where location_id=? and section_id='7' order by order_id";
    // echo($query1);
    // $results = mysql_query($query1) or die(mysql_error());
    $results = $conn->prepare($query1);
    $results->execute(array($locationId));
    $num_rows = $results->rowCount();
    if ($num_rows > 0) {
        ?>
				
				</div>
				</div>
		



		
			<div class="card-border">
			<div class="card-body card-body-add">
				<div class="card-header">
					<legend class="leftmargin">Other Details</LEGEND>
					</div>
		
		<?php 
// echo($_SESSION['location_id']);
        if ($_SESSION['location_id'] == 26) {
            ?>
		    
		    	<div class="row">

						<div class="col-md-4">
							<label class="text-dark">RFID Number:</label>
						</div>
		    		
			   				 <?php
            
if ($preview == 1 && $editpage == 0) {
                ?>
								
								
								<div class="row">
							<div class="col-md-4">
								<input type="text" class="form-control" id="txtBox"
									name="txtBox" value=<?php echo $rfid_no1 ?>> <input
									type="checkbox" id="rfidcheck" checked='checked'
									onclick="EnableDisableRFIDdropdown(this)" /> <label
									class="text-dark"> Click here to select RFID manually</label>
							</div>

							<div class="col-md-4">
								<select id='rfid_no' name='rfid_no' class='form-control select2'
									onchange='disabletxtBox(this)'>
									<option value="***">Select RFID</option>
											<?php echo "< option value='$rfid_no1'>$rfid_no1</option>"?>	
										
							
							</div>
							</select>
							<script>
									<?php if($rfid_no1!=""){?>document.getElementById("rfid_no").value='<?php echo $rfid_no1?>';<?php }?>
									</script>
							<input type="hidden" name="rf_id" id="rf_id" value="">
			   
								<?php
            
} 
            else if ($rfidcheck == 1) {
                ?>
						<input type="text" class="form-control" id="txtBox" name="txtBox"
								value=<?php echo $rfid_no1 ?>> <input type="checkbox"
								class="form-control" id="rfidcheck" checked='checked'
								onclick="EnableDisableRFIDdropdown(this)" /> Click here to
							select RFID manually <select id='rfid_no' name='rfid_no'
								class='srchbox' onchange='disabletxtBox(this)'>
								<option value="***">Select RFID</option>
										<?php for($i=0;$i<sizeof($rfidArray);$i++){?>
										<option value="<?php echo $rfidArray[$i]['rfid_no']?>"
									id="<?php echo $rfidArray[$i]['rf_id'] ?>"><?php echo $rfidArray[$i]['rfid_no'] ?></option>
										<?php } ?>	
									</select>
							<script>
									<?php if($rfid_no1!=""){?>document.getElementById("rfid_no").value='<?php echo $rfid_no1?>';<?php } ?>
									</script>
							<input type="hidden" name="rf_id" id="rf_id" value="">
							
							<?php
            
} 
            else {
                ?>
								<div class="col-md-4 input-effect">
								<input type="text" class="form-control" id="txtBox"
									name="txtBox" value=<?php echo $rfid_no1 ?>>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<input type="checkbox" id="rfidcheck"
									onclick="EnableDisableRFIDdropdown(this)" /> <label
									class="text-dark"> Click here to select RFID manually</label>
							</div>

							<div class="col-md-4">
								<select id='rfid_no' name='rfid_no' class='form-control select2'
									style='display: none;' onchange='disabletxtBox(this)'>
									<option value="***">Select RFID</option> selected="selected"
									value="0">Select element
									</option>
										<?php for($i=0;$i<sizeof($rfidArray);$i++){?>
										<option value="<?php echo $rfidArray[$i]['rfid_no']?>"
										id="<?php echo $rfidArray[$i]['rf_id'] ?>"><?php echo $rfidArray[$i]['rfid_no'] ?></option>
										<?php } ?>	
									</select>
								<script>
									<?php if($rfid_no1!=""){?>document.getElementById("rfid_no").value='<?php echo $rfid_no1?>' style='display:none;';<?php } ?>
									</script>
							</div>
						</div>
						<input type="hidden" name="rf_id" id="rf_id" value="">
			    
				<?php }?>
				<?php }?>
				
		    		
				<div class='row'>
				<?php
        
        
        $laptop .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='laptopcheck' name='laptopcheck' checked='checked' onclick='check();'>-->
                    							<label>Laptop/Tab</label>
                   									
                    							<input type='text' id='laptop' name='laptop' class='form-control srchbox' value='" . $laptop1 . "'></>
		            							</div>";
        
        $pendrive .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='pendrivecheck' name='pendrivecheck' checked='checked' onclick='check();'>-->
                    							<label>Pen Drive</label>
                    							<input type='text' id='pendrive' name='pendrive' class='form-control srchbox' value='" . $pendrive1 . "'></>
		            							</div>";
        
        $phonecam .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='phonecamcheck' name='phonecamcheck' checked='checked' onclick='check();'>-->
                    							<label>Phone with Camera</label>
                    							<input type='text' id='phonecam' name='phonecam' class='form-control srchbox' value='" . $phonecam1 . "'></>
		            							</div>";
        
        $cd .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='cdcheck' name='cdcheck' checked='checked' onclick='check();'>-->
                    							<label>CD/DVD</label>
                    							<input type='text' id='cd' name='cd' class='form-control srchbox' value='" . $cd1 . "'></>
		            							</div>";
        
        $others .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='otherscheck' name='otherscheck' checked='checked' onclick='check();'>-->
                    							<label>Other</label>
                    							<input type='text' id='others' name='others' class='form-control srchbox' value='" . $others1 . "'></>
		            							</div>";
        
        $baggegetoke .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='baggegetcheck' name='baggegetcheck' checked='checked' onclick='check();'>-->
                    							<label>Baggage Token No</label>
                    							<input type='text' id='baggegetoke' name='baggegetoke' class='form-control srchbox' value='" . $baggegetoken1 . "'></>
		            							</div>";
        
        $depositeta .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='depositetcheck' name='depositetcheck' checked='checked' onclick='check();'>-->
                    							<label>Visitor Belongings</label>
                    							<input type='text' id='depositeta' name='depositeta' class='form-control srchbox' value='" . $depositetag1 . "'></>
		            							</div>";
       
        $tools .= "<div class='col-lg-4 form-group floating-label textfield-box textfield-labels'>
												<!--<input type='checkbox' id='toolscheck' name='toolscheck' checked='checked' onclick='check();'>-->
                    							<label>Tools</label>
                    							<input type='text' id='tools' name='tools' class='form-control srchbox' value='" . $tools1 . "'></>
		            							</div></div>";
        
        
        while ($row = $results->fetch()) {
            if ($row['mandatory'] == 'y') {
                $field_name = ${$row['field_name']};
            } else {
                $field_name = str_replace("*", "", ${$row['field_name']});
            }
            
            // echo("==============".$rfid_no1."==========="+$row['field_name']);
            echo $field_name;
            if ($row['field_name'] == 'vehicle') {
                ?>
								<script>
									document.getElementById("vehicle").value='<?php echo $vehicle1?>';
								</script>
								<?php
            } elseif ($row['field_name'] == 'baggegetoken') {
                ?>
								<script>
									document.getElementById("baggegetoken").value='<?php echo $baggegetoken?>';
								</script>
								<?php
            } elseif ($row['field_name'] == 'depositetag') {
                ?>
								<script>
									document.getElementById("depositetag").value='<?php echo $depositetag?>';
								</script>
								<?php
            } elseif ($row['field_name'] == 'laptop') {
                ?>
								<script>
									document.getElementById("laptop").value='<?php echo $laptop1?>';
								</script>
								<?php
            } elseif ($row['field_name'] == 'rfid_no') {
                if ($rfid_no1 != "") {
                    ?>
								<script>
									document.getElementById("rfid_no").value='<?php echo $rfid_no1?>';
								</script>
								<?php
                }
            }
            if ($row['mandatory'] == 'y' && $row['field_name'] != "coupond") {
                
                $checkval2 .= ",check" . $k ++;
                ?><script>
							 eval('check' + jj + ' = new LiveValidation( "<?php echo $row['field_name']?>",{wait : 500,onlyOnSubmit:true})');

							eval('check' + jj + '.add( Validate.Presence )');
							jj=jj+1;
							</script>
							<?php
            
}
        }
        
        ?>
				
	
				<?php } ?>
			</div>
			
			
			
				</div>
				
</div>
			</div>
		</div>
		
<div class="row">
        			<div class="col-md-6 form-group">
        			<label>Note: Visitor should carry valid Identity Proof and must be shown to pass section on demand.</label>
        			</div>
			
					<div class="col-md-6 form-group">
						<button type="button" id="check_in" onclick="javascript:validation();"
							class="btn btn-red" style="float: right;">SAVE</button>
						<button type="submit" onclick="javascript:enableall();"
							style="display:none;float: right;" class="btn btn-danger">Edit</button>
						<a class="btn btn-red" href="appointment.php" style="float: right;margin-right: 10px;border: 1px solid #e31837;color: #e31837;background-color: transparent !important";">Cancel</a>
					</div>
				</div>

</div>
</div>


<input type="hidden" name="clientId" id="clientId" value=0 />
<input type="hidden" name="deptDATA" id="deptDATA" value=0 />
<input type="hidden" name="breakfast1" id="breakfast1" value=0 />
<input type="hidden" name="lunch1" id="lunch1" value=0 />
<input type="hidden" name="snacks1" id="snacks1" value=0 />
<input type="hidden" name="dinner1" id="dinner1" value=0 />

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
<input type="hidden" name="barcode_number" value="<?php echo htmlspecialchars($barcode_number) ?>" />
<input type="hidden" id="uploadIg" name="uploadIg" value="0" />
<input type="hidden" id="uploadImg" name="uploadImg" value=0 />
<input type="hidden" id="blacklist" name="blacklist" value=0 />
<input type="hidden" name="laptopcheck1" id="laptopcheck1" value=0 />
<input type="hidden" name="pendrivecheck1" id="pendrivecheck1" value=0 />
<input type="hidden" name="cdcheck1" id="cdcheck1" value=0 />
<input type="hidden" name="phonecamcheck1" id="phonecamcheck1" value=0 />
<input type="hidden" name="otherscheck1" id="otherscheck1" value=0 />
<input type="hidden" name="toolscheck1" id="toolscheck1" value=0 />
<input type="hidden" name="noCount" id="noCount" value="" />
<input type="hidden" name="lineItemArray" id="lineItemArray" value="" />
<input type="hidden" name="no_of_rows" id="no_of_rows" value="" />
</form>
</div>
</div>
<script>

//alert("hi")

var appointment_dateV = '<?php echo htmlspecialchars($appointment_dateV) ?>';
var fromdateV = '<?php echo htmlspecialchars($fromdate) ?>';
var todateV = '<?php echo htmlspecialchars($todateV) ?>';
var userGroup = '<?php echo htmlspecialchars($userGroup) ?>';
if(appointment_dateV == "")
{ 
    var date = new Date();
    var currentDate = date.getFullYear() + "-" + ('0' + (date.getMonth()+1)).slice(-2) + "-" +  ('0' + date.getDate()).slice(-2);
    document.getElementById('startdate').value = currentDate;
}
if(fromdateV == "" && todateV == "")
{
	var date = new Date();
	var currentDate =  date.getFullYear() + "-" + ('0' + (date.getMonth()+1)).slice(-2) + "-" +  ('0' + date.getDate()).slice(-2);
	document.getElementById('startDateDD').value = currentDate;
	document.getElementById('todate').value = currentDate;
}	

	
var appointmentInTime = '<?php echo htmlspecialchars($appointment_in_time) ?>';
var appointmentOutTime = '<?php echo htmlspecialchars($appointment_out_time) ?>';

if(appointmentInTime == "" && appointmentOutTime == "")
	 { 
	 	var date = new Date();
	 	var currentTime = date.getHours() + ":" + date.getMinutes();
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
	if(userGroup!="AT"){
		purpose();
	}

function preview(){
	var preview = '<?php echo htmlspecialchars($_REQUEST['preview']) ?>';
	if(preview==1){
		document.getElementById("captureiframe").style.display="block";
		document.getElementById("edit").style.display="inline";
		document.getElementById("save").style.display="none";
		disableall();
	}
	else{
		
			//document.getElementById("edit").style.display="none";
		
	}

}
preview();

function meetingroom()
{

	var editmeeting = '<?php echo $editmeetroom ?>';
	var meetName = document.getElementById("meetRoom");
	
	var meetroomData = '<?php echo $meetingroom?>'.split('#');
	for(var ii=1;ii<=(meetroomData.length-1);ii++)
	{
		var mName = meetroomData[ii-1].split('@!');
		var mName = meetroomData[ii-1].split('@!');
		meetName[ii] = new Option(mName[1],mName[0]);

		if(editmeeting!="")
		{
			if(meetroomData!=0)
			{
				if(editmeeting==mName[0])
				{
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
if(userGroup != "AT"){
	meetingroom();
}


$(document).ready(function () {  
	
	var date = new Date();
    var month = date.getMonth()+1;
    var day = date.getDate();
    var year = date.getFullYear();

    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
   
    var minDate = year + '-' + month + '-' + day;
    if(appointment_dateV == ""){
    $('#startdate').attr('min', minDate);
    }else{
    	 $('#startdate').attr('min', minDate);
    }
    $('#startDateDD').attr('min', minDate);
    $('#todate').attr('min', minDate);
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

		document.getElementById("appointmentSingleDay").style.display='inline';
		document.getElementById("appointmentMultiDay").style.display='none';
		if(appointment_dateV=="")
		{
			document.getElementById("startdate").value = currentDate;
		}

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

/* 	alert("kkkkkkkkkkkkkkk"); */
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
		if(difference_in_milliseconds>0){
// 			alert("Out time is before In time!");
			timeflag= true;
		}else
		{
			alert("Out time  has to be greater than In time!");
			timeflag= false;
		}
		
		}
		flag = timeflag
		}else{




			flag = timeflag && sameuser && employeeflg && purposeNameflg && departmentflg &&  meetRoomflg
			if(sameuser == false){
				alert("You cannot select same Employee more than once.");
			}
			if(flag==false){
				alert("Please Fill the Highlighted Fileds")
			}

		}



		if(checkRowFlag){
			addDeptRow();
			return false;
		}

		return flag;

}


 $(document).ready(function() {
                $('#appointmentInTime').timepicker();
                 $('#appointmentOutTime').timepicker();
            });


	function addvisitor()
	{   
   		tmRowLen = tmRowLen+1;
		  
	    var newid = tmRowLen;


		$("#oTBodyVisitorsInfo").append('<div class="row Main mt-2"> '+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value"><label>Earlier Visited</label><select id="yesNo'+tmRowLen+'" name="yesNo'+tmRowLen+'" class="form-control select2" onchange="searchName(this,'+tmRowLen+');onNo(this,'+tmRowLen+');">'+
		'<option value="0">No</option> <option value="1">Yes</option></select><div id="yesNo'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col floating-label textfield-box textfield-labels form-group typeahead has-value" id="visitorNametr'+tmRowLen+'"><label>Name</label><input type="text" class="form-control"  name="name'+tmRowLen+'" id="name'+tmRowLen+'"  placeholder="" value="" autocomplete="off"/></div>'+
		'<div class="col floating-label textfield-box textfield-labels form-group typeahead has-value" id="searchVisitortr'+tmRowLen+'" style="display:none;"><?php if(strlen($_REQUEST["schedule_id"]) > 0){?> <label>Search Name</label><input type="text" class="form-control"  name="visitorNameV'+tmRowLen+'" id="visitorNameV'+tmRowLen+'"  placeholder="" value="<?php echo $firstname1." ".$lastname1?>" autocomplete="off"/> <?php }else{ ?>'+
		'<label>Search Name</label><input type"text" id="visitorNameV'+tmRowLen+'" class="form-control" name="visitorNameV'+tmRowLen+'" value="">'+
		
		'<div id="myContainer1'+tmRowLen+'" type="hidden">'+
		'<input type="hidden" id="first_name'+tmRowLen+'" name="first_name'+tmRowLen+'" class="srchbox" value="">'+
		'<input type="hidden" id="last_name'+tmRowLen+'" name="last_name'+tmRowLen+'" class="srchbox" value="">'+
		'<input type="hidden" id="contact_id'+tmRowLen+'" name="contact_id'+tmRowLen+'" class="srchbox" value="0">'+
		'<input type="hidden" id="client_id'+tmRowLen+'" name="client_id'+tmRowLen+'" class="srchbox" value="0">'+
		'<input type="hidden" id="visitorName'+tmRowLen+'" name="visitorName'+tmRowLen+'" class="srchbox" value="0"></div></div><?php } ?>'+
		'<div id="tok'+tmRowLen+'" Class="error"></div>'+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group has-value"><label>Company Name</label><input type="text" class="form-control"  name="company_name'+tmRowLen+'" id="company_name'+tmRowLen+'"  placeholder="" value="" autocomplete="off"/><div id="tok'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group has-value"><label>Address</label><input type="text" class="form-control"  name="address'+tmRowLen+'" id="address'+tmRowLen+'"  placeholder="" value="" autocomplete="off"/><div id="tok'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group has-value"><label>Contact No</label><input type="text" class="form-control"  name="contact_no'+tmRowLen+'" id="contact_no'+tmRowLen+'"  placeholder="" value="" autocomplete="off"/><div id="tok'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group has-value"><label>Email</label><input type="text" class="form-control"  name="email_id'+tmRowLen+'" id="email_id'+tmRowLen+'"  placeholder="" value="" autocomplete="off"/><div id="tok'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group has-value"><label>Country of Origin</label><select id="country_of_origin'+tmRowLen+'" class="form-control select2" name="country_of_origin'+tmRowLen+'" onchange="javascript:setItar('+tmRowLen+');" ><option value="0">Select Country</option><?php while($row=$resultK->fetch()){?>    <option value="<?php echo $row['country_name']."@#@".$row['isitar'];?>"><?php echo $row['country_name'];?></option>	<?php } ?></select><div id="country_of_origin'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col-md-3 floating-label textfield-box textfield-labels form-group has-value"><label>Passport No</label><input type="text" class="form-control"  name="passport'+tmRowLen+'" id="passport'+tmRowLen+'"  placeholder="" value="" autocomplete="off"/><div id="tok'+tmRowLen+'" Class="error"></div></div>'+
		'<div class="col mt-1"><button type="button" id="delete" onclick="tmRemove('+tmRowLen+');" class="btn btn-red">DELETE</button></div></div></div></fieldset></div>');
 
 		tmRowArray[tmRowLen]=0;
 		$("#country_of_origin"+tmRowLen).select2();
 		$("#yesNo"+tmRowLen).select2();
		 
	}
	
	
	
	function autocompitem(opt)
	{
		
$(document).ready(function () {

var states = new Bloodhound({    
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
   
    remote: {
      url: 'searchvisitorproxy.php?query=%QUERY',
      wildcard: '%QUERY',
      replace: function(url, uriEncodedQuery) {
      	//document.getElementById("itemNameValue"+ttllength).value="";
          return url.replace("%QUERY",uriEncodedQuery)
      }
      
    }
});
$('#visitorNameV'+opt).typeahead({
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
          'Please Select Other',
        '</div>'
      ].join('\n')
      //suggestion: Handlebars.compile('<div><strong>{{value}}</strong> - <em>{{year}}</em></div>')
    }
    

    });



	$('#visitorNameV'+opt).on('typeahead:selected', function(evt, item) {	
		
			if(document.getElementById("visitorNameV"+opt)!=null){
				
        			document.getElementById("visitorNameV"+opt).value =item.name;
				 		    $("#visitorNameV"+opt).parent().addClass("has-value");
				 		    
				 		    
        		 	document.getElementById("company_name"+opt).value=item.client_name1;
				 		    $("#company_name"+opt).parent().addClass("has-value");

				    document.getElementById("address"+opt).value=item.address1;
				 		    $("#address"+opt).parent().addClass("has-value");

				    document.getElementById("contact_no"+opt).value=item.mobile;
				 		    $("#contact_no"+opt).parent().addClass("has-value");
				 		    
		    	    document.getElementById("visitorName"+opt).value=item.contact_id;
				 		    $("#contact_no"+opt).parent().addClass("has-value");
				 		    
				    document.getElementById("email_id"+opt).value=item.email;
				 		    $("#email_id"+opt).parent().addClass("has-value");
				 		    
				    document.getElementById("passport"+opt).value=item.passport;
				 		    $("#passport"+opt).parent().addClass("has-value");
				 		    
										if(document.getElementById("country_of_origin"+opt)){
							var countries = document.getElementById("country_of_origin"+opt);
							for(var i=0; i<countries.length; i++){
							if(countries[i].value == item.country1){
								countries.selectedIndex = i;
							}
							}
							}
					
				document.getElementById("first_name"+opt).value=item.first_name;
				 document.getElementById("last_name"+opt).value=item.last_name;
				 document.getElementById("contact_id"+opt).value=item.contact_id;

				if(item.client_id==-1){
				document.getElementById("client_id"+opt).value=0;
				}else{
				document.getElementById("client_id"+opt).value=item.client_id;
				}
				 	
					
					 
document.getElementById("visitorNameV"+opt).value=item.contact_id;
				
        		 
      		}
 //	getPendingOrders()							    
		return true;	
	})





});
		
	}

	addvisitor();

function validate(){

	<?php
if ($userGroup == "AT") {
    if (strlen($_REQUEST["schedule_id"]) > 0) {
        ?>

		editData();

	<?php } else{ ?>
		addDeptRow();
	<?php }} ?>

	<?php if($multiday==1){?>
		document.getElementById("multiday").value = 'Y';
		document.getElementById("singleday").value = 'N';
	<?php }else{ ?>
		document.getElementById("multiday").value = 'N';
		document.getElementById("singleday").value = 'Y';
	<?php } ?>



	visitortype =  new LiveValidation( 'visitortype',{wait : 500});
	visitortype.add( Validate.Exclusion, { within: [ '0' ], partialMatch: false, failureMessage: "Please Select Visitor Type" } );



	if (document.getElementById("multiday").checked == false){
	startdate = new LiveValidation( 'startdate',{wait : 500,onlyOnSubmit:true});
	startdate.add( Validate.Presence );
	}





	if(userGroup != "AT"){
		purpose =  new LiveValidation( 'purpose',{wait : 500});
		purpose.add( Validate.Exclusion, { within: [ '0' ], partialMatch: false , failureMessage: "Please Select Purpose" } );

		appointmentInTime= new LiveValidation( 'appointmentInTime',{wait : 500,onlyOnSubmit:true});
		appointmentInTime.add( Validate.Presence );

		appointmentOutTime= new LiveValidation( 'appointmentOutTime',{wait : 500,onlyOnSubmit:true});
		appointmentOutTime.add( Validate.Presence );

		meetRoom =  new LiveValidation( 'meetRoom',{wait : 500});
		meetRoom.add( Validate.Exclusion, { within: [ '***' ], partialMatch: false , failureMessage: "Please Select Meeting Room" } );
	}



}
//validate();
function validateEmail(email) {
    var re = /^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/i;
//    alert("testing email------>>"+re.test(email));
    return re.test(email);
}


function validation()
{
	

	var valFlag = true;
	var company_nameFlag=true;
	var addressFlag=true;
	var contact_noFlag=true;
	var email_idFlag=true;
	var country_of_origin=true;
	var passportFlag=true;
	var visitorNameFlag = true;
	var allValid = true;

	for(var i = 0; i <= tmRowLen ; i++){
if(tmRowArray[i]==0 ){


				if(document.getElementById("yesNo"+i).value == 0){
					eval("name"+i+"= new LiveValidation( 'name"+i+"',{wait : 500})");
			        eval("name"+i+".add( Validate.Presence)" );
			        }else{
					eval("name"+i+"= new LiveValidation( 'visitorNameV"+i+"',{wait : 500})");
			        eval("name"+i+".add( Validate.Presence)" );
			        	
			        }

					eval("company_name"+i+"= new LiveValidation( 'company_name"+i+"',{wait : 500})");
			        eval("company_name"+i+".add( Validate.Presence)" );
				
					eval("address"+i+"= new LiveValidation( 'address"+i+"',{wait : 500})");
			        eval("address"+i+".add( Validate.Presence)" );
				
					eval("contact_no"+i+"= new LiveValidation( 'contact_no"+i+"',{wait : 500})");
			        eval("contact_no"+i+".add( Validate.Numericality)" );
			        eval("contact_no"+i+".add( Validate.Presence)" );
				
					eval("email_id"+i+"= new LiveValidation( 'email_id"+i+"',{wait : 500})");
			        eval("email_id"+i+".add( Validate.Email)" );
			        eval("email_id"+i+".add( Validate.Presence)" );

	                eval("country_of_origin"+i+"= new LiveValidation( 'country_of_origin"+i+"',{wait : 500})");
	                eval("country_of_origin"+i+".add( Validate.Exclusion,{ within: ['0'],  partialMatch: false ,failureMessage: 'Select Country'  } )"); 
			        
			        eval("passport"+i+"= new LiveValidation( 'passport"+i+"',{wait : 500})");
			        eval("passport"+i+".add( Validate.Presence)" );
				
		}
	}


					appointmentInTime= new LiveValidation( 'appointmentInTime',{wait : 500});
			        appointmentInTime.add( Validate.Presence );
		
					appointmentOutTime= new LiveValidation( 'appointmentOutTime',{wait : 500});
			        appointmentOutTime.add( Validate.Presence );

					meetRoom= new LiveValidation( 'meetRoom',{wait : 500});
			        meetRoom.add( Validate.Exclusion, { within: [ '***' ], partialMatch: false , failureMessage: "Please Select Meeting Room" } );
			        
var allValid = LiveValidation.massValidate( [ appointmentInTime,appointmentOutTime,meetRoom ] );


	formSubmit(allValid);
	
}

function formSubmit(allValid){

	var name=new Array();
	var company_name=new Array();
	var address=new Array();
	var contact_no=new Array();
	var email_id=new Array();
	var country_of_origin=new Array();
	var passport=new Array();
	var flag=true;
	
	for(var i=0;i<=tmRowLen;i++)
	{
		 if(tmRowArray[i]==0 ){
			 name.push("name"+i);
			 company_name.push("company_name"+i);
			 address.push("address"+i);
			 contact_no.push("contact_no"+i);
			 email_id.push("email_id"+i);
			 country_of_origin.push("country_of_origin"+i);
			 passport.push("passport"+i);


			 var EmployeeValid = LiveValidation.massValidate( [eval("name"+i),eval("company_name"+i),eval("address"+i),eval("contact_no"+i),eval("email_id"+i),eval("country_of_origin"+i),eval("passport"+i)] );//, lname,phonenum,city,job_title,address

			 if(EmployeeValid == false){
			 		flag = false;
			 	}
			 }
		 //alert(allValid+"Are yo here");
		 
	}
	
	
	if(flag){

			//alert(flag);
			var lineItemArray = new Array();
				var lineItemcount=0;

				rowCount =  $('#oTBodyVisitorsInfo >tr').length;
				for(var i =0;i<= tmRowLen;i++)
				{
				
				//alert(document.getElementById("yesNo"+i).value);
						if(document.getElementById("yesNo"+i)){
							//document.getElementById("yesNo"+i) = var j;
							
						var lineItem = new Object();

						var yesNo =  document.getElementById("yesNo"+i).value;

						var visitorNameHidden =  document.getElementById("visitorName"+i).value;

						if(document.getElementById("yesNo"+i).value == 1){
							var first_name =  document.getElementById("first_name"+i).value;
							var last_name =  document.getElementById("last_name"+i).value;
							var contact_id =  document.getElementById("contact_id"+i).value;
							var client_id =  document.getElementById("client_id"+i).value;
						}else{
							var first_name =  document.getElementById("name"+i).value;
							var last_name =  "";
							var contact_id =  document.getElementById("contact_id"+i).value;
							var client_id =  document.getElementById("client_id"+i).value;
						}

						var nameV = document.getElementById("yesNo"+i).value == 1 ? document.getElementById("first_name"+i).value : document.getElementById("name"+i).value;

						var clientname =0;
						if(document.getElementById("company_name"+i).value!="" ){
							 clientname = 1;
						}

						var cname =  document.getElementById("company_name"+i).value
						var add =  document.getElementById("address"+i).value;
						var cont =  document.getElementById("contact_no"+i).value;
						var email =   document.getElementById("email_id"+i).value;
						var coo = document.getElementById("country_of_origin"+i).value;
					 	var pp = document.getElementById("passport"+i).value;

					 	var vt = document.getElementById("visitortype").value;
					 	var purpose = document.getElementById("purpose").value;

					 	var singleday = document.getElementById("singleday").value;
					 	var multiday = document.getElementById("multiday").value;
					 	var startdate = document.getElementById("startdate").value;
					 	var startDateDD = document.getElementById("startDateDD").value;
					 	var todate = document.getElementById("todate").value;
					 	var appointmentInTime = document.getElementById("appointmentInTime").value;
					 	var appointmentOutTime = document.getElementById("appointmentOutTime").value;
					 	var meetRoom = document.getElementById("meetRoom").value;

					 	//var laptop = document.getElementById("laptop").value;
					 	var phonecam = document.getElementById("phonecam").value;
					 	var others = document.getElementById("others").value;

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
								if(phonecamcheck.checked==true){
									document.getElementById('phonecamcheck1').value=1;
									document.getElementById('phonecam').style.display = "inline";
								}else{
									document.getElementById('phonecamcheck1').value=0;
									document.getElementById('phonecam').style.display = "none";
									document.getElementById('phonecam').value = "";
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
					 	var laptopcheck = document.getElementById("laptopcheck1").value;
					 	var phonecamcheck = document.getElementById("phonecamcheck1").value;
					 	var otherscheck = document.getElementById("otherscheck1").value;

					 	lineItem.clientname = clientname;
					 	lineItem.yesNo = yesNo;
					 	//lineItem.visitorNameHidden = visitorNameHidden;

					 	lineItem.first_name = first_name;
					 	lineItem.last_name = last_name;
					 	lineItem.contact_id = contact_id;
					 	lineItem.client_id = client_id;

						lineItem.nameV = nameV;
						lineItem.cname = cname;
						lineItem.add = add;
						lineItem.cont = cont;
						lineItem.email = email;
						var countryA = coo.split("@#@");
						lineItem.coo = countryA[0];
						lineItem.pp = pp;

						lineItem.vt = vt;
						lineItem.purpose = purpose;

						lineItem.singleday = singleday;
						lineItem.multiday = multiday;
						lineItem.startdate = startdate;
						lineItem.startDateDD = startDateDD;
						lineItem.todate = todate;
						lineItem.appointmentInTime = appointmentInTime;
						lineItem.appointmentOutTime = appointmentOutTime;
						lineItem.meetRoom = meetRoom;

						//lineItem.laptop = laptop;
						lineItem.phonecam = phonecam;
						lineItem.others = others;

						lineItem.laptopcheck = laptopcheck;
						lineItem.phonecamcheck = phonecamcheck;
						lineItem.otherscheck = otherscheck;


						lineItemArray[lineItemcount] = lineItem;
						lineItemcount = lineItemcount+1;

					}
				}

//				console.log(JSON.stringify(lineItemArray))
				document.getElementById("lineItemArray").value = JSON.stringify(lineItemArray);

if(allValid && EmployeeValid){
	if(validateTime()){		
		
	document.addappointmentschedulehostmapl.submit();
	 $("#check_in").attr("disabled", true);
	 
	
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



function fillDept(rowId,deptuser,purposeedit,meetRoom){


	var purpose = '<?php echo $visitorPurpose?>'.split('#');
	var meetroomData = '<?php echo $meetingroom?>'.split('#');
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

var user_id="";
	function hello(opt){

	YAHOO.example.RemoteCustomRequest = function() {
		 // Use an XHRDataSource
	    var oDS = new YAHOO.util.XHRDataSource("searchhost.php");
	     // Set the responseType
	    oDS.responseType = YAHOO.util.XHRDataSource.TYPE_JSON;
	    // Define the schema of the JSON results
	    oDS.responseSchema = {
	        resultsList : "Result",
	        fields : ["name","user_id","dept_id","dept_name","email","phone"]
	    };
	    // Instantiate the AutoComplete

	    var oAC = new YAHOO.widget.AutoComplete("employeeName"+opt, "myContainer2"+opt, oDS);

	    // Throttle requests sent
	    oAC.queryDelay = .5;
	   	//toset collapse time
		   //oAC.animVert        =true;
		  //Maximum length of result
	     //oAC.maxResultsDisplayed = 20;
	    // The webservice needs additional parameters
	    oAC.generateRequest = function(sQuery) {

	    		return "?query=" + sQuery+"&ran=<%=r%>";


	    };
	    oAC.resultTypeList = false;
	    oAC.itemSelectEvent.subscribe(function(sType, aArgs) {
	    	         var item = aArgs[2]; // object literal of selected item's result data
	    	          user_id=item.user_id;
	    	          if(typeof(item.user_id)!='undefined' || item.name!='No Record Found'){
	    	          	document.getElementById("departmentName"+opt).innerHTML=item.dept_name;
	    	          	document.getElementById("department"+opt).value=item.dept_id;
		    	      	document.getElementById("employee"+opt).value=item.user_id;
		    	      	document.getElementById("phone"+opt).value=item.phone;
		    	      	document.getElementById("email"+opt).value=item.email;
	        	      }else{
	        	      	document.getElementById("department"+opt).value=0;
	        	      	document.getElementById("departmentName"+opt).innerHTML="";
	        	      	document.getElementById("employee"+opt).value=0;
	        	      	document.getElementById("email"+opt).value="";
	        	      	document.getElementById("phone"+opt).value="";
	        	      }


	    	     });
	    return {
	        oDS: oDS,
	        oAC: oAC
	    };
	}();
	}

	if(userGroup == "AT"){
		hello(0);
	}

function tmRemove(iLen){
 		tmRowArray[iLen]=1;
	$(document).on('click', '#delete', function () {
    	$(this).closest('.Main').remove();
						});
 	}



		if(document.getElementById("countryofOrigin")){
			var country_of_origin = document.getElementById("countryofOrigin");
			for(var i=0; i<country_of_origin.length; i++){
				if(country_of_origin[i].value == '<?php echo $countryofOrigin1?>'){
					country_of_origin.selectedIndex = i;
				}
			}
		}


		function searchName(details,row){

			 if(details.value == 0){
			 
			 	document.getElementById("visitorNametr"+row).style.display = "table-cell";
			 	document.getElementById("searchVisitortr"+row).style.display = "none";
			 }else{
			
			 	document.getElementById("searchVisitortr"+row).style.display = "table-cell";
			 	document.getElementById("visitorNametr"+row).style.display = "none";
			 }

		}

		function onNo(details,row){


				 if(document.getElementById("yesNo"+row).value == 0){

					 document.getElementById("visitorNameV"+row).value="";

					 document.getElementById("visitorName"+row).value=0;

					 document.getElementById("name"+row).value="";

					 document.getElementById("company_name"+row).value="";

					 document.getElementById("address"+row).value="";

					 document.getElementById("contact_no"+row).value="";

					 document.getElementById("email_id"+row).value="";

					 document.getElementById("client_id"+row).value=0;
					 document.getElementById("contact_id"+row).value=0;

					 document.getElementById("first_name"+row).value="";

					 document.getElementById("last_name"+row).value="";

					 document.getElementById("country_of_origin"+row).value="India";

					 document.getElementById("passport"+row).value="";

				}

				 var states = new Bloodhound({    
					    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
					    queryTokenizer: Bloodhound.tokenizers.whitespace,
					   
					    remote: {
					      url: 'searchvisitorproxy.php?query=%QUERY',
					      wildcard: '%QUERY',
					      replace: function(url, uriEncodedQuery) {
					      	//document.getElementById("itemNameValue"+ttllength).value="";
					          return url.replace("%QUERY",uriEncodedQuery)
					      }
					      
					    }
					});
					$('#visitorNameV'+row).typeahead({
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
					          'Please Select Other',
					        '</div>'
					      ].join('\n')
					      //suggestion: Handlebars.compile('<div><strong>{{value}}</strong> - <em>{{year}}</em></div>')
					    }
					    

					    });


						$('#visitorNameV'+row).on('typeahead:selected', function(evt, item) {	
							
							
								if(document.getElementById("visitorNameV"+row)!=null){
									
					        			document.getElementById("visitorNameV"+row).value =item.name;
									 		    $("#visitorNameV"+row).parent().addClass("has-value");
									 		    
									 		    
					        		 	document.getElementById("company_name"+row).value=item.client_name1;
									 		    $("#company_name"+row).parent().addClass("has-value");

									    document.getElementById("address"+row).value=item.address1;
									 		    $("#address"+row).parent().addClass("has-value");

									    document.getElementById("contact_no"+row).value=item.mobile;
									 		    $("#contact_no"+row).parent().addClass("has-value");
									 		    
							    	    document.getElementById("visitorName"+row).value=item.contact_id;
									 		    $("#contact_no"+row).parent().addClass("has-value");
									 		    
									    document.getElementById("email_id"+row).value=item.email;
									 		    $("#email_id"+row).parent().addClass("has-value");
									 		    
									    document.getElementById("passport"+row).value=item.passport;
									 		    $("#passport"+row).parent().addClass("has-value");
									 		    
															if(document.getElementById("country_of_origin"+row)){
												var countries = document.getElementById("country_of_origin"+row);
												for(var i=0; i<countries.length; i++){
												if(countries[i].value == item.country_of_origin){
													countries.selectedIndex = i;
												}
												}
												}
										
									document.getElementById("first_name"+row).value=item.first_name;
									 document.getElementById("last_name"+row).value=item.last_name;
									 document.getElementById("contact_id"+row).value=item.contact_id;

									if(item.client_id==-1){
									document.getElementById("client_id"+row).value=0;
									}else{
									document.getElementById("client_id"+row).value=item.client_id;
									}
									 	
										
										 
					document.getElementById("visitorNameV"+row).value=item.contact_id;
									
					        		 
					      		}
					 //	getPendingOrders()							    
							return true;	
						});
		}


		function noOfVisitors(noCount){
			//alert ("mmmm"+noCount);
		tempIndexId=1;
		indexId=1;
			$("#oTBodyVisitorsInfo").empty();
	    	document.getElementById("noCount").value = eval(noCount);
	    	if(noCount != "***"){
		    	//alert ("vvvv"+eval(noCount));
				for(var i=1; i <= eval(noCount); i++ ){
					//alert ("qqqqq"+i);
					addvisitor(i);
					//tablefilldata(i);
				}
			}

//				alert("Zaheer Chowhan----------->>>"+document.getElementById("no_of_visitor").value);

		
		}



		var rowCount = $('#oTBodyVisitorsInfo >tr').length;

		function delRow(i){
			document.getElementById("oTBodyVisitorsInfo").deleteRow((document.getElementById("sr_no"+i).value-1));
			y = i;


			var rowCount = $('#oTBodyVisitorsInfo >tr').length;
			tempIndexId = i-1;
			for(var intre=i;intre<indexId;intre++){
				if(document.getElementById("sr_no"+(intre+1))!=null){
				tempIndexId++;
					document.getElementById("sr_no"+(intre+1)).value=tempIndexId;

				}
			}
			tempIndexId++;

			
			setSerialNumber();
		}


		function setSerialNumber(){
		//alert("setSerialNumber"+tmRowLen);
		var number=0;
		var rowCount = $('#oTBodyVisitorsInfo >tr').length;
			for(var i =1;i<=eval(indexId);i++)
			{

				if(document.getElementById("sr_no"+i)!=null){
					number =number +1;
					document.getElementById("sr_no"+i).value = number;
				}

			}
		 }

		

var addPt=5;
var indexId = 1;
var tempIndexId = 1;



	//	var tempIndexId = 1;
	//var rowDel = new array();
	
	


function setItar(itarcount){
	
	var country = document.getElementById("country_of_origin"+itarcount).value;
	
	var countryA = country.split("@#@");
	
	var selectobject=document.getElementById("meetRoom")
	var meetroomData = '<?php echo $meetingroom?>'.split('#');
	
	if (countryA[1] == "1"){
		
		document.getElementById('meetRoom').options.length = 0;
		selectobject[0] = new Option("Area To Be Visited","***");
		var countD = 0;
		for(var ii=1;ii<=(meetroomData.length-1);ii++)
		{
			
			var mName = meetroomData[ii-1].split('@!');
			var mName = meetroomData[ii-1].split('@!');
			if(mName[0] == '163'){
				countD= countD+1;
				selectobject[countD] = new Option(mName[1],mName[0]);
				break;
			}

			
		}
	}else{
		selectobject[0] = new Option("Area To Be Visited","***");
		
		for(var ii=1;ii<=(meetroomData.length-1);ii++)
		{
			var mName = meetroomData[ii-1].split('@!');
			var mName = meetroomData[ii-1].split('@!');
			selectobject[ii] = new Option(mName[1],mName[0]);
			

			
		}
	} 
}
</script>

<script>

function hello(opt) 
{



$(document).ready(function () {

var states = new Bloodhound({    
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
   
    remote: {
      url: 'searchhost.php?query=%QUERY',
      wildcard: '%QUERY',
      replace: function(url, uriEncodedQuery) {
      	//document.getElementById("itemNameValue"+ttllength).value="";
          return url.replace("%QUERY",uriEncodedQuery)
      }
      
    }
});
$('#visitorNameV'+opt).typeahead({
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
		
			if(document.getElementById("visitorNameV"+opt)!=null){
				
        			document.getElementById("visitorNameV"+opt).value =item.name;
				 		    $("#visitorNameV"+opt).parent().addClass("has-value");
				 		    
				 		    
        		 	document.getElementById("phone_t"+opt).value=item.phone;
				 		    $("#phone_t"+opt).parent().addClass("has-value");

				    document.getElementById("email_t"+opt).value=item.email;
				 		    $("#email_t"+opt).parent().addClass("has-value");

				 	document.getElementById("email_t"+opt).value=item.email;
				 		    $("#email_t"+opt).parent().addClass("has-value");


					if(document.getElementById("departmentName"+opt)){
								var departmentName = document.getElementById("departmentName"+opt);
								for(var i=0; i<departmentName.length; i++){
								if(departmentName[i].value == item.name){
									departmentName.selectedIndex = i;
								}
								}
								}
					
					 		  
				 		    
				
				 document.getElementById("mobile").value=item.mobile;
				 		    $("#mobile").parent().addClass("has-value");
				document.getElementById("firstname").value=item.first_name;
				 		    $("#firstname").parent().addClass("has-value");
				document.getElementById("lastname").value=item.last_name;
				 		    $("#lastname").parent().addClass("has-value");
				document.getElementById("jobtitle").value=item.job_title;
				 		    $("#jobtitle").parent().addClass("has-value");
				document.getElementById("address1").value=item.address1;
				 		    $("#address1").parent().addClass("has-value");
				document.getElementById("address2").value=item.address2;
				 		    $("#address2").parent().addClass("has-value");
				document.getElementById("zipcode").value=item.zip;
				 		    $("#zipcode").parent().addClass("has-value");
				document.getElementById("city").value=item.city;
				 		    $("#city").parent().addClass("has-value");
				document.getElementById("state").value=item.state;
				 		    $("#state").parent().addClass("has-value");
	          				
													if(document.getElementById("countries")){
var countries = document.getElementById("countries");
for(var i=0; i<countries.length; i++){
if(countries[i].value == item.country1){
countries.selectedIndex = i;
}
}
}

if(item.upload_photo_loc!=""){
document.getElementById("captureiframe").style.display="block";
document.getElementById("captureiframe").src=item.upload_photo_loc;
}
else{
document.getElementById("captureiframe").style.display="none";
}

	          		document.getElementById("visitorName").value=item.contact_id;
				
        		 
      		}
 						             		if(document.getElementById("visitorNameV_id")!=null){
        			document.getElementById("visitorNameV_id").value =item.mobile;
        			
      		}
 //	getPendingOrders()							    
		return true;	
	})

	$('#visitorNameV').keyup(function (evt, item) {  
									        			document.getElementById("visitorNameV_id").value ="";
	        							  
		})

	$('#phone_t').focusout(function (evt, item) { 
										        		 if(document.getElementById("visitorNameV_id").value ==""){
		        		    							 $('#visitorNameV').typeahead('val','');
		        		    }
		             						  
			});		



});


}

hello(0);



</script>


<?php 
//mysql_close($con);
$conn=null;

include("footer.php"); ?>
