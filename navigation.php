<?php

error_reporting(0);
require_once("connect.php");
include ("AES.class.php");
$ekey = $_SESSION['ekey'];
$aes = new AES($ekey);


$locationName = $_SESSION['location_name'];

$locationId = $aes->decrypt($_SESSION['location_id']);
$userId = $aes->decrypt($_SESSION['userId']);

$pageType = $aes->decrypt($_REQUEST['pageType']);

//print_r ($pageType."===========".$_REQUEST['pageType']);die;

//print_r($_SESSION);

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

	$checkAccessQuery = "select * from role_access where role_id =? and f_id = ? ";
	$result = $conn->prepare($checkAccessQuery);
	$result->execute(array($_SESSION["roleId"],$fN_id));
	
	
	if($row = $result->fetch())
	{
		$access = 'Y';
  	}else{
  		$access = 'N';
  	}
  	
  	
  	function parseTree($tree, $root = 0) {
  	    $return = array();
  	    # Traverse the tree and search for direct children of the root
  	    foreach($tree as $child => $parent) {
  	        # A direct child is found
  	        if($parent == $root) {
  	            # Remove item from tree (we don't need to traverse this again)
  	            unset($tree[$child]);
  	            # Append the child into result array and parse its children
  	            $return[] = array(
  	            'name' => $child,
  	            'parent' => $parent,
  	            'children' => parseTree($tree, $child)
  	            );
  	        }
  	    }
  	    
  	    return empty($return) ? null : $return;
  	}

  	
  	function printTree($tree,$treedata,$moduleId) {
  	    //echo "hiiiiiiiiiiii-----".print_r($tree);
  	    $reportmodule=array(6367,6358);
  	    if(!is_null($tree) && count($tree) > 0) {
  	        if($tree[0]['parent']!="0"){
  	            echo '<ul class="dropdown-menu">';
  	        }
  	        foreach($tree as $node) {
  	            //echo "<br>hiiiiiiiiiiii".$moduleId;
  	            if(!in_array($treedata[$node['name']]['PF_ID'],$reportmodule)){
  	                //echo "hiiiiiiiiiiii".$treedata[$node['name']]['F_TITLE'];
  	                $active = 'class="dropdown nav-item" data-menu="dropdown"';
  	                if($node['name']==$moduleId){
  	                    //echo "hiiiiiiiiiiii===<br>";
  	                    $active = 'class="dropdown nav-item active navbottom" data-menu="dropdown"';//'class="active"';
  	                }
  	                
  	                if(($node['parent']=="0" && $treedata[$node['name']]['F_URL']=="#") || $treedata[$node['name']]['F_URL']=="home.php"){
  	                    
  	                  // echo "hiiiiiiiiiiii==>>=<br>";
  	                  //  echo '<li '.$active.'><a  class="dropdown-toggle nav-link"  href="javascript:void(0);" >'.$treedata[$node['name']]['F_TITLE'].'</a>';
  	                    echo '<li '.$active.' ><a class="dropdown-toggle nav-link" href="index.html" data-toggle="dropdown" ><i></i><span>'.$treedata[$node['name']]['F_TITLE'].'</span></a>';
  	                    
  	                }else{
  	                    
  	                  //  echo "hiiiiiiiiiiii=>>>>==<br>".$treedata[$node['name']]['PF_ID'];
  	                    if($treedata[$node['name']]['PF_ID']==0){
  	                        echo '<li '.$active.' ><a class="dropdown-toggle nav-link" href="javascript:void(0);"  onclick="javascript:openFunction(\''.$treedata[$node['name']]['F_URL'].'\',\''.$treedata[$node['name']]['F_Grp_Id'].'\',\''.$treedata[$node['name']]['F_ID'].'\',\''.$treedata[$node['name']]['F_Sub_Mod_Name'].'\');"><i></i><span>'.$treedata[$node['name']]['F_TITLE'].'</span></a>';
  	                        
  	                    }else{
  	                        echo '<li data-menu="" ><a class="dropdown-item" href="javascript:void(0);"  onclick="javascript:openFunction(\''.$treedata[$node['name']]['F_URL'].'\',\''.$treedata[$node['name']]['F_Grp_Id'].'\',\''.$treedata[$node['name']]['F_ID'].'\',\''.$treedata[$node['name']]['F_Sub_Mod_Name'].'\');"><i></i><span>'.$treedata[$node['name']]['F_TITLE'].'</span></a>';
  	                        
  	                    }
  	                    
  	                }
  	            }
  	            printTree($node['children'],$treedata,$moduleId);
  	            echo '</li>';
  	        }
  	        if($node['parent']!="0"){
  	            echo '</ul>';
  	        }
  	    }
  	}
