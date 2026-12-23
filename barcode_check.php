<?php
// session_start();
include("header.php");
$fN_id = "16";
?>
<?php include("navigation.php");

 ?>
<form method="post" onsubmit="return false;">
<div class="card text-center  ">
  <div class="card-header  mb-2 " style="font-size:28px;color:#000;">
    <b>Scan Barcode To Check Out</b>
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
	document.getElementById("load").style.display="inline";
var barcode = document.getElementById("barcode").value;
$.ajax({
                     		url:'barcodecheck_proxy.php?barcode='+barcode,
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
                     				var type = "Visitor";
                     				if (o.replyCode === '201') {
                     					//alert("ranjana"+o.replyCode);
                     					//alert("ranj"+o.data);
										if(o.data!=""){
											document.getElementById("done").textContent = "";
											//alert(o.replyCode);
// 											document.getElementById("done").innerHTML = type +"&nbsp"+o.data+" checked out successfully";
											document.getElementById("done").append(type +"& "+o.data+" checked Out successfully");
											document.getElementById("done").style.display = "inline";
											document.getElementById("barcode").value = "";
											document.getElementById("barcode").focus();
					                	}else{
					                		document.getElementById("done").textContent = "";
// 					                		document.getElementById("done").innerHTML = "Invalid "+type+" OR Pass Expired";
											document.getElementById("done").append("Invalid "+type+" OR Pass Expired");
											document.getElementById("done").style.display = "inline";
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
