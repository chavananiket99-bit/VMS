<?php
// session_start();
header( 'Cache-Control: private, max-age=10800, pre-check=10800' );
include("header.php");
include("navigation.php");
include("connectPDO.php");
error_reporting(0);
include_once ("AES.class.php");
$aes = new AES($_SESSION['ekey']);

// echo "pppppppp".$aes->decrypt($_SESSION["location_id"]= 29);
/*echo "<pre>";
 print_r($_SESSION);
 echo "</pre>";die;*/

// echo "pppppppppp".$_SESSION['roleId'];

date_default_timezone_set($dateZone);
$date= date("Y-m-d H:i:s ");
?>

<head>


    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/selects/select2.min.css">
    <!-- END: Vendor CSS-->

</head>

<style>
/* 
input[type="time"]::-webkit-calendar-picker-indicator 
{
 background-image: url("images/clock.png");
} */
</style>
<script src="../../../app-assets/js/scripts/forms/select/form-select2.min.js"></script>
    <!-- END: Page JS-->
    <script src="../../../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="../../../app-assets/vendors/js/forms/select/select2.full.min.js"></script>

<title>Appointments</title>

<?php
$bcpath = "home/masters/appointment";
$fN_id = "13";


	$locationId = $aes->decrypt($_SESSION['location_id']);
	
// 	echo "rrrrrrrrr".$locationId;die;
?>

<?php // include("leftnav.php");// session_start();
 ?>


<!--BEGIN SOURCE CODE FOR EXAMPLE =============================== -->

<div id="addvis" align="center" style="display:none;">
		<div class="hd" style="padding: 2px;"><center >Add Visitors</center></div>
		<div class="bd" style="padding: 0px;"></div>
	</div>
	<input type="hidden" name="scheduleID" id="scheduleID" value ="-1" />
	<input type="hidden" name="clientID" id="clientID" value ="-1"/>




		

	<form name="editproject" action="addappointmentschedule.php" method="post">
	
		<input type="hidden" name="schedule_id" id="schedule_id">
	</form>
	<form name="editprojecthost" action="addappointmentschedulehost.php" method="post">
		<input type="hidden" name="schedule_id" id="schedule_id12">
	</form>
	<form name="edituserAppointment" action="addappointmentschedulehost.php" method="post">
		<input type="hidden" name="schedule_id1" id="schedule_id1">

	</form>
	<form name="editactualin" action="insertactualin.php" method="post">
		<input type="hidden" name="schedule_id2" id="schedule_id2">

	</form>

	<form name="editactualout" action="insertactualout.php" method="post">
		<input type="hidden" name="schedule_id3" id="schedule_id3">
		<input type="hidden" name="loc_inout_id3" id="loc_inout_id3">
	</form>

<script type="text/javascript">

var currentTime = new Date();

var day = currentTime.getDate();
var year = currentTime.getFullYear();
var currDate = day + "-" + (currentTime.getMonth()+1) + "-" + year;
var invertDate = year + "-" + (currentTime.getMonth()+1) + "-" + day;
/* document.getElementById("startDate").value = currDate;
document.getElementById("endDate").value = currDate; */

/* function addvis(schId,clientId)
{
	document.getElementById("scheduleID").value = schId;
	document.getElementById("clientID").value = clientId;
	javascript:YAHOO.com.thecodecentral.addvis.show();
} */


<?php $currentdate=date("d-m-Y");
//echo $currentdate."CURENTTTT";
?>




function actualin(schedule_id){
	document.getElementById("schedule_id2").value = schedule_id;

	document.editactualin.submit();
}

 function actualout(schedule_id,loc_inout_id,date_flag,appointment_date){
	document.getElementById("schedule_id3").value = schedule_id;
	document.getElementById("loc_inout_id3").value = loc_inout_id;
	document.editactualout.submit();
} 

//Get Contact
 $('.custom').on('click', 'a.get_contact', function (e) {
    e.preventDefault();
    
    var $row = $(this).closest('tr');
    if($row.attr('class')=="child"){
    	$row = $row.prev();
    }
    // Get row data
    var data = custom.row($row).data();
    // Get row ID
    
	var pk = '';
    var rowId = data[pk];
	
     contacts(rowId);
    
} ); 




function fillLocation(uId){
	var pmId = document.getElementById("location");
	var userData = uId.split("#");

	for(var i=0;i<userData.length;i++)
	{
			ulist = userData[i].split(',');
			pmId[i+1] = new Option(ulist[1],ulist[0]);
	}

  }
</script>
<script type="text/javascript">

<?php if($_SESSION['userGroupCode']=="MR" || $_SESSION['userGroupCode']=="RU"){?>
//getAlerts();
//interval = setInterval("getAlerts()",300000);
<?php }?>


function sendrfid(schedule_id) {
//Here is the variable with html

//document.getElementById('sendrfid').disabled = true;
             	 $.ajax({
                     		url:'sendRfid.php',
                     		type:'post',
                     		data:{  schedule_id:schedule_id
                     			
                     		},
                     		success:function(o){
                     			
                     			window.location.reload();
                         		/*alert(o);
                         		 var r = YAHOO.lang.JSON.parse(o.responseText);
                     			
                         		alert('iiiiiiiiii');
                         		if (r.replyCode === '201') {
                         		 	alert('okkkkkkkkk');
					                window.location.reload();
					              }*/
                     			
                     			
                     		},
                     		error:function(response){
                     			$("#result").text(response);
                     		}
                     	
                     	}); 
 
    
    
}
function  validation(){
	//alert(tmRowLen);
		for(var ii=0;ii<=eval(tmRowLen);ii++){
		        
			//alert(rowArray[ii].lenght);
		//alert("dfdsf");
         // alert(tmRowLen);
	 if(rowArray[ii]==0 ){
		           //alert("ok"+tmRowLen+'fname'+ii)
				
			
				
				
				eval("fname"+ii+"= new LiveValidation( 'fname"+ii+"',{wait : 500})");
                eval("fname"+ii+".add( Validate.Presence )");
                eval("fname"+ii+".add(Validate.Format, {pattern: /^[a-zA-Z/-]+[a-zA-Z]+|^[a-zA-Z]+ [a-zA-Z]+$/})");
                
                eval("lname"+ii+"= new LiveValidation( 'lname"+ii+"',{wait : 500})");
                eval("lname"+ii+".add( Validate.Presence )");
                eval("lname"+ii+".add(Validate.Format, {pattern: /^[a-zA-Z/-]+[a-zA-Z]+|^[a-zA-Z]+ [a-zA-Z]+$/})");
                
                eval("phonenum"+ii+"= new LiveValidation( 'phonenum"+ii+"',{wait : 500})");
                eval("phonenum"+ii+".add( Validate.Presence )");
                eval("phonenum"+ii+".add( Validate.Numericality )");
               // eval("phonenum"+ii+".add(Validate.Format, {pattern: /^[a-zA-Z][0-9a-zA-Z]+$/})");
                
                eval("city"+ii+"= new LiveValidation( 'city"+ii+"',{wait : 500})");
                eval("city"+ii+".add( Validate.Presence )");
                eval("city"+ii+".add(Validate.Format, {pattern: /^[a-zA-Z/-]+|[a-zA-Z/-]+ [a-zA-Z]+$/})");
                
                eval("job_title"+ii+"= new LiveValidation( 'job_title"+ii+"',{wait : 500})");
                eval("job_title"+ii+".add( Validate.Presence )");
                eval("job_title"+ii+".add(Validate.Format, {pattern: /^[a-zA-Z/-]+[a-zA-Z]+|^[a-zA-Z]+ [a-zA-Z]+$/})");
                
                eval("address"+ii+"= new LiveValidation( 'address"+ii+"',{wait : 500})");
                eval("address"+ii+".add( Validate.Presence )");
               // eval("address"+ii+".add(Validate.Format, {pattern: /^[a-zA-Z/-/,][0-9a-zA-Z/-/,]$/})");
				
		}	
		       
				
		}
	} 

