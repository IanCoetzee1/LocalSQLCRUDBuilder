<?php
/*
X-SiteAdmin configuration file
(C) Copyright BusDev Design Studios (Pty) Ltd.
Developed by Ian Coetzee <ian@webmagic.co.za>. All rights reserved.
This file may not be copied or modified without express written authorisation from the developer.
*/
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
/*
$database_server="127.0.0.1";
$database_username="cgi";
$database_password="cgi";
$database_name="Server";
*/
ob_start();
session_start();
register_globals();

$site_URL="http://".strtolower($HTTP_HOST);

//Please ensure that these directories exist and that they have write permission
// for the script
$image_directory="/wwwroot/www.webmagic.co.za/html/uploads/img/";
$document_directory="/wwwroot/www.webmagic.co.za/html/uploads/docs/";
$ed_image_directory="/wwwroot/www.webmagic.co.za/html/uploads/data/";
$image_url=$site_URL."/uploads/img/";
$document_url=$site_URL."/uploads/docs/";
$ed_image_url=$site_URL."/uploads/data/";
$resize_config_file="/wwwroot/www.webmagic.co.za/html/uploads/conf/.resize.dat";
$filebrowser_location="/maintain/filebrowser/";

//Libgd thumbnailer
$default_thumb_x=96;
$default_thumb_y=96;

//For FTP tree
$FTP_directory="/wwwroot/www.webmagic.co.za/html/uploads/ftp/";
$FTP_URL="/uploads/ftp/";

/*Added in update - 2005/12/27*/

$MAX_FTP_SIZE=2*1000*1000;

/* Resize images in FTP*/
$IMAGE_RESIZE=0; //Set to 0 to disable auto image resize.
//$MAX_IMAGE_RES=450;
//Configure image sizes
//$RES_IMG_SIZE['Center banner advert']['type']="Fixed";
//$RES_IMG_SIZE['Center banner advert']['width']="468";
//$RES_IMG_SIZE['Center banner advert']['height']="60";

//$RES_IMG_SIZE['Side banner advert']['type']="Fixed";
//$RES_IMG_SIZE['Side banner advert']['width']="120";
//$RES_IMG_SIZE['Side banner advert']['height']="120";



$RES_IMG_SIZE['Thumbnail']['type']="Aspect";
$RES_IMG_SIZE['Thumbnail']['unit']="103";
/*
$RES_IMG_SIZE['Bullet']['type']="Aspect";
$RES_IMG_SIZE['Bullet']['unit']="15";
*/
$RES_IMG_SIZE['Very small']['type']="Aspect";
$RES_IMG_SIZE['Very small']['unit']="50";

$RES_IMG_SIZE['Small']['type']="Aspect";
$RES_IMG_SIZE['Small']['unit']="100";

$RES_IMG_SIZE['Medium']['type']="Aspect";
$RES_IMG_SIZE['Medium']['unit']="200";

$RES_IMG_SIZE['Large']['type']="Aspect";
$RES_IMG_SIZE['Large']['unit']="450";

/* Update done on 2005/12/27 */

//For schools
//$SFTP_directory="/wwwroot/www.schoolwise.co.za/html/uploads/schoolftp/";
//$Simage_directory="/wwwroot/www.schoolwise.co.za/html/uploads/schoolimg/";
//Menu builder variables
//root_static 1, fixed root menu structure, 0 free form root structure
$root_static="0";
//Levels (Set to 0 for unlimited levels)
$tree_levels="1";

//Database table's used for Page generation
$pages_table="Pages";
$menu_table="Menu";
$default_page="Pages_Default";

//Image size information

//Version information
$xsiteadmin_version="3.6 BETA";
$licensed="<a href=\"http://www.webmagic.co.za\" target=\"_blank\">Webmagic.co.za</a>";
$siteadmin="ian@webmagic.co.za";


$allow_HTML="0";
//0 - No
//1 - Intermediate
//2 - Expert

//Maximum filesize to allow for an upload.
// Default $max_file_size=1048576; (1 Mega Byte);
$max_file_size=5242880;

//Default number of records to return on view.
//$default_max_show=100;
$default_max_show=100;
//Default customisation level
//0 No customised display,1 Show extra options
$default_show_conf=0;
reset($_POST);
reset($_GET);
//Emulate register globals
function register_globals($order = 'egpcs')
{
    // define a subroutine
    if (!function_exists('register_global_array')) {
        function register_global_array(array $superglobal)
        {
            foreach ($superglobal as $varname => $vvalue) {
                global $$varname;

                //Depreciated function
                if (!is_array($vvalue)) {
                    $$varname = addslashes($vvalue);
                } else {
                    $$varname = register_globals_addslashes_deep($vvalue);
                }
                //No magic slashes are added

            }
        }
    }

    $order = explode("\r\n", trim(chunk_split($order, 1)));
    foreach ($order as $k) {
        switch (strtolower($k)) {
            case 'e':
                register_global_array($_ENV);
                break;
            case 'g':
                register_global_array($_GET);
                break;
            case 'p':
                register_global_array($_POST);
                break;
            case 'c':
                register_global_array($_COOKIE);
                break;
            case 's':
                register_global_array($_SERVER);
                break;
        }
    }
}

