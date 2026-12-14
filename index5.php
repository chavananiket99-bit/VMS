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

<form name="BasicForm" id="BasicForm" class="form" action="setlocation.php" method="GET">
<div class="card text-center ">

		<table align="center" border="0" cellspacing="0" cellpadding="0">
	
		<tr>
			<td align="center">	
					
					<div> 

							 			<table width="100%" border="0" cellspacing="5" cellpadding="0">
								<tr><td align="center"><div style="border:1px solid #fffff; background-color: #EEEEEE; width: 690px; padding: 5px; color:red; display: none; font-weight: bold; font-size: 12px;" id="errbdy"></div><br></td></tr>
								<tr>
									<td  width="100%"
										align="center">
									<div  class="errorMsg" ><?php echo $errmsg; ?><br></div>
									<div style="border: 1px solid #e31837;width: 690px;background-color: #ffffff;">
											
										<div class="searchbarl" ><b>Welcome to the VMS System</b></div>
									<br>

									<table style="text-align: left;" border="0" width="100%" cellspacing=0 cellpadding=0>
									
									<tr>
									<td align=center>
									<table  border="0" width="100%" cellspacing=6 cellpadding=0>
										<tr>
											<td align="center" style="font-size:14px;" colspan="5" class="plsq"><b>Please Select Your Location</b><br><br></td>
											

										</tr>
										<tr>
										<?php $counter=0; 
										while($row = $results->fetch()) {
											$counter++;
											?>
											<?php if($counter < 6)
											{?>
												<td align="left" >
													&nbsp;&nbsp;&nbsp;&nbsp;
													<input type="button" class="buttonstyle btn-red" id="location1" name="<?php echo $row['location_id'] ?>" onClick="myFunction(<?php echo $row['location_id'] ?>)" value="<?php echo $row['location_code']?>">
												</td>															
											<?php } else{ ?>
											</tr>
											<tr>
												<td colspan="5">&nbsp;</td>
											</tr>
											<tr>
												<td align="left" >
													&nbsp;&nbsp;&nbsp;&nbsp;
													<input type="button"   class="buttonstyle btn-red"  id="location2" name="<?php echo $row['location_id']?>" onClick="myFunction(<?php echo $row['location_id'] ?>)" value="<?php echo $row['location_code']?>">
												</td>
											<?php 
												$counter=1;}
											?>
										
										<?php }?>
										<tr>
											<td colspan="5">&nbsp;</td>
										</tr>
									</table>
									</td></tr>
									</table>
									</div>
									</td>
								</tr>
								
								
							</table>
							
						
						</div>
						
					</td>
				</tr>
				<!--<tr>
				<td  style="mrgin-bottom:10px">
				<table width ="100%" cellspacing="0" cellpadding="0" border="0" class="footerbdr" style="height:35px; font-size: 11px;" >
				<tr><td align=right><img src="images/mahindrassg.gif" height="13" border=0></td></tr>
				<tr>
    					
					<td align="right" height="10"><div ><a href="http://www.zekisolutions.com"><img src="images/blank.png" height="5px" alt="Zeki Solutions" hspace="10" vspace="0" border=0 /></a></div></td>
				</tr>
				</table>
					</td>
		  		</tr>	-->	
						
				
				</table>
				</div>
				</form>
				

<?php 
//mysql_close($con);
$conn=null;

	include("footer.php"); ?>
	