function checkOutUser(){
	var schedule1 = document.getElementById("schedule_modal_id1").value;
	//var user_date = document.getElementById("user_date").value;
	var loc_inout_id1 = document.getElementById("loc_inout_id1").value;
	var user_date_flag = document.getElementById("user_date_flag").value;
	var user_out_time = document.getElementById("outTime").value;
	var user_date  = document.getElementById("outDate").value;
	//alert(" hello ranjana"+schedule1+user_date+user_date_flag);

	$.ajax({
     	type : "POST",
     	url  : "insertactualout.php",
     	dataType: 'json',
     	data :
     	{
     		scheduleId:schedule1,
     		loc_inout_id:loc_inout_id1,
     		out_date_flag:user_date_flag,
	        old_appointment_date:user_date,
	        outTime:user_out_time,
            //visArray:JSON.stringify(lineItemArray),
     	},
     
     	 success: function(data) {
             
             if(data===1) {
                   $('#exampleModal1').modal('hide');
                   $(".modal-backdrop").css("display", "none");
             	   $('.custom').DataTable().ajax.reload(); 

              } else {
                 console.log('failure');
             }
         },
     
     })
	
}


	
function formSubmit(){
	
	//alert("tmRowLen"+tmRowLen);
	validation();
	var fname=new Array();
	var lname=new Array();
	var phonenum=new Array();
	var city=new Array();
	var job_title=new Array();
	var address=new Array();
	var flag = true;
	for(var ii=0;ii<=eval(tmRowLen);ii++){
        
		//alert("ranjanaaa"+eval(tmRowLen));
	//alert("dfdsf");
      //alert(tmRowLen);
	 if(rowArray[ii]==0 ){
	 	//alert("rowArray[ii]"+""+rowArray[ii])
		 fname.push("fname"+ii);
		 lname.push("lname"+ii);
		 phonenum.push("phonenum"+ii);
		 city.push("city"+ii);
		 job_title.push("job_title"+ii);
		 address.push("address"+ii);

			var areAllValid = LiveValidation.massValidate( [eval("fname"+ii),eval("lname"+ii),eval("phonenum"+ii)] );
// 			var areAllValid = LiveValidation.massValidate( [eval("fname"+ii),eval("lname"+ii),eval("phonenum"+ii),eval("city"+ii),eval("job_title"+ii),eval("address"+ii)] );
			 //,eval("lname"+ii),eval("phonenum"+ii),eval("city"+ii),eval("job_title"+ii),eval("address"+ii)
		//alert("check  "+areAllValid);
		//alert("allcheck "+flag);
	 	if(areAllValid == false){
	 		flag = false;
	 	}
	 }
	}
	//alert(fname.toString())
	//var areAllValid = LiveValidation.massValidate( [eval(fname.toString()),eval(lname.toString()),eval(phonenum.toString()),eval(city.toString()),eval(job_title.toString()),eval(address.toString())] );//, lname,phonenum,city,job_title,address
	//alert("ranjana"+LiveValidation.massValidate);
	//alert(areAllValid+"====="+flag);
	if(flag){
	$("#save").attr("disabled", true);
	saveAppointment(areAllValid);	
	}
	
	
}


function saveAppointment(areAllValid){
	var Count=0;
	flag = true;
	var lineItemArray = new Array();
	   for(var j=0;j<=eval(tmRowLen);j++)
				{
		   if(rowArray[j]==0 ){  
			//alert(rowId+"ROWWW");
			//alert(document.getElementById("scheduleId"+j).value)
				var lineVoucher= new Object();
				 var fname=document.getElementById("fname"+j).value;
				 var lname=document.getElementById("lname"+j).value;
				 var phonenum=document.getElementById("phonenum"+j).value;
				 var city=document.getElementById("city"+j).value;
				 var job_title=	document.getElementById("job_title"+j).value;
				 var address=	document.getElementById("address"+j).value;
				 var contact_id=	document.getElementById("contact_id"+j).value;
				 //var scheduleId = document.getElementById("scheduleId").value = rowId;
				 
  
				 //lineVoucher.scheduleId=scheduleId;
				 lineVoucher.fname=fname;
				 lineVoucher.lname=lname;
				 lineVoucher.phonenum=phonenum;
				 lineVoucher.city=city;
				 lineVoucher.job_title=job_title;
				 lineVoucher.address=address;
				 lineVoucher.contact_id=contact_id;
				 
				// alert(scheduleId+"SCHEDULEEEE");
					//alert(object.fname);
					
					lineItemArray[Count]=lineVoucher;
					Count=Count+1;

					//alert(JSON.stringify(lineItemArray));
	                
	                document.getElementById("visArray").value=JSON.stringify(lineItemArray); 
	                //document.getElementById("schedule_id").value=rowId; 
	               // alert(document.getElementById("visArray").value);
	  
	     
	 
				}
	            
	 } 
	 var schedule = document.getElementById("schedule_modal_id").value;
    
    $.ajax({
     	type : "POST",
     	url  : "saveNewVisitors.php?scheduleId="+schedule,
     	dataType: 'json',
     	data :
     	{
     		//scheduleId:schedule,
            visArray:JSON.stringify(lineItemArray),
     	},
     
     success: function (o) {
          //alert("kjndkjnk")
     		
    	//$(this).modal('hide'); 
    	window.location.href="appointment.php";
		
     },
     
     })
}


</script>

<div class="content-body">
	<form name="BasicForm" id="BasicForm" method="post"
					onsubmit="return false;">
						
					
						<div class="card">
						<span class="Good-Afternoon-Mahe">
  Visitor Management System
                
</span>
<!-- <label> <b style ="color: blue; font-size : 20px" class="stared">VMS system will be down at 5.30 PM to 8.30 PM on 29th Feb 2024.</b></label>  --> 
<!--<label><b style ="color: blue; font-size : 20px" class="stared">Add Visitor 
<img src='images/Add_visitor.png'  border="0" height="60"> option from apointment list will not be working till 20th Dec 2023.</b></label>
-->
  <div class="Red-tab"><span class="Tab">
  Appointments
</span></div>
<div class="Line-75"></div>
<div class="Line-29"></div>


							<div class="card-head">
								<div class="card-header">
																											
				<div class="form-content-border"> 
							<div class="row mg-right-0">
        					  <!-- <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
        					  <label>Search By</label>
         							<select name='searchBy' id = 'searchBy' class="form-control select2" aria-label="Default select example">
  				                     <option value="VN">Visitor Name</option>
  				                      <option value="P">Phone</option>
  				                     <option value="C">Company</option>
  				                     <option value="H">Host Name</option>
			                           </select> 

                                     
        					  </div> -->
							   <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<label>Search By Visitor Name</label>
        							<input  name="searchData" id="searchData"  type="text" placeholder="" class="form-control" autocomplete="off"><br>
        					  </div>
        					  
							  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<?php if($locationId == 36){?>
         								<label>Search By Visitor Phone and OTP</label>
         							<?php }else{ ?>
         								<label>Search By Visitor Phone</label>
         							<?php }?>
        							<input  name="searchPhone" id="searchPhone"  type="text" placeholder="" class="form-control" autocomplete="off"><br>
        					  </div>
							  
							  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<label>Search By Company Name</label>
        							<input  name="searchCompany" id="searchCompany"  type="text" placeholder="" class="form-control" autocomplete="off"><br>
        					  </div>
        					  
							  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<label>Search By Host Name</label>
        							<input  name="searchHost" id="searchHost"  type="text" placeholder="" class="form-control" autocomplete="off"><br>
        					  </div>
        					  
							</div>
        					  
        				  <div class="row mg-right-0">
        					  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<label>From</label> <input type="date"  id="startDate" name="startDate"  class="form-control"  value=<?php echo $date; ?> />
        						</div>
        					  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<label>To</label> <input type="date"name="endDate" id="endDate" class="form-control"value=<?php echo $date; ?>>
        					  </div>
        					  
        				  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
         							<label>Status</label>
        							<select class="form-control select2"  name ="type" id= "type">
        							 <option value="***">Select ALL</option>
					                 <option value="CI">Current Visitors</option>
						              <option value="CO">Checked Out</option>
						               <option value="NA" selected>Not Arrived</option>
					                  

                                     </select>
        					  </div>
        					  
        					  <div class="col-md-3 form-group floating-label textfield-box textfield-labels">
        					  <label>Multiday</label>
         							<select name='multiday' id = 'multiday' class="form-control select2" aria-label="Default select example">
         							<?php if($locationId != 1){?>
  				                     <option value="0">NO</option>
  				                     <option value="***">ALL</option>
  				                      <option value="1">YES</option>
  				                      <?php }else{ ?>
  				                     <option value="***">ALL</option>
  				                     <option value="0">NO</option>
  				                      <option value="1">YES</option>
  				                      
  				                      <?php }?>
			                           </select> 

                                     
        					  </div>
        					  
                             </div>
                             <div class="row mg-right-0">
                             <div class="col-md-9">
      								<label><b style ="color: red;" class="stared">To Search a visitor, Select Search By option then enter value in Search Box.</b></label>
     		 				  </div>