function register_globals_addslashes_deep($value)
{
    $value = is_array($value) ?
        array_map('register_globals_addslashes_deep', $value) :
        addslashes($value);

    return $value;
}


//ereg has been replaced in PHP7.0+ , so emulate it using preg_mtch and preg_replace
if (!function_exists('ereg')) {
function ereg($one,$two,$three="") {
$retval=preg_match("/".$one."/",$two,$three);
return $retval;
}
}

if (!function_exists('ereg_replace')) {
function ereg_replace($one,$two,$three="") {
$retval=preg_replace("/".$one."/",$two,$three);
return $retval;
}
}


if (!function_exists('eregi_replace')) {
function eregi_replace($one,$two,$three="") {
$result = preg_replace("/\b(".$one.")\b/i", "$two", $three);
$retval=preg_replace("/".$one."/",$two,$three);
return $retval;
}
}
//Done emulating ereg.

function shorten($st,$len){
if (strlen($st)>$len){
$st=substr($st,0,$len-3)."...";
}
return $st;
}

function get_level($id,$dbh) {
global $database_name;

$parent=10000;
$level="0";
while ($parent>0) {
$level++;
$parent=get_parent_id($id,$dbh);
$id=$parent;
}
return $level;
}

function get_parent_id($id,$dbh) {
global $database_name,$menu_table;
$q="select Parent from $menu_table where id='$id'";
$result=mysql_db_query($database_name,$q,$dbh) or sql_error($database_name,$q,mysql_errno(),mysql_error());
$row=mysql_fetch_row($result);
mysql_free_result($result);
return $row[0];
}

function select_list($name,$current,$options) {
$retval="";
$retval="<select name=\"$name\" class=\"selectfield\">";
reset($options);
foreach ($options as $key => $val) {
if ($val==$current) {
$retval.="<option selected value=\"$val\">$val</option>";
} else {
$retval.="<option value=\"$val\">$val</option>";
}

}
$retval=$retval."</select>";

return $retval;
}


function get_template_list($name,$current,$dbh) {
global $database_name;
$retval="";
$retval="<select name=\"$name\" class=\"selectfield\">";
$q="select id, ref_req_Template_name from School_templates order by ref_req_Template_name ";
$result=mysql_db_query($database_name,$q,$dbh) or sql_error($database_name,$q,mysql_errno(),mysql_error());
while ($row=mysql_fetch_row($result)) {
if ($current=="") {
$current=$row[0];
}

if ($row[0]==$current) {
$retval.="<option selected value=\"".$row[0]."\">".stripslashes(htmlspecialchars($row[1]))."</option>";
} else {
$retval.="<option value=\"".$row[0]."\">".stripslashes(htmlspecialchars($row[1]))."</option>";
}


}
mysql_free_result($result);
$retval=$retval."</select>";

return $retval;
}

function get_prv_list($name,$current,$dbh) {
global $database_name;
$retval="";
$retval="<select name=\"$name\" class=\"selectfield\">";
$q="select id, ref_req_District_Name from District order by ref_req_District_Name ";
$result=mysql_db_query($database_name,$q,$dbh) or sql_error($database_name,$q,mysql_errno(),mysql_error());
while ($row=mysql_fetch_row($result)) {
if ($current=="") {
$current=$row[0];
}

if ($row[0]==$current) {
$retval.="<option selected value=\"".$row[0]."\">".stripslashes(htmlspecialchars($row[1]))."</option>";
} else {
$retval.="<option value=\"".$row[0]."\">".stripslashes(htmlspecialchars($row[1]))."</option>";
}


}
mysql_free_result($result);
$retval=$retval."</select>";

return $retval;
}


function school_mypos($st,$char) {

if (strpos($st,$char)===false) {
$retval=0;
} else {
$retval=1;
}

return $retval;
}

function X_TOP(){
global $database_name,$table,$description,$xsiteadmin_version;
?>
<html>
<head>
<title><?php echo "X-SiteAdmin v$xsiteadmin_version - $database_name"?></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK REL="StyleSheet" HREF="default.css" TYPE="text/css">
<script language="JavaScript">
<!--

function MM_openBrWindow(theURL,winName,features) { //v2.0
   remote=window.open(theURL,winName,features);
   if (remote.opener == null) remote.opener = window;
    remote.opener.name = "opener";

}

function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

//-->
</script>

</head>

<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="255" valign="top"><img src="images/xsiteadmin.gif" width="249" height="43"></td>
    <td width="764" class="normaltext" valign="middle" align="center">
      &nbsp;
    </td>
  </tr>
  <TR bgcolor="#99CCCC">
      <TD height="4" colSpan=2 valign="top"><!--DWLayoutEmptyCell-->&nbsp;</TD>
    </TR>
    <TR bgcolor="#336699">
      <TD height="30" colSpan=2 valign="top"><!--DWLayoutEmptyCell-->&nbsp;</TD>
    </TR>
</table><br><br>
<?php
}