$navcount = 0;
function printTreeMobile($tree,$treedata,$moduleId,$navcount) {
  	    $reportmodule=array(6367,6358);
  	    if(!is_null($tree) && count($tree) > 0) {
  	        if($tree[0]['parent']!="0"){
  	            echo '<div class="hiddennav" id="nav-'.$navcount.'" style="position:absolute; top:50px; height: 100%; width:100%;"><ul class="mnav" >';
  	        }
  	        foreach($tree as $node) {
  	            //echo "<br>hiiiiiiiiiiii".$moduleId;
  	            if(!in_array($treedata[$node['name']]['PF_ID'],$reportmodule)){
  	                //echo "hiiiiiiiiiiii".$treedata[$node['name']]['F_TITLE'];
  	                $active = 'class="mnavlist"';
  	                if($node['name']==$moduleId){
  	                    //echo "hiiiiiiiiiiii===<br>";
  	                    $active = 'class="mnavlist"';//'class="active"';
  	                }
  	                
  	                if(($node['parent']=="0" && $treedata[$node['name']]['F_URL']=="#") || $treedata[$node['name']]['F_URL']=="home.php"){
  	                    
  	                  // echo "hiiiiiiiiiiii==>>=<br>";
  	                  //  echo '<li '.$active.'><a  class="dropdown-toggle nav-link"  href="javascript:void(0);" >'.$treedata[$node['name']]['F_TITLE'].'</a>';
  	                    echo '<li  ><a '.$active.' href="#"  onclick="togglerNav(\'nav-'.$navcount.'\');" ><i></i><span>'.$treedata[$node['name']]['F_TITLE'].'</span></a>';
  	                    
  	                }else{
  	                    
  	                  //  echo "hiiiiiiiiiiii=>>>>==<br>".$treedata[$node['name']]['PF_ID'];
  	                    if($treedata[$node['name']]['PF_ID']==0){
  	                        echo '<li><a '.$active.'  href="javascript:void(0);"  onclick="javascript:openFunction(\''.$treedata[$node['name']]['F_URL'].'\',\''.$treedata[$node['name']]['F_Grp_Id'].'\',\''.$treedata[$node['name']]['F_ID'].'\',\''.$treedata[$node['name']]['F_Sub_Mod_Name'].'\');"><i></i><span>'.$treedata[$node['name']]['F_TITLE'].'</span></a>';
  	                        
  	                    }else{
  	                        echo '<li data-menu="" ><a class="dropdown-item" href="javascript:void(0);"  onclick="javascript:openFunction(\''.$treedata[$node['name']]['F_URL'].'\',\''.$treedata[$node['name']]['F_Grp_Id'].'\',\''.$treedata[$node['name']]['F_ID'].'\',\''.$treedata[$node['name']]['F_Sub_Mod_Name'].'\');"><i></i><span>'.$treedata[$node['name']]['F_TITLE'].'</span></a>';
  	                        
  	                    }
  	                    
  	                }
  	            }
  	            printTreeMobile($node['children'],$treedata,$moduleId,$navcount++);
  	            echo '</li>';
  	        }
  	        if($node['parent']!="0"){
  	            echo '</ul><div class="flexAlignItemNav" onclick="closeNav();"><img src="/images/arrow-left-line.svg" alt="left-arrow icon">Go back</div></div>';
  	        }
  	    }
  	}
  	
  	
  	$treeQuery = " select * from functionality f, role_access r ".
  	   	" WHERE f.f_id = r.f_id and r.role_id =? and f_deleted = 0 order by f_order";
  	
  //	echo $treeQuery;
  //	echo "====".$_SESSION['roleId'];
  	$result = $conn->prepare($treeQuery);
  	$result->execute(array($_SESSION['roleId']));
  	$treeFlag = "false";
  	$treeMenu = array();
  	$navmenuid = array();
  	
  	while($row = $result->fetch())
  	{
  	    
  	  //   echo "<br>pfid=======".$row['f_id'];
  	    $navmenuid[$row['f_id']] = $row['f_pid'] ;
  	    $treeMenu[$row['f_id']]['F_TITLE'] = $row['f_name'];
  	    $treeMenu[$row['f_id']]['F_URL'] = $row['f_url'];
  	    $treeMenu[$row['f_id']]['PF_ID'] = $row['f_pid'];
  	    $treeMenu[$row['f_id']]['F_ID'] = $row['f_id'];
  	    $treeMenu[$row['f_id']]['F_Grp_Id'] = $row["f_id"];
  	    $treeMenu[$row['f_id']]['F_Sub_Mod_Name'] = $row['f_name'];
  	    $treeFlag = "true";
  }
  	//print_r($navmenuid);
  //	print_r($treeMenu);die;
  //if(($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80) && $_SESSION['userGroupCode'] == 'RU'){
  if(($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91 ) && $_SESSION['userGroupCode'] == 'RU'){
//  if($_SESSION['userGroupCode'] == 'RU'){
      $approveUser = Array(
          "F_TITLE" => 'Approval',
          "F_URL" => 'approvalMatrixListing.php',
          "PF_ID" => '0',
          "F_ID" => '80',
          "F_Grp_Id" => '80',
          "F_Sub_Mod_Name" => 'Approval',
      );
      
      $pushArray1 = array_push($navmenuid,'0');
      $pushArray = array_push($treeMenu,$approveUser);
      
      $pending = Array(
              "F_TITLE" => 'Pending Appointment',
              "F_URL" => 'pendingAppointmentListing.php',
              "PF_ID" => '0',
              "F_ID" => '81',
              "F_Grp_Id" => '81',
              "F_Sub_Mod_Name" => 'Pending Appointment',
              );
          
          $pushArray2 = array_push($navmenuid,'0');
          $pushArray = array_push($treeMenu,$pending);
  }
  
  //if(($locationId == 75 || $locationId == 76 || $locationId == 77 || $locationId == 80 ) && $_SESSION['userGroupCode'] == 'H'){
  if(($locationId == 86 || $locationId == 87 || $locationId == 88 || $locationId == 91 )  && $_SESSION['userGroupCode'] == 'H'){ 
//  if($_SESSION['userGroupCode'] == 'H'){ 
      $approvalQuery = " select * from user_approve up
                    join users u on (u.code = up.code and u.deleted = 0)
                    WHERE u.user_id = ? and up.deleted = 0 ";
      //	echo $treeQuery;
      //	echo "====".$_SESSION['roleId'];
      $resultA = $conn->prepare($approvalQuery);
      $resultA->execute(array($userId));
      
      if($rowA = $resultA->fetch()){ 
          $pending = Array(
              "F_TITLE" => 'Pending Appointment',
              "F_URL" => 'pendingAppointmentListing.php',
              "PF_ID" => '0',
              "F_ID" => '81',
              "F_Grp_Id" => '81',
              "F_Sub_Mod_Name" => 'Pending Appointment',
              );
          
          $pushArray2 = array_push($navmenuid,'0');
          $pushArray = array_push($treeMenu,$pending);
      }
  }