<!--                              <div class="col-md-9"> 
      								<label><b style ="color: red;" class="stared">System will be down today from 6.30pm .</b></label>
      		 				  </div> -->
                             <div class="col-md-3">
        					 			<button class="btn btn-red btn-xs" type="reset" id="filterReset" onclick="resetForm();" value="reset" style="margin-left:5px;float:right;margin-bottom:24px;">Reset</button>
        					 			<button class="btn btn-red btn-xs" type="submit" id="filterSelected" value="Submit" style="margin-right:5px;float:right;margin-bottom:24px;">Go</button> 
     		 				  </div>
     		 				  </div>
     		 		</div>
					
     		 		<div class="row">
						<h4>
							<b style ="color: red;" class="stared">
								Notice : Due to some maintenance and security reasons the System will down on 8th and 9th December from 1 PM to 2.30 PM.
							</b>
						</h4>
					</div>
     		 		
					<div class="row">
     		 		     <div  class="col-md-9">
     		 				 <div> <h3 class="content-header-title  d-inline-block"><legend>
				<?php  if($_SESSION['userGroupCode']=="MR" || $_SESSION['userGroupCode']=="RU"){?>
				<?php if($locationId !="46"){ ?>

					<?php if($locationId=="36"){?>
			
            <a class="btn btn-red" href="addappointmentMvnChakan.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
			<!-- <a href="addappointmentMvnChakan.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png' id="add-icon" width='20px'></a>-->
            
			<?php //}else if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
            <?php }else if($locationId =="86" || $locationId =="87" || $locationId =="88" || $locationId =="91"){ ?>
			<?php } else{?>
            
				<a class="btn btn-red" href="addappointmentschedule.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
			<!--		<a href="addappointmentschedule.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png'  id="add-icon"  width='20px'></a>-->
			
            <?php } ?>
				<?php }else{ ?>
                
				<a class="btn btn-red" href="addappointmentschedulehostmapl.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
			<!-- <a href="addappointmentschedulehostmapl.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png'  id="add-icon" width='20px'></a> -->
				
                <?php }
                }else if(($locationId !="46") && (($_SESSION['userGroupCode']=="H")  || ($_SESSION['userGroupCode']=="CM") || ($_SESSION['userGroupCode']=="SU") || ($_SESSION['userGroupCode']=="AT") || ($_SESSION['userGroupCode']=="RUCV") )){?>
					<?php if($locationId =="36"){?>
				
                <a class="btn btn-red" href="addappointmentschedulehostMVN.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
           <!-- <a href="addappointmentschedulehostMVN.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png'  id="add-icon"  width='20px'></a> -->
				
                <?php //}else if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                <?php }else if($locationId =="86" || $locationId =="87" || $locationId =="88" || $locationId =="91"){ ?>
				
                <a class="btn btn-red" href="addappointmentscheduleHostDefence.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
			<!-- <a href="addappointmentscheduleHostDefence.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png'  id="add-icon"  width='20px'></a> -->
				
                <?php }else { ?>
                
				<a class="btn btn-red" href="addappointmentschedulehost.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
			<!-- <a href="addappointmentschedulehost.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png'  id="add-icon"  width='20px'></a> -->
            
				<?php } ?>
				<?php }else if($locationId =="46" && (($_SESSION['userGroupCode']=="H")  || ($_SESSION['userGroupCode']=="CM") || ($_SESSION['userGroupCode']=="SU") || ($_SESSION['userGroupCode']=="AT") || ($_SESSION['userGroupCode']=="RUCV"))){?>
				
                <a class="btn btn-red" href="addappointmentschedulehostmapl.php" style="margin-right: 10px;border: 1px solid black;color: white;">Add Appointments</a> 
				<!--	<a href="addappointmentschedulehostmapl.php" style="color: white">&nbsp;<img src='images/add-box-line@3x.png'  id="add-icon"  width='20px'></a> -->
				
                <?php } ?>
                    
				<?php //if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                <?php if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){?>
				<?php }else { ?>
					<img src='images/arrow.png' id="arrow" width='20px'>
				Please click on add to book an Appointment
                <?php } ?>
                </legend></h3></div>
                    </div>

                    <?php if($_SESSION['userGroupCode']=="MR" || $_SESSION['userGroupCode']=="RU") { ?>                   
                    <div class="col-md-3">
                        <button class="btn btn-red" onclick="javascript:generateExport();" style="float:right;margin:5px;">
                            <span class="d-md-block ">Export Excel</span>
                        </button>
                    </div>
                    <?php }?>
                    
				</div>
				<div class="heading-elements">
<!-- 					<button class="btn btn-red "> -->
						<i class="d-md-none d-block ft-plus white"></i> 
<!-- 						<span class="d-md-block ">Add New Record</span> -->
						
												
	
					
				</div>
     		 				  
     		 				<div class="card-content collapse show">
			<div class="card-body card-dashboard" style="padding:0px">
				<div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap4"></div>
				<div class="row">
					<div class="col-sm-12" style="padding-left:0px">
						<table width="100%" class="table table-striped table-bordered custom  " id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info">
						</table>
						<div style="width:1500px">
<div class="note">Note:</div>
<div class="row">
<div class="col-sm-2 note-img"><img border=0 src="images/greensq.jpg" id="redsq"><span style="margin: 8px 24px 16px 16px;">Current Visitors</span></div>
<div class="col-sm-2 note-img"><img border=0 src="images/blacksq.jpg" id="blacksq"><span style="margin: 8px 24px 16px 16px;">Checked Out</span></div>
<div class="col-sm-2 note-img"><img border=0 src="images/redsq.jpg" id="greensq"><span style="margin: 8px 24px 16px 16px;">Not Arrived</span></div>
</div>
					</div>
				</div>
			</div>
		</div>  
     		 				  
							</div> 
							
						</div></div>
					
					

	<div class="modal" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" id="Box">
      <div class="modal-header">
        <div class="modal-title" id="exampleModalLabel"><legend>Add Visitor</legend></div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body-addvisitor">
      
     
      <div class="col-md-2"><button type="button" onclick="addDeptRow();" class="btn btn-red" id="addSchl"><img src="images/add-box-fill@3x.png" width="20px">&nbsp;ADD</button></div>
    	<div id='oTBody0'></div>
<input type="hidden" name="visArray" id="visArray" value=""><br>
 <input type="hidden" id="schedule_modal_id" name="schedule_modal_id" value=""/>
</div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-red" data-dismiss="modal" style="border: 1px solid #e31837;color: #e31837;background-color: transparent !important;">Close</button>
        <button type="button" class="btn btn-red" id="save" onclick="formSubmit();">Save</button>
      </div>
    
    </div>
  </div>
</div>


	<div class="modal" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" aria-hidden="true" data-refresh="true">
  <div class="modal-dialog" role="document" style="overflow-y: hidden; overflow-x: hidden;">
 
    <div class="modal-content" id="Box" style="height:400px" >
    
      <div class="modal-header">
       
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body-addvisitor" style="overflow-y: hidden; overflow-x: hidden;">
      
      <div class="content-body" >
<div class="card">
<div class="card-border" style="margin-top: -12px;">
  
    	<div class="card-header">
    	<legend class="leftmargin">Check Out Time</legend>
        </div>
<div class="card-content collapse show modal-body1" >

<div class="row"> 
         <div class="col-md-8  floating-label textfield-box textfield-labels form-group">
      <label>Out Date<b style ="color: red;" class="stared"> *</b></label>
      <input type="date" name="outDate" class="form-control" id="outDate"  placeholder="" autocomplete="off" /> 
     </div>
       
      </div>
 <div class="row"> 
         <div class="col-md-8  floating-label textfield-box textfield-labels form-group">
      <label>Out time<b style ="color: red;" class="stared"> *</b></label>
      <input type="time" name="outTime" class="form-control" id="outTime"  placeholder="" autocomplete="off" /> 
     </div>
       
      </div>
      <input type="hidden" name="user_date" id="user_date" value=""><br>
     <input type="hidden" id="schedule_modal_id1" name="schedule_modal_id1" value=""/>
     <input type="hidden" id="loc_inout_id1" name="loc_inout_id1" value=""/>
     <input type="hidden" name="user_date_flag" id="user_date_flag" value="">
     
    
      </div>
      
    </div>
    
   
    </div>
    </div>
    
   
</div>
 <div class="modal-footer">
        <button type="button" class="btn btn-red" data-dismiss="modal" style="border: 1px solid #e31837;color: #e31837;background-color: transparent !important; float:left;">Close</button>
        <button type="button" class="btn btn-red" id="saveCheckOut" onclick="checkOutUser();" >Save</button>
      </div>
  
    </div>
   
  </div>
</div>


						<input type="hidden" id="pkId" name="pkId" value="<?php echo htmlspecialchars($_REQUEST["pkId"]) ?>" /> 
        				<input type="hidden" id="client_id" name="client_id" value="" />
        				
						<input type="hidden" id="editview" name="editview" value="<?php echo htmlspecialchars($_REQUEST["editview"]) ?>" />
		
		</form>
		<form name="clients" action="client.php" method="post">
			<input type="hidden" name="clientId" id="clientId">
		</form>
</div>



<style>
.modal-body{
    height: 80vh;
    overflow-y: auto;
}
</style>
<script type="text/javascript">