function X_BOTTOM(){
global $xsiteadmin_version,$licensed;
if ($licensed != "") {
$lisensed="Licensed to : $licensed";
} else {
$lisensed="";
}

?>
<br><Br>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
 <TR bordercolor="#99CCCC" bgcolor="#99CCCC">
                <TD height="22" colSpan=2><SPAN class=smalltext>&nbsp;</SPAN></TD>
              </TR>
              <TR bgcolor="#336699">
                <TD height="24" colspan="2"> <DIV align=right><br>
                  </DIV></TD>
              </TR>
  <tr>
    <td>
      <div align="center" class="smalltext">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td colspan="2"><span class="smalltext">&nbsp;</span></td>
          </tr>
          <tr>
            <td width="42%">
              <div align="right"><img src="images/network.gif" width="16" height="16">
              </div>
            </td>
            <td width="58%"><span class="smalltext"> &nbsp;Powered by <span class="smalltextbold">X-SiteAdmin</span>
              <?php echo $xsiteadmin_version?></span> </td>
          </tr>
          <tr>
            <td colspan="2">
              <div align="center" class="smalltext">(c) Copyright 2002 - <a href="http://www.webmagic.co.za" target="_blank">BusDev
                Design Studios (Pty) Ltd.</a><br>
                All rights reserved. <?php echo $lisensed;?>
                 </div>
            </td>
          </tr>
          <tr>
            <td colspan="2"><span class="smalltext">&nbsp;</span></td>
          </tr>
        </table></div></td>
  </tr>
</table>

<?php
}

function my_X_TOP(){
global $database_name,$table,$description,$xsiteadmin_version;
?>
<html>
<head>
<title><?php echo "X-SiteAdmin v$xsiteadmin_version - $database_name"?></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK REL="StyleSheet" HREF="default.css" TYPE="text/css">
<script language="JavaScript">
<!--

function MM_openBrWindow(theURL,winName,features) { //v2.0
   remote=window.open(theURL,winName,features);
   if (remote.opener == null) remote.opener = window;
    remote.opener.name = "opener";

}

function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function popSubmit(form) {
	var popName = "formPopUp";
	var popStyle = "width=300,height=300,location=yes,resizable=yes";
	form.action = "code_gen.php";
	form.target = popName;
	window.open("about:blank",popName,popStyle);
	}

//-->
</script>

</head>

<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="255" valign="top"><img src="images/xsiteadmin.gif" width="249" height="43"></td>
    <td width="764" class="normaltext" valign="middle" align="center">
      &nbsp;
    </td>
  </tr>
  <TR bgcolor="#99CCCC">
      <TD height="4" colSpan=2 valign="top"><!--DWLayoutEmptyCell-->&nbsp;</TD>
    </TR>
    <TR bgcolor="#336699">
      <TD height="30" colSpan=2 valign="top"><!--DWLayoutEmptyCell-->&nbsp;</TD>
    </TR>
</table><br><br>
<?php
}

function my_X_BOTTOM(){
global $xsiteadmin_version,$licensed;
if ($licensed != "") {
$lisensed="Licensed to : $licensed";
} else {
$lisensed="";
}

?>
<br><Br>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
 <TR bordercolor="#99CCCC" bgcolor="#99CCCC">
                <TD height="22" colSpan=2><SPAN class=smalltext>&nbsp;</SPAN></TD>
              </TR>
              <TR bgcolor="#336699">
                <TD height="24" colspan="2"> <DIV align=right><br>
                  </DIV></TD>
              </TR>
  <tr>
    <td>
      <div align="center" class="smalltext">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td colspan="2"><span class="smalltext">&nbsp;</span></td>
          </tr>
          <tr>
            <td width="42%">
              <div align="right"><img src="images/network.gif" width="16" height="16">
              </div>
            </td>
            <td width="58%"><span class="smalltext"> &nbsp;Powered by <span class="smalltextbold">X-SiteAdmin</span>
              <?php echo $xsiteadmin_version?></span> </td>
          </tr>
          <tr>
            <td colspan="2">
              <div align="center" class="smalltext">(c) Copyright 2002 - <a href="http://www.webmagic.co.za" target="_blank">BusDev
                Design Studios (Pty) Ltd.</a><br>
                All rights reserved. <?php echo $lisensed;?>
                 </div>
            </td>
          </tr>
          <tr>
            <td colspan="2"><span class="smalltext">&nbsp;</span></td>
          </tr>
        </table></div></td>
  </tr>
</table>

<?php
}

function location($dirurl){
header("Location:$dirurl");
exit;
}

?>