//   	echo "<PRE>";
//   	print_r($navmenuid);
//   	echo "</PRE>";
//   	echo "<PRE>";
//   	print_r($treeMenu);
//   	echo "</PRE>";
//   	die;
    
  	
  	$navmenuid = parseTree($navmenuid);
  //	print_r($treeMenu);
  	$_SESSION['treeFlag'] = $treeFlag;
  	$_SESSION['treeMenu'] = $treeMenu;
  	$_SESSION['navmenuid'] = $navmenuid;
  	
  	//}
  	$menuorder =  $_SESSION['navmenuid'];
  	$menu =  $_SESSION['treeMenu'];
  	
//mysql_close($con);
?>


<script>

function togglerNav(divId){
	    $("#" + divId).toggle();
	    $("#logoutbut").toggle();
	    
	    
	}
	function closeNav(){
		$('[id^="nav-"]').hide();
	    $("#logoutbut").toggle();
		
		}
	
function openFunction(url,module, functionalityId,moduleHeader){
	//alert(url+"-----"+functionalityId+"---------"+module);
	document.getElementById("module").value = module;
	document.getElementById("functionalityId").value = "'"+functionalityId+"'";
	
	var a =  document.createElement("input");
	a.type = "hidden";
	a.name ='pkId';
	a.value = 0;
	document.treeForm.appendChild(a);
	
	var a =  document.createElement("input");
	a.type = "hidden";
	a.name ='editview';
	a.value = 0;
	document.treeForm.appendChild(a);
	
	var a =  document.createElement("input");
	a.type = "hidden";
	a.name ='fId';
	a.value = "'"+functionalityId+"'";
	document.treeForm.appendChild(a);
	
	var a =  document.createElement("input");
	a.type = "hidden";
	a.name ='subModuleName';
	a.value = moduleHeader;
	document.treeForm.appendChild(a);
	
	var a =  document.createElement("input");
	a.type = "hidden";
	a.name ='module_id';
	
	a.value = module;
	document.treeForm.appendChild(a);
	
	var a =  document.createElement("input");
	a.type = "hidden";
	a.name ='module';
	
	a.value = module;
	document.treeForm.appendChild(a);
	
	document.treeForm.action=url;			
	document.treeForm.submit();
}

