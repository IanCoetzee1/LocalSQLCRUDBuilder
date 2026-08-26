<?php
//Code Generator helper file
//code_gen_common-2.0.inc
//Code generator helper file.
//Updated 31 May 2018

function cg_leading_zero($st) {
if (strlen($st)<2) {
$st="0".$st;
}
return $st;
}

function cg_array2pipe($ar) {
$val="";
for ($i=0;$i<=count($ar);$i++) {
if ($ar[$i]!="") {
$val.=$ar[$i]."|";
}
}

$val=substr($val,0,strlen($val)-1);

return $val;
}


function cg_pipe2array($pipe) {
$val=explode("|",$pipe);
if (is_array($val)) {
} else {
$val[0]=$val;
}

return $val;
}

function cg_get_options($cg_query,$na,$na_val,$dbh) {
global $database_name;
$cg_q="$cg_query";
//$cg_result=mysqli_query($dbh,$cg_q) or sql_error($database_name,$cg_q,mysqli_errno($dbh),mysqli_error($dbh));
$cg_result=mysqli_query($dbh,$cg_q) or sql_error($database_name,$cg_q,mysqli_errno($dbh),mysqli_error($dbh));
$cg_options=array();
if ($na) {
$cg_options[0]=$na_val;
}
while ($cg_row=mysqli_fetch_row($cg_result)) {
		$cg_options[$cg_row[0]]=stripslashes($cg_row[1]);
}
	mysqli_free_result($cg_result);

return $cg_options;
}

function cg_split_date($date_st) {
if (strpos($date_st,"-")===false) {
$time=$date_st;
} else {
$vals=explode(" ",$date_st);
$date=$vals[0];
$time=$vals[1];
}


$date_vals=explode("-",$date);
$retval["year"]=$date_vals[0];
$retval["month"]=$date_vals[1];
$retval["day"]=$date_vals[2];

$time_vals=explode(":",$time);
$retval["hour"]=$time_vals[0];
$retval["minute"]=$time_vals[1];
$retval["second"]=$time_vals[2];
return $retval;
}

function cg_leadingzero($st) {
if (strlen($st)<2) {
$st="0".$st;
}
return $st;
}

function cg_test_strict($password) {

if ((!is_numeric($password)&(!cg_mypos($password,"1"))& (!cg_mypos($password,"2"))&(!cg_mypos($password,"3"))&(!cg_mypos($password,"4")) & (!cg_mypos($password,"5"))&(!cg_mypos($password,"6"))&(!cg_mypos($password,"7"))&(!cg_mypos($password,"8"))&(!cg_mypos($password,"9"))&(!cg_mypos($password,"0")))) {
$retval=0;
} else {
$retval=1;
}

return $retval;
}

function cg_mypos($st,$char) {

if (strpos($st,$char)===false) {
$retval=0;
} else {
$retval=1;
}

return $retval;
}


function cg_test_url($url) {
if (strpos($url,"://")===false){
$retval=1;
} else {
$retval=0;
}
return $retval;
}


function cg_is_unique($primary,$primary_val,$table,$key,$value,$dbh) {
global $database_name;
$value=stripslashes($value);
$primary_val=stripslashes($primary_val);
if ($primary_val!="") {
$q="select $primary from $table where $key='$value' and $primary<>'$primary_val'";
} else {
$q="select $primary from $table where $key='$value'";
}
$result=mysqli_query($dbh,$q) or sql_error($database_name,$q,mysqli_errno($dbh),mysqli_error($dbh));
$num=mysqli_num_rows($result);
if ($num>0) {
$retval=0;
} else {
$retval=1;
}
mysqli_free_result($result);
return $retval;
}

function cg_check_time($hour,$minute,$second) {
$retval=1;
if (($hour<0)|($hour>23)) {
$retval=0;
}

if (($minute<0)|($minute>59)) {
$retval=0;
}

if (($second<0)|($second>59)) {
$retval=0;
}

return $retval;
}


function cg_is_email($email) {

$dumping=strstr($email,'@');

if ($dumping==false) {
$retval=0;
} else {
$retval=1;
}

if ($retval==1) {
$dumping=strstr($email,' ');
if ($dumping==false) {
$retval=1;
} else {
$retval=0;
}
}

if ($retval==1) {
$dumping=strstr($email,'.');
if ($dumping==false) {
$retval=0;
} else {
$retval=1;
}
}

if ($retval==1) {
$dumping=strstr($email,',');
if ($dumping==false) {
$retval=1;
} else {
$retval=0;
}
}


return $retval;
}

function cg_upload_file($key,$file,$max,$dir,$url) {
$fname=$file[$key]['name'];
$new_name=cg_new_name($fname,$dir);
$tempfile=$file[$key]['tmp_name'];
$error=0;
if ($file[$key]['size']>$max) {
$error=2;
}

if ($file[$key]['error']!=0) {
	switch ($file[$key]['error']) {
		case "1": $error=1; // File size error (PHP.INI)
			break;
		case "2": $error=2;
			break; // File size error (MAX)
		case "3": $error=3;
			break;	// Partial upload.
		case "4": $error=4;
			break;	//No file uploaded.
		default: $error=5;
	}

}

if ($error>0) {
	if ($error!=4) {
	if (file_exists($tempfile)) {
	unlink($tempfile);
	}
	}
	$new_name="";

} else {
	move_uploaded_file($tempfile,$dir.$new_name);
}


$retval['fname']=$new_name;
$retval['error']=$error;
return $retval;
}

