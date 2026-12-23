<?php include("header.php");
$fN_id = "16";	

?>
<?php include("navigation.php"); ?>
<form method="post" onsubmit="return false;">
<div style="padding-top:20px;">
<div class="card text-center  ">
  <div class="card-header  mb-2 " style="font-size:28px;color:#000;">
    <b>Scan Barcode To Check In</b>
  </div>
  <div class="card-body">
    
    <p class="card-text"><input type="password" name="barcode" id="barcode" value="" onkeypress="if(event.keyCode==13)getbarcodecheck();"  class="srchbox"/></p>
    <div id="done">
	</div>
  </div>
  
</div>
</div>

</div>
 <div class="loader" id="load" style="display:none;">Loading...</div>
</div>
</form>

<script type="text/javascript">
document.onclick = function(){document.getElementById("barcode").focus()};
document.getElementById("barcode").focus();

function getbarcodecheck(){
	//alert('hhhhhhhhhhhh')
document.getElementById("load").style.display="inline";
var barcode = document.getElementById("barcode").value;

//alert(barcode);

 $.ajax({
                     		url:'locationcheckin_proxy.php?barcode='+barcode,
                     		type:'post',
                     		dataType: 'json',
     	                    data :
     	                    {
     		                 barcode:barcode,
                            },
                     	
                     		success:function(o){
                     				//alert("asdsada==="+barcode);
                     				document.getElementById("load").style.display="none";
                     				//alert("hiiii"+o.replyCode)
                     				if (o.replyCode === '201') {
                     					if(o.data!=""){
					                		document.getElementById("done").textContent = "";
                     						if(barcode.indexOf('C') == -1){
                     							document.getElementById("done").className="divclass";
// 												document.getElementById("done").innerHTML = "Visitor "+o.data+" checked In successfully";
												document.getElementById("done").append("Visitor "+o.data+" checked In successfully");
                     						}
                     						else{
												document.getElementById("done").className="divclass1";
// 												document.getElementById("done").innerHTML = o.data ;
												document.getElementById("done").append(o.data);
											}
											document.getElementById("done").style.display = "inline";
											document.getElementById("barcode").value = "";
											document.getElementById("barcode").focus();	
                     				}
                     				else{
				                		document.getElementById("done").textContent = "";
					                		document.getElementById("done").className="divclass";
// 					                		document.getElementById("done").innerHTML = "Invalid Visitor";	
											document.getElementById("done").append("Invalid Visitor");										                
											document.getElementById("barcode").value = "";
					                	} 
                     				} 
                     				 else
					                {
					                    	alert(o.replyText);
					                    						                    	
					                }
                     				                	
                     		},
                     		error:function(response){
                     			$("#result").text(response);
                     		}
                     	
                     	}); 
        
}

</script>
<?php include("footer.php"); ?>