var date = new Date();
var date = new Date((typeof date === "string" ? new Date(date) : date).toLocaleString('en-US', { timeZone: '<?php echo $dateZone ?>', hour24: true }));


var rowArray = new Array();
var tmRowLen = -1;
function addDeptRow(rowId)//add dept row
{
    //alert(document.getElementById('schedule_id').value);
    //alert(rowId+'IN ADD ROW');
	tmRowLen++;
	
	 //tmRowLen = tmRowLen+1;
    var newid = tmRowLen;

    
    $("#oTBody0").append('<div class="row Main mt-3">'+
    	    '<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value"><label>First Name</label><input type="text" class="form-control" name="fname'+tmRowLen+'" id="fname'+tmRowLen+'"    placeholder=""  autocomplete="off"  /></div>'+
    	    '<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value"><label>Last Name</label><input type="text" class="form-control" name="lname'+tmRowLen+'" id="lname'+tmRowLen+'"  placeholder=""  autocomplete="off" /></div> '+
			'<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value"><label>Mobile</label><input type="text" class="form-control" name="phonenum'+tmRowLen+'" id="phonenum'+tmRowLen+'" onkeyup="extractNumber(this);" onblur="extractNumber(this);" placeholder=""  autocomplete="off" /></div> '+
			'<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value"><label>City</label><input type="text" class="form-control" name="city'+tmRowLen+'" id="city'+tmRowLen+'"  placeholder=""  autocomplete="off" /></div> '+
			'<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value"><label>Job Title</label><input type="text" class="form-control" name="job_title'+tmRowLen+'" id="job_title'+tmRowLen+'"  placeholder=""  autocomplete="off" /></div>'+
			'<div class="col-md-3 floating-label textfield-box textfield-labels form-group typeahead has-value "><label>Address</label><input type="text" class="form-control"  name="address'+tmRowLen+'" id="address'+tmRowLen+'"  placeholder=""  autocomplete="off" /></div> '+
			'<div class="col-md-2 "><input type="hidden" name="contact_id'+tmRowLen+'" id="contact_id'+tmRowLen+'" value = "-1" /><input type="hidden" name="scheduleId" id="scheduleId" value = "0" /></div> '+
			'<div class="col-md-2"><button type="button"  id="delete" onclick="tmRemove('+tmRowLen+');" class="btn btn-red">DELETE</button></div></div>')
  
    	    rowArray[tmRowLen]=0;
     	   //alert(tmRowLen);
          searchVis(tmRowLen,rowId);
         
          
          
} 





function addAppointment(){
	 window.location.href="addappointmentschedule.php";
		
}



function addClient()
{
	 window.location.href="addclients.php";
}

searchfilter = <?php echo json_encode($_SESSION['search']); ?>;
$(document).ready(function(){
    for (var prop in searchfilter) {
      if (searchfilter.hasOwnProperty(prop)) { 
          // or if (Object.prototype.hasOwnProperty.call(obj,prop)) for safety...
        if($('#'+prop).length){
//             alert("prop: " + prop + " value: " + searchfilter[prop])
            if(prop!='module')
                $('#'+prop).val(searchfilter[prop]).change();
        }else{
        }
      }
    }
            
});

function resetForm(){

$("#type").val("NA").change();
$("#multiday").val("0").change();
document.BasicForm.reset();

}