function cg_upload_image($key,$file,$max,$dir,$url,$tx,$ty,$tkind,$fx,$fy,$fkind) {
$fname=$file[$key]['name'];
$new_name=cg_new_name($fname,$dir);
$tempfile=$file[$key]['tmp_name'];
$error=0;
if ($file[$key]['size']>$max) {
$error=2;
}

if ($file[$key]['error']!=0) {
	switch ($file[$key]['error']) {
		case "1": $error=1; // File size error (PHP.INI)
			break;
		case "2": $error=2;
			break; // File size error (MAX)
		case "3": $error=3;
			break;	// Partial upload.
		case "4": $error=4;
			break;	//No file uploaded.
		default: $error=10;
	}

} else {
if (!img_is_img_file($tempfile)) {
		$error=5;
}


	if ($error==0) {
	if ($fkind==2) {
	list($img_width, $img_height, $img_type, $img_attr) = getimagesize($tempfile);
	if (($img_width>$fx)|($img_height>$fy)) {
		$error=6;
		}
	}



	}



}


if ($error>0) {
	if ($error!=4) {
	if (file_exists($tempfile)) {
	unlink($tempfile);
	}
	}
	$new_name="";

} else {
	move_uploaded_file($tempfile,$dir.$new_name);
	//Lets resize the file
	list($img_width, $img_height, $img_type, $img_attr) = getimagesize($dir.$new_name);
	if (($img_width>$fx)|($img_height>$fy)){

		if ($fkind==0) {
		img_makeImg_proportion($dir.$new_name,$fx,$fy);
		} else {
		img_makeImg_strict($dir.$new_name,$fx,$fy);
		}



	}
	//Lets create a thumbnails
		if ($tkind==0) {
		img_create_image_thumnail($dir.$new_name,$dir."tn_".$new_name,$tx,$ty);
		} else {
		img_create_image_strict($dir.$new_name,$dir."tn_".$new_name,$tx,$ty);
		}



}


$retval['fname']=$new_name;
$retval['error']=$error;
return $retval;
}


function cg_new_name($name,$dir){
$file_ar=cg_split_name_ext($name);
$name=cg_niceText($file_ar[0]);
$ext=cg_niceText($file_ar[1]);

if ($name=="") {
$name="cg";
}


$newname=$name;
$full=$dir.$newname.".".$ext;
$count=0;
while (file_exists($full)) {
$count++;
$newname=$name."_".$count;
$full=$dir.$newname.".".$ext;
}
$retval=$newname.".".$ext;
return $retval;

}

function cg_split_name_ext($name){
$ar=split("\.",$name);
reset($ar);
$file="";
$max=count($ar);

if ($max==1) {
$ext="";
$file=$ar[0];
$retval=array($file,$ext);

	} else {

for ($i=0;$i<($max-1);$i++) {
$file.=$ar[$i];
}
$ext=$ar[$max-1];
$retval=array($file,$ext);
}

return $retval;
}


function cg_niceText($string){
preg_match_all('/(?:([a-z]+)|.)/i', $string, $matches);
return strtolower(implode('', $matches[1]));
};

function cg_location($dirurl){
header("Location:$dirurl");
exit;
}

function cg_fix_insert($val,$dbh=""){
global $_SERVER;
//~cg~_REMOTE_ADDR, ~cg~_IP FORWARD FOR, ~cg~_NOW

if (is_array($val)) {
$val=cg_array2pipe($val);
$val="'".$val."'";
	} else {

switch ($val) {
	case "0":$val=stripslashes($val);
		$val=addslashes($val);
		$val="'".$val."'";
		break;
	case "":$val=stripslashes($val);
		$val=addslashes($val);
		$val="'".$val."'";
		break;
	case "~cg~_NOW": $val="NOW()";
		break;
	case "~cg~_REMOTE_ADDR": $val="'".$_SERVER['REMOTE_ADDR']."'";
		break;
	case "~cg~_IP_FORWARD_FOR": $val="'".$_SERVER['HTTP_X_FORWARDED_FOR']."'";
		break;
	default:$val=stripslashes($val);
		if ($dbh==="") {
			$val=addslashes($val);
		} else {
		$val=mysqli_real_escape_string($dbh,$val);
		}
		$val="'".$val."'";
		break;
}
}
return $val;
}


function cg_sql_error($database,$query,$errorno,$error) {
global $siteadmin,$site_URL;
echo "<font face=\"arial\" size=\"2\"><b><center>SQL Error</center><br><Br></b>";
echo "<ul>";
echo "<b>Mysql Error:</span> $errorno <Br>";
echo "<b>Error Description:</b> $error <br>";
echo "<b>Query:</b> $query<br>";
echo "<b>Database:</b> $database<br>";
echo "<B>Site:</b> $site_URL<br><br>";
echo "</ul><br></font>";
die();
}


?>