</script>



<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->



<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
   <title>VMS</title>
    <!--  <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
     <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">-->
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <!-- BEGIN: Datatable CSS-->	
 	<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/extensions/dataTables.colVis.css">
    <!-- END: Datatable CSS-->

    <!-- BEGIN: Theme CSS-->
	<link rel="stylesheet" type="text/css" href="app-assets/css/material.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/material-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/material-colors.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/material-horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/fonts/simple-line-icons/style.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/pages/timeline.css">
    
    <!-- END: Page CSS-->

    <link rel="stylesheet" type="text/css" href="app-assets/fonts/line-awesome/css/line-awesome.min.css">
   
    
    
    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css?v=1.3.2">
    <!-- END: Custom CSS-->
    
        <link rel="stylesheet" type="text/css" href="app-assets/css/plugins/forms/extended/form-extended.css">
    
    	<script type="text/javascript" src="scripts/jquery.js"></script>
    
       
    </script>

  </head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="horizontal-layout horizontal-menu material-horizontal-layout material-horizontal-nav material-layout 2-columns menu-expanded pace-done" data-open="hover" data-menu="horizontal-menu" data-col="2-columns">

    <!-- BEGIN: Header-->
   <!-- <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow navbar-static-top navbar-light navbar-brand-center">
        <div class="navbar-wrapper">
            <div class="navbar-header">
                <ul class="nav navbar-nav flex-row">
                    <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
                    <li class="nav-item"><a class="navbar-brand" href="index.html"><img class="brand-logo" alt="modern admin logo" src="app-assets/images/logo/logo.png">
                            <h3 class="brand-text">MSSGVMS</h3>
                        </a></li>
                    <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i class="la la-ellipsis-v"></i></a></li>
                </ul>
            </div>
        </div>
        
    
    </nav>-->
    <!-- END: Header-->
  <form method="post" action="logout.php">
    <!-- BEGIN: Main Menu-->
    <div class="mainnavbg" id="webhead">
    		<div class="dashboard-grey-clip"></div>
    		
         <div class="row navheaderimg">
         <div class="col-sm-2">       
         <img src="images/220812 Mahindra Rise WHITE.png" class="vms-logo" alt="Mahindra Rise"></div>
        	<div class="col-sm-7">
        		<div class="header-navbar navbar-expand-md navbar navbar-horizontal navbar-fixed navbar-dark navbar-without-dd-arrow navbar-shadow"  role="navigation" data-menu="menu-wrapper">
 
                	<div class="navbar-container main-menu-content" data-menu="menu-container">
                    	<ul class="nav navbar-nav " id="main-menu-navigation" data-menu="menu-navigation"  >
                            <?php 
                            if ($pageType !=1){
                            	printTree($menuorder,$menu,$_REQUEST["module_id"]);
                            }
                            	
            				?>	
        				</ul>
			     	</div>
            	</div>
        	</div>
        	<div class="col-sm-3 navheadercenter">  
        	
        	<!-- LOGOUT CODE -->
        	<?php
        	    $vmsUserName = trim((string)$_SESSION['userName']);
        	    $vmsInitial  = function_exists('mb_substr') ? mb_strtoupper(mb_substr($vmsUserName, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($vmsUserName, 0, 1));
        	?>
        	<div class="Logout" >
        	<div class="dropdown vms-user">
  				<button class="vms-user-btn" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    				<span class="vms-avatar"><?php echo htmlspecialchars($vmsInitial); ?></span>
    				<span class="vms-user-name"><?php echo htmlspecialchars($vmsUserName); ?></span>
    				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
  				</button>
  			<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu2">
    		<span class="dropdown-item vms-menu-meta"><?php echo $_SESSION['userName']; echo ' ( '.$_SESSION['userGroup'].' ) '; ?></span>
  			<?php if ($pageType !=1) { ?> <span class="dropdown-item vms-menu-meta"><?php echo $locationName; ?></span> <?php }  ?> 
    		<button class="dropdown-item vms-logout" name="logout" id="logout" type="submit"><span>logout</span></button>
  			</div>
		</div>
		</div>
     </div>
        	<!-- END LOGOUT CODE -->
        </div> 
	</div>
	<div id="mobilebg">
    	<header class="MuiPaper-root MuiAppBar-root MuiAppBar-positionFixed MuiAppBar-colorPrimary appbar mui-fixed MuiPaper-elevation4">
            <div class="MuiToolbar-root MuiToolbar-regular toolbar MuiToolbar-gutters">
            <div class="menuContainer"><div class="alignMenuIconCenter">
            		<img src="images/menu-fill.svg" class="iconAlign shows" alt="header logo">
            		<i class="ft-x shows iconAlign cl"  style="display: none;"></i>	
            	</div>
            <img src="images/220812 Mahindra Rise WHITE.png" class="logo-width" alt="header logo" style="width:130px"><span class="navMenuAlign"></span></div>
            <img src="images/navbgimager3.png" class="strip-width" alt="header strip"><div class="nav-icons">
           <!-- <div class="activeRectangle" title="A faster way for your to find people, news, org. announcements and other content easily.">
            <img src="images/search.svg" class="" alt="header strip"></div><span class="MuiBadge-root">
            <div class="activeRectangle" title="A personalised, curated section that highlights all critical items that need your attention.">
            <img src="images/notification.svg" class="equalImageSize" alt="header strip"></div>
            <span class="MuiBadge-badge MuiBadge-anchorOriginTopRightRectangle MuiBadge-invisible"></span></span>--></div></div>
    	</header>
	</div>
    <div class="backdrop-invisible"></div>
    <div class="mainmenu">
    <div class="profileContainer">
    		<div class="imageContainer"><img alt="only text" class="imageStyle" src="images/chat-avatar.jpg"></div>
    			<div class="profileText"><p class="loginName"><?php echo $_SESSION['userName'];echo ' ( '.$_SESSION['userGroup'].' ) '; ?></p><p class="loginDesignamtionTxt"><?php echo $locationName; ?></p></div>
    		</div>
    		<div>
        		<ul class="mnav">
        		<?php 
                if ($pageType !=1){                    
                    printTreeMobile($menuorder,$menu,$_REQUEST["module_id"],0);
                         }
                                	
               ?>	
        		</ul>
    		</div>
    		 <div id="logoutbut" class="logoutSectionAlign">
    		 	<div class="logoutSection">
    		 		<div class="flexCenter"  ><img src="images/logout-box-line.svg" alt="logout icon"><a href="logout.php"><span style="color: black;">Logout</span></a></div>
    		 	</div>
    		 </div>
    </div>
    <!-- END: Main Menu-->
    <!-- BEGIN: Content-->
    <div class="todaySectionBg">
    
    <div class=" app-content content">
       
        <div class="content-wrapper">
</form>


<style>
.dropdown
{
position: relative;
  display: inline-block;
}

.dropdown-menu {
  display: none;
  
}

.dropdown:hover .dropdown-menu {
  display: block;
}
</style>

         

             
      