var editor;
var moduleId =0;
var randomnumber=Math.floor(Math.random()*100000000);
$(document).ready(function() {


	var month = date.getMonth()+1;
	    var day = date.getDate();
	    var year = date.getFullYear();
	    var minYear = date.getFullYear()-3;

	    if(month == 12){
	    	maxMonth = '01';
	    	maxYear = year+1;
	    }else{
	    	maxMonth = month+1;
	    	maxYear= year;
	    }

	    if(month < 10){
	        month = '0' + month.toString();
	        maxMonth = '0' + maxMonth.toString();
	    }
	    if(day < 10){
	        day = '0' + day.toString();
	    }

	    var minDate = minYear + '-' + month + '-' + day;
	    var maxDate = maxYear + '-' + maxMonth + '-' + day

// 	    alert("Min Date "+minDate+" Max Date "+maxDate)

	    $('#startDate').attr('min', minDate);
	    $('#startDate').attr('max', maxDate);
	    $('#endDate').attr('min', minDate);
	    $('#endDate').attr('max', maxDate);

	var groupColumn = 2;
    /************************************
	*       Basic initialisation        *
	************************************/
	var rows_selected = [];
	var custom = $('.custom').DataTable( {
    	"scrollX": true,
        dom: 'C<"clear">lfrtip',
       // responsive: true,
    	"scrollCollapse": true,
        "lengthChange": false,
    	"info":false,
    	"searching":false,
    	"processing": true,
        "serverSide": true,
        "ajax": {
             "url": "appointment_proxy.php?module="+moduleId+"&ran="+randomnumber,
             "dataSrc": "records",
             "type": "POST",
             "data": function(d){

            	 d.searchData=document.getElementById('searchData').value;
            	 d.searchPhone=document.getElementById('searchPhone').value;
            	 d.searchCompany=document.getElementById('searchCompany').value;
            	 d.searchHost=document.getElementById('searchHost').value;
            	 d.startDate=document.getElementById('startDate').value;
            	 d.endDate=document.getElementById('endDate').value;
            	 d.multiday=document.getElementById('multiday').value;
//             	 d.searchBy=document.getElementById('searchBy').value;
            	 d.type=document.getElementById('type').value;
       		 }
         	
         },
         'order': [[2, 'asc']],
         "pageLength": 25	,
         language: {
        	    paginate: {
        	      next: '<img src="images/lessthan.png" />', // or '→'
        	      previous: '<img src="images/greaterthan.png" />' // or '←' 
        	    }
        	  },
         
         // for row styling purposes
                 	"columns":[  

             	<?php if(($_SESSION['userGroupCode']=="RU") || ($_SESSION['userGroupCode']=="MR")){?>

             			{'title': 'Edit',  'data':null, 'visible':true , 'render': function (data, type, full, meta) { 
                         	if (data.dateflag==0){
//                      			return '<a  class="editor_edit" ><img src="images/edit-2-fill@2x.png" width="15px"> </a>'                             	
                         	<?php //if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                            <?php if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){ ?>
                             	 if(data.approveFlag == 1){
                         			return '<a  class="editor_edit" ><img src="images/edit-2-fill@2x.png" width="15px"> </a>'
                             	}else{
                         			return '<a  class="" ></a>'
                             	} 
                         		<?php }else{?>
                         			return '<a  class="editor_edit" ><img src="images/edit-2-fill@2x.png" width="15px"> </a>'
                         		<?php }?>
							}else{
                     			return '<a  class="" ></a>'
							} 
             			}
         			},
                     <?php }else{?>
                     	{'title': 'Edit',  'data':null, 'visible':true , 'render': function (data, type, full, meta) { 
                         	<?php //if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                            <?php if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){?>
                         	if(data.approveFlag == 0){
                             	if(data.dateflag==0){
                                    if(data.check_in_time==null){
                                    	return '<a  class="editor_edit" ><img src="images/edit-2-fill@2x.png" width="15px"></a>' 
                                    }else{
                                    	return '<a  class="" ></a>'
                                    }
                  				}else{
                     				return '<a  class="" ></a>'
                     			} 
                         	}else{
                     			return '<a  class="" ></a>'
                         	}
                 			
                         	<?php }else{ ?>
                         	if (data.dateflag==0){
                             	 if(data.check_in_time==null){
                         			return '<a  class="editor_edit" ><img src="images/edit-2-fill@2x.png" width="15px"></a>' 
                     				}else{
                         				return '<a  class="" ></a>'
                     				}
                  				}else{
                     			return '<a  class="" ></a>'
                     			} 
                 			<?php }?>
                 			}
             			},
                     	<?php }?>

                   // {'title': 'Visitor Name','data':'first_name',    'orderable':true, 'visible':true ,'render': function (data, type, full, meta) { if (data.appointment_date >= '<?php //echo $currentdate ?>' ){	return "<img border=0 src='images/blacksq.jpg' height='12' width='12'>"}else{return "<img border=0 src='images/greensq.jpg' height='12' width='12'>"}	}},
                     	 

                     	<?php if(($_SESSION['userGroupCode']=="RU") || ($_SESSION['userGroupCode']=="MR")){?>
                             	{'title': 'Print Badge',  'data':null, 'visible':true , 'render': function (data, type, full, meta) { 
                                     	if (data.dateflag==0){
                                     	<?php if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91 ){ ?>
                                     	  if(data.approveFlag==1){ 
                                     		  return '<a  class="print_badge" >Print Badge</a>'
              							  }else{
                                 			return '<a  class="" ></a>'
                                     	  }
                                 		<?php }else{?>
                             			  return '<a  class="print_badge" >Print Badge</a>'
                                 		<?php }?>
                                        }else{
                                 			return '<a  class="" ></a>'
            							} 
                         			}
                     			},
                             <?php }?>
                     	 
                     	<?php if($locationId == 36 ||  $locationId == 64 ){ ?>
                 	 	{'title': 'Safety Check', 'data': null, 'visible':true , 'render': function (data, type, full, meta){ 
                     	 	if (data.safety_flag==0){
									return '<center><img src="images/red_cross.png" width="15px"></a>' 
                 			}else{
                 				return '<center><img src="images/accept.png" width="15px"></a>' 
                 			} 
                 		}
                     	},
                 	 <?php } ?>
                     
                   
                 	 <?php //if(($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80) && $_SESSION['userGroupCode'] == 'H'){ ?>
                     <?php if(($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91) && $_SESSION['userGroupCode'] == 'H'){ ?>
                 	 {'title': 'Visitor Name', 'data':null, 'orderable':true , 'visible':true, 'render': function (data, type, full, meta) {
//           			return '<a  class="view_record" >'+data.first_name+'</a>' 
				//	return "<center><a class=check>Check Out</a></center></center>" 
                    	 return '<center><a href="#" class="view_record" style ="color: #e50000;" id="visitor_name">'+data.first_name+'</a></center>' 
                    	 }
                 	},
                 	 <?php }else{ ?>
                 	 {'title': 'Visitor Name',  'data': 'first_name','orderable':true , 'visible':true },
                 	 <?php } ?>
                 	 
                     	 //{'title': 'Visitor Name',  'data': 'first_name','orderable':true , 'visible':true },
                         
                     	 <?php if($_SESSION['userGroupCode']!="H"){?>
//                      	 {'title': 'Visitor Type',  'data': 'visitor_type_name','orderable':true , 'visible':true },
//                      	{'title': 'Reason',  'data': 'purpose_name','orderable':true , 'visible':true },
                     	<?php }?>
                     	{'title': 'Company',  'data': 'client_name','orderable':true , 'visible':true },
                     	{'title': 'Mobile',  'data': 'mobile','orderable':true , 'visible':true },
                     	 <?php if($_SESSION['userGroupCode']!="H"){?>
                     	{'title': 'Host [Dept]- [Phone]',  'data': 'dept_name','orderable':true , 'visible':true },
                     	 <?php }?>
                      	{'title': 'Appointment Date',  'data': 'appointment_date','orderable':true , 'visible':true },
                        <?php //if($locationId == 75 || $locationId == 76 || $locationId == 77){?>
                        <?php if($locationId == 86 || $locationId == 87 || $locationId == 88 ){ ?>
                     	{'title': 'Waiting For Approval',  'data':null, 'visible':true , 'render': function (data, type, full, meta) { 
//                      	alert(data.approveFlag+'   '+data.dateFlag+'   '+data.approval_type)

                        if (data.dateflag==0){ 
                         	    if(data.approveFlag == 1){
                         	        return "<b>Approved</b>"
                         	    }else if (data.approveFlag == 2 || data.approveFlag == 4 ){
                         	        return "<b>Disapproved</b>"
                     	        }else if (data.approveFlag == 3 ){
                          	        return "<b>Pending From COO/Plant Head</b>"
                      	        }else if (data.approveFlag == 0 ){
                          	        return "<b>Pending From HOD</b>"
                      	        } 	
						}else{
							 if(data.approveFlag == 1){
                      	        return "<b>Approved</b>"
                      	    }else if (data.approveFlag == 2 || data.approveFlag == 4 ){
                      	        return "<b>Disapproved</b>"
                  	        }else if (data.approveFlag == 3 ){
                      	        return "<b>Pending From COO/Plant Head</b>"
                  	        }else if (data.approveFlag == 0 ){
                      	        return "<b>Pending From HOD</b>"
                  	        }
						} 
                     
             			}
         			},
                      	<?php //}else if ($locationId == 80){ ?>
                        <?php }else if ($locationId == 91 ){ ?>
                      	{'title': 'Waiting For Approval',  'data':null, 'visible':true , 'render': function (data, type, full, meta) { 
//                      	alert(data.approveFlag+'   '+data.dateFlag+'   '+data.approval_type)

                        if (data.dateflag==0){ 
                         	    if(data.approveFlag == 1){
                         	        return '<b>Approved by '+data.approval_name+'</b>'
                         	    }else if (data.approveFlag == 2 || data.approveFlag == 4 ){
                         	        return '<b>Disapproved by '+data.approval_name+'</b>'
                     	        }else if (data.approveFlag == 3 ){
                          	        return "<b>Pending From COO/Plant Head</b>"
                      	        }else if (data.approveFlag == 0 ){
                          	        return "<b>Pending From HOD</b>"
                      	        } 	
						}else{
							 if(data.approveFlag == 1){
                      	        return '<b>Approved by '+data.approval_name+'</b>'
                      	    }else if (data.approveFlag == 2 || data.approveFlag == 4 ){
                      	        return '<b>Disapproved by '+data.approval_name+'</b>'
                  	        }else if (data.approveFlag == 3 ){
                      	        return "<b>Pending From COO/Plant Head</b>"
                  	        }else if (data.approveFlag == 0 ){
                      	        return "<b>Pending From HOD</b>"
                  	        }
						} 
                     
             			}
         			},
                      	<?php }?>
                       
                     	{'title': 'Created Time',  'data': 'created_time','orderable':true , 'visible':true },
                     	{'title': 'Check In',  'data': 'check_in_time','orderable':true , 'visible':true },               	
                     	{'title': 'Check Out Time',   'data': 'check_outTime','orderable':true , 'visible':true },
                     	{'title': 'Check Out Date',   'data': 'check_out_date','orderable':true , 'visible':true },
                     	{'title': 'In Time',   'data': 'appointment_in_time','orderable':true , 'visible':true },
                     	{'title': 'Out Time',   'data': 'appointment_out_time','orderable':true , 'visible':true },


                     	<?php if($_SESSION['userGroupCode']=="MR" || $_SESSION['userGroupCode']=="RU"||$locationId==36){?>

                     	<?php //if($locationId == 80){?>
                        <?php if($locationId == 91){?>

                     	<?php }else {?>
                     	
                     	{'title': 'Add Visitor',  'data':null,'orderable':true , 'visible':true , 'render': function (data, type, full, meta) { 
                         	if (data.dateflag==0){ 
                             	return "<center><a href=# class=get_visitor><button class='btn btn-red'> Add Visitor </button> </a></center>" 
                             	}else{
                                 	return "<b></b>"
                                } 
                         	}
                     	},
                     	<?php }?>
                     	
                     	<?php }else{?>
                     	{'title': 'Add Visitor',  'data':null,'orderable':true , 'visible':true , 'render': function (data, type, full, meta) { 
                         	if (data.dateflag==0 ){ 
                             	return "<button class='btn btn-red add_visitor' data-toggle='modal' data-target='#exampleModal' id='btn-show-modal'>Add Visitor</button>" 
                             	} else{
                                 	return "<b></b>"
                                } 
                         	}
                     	},
                     	<?php }?>

                     	{'title': 'Status','data':null,    'orderable':true, 'visible':true , 'visible':true,	'render': function (data, type, full, meta) { if (data.check_out_time != null ){	return "<center><img border=0 src='images/blacksq.jpg' id='blacksq'></center>"}else if(data.check_out_time == null && data.check_in_time != null ) {return "<center><img border=0 src='images/greensq.jpg' id='redsq'></center>"}else{return "<center><img border=0 src='images/redsq.jpg' id='greensq'></center>"}	}},    	
                  			<?php 
                  				//}else 
                  				if(($_SESSION['userGroupCode']=="RU") || ($_SESSION['userGroupCode']=="MR")){
                  				?>
                  				{'title': 'Action', 'data': null, 'orderable': true, 'visible': true, 'render': function (data, type, full, meta) {
                  				    
                  				  if (data.dateflag==0){ 
                  					//alert(data.check_in_time+'   '+data.check_out_time)
                  					
                  				    <?php if($locationId == 5) { ?>
                  				  if ((data.check_in_time != null && data.check_out_time == null) || data.check_out_time == "" )
            						{
            							return "<center><a class=check>Check Out</a></center></center>" 
            						}else {
            							return "<center><a class=check>Check In</a></center>" 
            						}

                  				    <?php //}else if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                                    <?php }else if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91 ){ ?>
									if(data.approveFlag == 1){
										if ((data.check_in_time != null && data.check_out_time == null) || data.check_out_time == "" )
                						{
                							return "<center><a class=check>Check Out</a></center></center>" 
                						}else if(data.check_out_time != null){
                							return "<b></b>"
                						}else {
                							return "<center><a class=check>Check In</a></center>" 
                						}
                                    }else{
                                    	return "<b></b>"
                                    }
          						
                  				    <?php }else {?>

                    				  if ((data.check_in_time != null && data.check_out_time == null) || data.check_out_time == "" )
              						{
              							return "<center><a class=check>Check Out</a></center></center>" 
              						}else if(data.check_out_time != null){
              							return "<b></b>"
              						}else {
              							return "<center><a class=check>Check In</a></center>" 
              						}
                  				    
                  				    <?php }?>
                  				    
                  						if ((data.check_in_time != null && data.check_out_time == null) || data.check_out_time == "" )
                  						{
                  							return "<center><a class=check>Check Out</a></center></center>" 
                  						}else if(data.check_out_time != null){
                  							return "<b></b>"
                  						}else {
                  							return "<center><a class=check>Check In</a></center>" 
                  						}
                  					}else if(data.dateflag==1 && data.check_in_time != null) {
                  					// alert(data.check_in_time+'   '+data.check_out_time)
                  						if((data.check_in_time != null && data.check_out_time == null) || data.check_out_time == "")
                  						{
                  							return "<center><button class='btn btn-red check' data-toggle='modal' data-target='#exampleModal1' id='btn-show-modal'>Check Out</button></center></center>" 
                  						}else {
                  							return "<b></b>"
                  						} 
                  					} else {
                  						return "<b></b>"
                  					}
                  				    
                  				}},
                  				<?php } else {?>
                  				<?php }?>
                  	
                             		
                     	 <?php if(($_SESSION['userGroupCode']=="RU")){?>
							{'title': 'Delete',  'data':null,'orderable':true , 'visible':true , 'render': function (data, type, full, meta) {
                             	if (data.dateflag==0){
        							if (data.check_in_time != null ||data.check_out_time != null){
        								return "<center><a href=#></a></center>" 
        							}else{
        								<?php //if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                                        <?php if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){ ?>
										if(data.dateFlag == 0){
											return "<center><a href=# class=editor_delete id=delete><img src='images/delete-bin-6-line@2x.png' width='20px'></a></center>" 
										}else{
                         			 		return '<center><a></a></center>'
										}
										<?php }else{ ?>
										return "<center><a href=# class=editor_delete id=delete><img src='images/delete-bin-6-line@2x.png' width='20px'></a></center>" 
										<?php } ?>
//        								return "<center><a href=# class=editor_delete id=delete><img src='images/delete-bin-6-line@2x.png' width='20px'></a></center>" 
        							}
        						}else{
                         			return '<center><a></a></center>'
        						} 
        					}},
                        <?php } else if(($_SESSION['userGroupCode']=="MR")){?>
                     			{'title': 'Delete',  'data':null,'orderable':true , 'visible':true , 'render': function (data, type, full, meta) {
                     			return '<center><a></a></center>'
                     			}},
                     	<?php }else{?>

                    	{'title': 'Delete',  'data':null,'orderable':true , 'visible':true , 'render': function (data, type, full, meta) {
                            <?php //if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
                            <?php if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){ ?>
                            if(data.approveFlag == 0){
    							if (data.dateflag==0) {
    								if(data.check_in_time==null){ 
    									return "<center><a href=# class=editor_delete id=delete><img src='images/delete-bin-6-line@2x.png' width='20px'></a></center>" 
                         			}else{
                             			 return '<center><a></a></center>'
    								}
    							}else{
                         			return '<center><a></a></center>'
    							}
                            }else{
                     			return '<center><a></a></center>'
                            }
    					   <?php }else{ ?>
    					   if (data.dateflag==0) {
								if(data.check_in_time==null){ 
									return "<center><a href=# class=editor_delete id=delete><img src='images/delete-bin-6-line@2x.png' width='20px'></a></center>" 
                    			}else{
                        			 return '<center><a></a></center>'
								}
							}else{
                    			return '<center><a></a></center>'
							}
                           <?php }?>
						}},
						
                     		<?php }?>

						],
			  	          
          });

	 // Order by the grouping
    $('#example tbody').on( 'click', 'tr.group', function () {
        var currentOrder = table.order()[0];
        if ( currentOrder[0] === groupColumn && currentOrder[1] === 'asc' ) {
            table.order( [ groupColumn, 'desc' ] ).draw();
        }
        else {
            table.order( [ groupColumn, 'asc' ] ).draw();
        }
    } );


    $('.custom').on('click', 'a.print_badge', function (e) {
       // alert("bbb");
        e.preventDefault();
        
        var $row = $(this).closest('tr');
        if($row.attr('class')=="child"){
        	$row = $row.prev();
        }
	    // Get row data
	    var data = custom.row($row).data();
	    // Get row ID
	    
		var schedule_id = 'schedule_id';
		var mvmlPassno = 'mvmlPassno';
		var employee_visitor = 'employee_visitor';
		var check = 'check_in_time';
		var check11 = 'check_out_time';
		var appointment = 'appointment_date';
		var check_in = data[check]
		var check_out = data[check11]

// 		alert(data[schedule_id]+'    '+data[employee_visitor])
//        	print_badge(check_in,rowId,check_out,appointment_date);

		var randomnumber=Math.floor(Math.random()*100000000); 
		var location_id = <?php echo $locationId ?>;
		 
		<?php if($locationId==29){?>	
			window.open("/badge4.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==55){?>
			window.open("/badgeMT.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==46){?>
			window.open("/badgenew1.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==1){?>
			window.open("/badgeMRV.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==25){?>   
			window.open("/badge-asnsk.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==39){?>
			window.open("/badgenew.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==83){?>
			window.open("/mana_badge.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==84){?>
			window.open("/magna_badge.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==53){?>
			window.open("/badge5.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==56){?>
			window.open("/mhelbadge.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&mvmlPassNo="+mvmlPassNo+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==54){?>   
			window.open("/badge_jaipur.php?&schedule_id=<?php echo htmlspecialchars($_REQUEST["schedule_id"]) ?>&employee=<?php echo htmlspecialchars($employee_visitor) ?>&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
    	<?php } else if($locationId==85){?>
			window.open("/stcbadge.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&mvmlPassNo="+mvmlPassNo+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==64){?>
			window.open("/badge1.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&mvmlPassNo="+mvmlPassNo+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==38){?>
			window.open("/accelobadge.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php }else if($locationId==36){?>
				window.open("/MVMLCHAKANbadge.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&mvmlPassNo="+mvmlPassNo+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=550,width=1500,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==61 || $locationId==62 ){?>
			window.open("/badgevemtchakan.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&mvmlPassNo="+mvmlPassNo+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=550,width=1500,scrollbars=0,resizable='disallow'");
		<?php } else if($locationId==5){?>
			window.open("badgeasknd.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
        <?php } else{?>
			window.open("badge1.php?&schedule_id="+data[schedule_id]+"&employee="+data[employee_visitor]+"&print=1&randnum="+randomnumber, "mywindow","status=0,toolbar=0,height=320,width=890,scrollbars=0,resizable='disallow'");
		<?php } ?>
		
	    
    } ); 


 // Edit record
    $('.custom').on('click', 'a.editor_edit', function (e) {
       // alert("bbb");
        e.preventDefault();
        
        var $row = $(this).closest('tr');
        if($row.attr('class')=="child"){
        	$row = $row.prev();
        }
	    // Get row data
	    var data = custom.row($row).data();
	    // Get row ID
	    
		var pk = 'schedule_id';
		var check = 'check_in_time';
		var check11 = 'check_out_time';
		//alert(data[appointment_date]);
		var appointment = 'appointment_date';
		//alert( data[appointment_date]);
		var check_in = data[check]
		var check_out = data[check11]
		
		//alert(check_in)
	    var rowId = data[pk];
	    var appointment_date = data[appointment]
		
       	edit(check_in,rowId,check_out,appointment_date);
        
    } ); 
    
    
    function edit(check_in,rowId,check_out,appointment_date){
  
     var schedule_id = rowId;
         
    document.getElementById("clientId").value = clientId;
    document.getElementById("schedule_id").value = schedule_id;
   // document.getElementById("appointment_date").value = appointment_date;
   	
   	
   	
   	
   	<?php if(($_SESSION['userGroupCode']=="H") || ($_SESSION['userGroupCode']=="CM") || ($_SESSION['userGroupCode']=="SU")  || ($_SESSION['userGroupCode']=="AT")){?>
	
	//alert("nagpur"+check_in);
	if(check_in == null){
		
    <?php if($locationId==36){?>
    	//alert("nnnnnnnnnn");
    	
         window.location.href = "addappointmentschedulehostMVN.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";	
    <?php //}else if($locationId==29){?>
    	//alert("meraaaaaaaaa");
       //  window.location.href = "addappointmentschedulehostworli.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";
    <?php //}else if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
    <?php }else if($locationId =="86" || $locationId =="87" || $locationId =="88" || $locationId =="91"){ ?>
         window.location.href = "addappointmentscheduleHostDefence.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";
    <?php }else{?>
    	//alert("meraaaaaaaaa");
         window.location.href = "addappointmentschedulehost.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";
    <?php }?>   
                                         
  }
  else{
  	
	}
	<?php }else{?>
		//alert("kdhitij")
	if(check_out!=null){
		//alert("annaaaaaaa") 
   <?php if($locationId==36){?>
   	 window.location.href = "addappointmentMvnChakan.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
 	
    <?php //}else if($locationId==29){?>
//    	window.location.href = "addappointmentscheduleWorli.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";

    <?php }else{?>
    	window.location.href = "addappointmentschedule.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";

    <?php }?> 
   }else{
   <?php if($locationId==36){?>
  window.location.href = "addappointmentMvnChakan.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";	
    <?php //}else if($locationId==29){?>
 //window.location.href = "addappointmentscheduleWorli.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";
    <?php }else{?>
 window.location.href = "addappointmentschedule.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";
    <?php }?> 
}
<?php }?>
					
					
					
   	
  
}



 $('.custom').on('click', 'a.view_record', function (e) {
  // alert("bbb");
  e.preventDefault();

  var $row = $(this).closest('tr');
  if($row.attr('class')=="child"){
   $row = $row.prev();
  }
  // Get row data
  var data = custom.row($row).data();
  // Get row ID

  var pk = 'schedule_id';
  var check = 'check_in_time';
  var check11 = 'check_out_time';
  var appointment = 'appointment_date';
  var check_in = data[check]
   var check_out = data[check11]

   //alert(check_in)
   var rowId = data[pk];
  var appointment_date = data[appointment]

   view(check_in,rowId,check_out,appointment_date);

 } ); 

function view(check_in,rowId,check_out,appointment_date){


        var schedule_id = rowId;
            
       document.getElementById("clientId").value = clientId;
       document.getElementById("schedule_id").value = schedule_id;
      // document.getElementById("appointment_date").value = appointment_date;
      	
      	<?php if($_SESSION['userGroupCode']=="H"){?>
   	
//    	if(check_in == null){
   		
       <?php if($locationId==36){?>
       	//alert("nnnnnnnnnn");
       	
            window.location.href = "addappointmentschedulehostMVN.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";	
       <?php //}else if($locationId==29){ ?>
            //window.location.href = "addappointmentschedulehostworli.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
       <?php //}else if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
       <?php }else if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){?>
//        	alert("meraaaaaaaaa");
             window.location.href = "addappointmentscheduleHostDefence.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
//            window.location.href = "addappointmentschedulehost.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
       <?php }else{ ?>   
            window.location.href = "addappointmentschedulehost.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
       <?php }?>   
                                            
    /*  }
     else{
     	
   	} */
   	<?php }else{?>

      <?php if($locationId==36){?>
      	 window.location.href = "addappointmentMvnChakan.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
    	
       <?php //}else if($locationId==29){ ?>
            //window.location.href = "addappointmentscheduleWorli.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"";
       <?php //}else if($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80){?>
       <?php }else if($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91){?>
//        	alert("meraaaaaaaaa");
//             window.location.href = "addappointmentscheduleHostDefence.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
            window.location.href = "addappointmentschedule.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";
       <?php }else{?>
       	window.location.href = "addappointmentschedule.php?schedule_id="+schedule_id+"&appointment_date="+appointment_date+"&preview=1";

       <?php }?> 
      
   <?php }?>
   
}


    
 $('.custom').on('click', 'a.check', function (e) {
//         alert("bbb");
        e.preventDefault();
        
        var $row = $(this).closest('tr');
        if($row.attr('class')=="child"){
        	$row = $row.prev();
        }
	    // Get row data
	    var data = custom.row($row).data();
	    // Get row ID
	    
		var pk = 'schedule_id';
		
		var check = 'check_in_time';
		var check11 = 'check_out_time';
		var multiday = 'multiday';
		var dateflag = 'dateflag';
		//alert(data[appointment_date]);
		var appointment = 'appointment_date';
		var loc_inout_id = 'loc_inout_id';
		//alert( data[appointment]);
		var check_in = data[check]
		var check_out = data[check11]
		var multiday_appointment = data[multiday]
		var date_flag = data[dateflag]
		var appointment_date = data[appointment]
		var loc_inout_id = data[loc_inout_id]
		
		//alert(appointment_date)
		
		
	    var rowId = data[pk];
       	
       	  	edit1(check_in,rowId,loc_inout_id,check_out,multiday_appointment);
       	
        
    } );

   
     function edit1(check_in,rowId,loc_inout_id,check_out,multiday_appointment){
        // alert("ranjana"+check_out+multiday_appointment+rowId);
   
     var schedule_id = rowId;
     
     
     if(check_in == null &&  multiday_appointment == 0 ){
		
    <?php if($locationId==36){?>
    	//alert("nnnnnnnnnn");
    	
         window.location.href = "addappointmentMvnChakan.php?schedule_id="+schedule_id ;	
    <?php //}elseif($locationId==29){?>
    	//alert("meraaaaaaaaa");
         //window.location.href = "addappointmentscheduleWorli.php?schedule_id="+schedule_id ;
    <?php }else{?>
    	//alert("meraaaaaaaaa");
         window.location.href = "addappointmentschedule.php?schedule_id="+schedule_id ;
    <?php }?>   
                                         
  }else if (check_in == null){
	 
      
	 <?php if($locationId== 5 || $locationId== 24){?>
      
	  actualin(schedule_id);
	  <?php }else{ ?>

	  
	  <?php if($locationId==36){?>
  	//alert("nnnnnnnnnn");
  	
       window.location.href = "addappointmentMvnChakan.php?schedule_id="+schedule_id ;	
  <?php }else{?>
  	//alert("meraaaaaaaaa");
       window.location.href = "addappointmentschedule.php?schedule_id="+schedule_id ;
  <?php }?>   
	  
	  
	  <?php }?> 
      }

	  
  else if( check_out == null ){
//        alert("single day");
  	   actualout(schedule_id,loc_inout_id);
	}
	else{
// 		alert("ggggg");
	actualin(schedule_id);
}
     
     }


     $('.custom').on('click', 'button.check', function (e) {
//          alert("bb,,,,,,,b");
         e.preventDefault();
         
         var $row = $(this).closest('tr');
         if($row.attr('class')=="child"){
         	$row = $row.prev();
         }
    	    // Get row data
    	    var data = custom.row($row).data();
    	    // Get row ID
    	    
    		var pk = 'schedule_id';
    		
    		var check = 'check_in_time';
    		var check11 = 'check_out_time';
    		var multiday = 'multiday';
    		var dateflag = 'dateflag';
    		//alert(data[appointment_date]);
    		var appointment = 'appointment_date';
    		var loc_inout_id = 'loc_inout_id';
    		//alert( data[appointment]);
    		var check_in = data[check]
    		var check_out = data[check11]
    		var multiday_appointment = data[multiday]
    		var date_flag = data[dateflag]
    		var appointment_date = data[appointment]
    		var loc_inout_id = data[loc_inout_id]
    		 var rowId = data[pk];
    		
    		
    		
    		document.getElementById("schedule_modal_id1").value = rowId;
    		document.getElementById("user_date").value = appointment_date;
    		document.getElementById("user_date_flag").value = date_flag;
    		document.getElementById("loc_inout_id1").value = loc_inout_id;

    		$('body').on('hidden.bs.modal', '.modal', function () {
    		    $(this).find('.modal-body').empty();
    		});

    	
     } ); 
        
        
        
         
     
     
    
     
    
    //RFID send
    $('.custom').on('click', 'a.rfid_send', function (e) {
    	
        e.preventDefault();
        
        var $row = $(this).closest('tr');
        if($row.attr('class')=="child"){
        	$row = $row.prev();
        }
	    // Get row data
	    var data = custom.row($row).data();
	    // Get row ID
	    
		var pk = 'schedule_id';
	    var rowId = data[pk];
		
       	sendrfid(rowId);
        
    } );
    
    // Get Contact
    $('.custom').on('click', 'a.get_visitor', function (e) {
        e.preventDefault();
        
        var $row = $(this).closest('tr');
        if($row.attr('class')=="child"){
        	$row = $row.prev();
        }
	    // Get row data
	    var data = custom.row($row).data();
	    // Get row ID
	    
		var pk = 'schedule_id';
	    var rowId = data[pk];
		
	    visitor_add(rowId);
         //alert(rowId);
        
    } );



    


    function visitor_add(rowId)
    {
         //alert(document.getElementById("schedule_id").value)
        //alert(rowId);
        var schedule_id = rowId;
    	document.getElementById("clientId").value = clientId;
    	//document.getElementById("schedule_id").value = schedule_id;
    	<?php if($_SESSION['userGroupCode']=="MR" || $_SESSION['userGroupCode']=="RU"){ 
        if($locationId==36) { ?>
    	//alert('if');
    	    document.BasicForm.action = "addappointmentMvnChakan.php?schedule_id="+schedule_id+"&copy1=copy";
    	    <?php  //}else if($locationId==29){?>
    	   // alert('else');
    	//document.BasicForm.action = "addappointmentscheduleworli.php?schedule_id="+schedule_id+"&copy1=copy";
    	<?php }else{?>
    	   // alert('else');
    	document.BasicForm.action = "addappointmentschedule.php?schedule_id="+schedule_id+"&copy1=copy";
    	<?php } }else{?>
    	<?php if($locationId==36){?>
    	document.BasicForm.action = "addappointmentschedulehost.php";
    	<?php //}else if($locationId==29){?>
    	   // alert('else');
    	//document.BasicForm.action = "addappointmentschedulehostWorli.php";
    	<?php }else{?>
    	//document.BasicForm.action = "saveNewVisitors.php?schedule_id="+schedule_id+"";
    	<?php }?>
		<?php }?>
    	document.BasicForm.submit();
    }
    
      $('#filterSelected').click(function(){
    	count=0;	   	
    	custom.ajax.reload();
    
    	$("#BasicForm input[type=text]").each(function(){
    		if($(this).val()!="" && $(this).val()!="***" && $(this).val()!="0"){
    			count++;
    		} 
    	});
    	
    	$("#BasicForm input[type=date]").each(function(){
    		if($(this).val()!="" && $(this).val()!="***" && $(this).val()!="0"){
    			count++;
    		} 
    	});
    	

if(document.getElementById("searchPhone").value != ""){		

	var searchP = document.getElementById("searchPhone").value;
	if(searchP != ""){
		var numbers = /^[0-9]+$/;	 
		if(!searchP.match(numbers)){
			
			alert('Please enter Number in Search Phone');
		}
	} 
}  
			
    	$("#BasicForm select").each(function(){

    		if($(this).val()!="" && $(this).val()!="-999" && $(this).val()!="0"){
    			count++;
    		} 
    	});
    	if(count>0){
    		$('#filterIndicator').text(count);
    	}else {
    		$('#filterIndicator').text("");
    	}
    	
    	$('.ct-sidenav-overlay').removeClass('d-block').addClass('d-none');
    	$('.ct-sidenav').removeClass('open');
    	return $('#sidenav-toggle').removeClass('open');
	});

	  $('.custom').on('click', 'button.add_visitor', function (e) {
	        e.preventDefault();
	        
	        var $row = $(this).closest('tr');
	        if($row.attr('class')=="child"){
	        	$row = $row.prev();
	        }
		    // Get row data
		    var data = custom.row($row).data();
		    // Get row ID
		    
	        var row = $(this).closest('tr');
	        var pk = 'schedule_id';
		    var rowId = data[pk];
		    //alert(rowId);
		    //validate(rowId);
//		    /addDeptRow(rowId);
		    document.getElementById("schedule_modal_id").value = rowId;
		    
    	    //alert("njknjnk");
           // $('.form-control').val('');
            $('#exampleModal').on('hidden.bs.modal', function () {
            location.reload();
             })
            
  
	    } );
	    
	    

	
    // Delete single record
    $('.custom').on('click', 'a.editor_delete', function (e) {
        e.preventDefault();
        
        var $row = $(this).closest('tr');
        if($row.attr('class')=="child"){
        	$row = $row.prev();
        }
	    // Get row data
	    var data = custom.row($row).data();
	    // Get row ID
	    
        var row = $(this).closest('tr');
        var pk = 'schedule_id';

        if(confirm("Are you sure you want to delete a record") == true) {

        	$.ajax({
        		 
       			 url:'deleteappointments.php?',
       			             	data: 'ajax=1&module='+moduleId +'&module_id='+moduleId +'&fId='+moduleId+'&pkIdDelete='+data[pk],
                success: function(data){
            		if(data == 1) {
            			row.remove();
            		}
                }
           });
            
        }
    } );


  			
  });
function deleteRecord(pkId)
{
	if(confirm("Are you sure you want to delete?"))
	{	
		document.getElementById("pkIdDelete").value = pkId;		
		document.BasicForm.action='deleteappointments.php?';
	}
}


function editRecord(pkId,edit)
{ 
	//alert (pkId+"--"+edit);
<?php if($_SESSION['userGroupCode']=="MR" || $_SESSION['userGroupCode']=="RU"){?>
		 document.getElementById("pkId").value = pkId;
		 document.getElementById("editview").value = edit;
		 document.getElementById("schedule_id").value = schedule_id;
		document.BasicForm.action='addappointmentschedule.php?';
		document.BasicForm.submit();
		<?php }else if (($_SESSION['userGroupCode']=="H") || ($_SESSION['userGroupCode']=="CM") || ($_SESSION['userGroupCode']=="SU")){ ?>
		 document.getElementById("pkId").value = pkId;
		 document.getElementById("editview").value = edit;
		 document.getElementById("schedule_id").value = schedule_id;
		document.BasicForm.action='addappointmentschedulehost.php?';
		document.BasicForm.submit();
		<?php } ?>

}




function contacts(clientId)
{
	document.getElementById("clientId").value = clientId;
	document.clients.action = "clientcontacts.php";
	document.clients.submit();
}



</script>



<!--END SOURCE CODE FOR EXAMPLE =============================== -->
<?php include("footer.php"); ?>

<script>

function extractNumber(obj) {
    var temp = obj.value;
    temp = temp.replace(/\D/g, '');

    if (temp.length > 10) {
        temp = temp.substring(0, 10);
    }

    obj.value = temp;
}


function tmRemove(iLen){
	rowArray[iLen]=1;
	$(document).on('click', '#delete', function () {
    	$(this).closest('.Main').remove();
	});
}
</script>



<script>
function searchVis(opt){
	$(document).ready(function () {

		 

		var states = new Bloodhound({   

		    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),

		    queryTokenizer: Bloodhound.tokenizers.whitespace,

		  

		    remote: {

		      url: 'searchvisitorproxy1.php?query=%QUERY',

		      wildcard: '%QUERY',

		      replace: function(url, uriEncodedQuery) {

		               //document.getElementById("itemNameValue"+ttllength).value="";

		          return url.replace("%QUERY",uriEncodedQuery)

		      }

		     

		    }

		});

		$('#fname'+opt).typeahead({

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
		//alert(document.getElementById("#fname"+opt));

		$('#fname'+opt).on('typeahead:selected', function(evt, item) {
			
			if(document.getElementById("fname"+opt)!=null){
				

				document.getElementById("fname"+opt).value =item.first_name;
            		document.getElementById("lname"+opt).value=item.last_name;
            		document.getElementById("phonenum"+opt).value=item.mobile;
            		document.getElementById("city"+opt).value=item.city;
            		document.getElementById("job_title"+opt).value=item.job_title;
            		document.getElementById("address"+opt).value=item.address11;
            		document.getElementById("contact_id"+opt).value=item.contact_id;
					
		 }else{
			 document.getElementById("fname"+opt).value =document.getElementById("fname"+opt).value;
     		document.getElementById("lname"+opt).value="";
     		document.getElementById("phonenum"+opt).value="";
     		document.getElementById("city"+opt).value="";
     		document.getElementById("job_title"+opt).value="";
     		document.getElementById("address"+opt).value="";
     		document.getElementById("contact_id"+opt).value=-1;


			 }
		 })	

		    });
}
function generateExport() {
    document.BasicForm.target = "_self";
    document.BasicForm.action = "appointment_excel.php?";
    document.BasicForm.submit();
}




/* =================================================Check In Check Out ==========================================*/


</script>
<script>
var imgEl = document.getElementsByTagName('img');
for (var i=0; i<imgEl.length; i++) {
    if(imgEl[i].getAttribute('data-cfsrc')) {
       imgEl[i].setAttribute('src',imgEl[i].getAttribute('data-cfsrc'));
       imgEl[i].removeAttribute('data-cfsrc'); //use only if you need to remove data-src attribute after setting src
    }
}
document.getElementById("add-icon").style.display="initial";
document.getElementById("add-icon").style.visibility="visible";

document.getElementById("redsq").style.display="initial";
document.getElementById("redsq").style.visibility="visible";

document.getElementById("blacksq").style.display="initial";
document.getElementById("blacksq").style.visibility="visible";

document.getElementById("greensq").style.display="initial";
document.getElementById("greensq").style.visibility="visible";
</script>

