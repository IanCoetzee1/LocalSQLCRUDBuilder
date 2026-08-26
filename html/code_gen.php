<?php
/*
Code_gen_2
Lastedited - 21 Feb 2019
Options for html (xhtml_) redactor code
html_tables
html_image_upload
html_youtube_insert
*/
require "maintain_variables.inc";

$database_server=$_SESSION['db_server'];
$database_username=$_SESSION['db_user'];
$database_password=$_SESSION['db_password'];
$database_name=$_SESSION['db_db'];

//$REDACTOR_Fields=array();

$dbh= mysqli_connect( $database_server, $database_username, $database_password, $database_name) or sql_error($database_name,"Connect to $database_server using the username $database_username and the password ****",mysqli_connect_errno(),mysqli_connect_error());

if ($action!="generate") {
my_X_TOP();

}
if ($action=="") {

if ($normaltext_css=="") {
$normaltext_css="normaltext";
}

if ($heading_css=="") {
$heading_css="heading";
}

if ($extratext_css=="") {
$extratext_css="extra_text";
}

if ($required_css=="") {
$required_css="required";
}

if ($textelement_css=="") {
$textelement_css="form-control";
}

if ($areaelement_css=="") {
$areaelement_css="form-control";
}

if ($buttonelement_css=="") {
$buttonelement_css="btn btn-default";
}

if ($selectelement_css=="") {
$selectelement_css="form-control";
}

if ($upload_css=="") {
$upload_css="textfield_file";
}

if ($date_css=="") {
$date_css="form";
}


if ($form_css=="") {
$form_css="table table-borderless";
}

if ($fname=="") {
$fname="form1";
}

if ($f_method=="") {
$f_method="post";
}

if ($f_encode_type=="") {
$f_encode_type="";
}

if ($f_align=="") {
$f_align="center";
}

if ($f_width=="") {
$f_width="90%";
}

if ($col1_width=="") {
$col1_width="20%";
}
if ($col1_wrap=="") {
$col1_wrap="nowrap";
}

if ($col2_width=="") {
$col2_width="80%";
}
if ($col2_wrap=="") {
$col2_wrap="";
}

if ($but_preset=="") {
$but_preset="1";
}

if ($but_align=="") {
$but_align="center";
}

if ($but_break=="") {
$but_break="1";
}

if ($but_space=="") {
$but_space="2";
}
	
if ($genop==""){
$genop="Form, insert and edit";
}

if ($dbh_options=="") {
$dbh_options="No";
}

if ($db_usern1=="") {
$db_usern1=$_SESSION['db_user'];
}

if ($db_pass1=="") {
$db_pass1=$_SESSION['db_password'];
}

if ($gentest=="") {
$gensup="Yes";
}

if ($f_action=="") {
$f_action=$table;
}

if ($submit_name=="") {
$submit_name="submit";
}

if ($submit_value=="") {
$submit_value="Submit form";
}

if ($max_text=="") {
$max_text="255";
}
if ($size_text=="") {
$size_text="30";
}

if ($rows_textarea=="") {
$rows_textarea="5";
}

if ($cols_textarea=="") {
$cols_textarea="30";
}



if ($img_dir=="") {
$img_dir="/wwwroot/www.webmagic.co.za/html/uploads/img/";
}

if ($file_dir=="") {
$file_dir="/wwwroot/www.webmagic.co.za/html/uploads/docs/";
}

if ($img_url=="") {
$img_url="/uploads/img/";
}

if ($file_url=="") {
$file_url="/uploads/docs/";
}

if ($temp_dir=="") {
$temp_dir="/tmp/";
}

if ($max_size=="") {
$max_size=1*1024*1024;
}

if ($add_colon=="") {
$add_colon="Yes";
}

if ($f_script=="") {
$f_script="admin.php";
}


if ($common_dir=="") {
$common_dir="/wwwroot/www.webmagic.co.za/common/";
}

if ($database_handler=="") {
$database_handler="dbh";
}

if ($database_result=="") {
$database_result="cg_result";
}

if ($database_query=="") {
$database_query="cg_q";
}

if ($database_row=="") {
$database_row="cg_row";
}

if ($database_name=="") {
$database_name="database_name";
}

if ($database_name_handler=="") {
$database_name_handler="database_name";
}
if ($database_server_handler=="") {
$database_server_handler="database_server";
}
if ($database_username_handler=="") {
$database_username_handler="database_username";
}

if ($database_password_handler=="") {
$database_password_handler="database_password";
}


?>
<center><span class="normaltextbold">[<a href="javascript:window.close();">Close</a>] PHP MySQLi Code Generator</span><hr>
<table width="90%" border="0">
<tr>
<td width="50%"><div align="right"><span class="normaltextbold">Database: <?=get_db_list("dbase","$dbase",$dbh);?>&nbsp;</span></div></td>
<td width="50%"><span class="normaltextbold">Table: <?php if ($dbase=="") {
echo "Choose a database first";
} else {
$database_name=$dbase;
echo get_table_list("table",$table,$dbase,$dbh);
}

?></span></td>
</tr>
<?php
if (($dbase!="") & ($table!="")) {
$set_action="generate";
$q="describe $table";

mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));
while ($row=mysqli_fetch_assoc($result)) {
$field=$row['Field'];
$target="blank";
if ($table_ar[$field]["element_type"]=="") {
$target="";
}
}
mysqli_free_result($result);

?>

<form name="form1" action="code_gen.php" method="post" <?php if ($target=="blank") {echo "target=\"_blank\"";}?>>
<input type="hidden" name="dbase" value="<?=$dbase?>">
<input type="hidden" name="table" value="<?=$table?>">
<tr>
<td colspan="2"><center><span class="normaltextbold"><br><u>Form CSS attributes</u><br>&nbsp;</span></center></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Normal Text: <input type="text" name="normaltext_css" value="<?=$normaltext_css?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="heading_css" value="<?=$heading_css?>" class="textfield"> :Fieldname</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Extra Text: <input type="text" name="extratext_css" value="<?=$extratext_css?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="required_css" value="<?=$required_css?>" class="textfield"> :Required field</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Text element: <input type="text" name="textelement_css" value="<?=$textelement_css?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="areaelement_css" value="<?=$areaelement_css?>" class="textfield"> :Text area element</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Button element: <input type="text" name="buttonelement_css" value="<?=$buttonelement_css?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="selectelement_css" value="<?=$selectelement_css?>" class="textfield"> :Select element</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Form CSS: <input type="text" name="form_css" value="<?=$form_css?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="upload_css" value="<?=$upload_css?>" class="textfield"> Upload field</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Date field: <input type="text" name="date_css" value="<?=$date_css?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold">&nbsp;</div></td>
</tr>

<tr>
<td colspan="2"><center><span class="normaltextbold"><br><u>Form Properties</u><br>&nbsp;</span></center></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Name: <input type="text" name="fname" value="<?=$fname?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><?php
$options=array('post','get');
echo select_list("f_method",$f_method,$options)?> :Method</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Encode type: <?php
$options=array('','multipart/form-data');
echo select_list("f_encode_type",$f_encode_type,$options)?>&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold">&nbsp;</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Form width: <input type="text" name="f_width" value="<?=$f_width?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><?php
$options=array('left','center','right');
echo select_list("f_align",$f_align,$options)?> :Form alignment</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">First column width: <input type="text" name="col1_width" value="<?=$col1_width?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><?php
$options=array('','nowrap');
echo select_list("col1_wrap",$col1_wrap,$options)?> :Wrap text</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Second column width: <input type="text" name="col2_width" value="<?=$col2_width?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><?php
$options=array('','wrap');
echo select_list("col2_wrap",$col2_wrap,$options)?> :Wrap text</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Text field size: <input type="text" name="size_text" value="<?=$size_text?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="max_text" value="<?=$max_text?>" class="textfield"> :Max chars</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Textarea rows: <input type="text" name="rows_textarea" value="<?=$rows_textarea?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="cols_textarea" value="<?=$cols_textarea?>" class="textfield"> :Textarea Columns</span></div></td>
</tr>

<tr>
<td colspan="2"><center><span class="normaltextbold"><br><u>Button settings</u><br>&nbsp;</span></center></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Button preset: <?php
$options=array(1=>"Single column",2=>"Duel column, buttons in first column",3=>"Duel column, buttons in second column");
echo select_list_key("but_preset",$but_preset,$options)?>&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><?php
$options=array('left','center','right');
echo select_list("but_align",$but_align,$options)?> :Button alignment</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Button breaks: <input type="text" name="but_break" value="<?=$but_break?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="but_space" value="<?=$but_space?>" class="textfield"> :Spaces between buttons</span></div></td>
</tr>
<tr>
<td colspan="2"><center><span class="normaltextbold"><br><u>Code actions</u><br>&nbsp;</span></center></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Generate: <?php
$options=array("Form, insert and edit");
echo select_list("genop",$genop,$options)?>&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><?php
$options=array('Yes','No');
$dbh_options="Yes";
echo select_list("dbh_options",$dbh_options,$options)?> :Open and close $dbh connections</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">DB Username: <input type="text" name="db_usern1" value="<?=$db_usern1?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="db_pass1" value="<?=$db_pass1?>" class="textfield"> :DB Password</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Action value: <input type="text" name="f_action" value="<?=$f_action?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="temp_dir" value="<?=$temp_dir?>" class="textfield"> :Temp directory</span></div></td>
</tr>

<tr>
<td><div align="right"><span class="normaltextbold">DB Handler: <input type="text" name="database_handler" value="<?=$database_handler?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="database_result" value="<?=$database_result?>" class="textfield"> :Database result handler</span></div></td>
</tr>

<tr>
<td><div align="right"><span class="normaltextbold">DB Query: <input type="text" name="database_query" value="<?=$database_query?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="database_row" value="<?=$database_row?>" class="textfield"> :Database row handler</span></div></td>
</tr>

<tr>
<td><div align="right"><span class="normaltextbold">DB name handler: <input type="text" name="database_name_handler" value="<?=$database_name_handler?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="database_server_handler" value="<?=$database_server_handler?>" class="textfield"> :Database server handlert</span></div></td>
</tr>

<tr>
<td><div align="right"><span class="normaltextbold">DB username handler: <input type="text" name="database_username_handler" value="<?=$database_username_handler?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="database_password_handler" value="<?=$database_password_handler?>" class="textfield"> :Database password handler</span></div></td>
</tr>

<tr>
<td><div align="right"><span class="normaltextbold">Action value: <input type="text" name="f_action" value="<?=$f_action?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="temp_dir" value="<?=$temp_dir?>" class="textfield"> :Temp directory</span></div></td>
</tr>



<tr>
<td><div align="right"><span class="normaltextbold">Submit name: <input type="text" name="submit_name" value="<?=$submit_name?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="submit_value" value="<?=$submit_value?>" class="textfield"> :Submit value</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">IMG Directory: <input type="text" name="img_dir" value="<?=$img_dir?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="file_dir" value="<?=$file_dir?>" class="textfield"> :File directory</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">IMG URL: <input type="text" name="img_url" value="<?=$img_url?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="file_url" value="<?=$file_url?>" class="textfield"> :File URL</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">MAX File upload size: <input type="text" name="max_size" value="<?=$max_size?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltext">(In bytes)</div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Common files dir: <input type="text" name="common_dir" value="<?=$common_dir?>" class="textfield">&nbsp;</span></div></td>
<td><div align="left"><span class="normaltextbold"><input type="text" name="f_script" value="<?=$f_script?>" class="textfield"> :Form action script</span></div></td>
</tr>
<tr>
<td><div align="right"><span class="normaltextbold">Auto add colon after field heading: <?php
$options=array('No','Yes');
echo select_list("add_colon",$add_colon,$options)?>&nbsp;</span></div></td>
<td><div align="left">&nbsp;</td>
</tr>
<tr>
<td colspan="2"><span class="normaltextbold">
	<center><br><u>Page title</u><br>&nbsp;</center>
	<table width="100%" border="0" class="tableborder">
<tr>
<td width="1%" nowrap class="darktblfield"><span class="normaltextbold">Page title:</span></td>
<?php if ($page_title=="") {
$page_title=$table." administration";
} ?>
<td class="lighttblfield"><span class="normaltext"> <input type="text" name="page_title" value="<?=$page_title?>" class="textfield">
	(This field is used to display The Page title</span></td>
</tr>
</table><br><br>
</td>
</tr>


<tr>
<td colspan="2"><span class="normaltextbold">
	<center><br><u>Referance Field</u><br>&nbsp;</center>
	<table width="100%" border="0" class="tableborder">
<tr>
<td width="1%" nowrap class="darktblfield"><span class="normaltextbold">Reference field:</span></td>
<td class="lighttblfield"><span class="normaltext"><select name="ref_Field" class="selectfield">
	<?php
	$q="describe $table";
	
	if ($ref_Field=="") {
	mysqli_select_db($dbh,$dbase);
	$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));
	while ($row=mysqli_fetch_assoc($result)) {
	if (get_special_type($row['Field'])=="ref") {
	$ref_Field=$row['Field'];
	break;
	}
	}
	mysqli_free_result($result);
		
	}

mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));

while ($row=mysqli_fetch_assoc($result)) {
 if ($row['Field']==$ref_Field) {
echo "<option value=\"".$row['Field']."\" selected>".$row['Field']."</option>";
} else {
echo "<option value=\"".$row['Field']."\">".$row['Field']."</option>";
}


}

mysqli_free_result($result);
?></select>
	(This field is used to display confirmations ie. Are you sure you wish to delete this item)</span></td>
</tr>
</table><br><br>
</td>
</tr>
<tr>
<td colspan="2"><span class="normaltextbold">
	<center><br><u>Order by </u><br>&nbsp;</center>
	<table width="100%" border="0" class="tableborder">
<tr>
<td width="1%" nowrap class="darktblfield"><span class="normaltextbold">Order field:</span></td>
<td class="lighttblfield"><span class="normaltext"><select name="order_Field" class="selectfield">
	<?php
if ($order_Field=="") {
$order_Field=$ref_Field;
}
	$q="describe $table";
mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));

while ($row=mysqli_fetch_assoc($result)) {
 if ($row['Field']==$order_Field) {
echo "<option value=\"".$row['Field']."\" selected>".$row['Field']."</option>";
} else {
echo "<option value=\"".$row['Field']."\">".$row['Field']."</option>";
}


}

mysqli_free_result($result);
?></select>
	(This field is used to set the default ordering)</span></td>
</tr>
</table><br><br>
</td>
</tr>
<tr>
	<td colspan="2">
<center>
		<span class="normaltextbold"><u>List fields (Fields to place in initial grid)</u><br>&nbsp;</span>
	</center>

	<table width="100%" border="0" class="tableborder">
<tr>
<td class="lighttblfield"><span class="normaltext">
	<?php
	$q="describe $table";

mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));


$my_num_rows=mysqli_num_rows($result);
$my_cols=6;
$items_per_col=ceil($my_num_rows/$my_cols);
$t_ar=array();
while ($row=mysqli_fetch_assoc($result)) {
array_push($t_ar,$row['Field']);
}
$my_count=0;
$my_w=round(100/$my_cols,2);

	if (!is_array($listFields)) {
			$listFields=array();
	}

?><table width="100%" border="0" cellspacing="2"<?php

for ($y=0;$y<$items_per_col;$y++) {
		echo "<tr>";
		for ($x=0;$x<$my_cols;$x++) {
		echo "<td width=\"".$my_w."%\"><span class=\"normaltext\">";
				if ($t_ar[$my_count]!="") {
 							if (in_array($t_ar[$my_count],$listFields)) {
								echo "<input name=\"listFields[]\" type=\"checkbox\" value=\"".$t_ar[$my_count]."\" checked>&nbsp;".$t_ar[$my_count]."</option>";
							} else {
							echo "<input name=\"listFields[]\" type=\"checkbox\" value=\"".$t_ar[$my_count]."\">&nbsp;".$t_ar[$my_count]."</option>";
							}
				} else {
					echo "&nbsp;";
				}
		echo "</span></td>";
		$my_count++;
		}
		echo "</tr>";
}

?></table><?php

/*

*/




mysqli_free_result($result);
?>
</span></td>
</tr>
</table>
<br><br>
<!--
Search fields
-->
<tr>
	<td colspan="2">
<center>
		<span class="normaltextbold"><u>Searchable fields (Fields to allow searching on)</u><br>&nbsp;</span>
	</center>

	<table width="100%" border="0" class="tableborder">
<tr>
<td class="lighttblfield"><span class="normaltext">
	<?php
	$q="describe $table";

mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));


$my_num_rows=mysqli_num_rows($result);
$my_cols=6;
$items_per_col=ceil($my_num_rows/$my_cols);
$t_ar=array();
while ($row=mysqli_fetch_assoc($result)) {
array_push($t_ar,$row['Field']);
}
$my_count=0;
$my_w=round(100/$my_cols,2);

	if (!is_array($searchFields)) {
			$searchFields=array();
	}

?><table width="100%" border="0" cellspacing="2"<?php

for ($y=0;$y<$items_per_col;$y++) {
		echo "<tr>";
		for ($x=0;$x<$my_cols;$x++) {
		echo "<td width=\"".$my_w."%\"><span class=\"normaltext\">";
				if ($t_ar[$my_count]!="") {
 							if (in_array($t_ar[$my_count],$searchFields)) {
								echo "<input name=\"searchFields[]\" type=\"checkbox\" value=\"".$t_ar[$my_count]."\" checked>&nbsp;".$t_ar[$my_count]."</option>";
							} else {
							echo "<input name=\"searchFields[]\" type=\"checkbox\" value=\"".$t_ar[$my_count]."\">&nbsp;".$t_ar[$my_count]."</option>";
							}
				} else {
					echo "&nbsp;";
				}
		echo "</span></td>";
		$my_count++;
		}
		echo "</tr>";
}

?></table><?php

/*

*/




mysqli_free_result($result);
?>
</span></td>
</tr>
</table>
<!-- End of search fields
-->


	<center><br><u>SQL Table</u><br>&nbsp;</center>
<table width="100%" border="0" class="tableborder">
<tr>
<td width="1%" nowrap class="darktblfield"><span class="heading">Field</span></td>
<td class="lighttblfield"><span class="heading">Settings</span></td>
</tr>
<?php
$set_action="generate";

$q="describe $table";

mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));

while ($row=mysqli_fetch_assoc($result)) {
set_options($row,$table_ar,"table_ar",$dbh);
}
echo print_array_form($table_ar,"table_ar");
mysqli_free_result($result);
?>
</table>
</td>
</tr>
<tr>
<td colspan="2"><center><input type="hidden" name="action" value="<?=$set_action?>"><input type="submit" name="submit" value="<?php if ($set_action=="") { echo "Update";} else {echo "Generate";}?>" class="buttonfield"></center></td>
</tr>
</form>
</table>
<?php } else {?>
</table>
<?php }?>

</center>
<?php


}

if ($action=="generate") {


$primary_key=find_key($table,$dbh);
$defaults=gen_default($table_ar,$dbh);

$test=gen_tests($table_ar,$dbh);
$dt=fix_date_times($table_ar,$dbh);
$actions=gen_actions($table_ar,$dbh);

$fup=gen_file_upload($table_ar,$dbh);

$imgup=gen_img_upload($table_ar,$dbh);
$insert=gen_insert($table,$primary_key,$dbh);
$update=gen_update($table,$primary_key,$dbh);

$add_action=$f_action."_add";
$del_action=$f_action."_del";
$really_del_action=$f_action."_really_del";

$del_file_action=$f_action."_Remove_File";
$really_del_file_action=$f_action."_Confirm_Remove_File";

$update_file_action=$f_action."_Update_File";
$update_image_action=$f_action."_Update_Image";
$del_image_action=$f_action."_Remove_Image";
$really_del_image_action=$f_action."_Confirm_Remove_Image";
//First we do the headings
echo "<pre>";
echo "&lt;?\n";
?>
//Script generated by Code_Gen.php v2.0 beta
//Developed by Ian Coetzee
//This script may not be copied or modified without the express written authorisation of the author.
// Deployment - Code Gen Libraries stored in code-gen-2 repository
// cd <?=$common_dir?>direcorty
// Link without Proftpd support: 
//                                      ln -s /wwwroot/www.webmagic.co.za/repository/code-gen-2/ code-gen-2
// Link with FTP support (Relative links - This one specific for /wwwroot/www.aftershock.co.za/html/dev/www.xxxx.xxx): 
//                                      ln -s ../../../../../www.webmagic.co.za/repository/code-gen-2/ code-gen-2 


//Include all the required external files.
	require "<?=$common_dir?>variables.inc";
	require "<?=$common_dir?>code-gen-2/forms_u-2.0.inc";
<?php if ((has_type($table_ar,"image"))|(has_type($table_ar,"file"))) {?>
	require "<?=$common_dir?>code-gen-2/image_and_file_upload_class-2.0.inc";
<?php }?>
	require "<?=$common_dir?>code-gen-2/code_gen_common-2.0.inc";
//End of include files

//Pre-define Variables.
//You may want to add this to variables.inc 
	$<?=$database_server_handler?>="<?=$database_server?>";
	$<?=$database_username_handler?>="<?=$db_usern1?>";
	$<?=$database_password_handler?>="<?=$db_pass1?>";
	$<?=$database_name_handler?>="<?=$dbase?>";
	$site_URL="http://".strtolower($HTTP_HOST);
	$tempdir="<?=$temp_dir?>";
	$image_directory="<?=$img_dir?>";
	$document_directory="<?=$file_dir?>";
	$image_url=$site_URL."<?=$img_url?>";
	$document_url=$site_URL."<?=$file_url?>";
	$max_file_size="<?=$max_size?>";
	$max_show="20";
//End defining variables.

<?php
	if (!is_array($listFields)) {
			$listFields=array();
	}

if (in_array($ref_Field,$listFields)) {
	$items_Select="";
			foreach ($listFields as $varname => $value) {
					$items_Select.=",".$value;
			}
} else {
	$items_Select=",".$ref_Field;
}

if ($dbh_options=="Yes") {?>
//Open database connection
$<?=$database_handler?> = mysqli_connect( $<?=$database_server_handler?>, $<?=$database_username_handler?>, $<?=$database_password_handler?>, $<?=$database_name_handler?>) or cg_sql_error($<?=$database_name_handler?>,"Connect to $database_server using the username $database_username and the password ****",mysqli_connect_errno(),mysqli_connect_error());
//Set the communications protocol between server and client 'latin1','utf8' or 'utf8mb4'
// When working with Cyrillic chars use utf8mb4
// $<?=$database_handler?>-&gt;set_charset('utf8mb4');
$<?=$database_handler?>-&gt;set_charset('latin1');
<?php }


if (!is_array($searchFields)) {
$searchFields=array();
}

if (count($searchFields)>0) {
$search_st="";
reset($searchFields);
foreach ($searchFields as $field) {
$search_st.="$field like '%&quot;.addslashes($"."search).&quot;%' or ";
}
$search_st=substr($search_st,0,strlen($search_st)-4);
}

?>

if ($action=="<?=$f_action?>") {
<?php
list($tfname,$text)= explode(".",$f_script);
$tab_name=$tfname."_".$f_action;
?>
$active_tab="<?=$tab_name?>";
if ($max_show<1) {
	$max_show=$default_max_show;
}

$page_title="<?=$page_title?>";

if ($start=="") {
$start=0;
}
<?php if (count($searchFields)>0) {?>
if (($dosearch!=1)&&($search!="")) {
$dosearch=0;
$<?=$database_query?>="select <?=$primary_key?> from <?=$table?>";
} else {
$<?=$database_query?>="select <?=$primary_key?> from <?=$table?> where <?=$search_st?>";
$dosearch=1;
}
<?php } else {?>
$<?=$database_query?>="select <?=$primary_key?> from <?=$table?>";
<?php }?>
$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
$total_results=mysqli_num_rows($<?=$database_result?>);
mysqli_free_result($<?=$database_result?>);
			
echo "
	&lt;div id=\"add_rec\" class=\"clearfix\"&gt;
		&lt;div class=\"pull-left\"&gt;
				&lt;select name=\"max_show\" class=\"form-control\" onchange=\"javascript:display_max_records('<?=$f_script?>?action=<?=$f_action?>&amp;dosearch=$dosearch&search=".urlencode($search)."')\"&gt;
				
";
	for ($i=50;$i<=5000;$i=$i+50) {
		if ($i==$max_show) {
		echo "&lt;option value=\"$i\" selected&gt;$i&lt;/option&gt;";
		} else {
		echo "&lt;option value=\"$i\"&gt;$i&lt;/option&gt;";
		}
	}
echo "
				&lt;/select&gt;
				(Records to display)
		&lt;/div&gt;
		&lt;div class=\"pull-right\"&gt;
			&lt;a href=\"<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=&amp;max_show=$max_show\" class=\"btn btn-success pull-right\"&gt;Add a new record&lt;/a&gt;&lt;br&gt;&nbsp;
		&lt;/div&gt;
                     		
&lt;/div&gt;
<?php if (count($searchFields)>0) {?>
&lt;div style=\"display:block\"&gt;
&lt;form method=\"POST\" action=\"".htmlspecialchars($_SERVER["PHP_SELF"])."\"&gt;
&lt;input type=\"hidden\" id=\"action\" name=\"action\" value=\"$action\"&gt;
&lt;input type=\"hidden\" id=\"dosearch\" name=\"dosearch\" value=\"1\"&gt;
&lt;input type=\"hidden\" id=\"max_show\" name=\"max_show\" value=\"$max_show\"&gt;
&lt;input type=\"text\" name=\"search\" id=\"search\" value=\"".stripslashes($search)."\" class=\"form-control\" style=\"width:300px;float:left; display:inline;\"&gt;&lt;input type=\"submit\" class=\"btn btn-default\" style=\"float:left;\" name=\"search_button\" id=\"search_button\" value=\"Search\"&gt;
&lt;/form&gt;
&lt;/div&gt;
&lt;br&gt;&lt;hr&gt;
<?php } else {?>
                     		&nbsp;&nbsp;&lt;br&gt;&amp;nbsp;
<?php }?>                     		
	";

if ($total_results<1) {
echo "&lt;br&gt;&lt;br&gt;&lt;center&gt;No entries found.&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&lt;br&gt;&amp;nbsp;&lt;/center&gt;";
	} else {
<?php
	reset ($listFields);
	$items_Select="";
	foreach ($listFields as $varname => $value) {
	$items_Select.=",".$value;
	}
?>
<?php if (count($searchFields)>0) {?>
if ($search!="") {
$<?=$database_query?>="select <?=$primary_key?> <?=$items_Select?> from <?=$table?> where <?=$search_st?> order by <?=$order_Field?> limit $start, $max_show";
} else {
$<?=$database_query?>="select <?=$primary_key?> <?=$items_Select?> from <?=$table?> order by <?=$order_Field?> limit $start, $max_show";
}
<?php } else {?>
$<?=$database_query?>="select <?=$primary_key?> <?=$items_Select?> from <?=$table?> order by <?=$order_Field?> limit $start, $max_show";
<?php }?>
$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
$toshow=mysqli_num_rows($cg_result);
$stto=$start+1;
echo $total_results." records found. Displaying record ".$stto." to ".($start+$toshow);		
	echo "
	&lt;div class=\"table-responsive\"&gt;
    &lt;table class=\"table table-bordered table-hover\"&gt;
	&lt;thead&gt;
	&lt;tr&gt;
	<?php
	reset ($listFields);
	foreach ($listFields as $varname => $value) {
	
	?>
	&lt;th nowrap&gt;&lt;span class=\"<?=$heading_css?>\"&gt;<?=get_nicename($value)?>&lt;/span&gt;&lt;/th&gt;
	<?php }?>
	&lt;th width=\"1%\" nowrap&gt;&lt;span class=\"heading\"&gt;&lt;div align=\"right\"&gt;Action&lt;/div&gt;&lt;/span&gt;&lt;/th&gt;
	&lt;/tr&gt;
	&lt;/thead&gt;
	&lt;tbody&gt;
	";
	
	
		while ($<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>)) {			
		$delst=htmlspecialchars(stripslashes($<?=$database_row?>['<?=$ref_Field?>']));	
		$delst=str_replace("'","\\'",$delst);
		$delst=htmlentities($delst,ENT_QUOTES | ENT_IGNORE, "UTF-8");
		echo "&lt;tr&gt;
<?php reset ($listFields);
		foreach ($listFields as $varname => $value) {
		
	?>
		
		&lt;td&gt;&lt;span class=\"<?=$normaltext_css?>\"&gt;".htmlspecialchars(stripslashes($<?=$database_row?>['<?=$value?>']))."&lt;/span&gt;&lt;/td&gt;
<?php }?>
		&lt;td width=\"1%\" nowrap&gt;&lt;span class=\"<?=$normaltext_css?>\"&gt;&lt;div align=\"right\"&gt;&lt;a href=\"<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=".$<?=$database_row?>['<?=$primary_key?>']."&amp;page_start=$start&amp;max_show=$max_show\" class=\"btn btn-primary\"&gt;Edit&lt;/a&gt; &lt;a href=\"javascript:confirm_proceed('<?=$f_script?>?action=<?=$really_del_action?>&amp;<?=$primary_key?>=".$<?=$database_row?>['<?=$primary_key?>']."&amp;max_show=$max_show','','Are you sure you wish to delete the record: $delst ?')\" class=\"btn btn-danger\"&gt;Delete&lt;/a&gt;&lt;/div&gt;&lt;/span&gt;&lt;/td&gt;
		&lt;/tr&gt;";
		}
	echo "&lt;/tbody&gt;
				&lt;/table&gt;
				&lt;/div&gt;
	";

echo "&lt;div class=\"text-center\"&gt;";
echo "&lt;ul class=\"pagination\"&gt;";
if ($start&gt;0) {
		$prev=$start-$max_show;
		if ($prev&lt;0) {
			$prev="0";	
		}
	
		echo "&lt;li class=\"previous\"&gt;&lt;a href=\"<?=$f_script?>?action=<?=$f_action?>&start=$prev&max_show=$max_show&dosearch=$dosearch&search=".urlencode($search)."\"&gt;&lt;&lt; Previous&lt;/a&gt;&lt;/li&gt;";
	} else {
	echo "&lt;li class=\"previous disabled\"&gt;&lt;a href=\"#\"&gt;&lt;&lt; Previous&lt;/a&gt;&lt;/li&gt;";
}

$pages=ceil($total_results/$max_show);

$page_jump="";
$this_page=ceil(($start+$max_show)/$max_show);


for ($i=1;$i&lt;=$pages;$i++) {
	if ($i==$this_page) {
	echo "&lt;li class=\"disabled\"&gt;&lt;a href=\"#\"&gt;$i&lt;/li&gt;";
	} else {
	$jto=($i*$max_show)-$max_show;
	echo "&lt;li&gt;&lt;a href=\"<?=$f_script?>?action=<?=$f_action?>&amp;start=$jto&amp;max_show=$max_show&dosearch=$dosearch&search=".urlencode($search)."\"&gt;$i&lt;/a&gt;&lt;/li&gt;";
	}
	}
 
if (($start+$max_show)&lt;$total_results) {
$next=$start+$max_show;
	echo "&lt;li&gt;&lt;a href=\"<?=$f_script?>?action=<?=$f_action?>&amp;start=$next&amp;max_show=$max_show&dosearch=$dosearch&search=".urlencode($search)."\"&gt;Next &gt;&gt&lt;/a&gt;&lt;/li&gt;";
} else {
echo "&lt;li class=\"disabled\"&gt;&lt;a href=\"#\"&gt;Next &gt;&gt&lt;/a&gt;&lt;/li&gt;";
}
echo "&lt;/ul&gt;";
echo "&lt;/div&gt;";

mysqli_free_result($<?=$database_result?>);
} // End of has entries.
} //End of [if ($action=="<?=$f_action?>")]



if ($action=="<?=$add_action?>") {
$active_tab="<?=$tab_name?>";	
	if ($<?=$submit_name?>) {
	
	if ($<?=$submit_name?>=="Cancel") {
	cg_location(&quot;<?=$f_script?>?action=<?=$f_action?>&amp;start=$page_start&amp;max_show=$max_show&quot;);
	}
	
	$error="";
<?=$dt?>
<?=$test?>
<?=$actions?>
<?=$fup?>
<?=$imgup?>

if ($error=="") {
	if ($<?=$primary_key?>=="") {
	//Insert
<?=$insert?>
	
	//************************************************
	//Insert code to execute after initial insert here
	//i.e. cg_location(&quot;<?=$f_script?>?<?=$primary_key?>=$<?=$primary_key?>&amp;action=<?=$f_action?>&quot;);
	//************************************************
	
	cg_location(&quot;<?=$f_script?>?action=<?=$f_action?>&amp;start=$page_start&amp;max_show=$max_show&quot;);
	
	} else {
	//Update
<?=$update?>	

	//************************************************
	//Insert code to execute after update here
	//i.e. cg_location(&quot;<?=$f_script?>?<?=$primary_key?>=$<?=$primary_key?>&amp;action=<?=$f_action?>&quot;);
	//************************************************

	cg_location(&quot;<?=$f_script?>?action=<?=$f_action?>&amp;start=$page_start&amp;max_show=$max_show&quot;);
	}
} //end of if error=="";
	
	} // End of [if ($<?=$submit_name?>)]
	
	if (!$<?=$submit_name?>) {
	//Load the default values
		if ($<?=$primary_key?>=="") {
			
<?=$defaults?>
		// End of [if ($<?=$primary_key?>=="")]
		} else {
		//Load defaults from database table
			if ( $error == "" ) {
				$<?=$database_query?>="select * from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
				$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
				$cg_defaults=mysqli_fetch_assoc($<?=$database_result?>);
				mysqli_free_result($<?=$database_result?>);
			
<?php
		reset($table_ar);
		//while (list ($key, $val) = each ($table_ar)) {
		foreach($table_ar as $key => $val){
		if ($key!=$primary_key) {
		switch ($table_ar[$key]["element_type"]) {
		case "option": echo "				\$"."cg_".$key."=cg_pipe2array(\$"."cg_defaults['".$key."']);\n";
			break;
		default: echo "				\$"."cg_".$key."=stripslashes(\$"."cg_defaults['".$key."']);\n";
			break;
		}
		}
		
		}
?>
				//Clear $cg_defaults
				$cg_defaults="";
			}
			
		} //End of [if ($<?=$primary_key?>!="")]
	
<?php
	//$varname="$".$database_handler;
	//$dbresourceval=eval("echo $varname;");
$f_code= gen_form($dbase,$table,$table_ar,$primary_key,$add_colon,$dbh);
 ?>
	
	//Finished loading default values
<?php if (is_array($REDACTOR_Fields)) {?>	
	//Create Redactor fonts init - Gets added to the init form $additional_styles down below
	
	$styles_dropdown_format="&lt;style&gt;
	.redactor-dropdown-format .redactor-dropdown-item-red-p-add {
	    color: rgb(240, 0, 0);
	    font-weight: 700;
	}
	
	&lt;/style&gt;";
	
	//Either module.block.format or module.inline.format for the styles depending on element p h1 - module.block.format
	
	$styles="
        \"red-p-add\": {
            title: 'Red',
            api: 'module.inline.format',
            args: {
                'tag': 'span',
                'class': 'red'
            }
        }
";
	
	
?&gt;
<?php
reset($REDACTOR_Fields);
foreach ($REDACTOR_Fields as $redactor_key=>$field_name) {
	
$redactor_tests=$table_ar[$field_name]['test'];
if (!is_array($redactor_tests)) {
$redactor_tests=array();
}
$field_name="cg_".$field_name;
?>
	
	&lt;!-- Redactor init form (<?=$field_name?>) --&gt;
	&lt;form id="Redactor_form_<?=$field_name?>" target="Redactor_Iframe_<?=$field_name?>" action="redactor/php/redactor_iframe.php" method="post" style="display:none"&gt;
		&lt;input type="hidden" name="fieldname" id="fieldname" value="<?=$field_name?>" /&gt;
		&lt;input type="hidden" name="content" id="content" value="&lt?=urlencode($<?=$field_name?>)?&gt;" /&gt;
		&lt;input type="hidden" name="image_url" id="image_url" value="&lt?=urlencode($image_url)?&gt;" /&gt;
		&lt;input type="hidden" name="image_directory" id="image_directory" value="&lt?=urlencode($image_directory)?&gt;" /&gt;
		&lt;input type="hidden" name="height" id="height" value="600" /&gt;
		
<?php if (in_array("html_align",$redactor_tests)) {?>
		&lt;!--allow_alignment='' dont allow, any alignment options --&gt;
		&lt;input type="hidden" name="allow_alignment" id="allow_alignment" value="1" /&gt;
<?php } else {?>
		&lt;!--allow_alignment='' dont allow, any alignment options --&gt;
		&lt;input type="hidden" name="allow_alignment" id="allow_alignment" value="" /&gt;
<?php }?>
<?php if (in_array("html_tables",$redactor_tests)) {?>
		&lt;!--allow_table_upload='' dont allow, any value passed tables --&gt;
		&lt;input type="hidden" name="allow_table_upload" id="allow_table_upload" value="1" /&gt;
<?php } else {?>
		&lt;!--allow_table_upload='' dont allow, any value passed tables --&gt;
		&lt;input type="hidden" name="allow_table_upload" id="allow_table_upload" value="" /&gt;
<?php }?>
<?php if (in_array("html_image_upload",$redactor_tests)) {?>
		&lt;!--allow_image_upload='' dont allow, any value passed allows image uploads --&gt;
		&lt;input type="hidden" name="allow_image_upload" id="allow_image_upload" value="1" /&gt;
<?php } else {?>
		&lt;!--allow_image_upload='' dont allow, any value passed allows image uploads --&gt;
		&lt;input type="hidden" name="allow_image_upload" id="allow_image_upload" value="" /&gt;
<?php }?>
<?php if (in_array("html_youtube_insert",$redactor_tests)) {?>
		&lt;!--allow_video_upload='' dont allow, any value passed allows video embedings --&gt;
		&lt;input type="hidden" name="allow_video_upload" id="allow_video_upload" value="1" /&gt;
<?php } else {?>
		&lt;!--allow_video_upload='' dont allow, any value passed allows video embedings --&gt;
		&lt;input type="hidden" name="allow_video_upload" id="allow_video_upload" value="" /&gt;
<?php }?>
		&lt;!--Additional styles --&gt;
		&lt;input type="hidden" name="additional_styles_dropdown" id="additional_styles_dropdown" value="&lt?=urlencode($styles_dropdown_format)?&gt" /&gt;
		&lt;input type="hidden" name="additional_styles" id="additional_styles" value="&lt?=urlencode($styles)?&gt" /&gt;
		&lt;input type="submit"&gt;
	&lt;/form&gt;
<?php }?>

&lt;?	
	//End of Redactor init
<?php }?>	
	//Call and configure Form object
	$t_max=<?=$max_text?>;
	$t_size=<?=$size_text?>;
	$ta_cols=<?=$cols_textarea?>;
	$ta_rows=<?=$rows_textarea?>;
	$myForm=new Form("<?=$fname?>","<?=$form_css?>","<?=$normaltext_css?>","<?=$heading_css?>","<?=$extratext_css?>","<?=$required_css?>","Yes");
	$myForm->Set_Method("<?=$f_method?>","<?=$f_encode_type?>");
	$myForm->Set_Alignment("<?=$f_align?>");
	$myForm->Set_Dimentions("<?=$f_width?>","<?=$col1_width?>","<?=$col1_wrap?>","<?=$col2_width?>","<?=$col2_wrap?>");
	$myForm->Set_Button_Alignment("<?=$but_preset?>","<?=$but_align?>",<?=$but_break?>,<?=$but_space?>);
	$myForm->add_hidden_element("<?=$primary_key?>",$<?=$primary_key?>);
	$myForm->add_hidden_element("action","<?=$add_action?>");
	$myForm->add_hidden_element("page_start","$page_start");
	$myForm->add_hidden_element("max_show","$max_show");	
	$myForm->Set_Script("<?=$f_script?>");
<?php
echo $f_code;
?>

<?php if (is_array($REDACTOR_Fields)) {?>		
	$Page_JS="&lt;script&gt;
	
	function get_iframe_content(el_name) {
	element=document.getElementById(el_name);
	el_iFrame=\"Redactor_Iframe_\"+el_name;
	value=\$"."('iframe[name='+el_iFrame+']').contents().find('#'+el_name).val();
	element.value=value;
	}
	
	function submit_all_wysiwyg_iframes(){
 		//Auto populate hidden value with the value from the iFrame
	<?php
 reset($REDACTOR_Fields);
 foreach ($REDACTOR_Fields as $redactor_key=>$field_name) {
 	$field_name="cg_".$field_name;
 	?>
 	get_iframe_content('<?=$field_name?>');
 	<?php }?>
  return true;
	}
	

	$(document).ready(function(){
 		//Auto submit the redactor forms	 
 <?php
 reset($REDACTOR_Fields);
 foreach ($REDACTOR_Fields as $redactor_key=>$field_name) {
 	$field_name="cg_".$field_name;
 	?>		document.getElementById(\"Redactor_form_<?=$field_name?>\").submit();
<?php }?>
	});

	&lt;/script&gt;";
<?php }?>
	
	if ($<?=$primary_key?>=="") {
		$page_title="<?=$page_title?> - Add a new entry";
		$myForm->add_button_element("submit","Add entry","<?=$buttonelement_css?>");
		$myForm->add_button_element("submit","Cancel","<?=$buttonelement_css?>");
	} else {
		$page_title="<?=$page_title?> - Edit an entry";
		$myForm->add_button_element("submit","Update","<?=$buttonelement_css?>");
		$myForm->add_button_element("submit","Cancel","<?=$buttonelement_css?>");
	}
	//$myForm->Print_Form();
	$form_code=$myForm->Generate_Form();
	echo $form_code;
	} // End of [if (!$<?=$submit_name?>)]
	
	
} //End of [if ($action=="<?=$add_action?>")]

if ($action=="<?=$really_del_action?>") {
$active_tab="<?=$tab_name?>";
<?php if (has_type($table_ar,"file")) {
		reset($table_ar);
			foreach($table_ar as $key => $val){
						if (strtolower($table_ar[$key]['element_type'])=="file") {
?>
	$<?=$database_query?>="select <?=$key?> from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	if ($<?=$database_row?>['<?=$key?>']!=""){
	$filename=$document_directory.$<?=$database_row?>['<?=$key?>'];	
	if (file_exists($filename)) {
			unlink($filename);
	}
	}
	mysqli_free_result($<?=$database_result?>);
<?php
						}
			}


	}?>

<?php if (has_type($table_ar,"image")) {
		reset($table_ar);
			foreach($table_ar as $key => $val){
						if (strtolower($table_ar[$key]['element_type'])=="image") {
?>
	$<?=$database_query?>="select <?=$key?> from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	if ($<?=$database_row?>['<?=$key?>']!=""){
	$thumbname=$image_directory."tn_".$<?=$database_row?>['<?=$key?>'];	
	$filename=$image_directory.$<?=$database_row?>['<?=$key?>'];	
	if (file_exists($filename)) {
			unlink($filename);
	}
	
	if (file_exists($thumbname)) {
			unlink($thumbname);
	}
	
	}
	mysqli_free_result($<?=$database_result?>);
<?php
						}
			}


	}?>

	
	$<?=$database_query?>="delete from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	cg_location(&quot;<?=$f_script?>?action=<?=$f_action?>&max_show=<?=$max_show?>&quot;);	
} //End of [if ($action=="<?=$really_del_action?>")]

<?php if (has_type($table_ar,"image")) {?>

if ($action=="<?=$del_image_action?>") {
	$<?=$database_query?>="select <?=$primary_key?>,$field from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	
	echo "&lt;center&gt;&lt;span class=\"<?=$heading_css?>\"&gt;Confirmation!&lt;/span&gt;&lt;br&gt;&lt;br&gt;Are you sure you wish to delete the image named &amp;quot;".htmlspecialchars(stripslashes($<?=$database_row?>[$field]))."&amp;quot; from the database ?&lt;br&gt;&lt;br&gt;";
	echo "&lt;a href=\"javascript:history.go(-1)\" class=\"btn btn-primary\" &gt;Cancel&lt;/a&gt;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&lt;a href=\"<?=$f_script?>?action=<?=$really_del_image_action?>&amp;<?=$primary_key?>=".$<?=$database_row?>['<?=$primary_key?>']."&field=$field"."&page_start=$page_start\" class=\"btn btn-danger\"&gt;Delete&lt;/a&gt;";
	echo "&amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt;";
	
	mysqli_free_result($<?=$database_result?>);
}  //End of [if ($action=="<?=$del_image_action?>")]

if ($action=="<?=$really_del_image_action?>") {
	$<?=$database_query?>="select <?=$primary_key?>,$field from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	mysqli_free_result($<?=$database_result?>);	
	
	if ($<?=$database_row?>[$field]!="") {
		$filename=$image_directory.$<?=$database_row?>[$field];
			if (file_exists($filename)) {
				unlink($filename);
			}
	}

	if ($<?=$database_row?>[$field]!="") {
		$filename=$image_directory."tn_".$<?=$database_row?>[$field];
			if (file_exists($filename)) {
				unlink($filename);
			}
	}

	$<?=$database_query?>="update <?=$table?> set $field='' where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));

	cg_location(&quot;<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=$<?=$primary_key?>&page_start=$page_start&quot;);	
} //End of [if ($action=="<?=$really_del_image_action?>")]

if ($action=="<?=$update_image_action?>") {
$active_tab="<?=$tab_name?>";
if ($submit) {
		
		if ($submit=="Cancel") {
			cg_location(&quot;<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=$<?=$primary_key?>&page_start=$page_start&quot;);	
		}
		
	
	if ($req) {
	$File_class = new File_and_Image_Uploader($image_directory,$_FILES['file'],$max_file_size,true);
	} else {
	$File_class = new File_and_Image_Uploader($image_directory,$_FILES['file'],$max_file_size,false);
	}
	
	$File_class->Files_Allow("jpg");
	$File_class->Files_Allow("gif");
	$File_class->Files_Allow("png");
	$File_class->Get_Image_Info();
	if ($source_resize!=0) {
		if ($source_resize==1) {
		$File_class->Resize_Source_Image($maxx,$maxy,true);
		} else {
		$File_class->Resize_Source_Image($maxx,$maxy,false);
		}	
}
if ($taspect=="1") {
		$File_class->Make_Thumbnail("tn_",$tx,$ty,true);
	} else {
		$File_class->Make_Thumbnail("tn_",$tx,$ty,false);
}

	$File_class->Save_File();
	$File_class->Cleanup();
	$New_File = $File_class->File_Name;




	if ($File_class->Error>0) {
			$submit="";
			$error="&lt;br&gt;&lt;span class=\"<?=$required_css?>\"&gt;&lt;center&gt;Submission error: ".$File_class->Error_Message."&lt;/center&gt;&lt;br&gt;&lt;/span&gt;";
			
			
		} else {
			
			if ($old_file!="") {
				$thumb=$image_directory."tn_".$old_file;
				$old_file=$image_directory.$old_file;
					if (file_exists($old_file)) {
					unlink($old_file);
					}
			if (file_exists($thumb)) {
					unlink($thumb);
					}			
			}
		
		$<?=$database_query?>="update <?=$table?> set $field='$New_File' where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
		cg_location(&quot;<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=$<?=$primary_key?>&page_start=$page_start&quot;);	
		}



}

if (!$submit) {

	$<?=$database_query?>="select <?=$primary_key?>,$field from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	mysqli_free_result($<?=$database_result?>);	
	
	$t_max=<?=$max_text?>;
	$t_size=<?=$size_text?>;
	$ta_cols=<?=$cols_textarea?>;
	$ta_rows=<?=$rows_textarea?>;
	$myForm=new Form("<?=$fname?>","<?=$form_css?>","<?=$normaltext_css?>","<?=$heading_css?>","<?=$extratext_css?>","<?=$required_css?>");
	$myForm->Set_Method("<?=$f_method?>","<?=$f_encode_type?>");
	$myForm->Set_Script("<?=$f_script?>");
	$myForm->Set_Alignment("<?=$f_align?>");
	$myForm->Set_Dimentions("<?=$f_width?>","<?=$col1_width?>","<?=$col1_wrap?>","<?=$col2_width?>","<?=$col2_wrap?>");
	$myForm->Set_Button_Alignment("<?=$but_preset?>","<?=$but_align?>",<?=$but_break?>,<?=$but_space?>);
	$myForm->add_hidden_element("<?=$primary_key?>",$<?=$primary_key?>);
	$myForm->add_hidden_element("field",$field);
	$myForm->add_hidden_element("req",$req);
	$myForm->add_hidden_element("old_file",$<?=$database_row?>[$field]);
	$myForm->add_hidden_element("action","<?=$update_image_action?>");
	$myForm->add_hidden_element("page_start","$page_start");
	$myForm->add_hidden_element("tx","$tx");
	$myForm->add_hidden_element("ty","$ty");
	$myForm->add_hidden_element("maxx","$maxx");
	$myForm->add_hidden_element("maxy","$maxy");
	$myForm->add_hidden_element("taspect","$taspect");
	$myForm->add_hidden_element("source_resize","$source_resize");
	$myForm->Set_Max_Upload($max_file_size);
	$myForm->Set_Error($error);
	$myForm->add_file_element("New image","","file","","<?=$t_size?>","<?=$upload_css?>",$req,"dual","right","left","middle","top",$document_directory,$document_url,"0");
	$myForm->add_button_element("submit","Upload image","<?=$buttonelement_css?>");
	$myForm->add_button_element("submit","Cancel","<?=$buttonelement_css?>");
	$form_code=$myForm->Generate_Form();
	echo "&lt;center&gt;&lt;span class=\"<?=$heading_css?>\"&gt;Upload a new image&lt;/span&gt;&lt;br&gt;&lt;br&gt;Please choose a new file to upload (This action will overwrite the existing file on the server)&lt;br&gt;&lt;br&gt;";
	echo $form_code;
}


} //End of [if ($action=="<?=$update_image_action?>")]

<?php }?>

<?php if (has_type($table_ar,"file")) {?>
if ($action=="<?=$del_file_action?>") {
$active_tab="<?=$tab_name?>";
	$<?=$database_query?>="select <?=$primary_key?>,$field from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	
	echo "&lt;center&gt;&lt;span class=\"<?=$heading_css?>\"&gt;Confirmation!&lt;/span&gt;&lt;br&gt;&lt;br&gt;Are you sure you wish to delete the file titled &amp;quot;".htmlspecialchars(stripslashes($<?=$database_row?>[$field]))."&amp;quot; from the database ?&lt;br&gt;&lt;br&gt;";
	echo "&lt;a href=\"javascript:history.go(-1)\" class=\"btn btn-primary\"&gt;Cancel&lt;/a&gt;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;&lt;a href=\"<?=$f_script?>?action=<?=$really_del_file_action?>&amp;<?=$primary_key?>=".$<?=$database_row?>['<?=$primary_key?>']."&field=$field"."&page_start=$page_start\" class=\"btn btn-danger\"&gt;Delete&lt;/a&gt;";
	echo "&amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt; &amp;nbsp;&lt;br&gt;";
	mysqli_free_result($<?=$database_result?>);
}  //End of [if ($action=="<?=$del_file_action?>")]

if ($action=="<?=$really_del_file_action?>") {
	$<?=$database_query?>="select <?=$primary_key?>,$field from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	mysqli_free_result($<?=$database_result?>);	
	$filename=$document_directory.$<?=$database_row?>[$field];
	if ($<?=$database_row?>[$field]!="") {
	$filename=$document_directory.$<?=$database_row?>[$field];
			if (file_exists($filename)) {
				unlink($filename);
			}
	}

	$<?=$database_query?>="update <?=$table?> set $field='' where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));

	cg_location(&quot;<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=$<?=$primary_key?>&page_start=$page_start&quot;);	
} //End of [if ($action=="<?=$really_del_file_action?>")]



if ($action=="<?=$update_file_action?>") {
$active_tab="<?=$tab_name?>";
if ($submit) {
		
		if ($submit=="Cancel") {
			cg_location(&quot;<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=$<?=$primary_key?>&page_start=$page_start&quot;);	
		}
		
	
	if ($req) {
	$File_class = new File_and_Image_Uploader($document_directory,$_FILES['file'],$max_file_size,true);
	} else {
	$File_class = new File_and_Image_Uploader($document_directory,$_FILES['file'],$max_file_size,false);
	}
	
	$File_class->Files_Deny("htm");
	$File_class->Files_Deny("html");
	$File_class->Files_Deny("js");
	$File_class->Files_Deny("php");
	$File_class->Files_Deny("cgi");
	$File_class->Files_Deny("pl");
	$File_class->Save_File();
	$File_class->Cleanup();
	$New_File = $File_class->File_Name;




	if ($File_class->Error>0) {
			$submit="";
			$error="&lt;br&gt;&lt;span class=\"<?=$required_css?>\"&gt;&lt;center&gt;Submission error: ".$File_class->Error_Message."&lt;/center&gt;&lt;br&gt;&lt;/span&gt;";
			
			
		} else {
			
			if ($old_file!="") {
				$old_file=$document_directory.$old_file;
					if (file_exists($old_file)) {
					unlink($old_file);
					}
			}
		
		$<?=$database_query?>="update <?=$table?> set $field='$New_File' where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
		cg_location(&quot;<?=$f_script?>?action=<?=$add_action?>&amp;<?=$primary_key?>=$<?=$primary_key?>&page_start=$page_start&quot;);	
		}



}

if (!$submit) {

	$<?=$database_query?>="select <?=$primary_key?>,$field from <?=$table?> where <?=$primary_key?>='$<?=$primary_key?>'";
	$<?=$database_result?>=mysqli_query($<?=$database_handler?>,$<?=$database_query?>) or cg_sql_error($<?=$database_name_handler?>,$<?=$database_query?>,mysqli_errno($<?=$database_handler?>),mysqli_error($<?=$database_handler?>));
	$<?=$database_row?>=mysqli_fetch_assoc($<?=$database_result?>);
	mysqli_free_result($<?=$database_result?>);	
	
	$t_max=<?=$max_text?>;
	$t_size=<?=$size_text?>;
	$ta_cols=<?=$cols_textarea?>;
	$ta_rows=<?=$rows_textarea?>;
	$myForm=new Form("<?=$fname?>","<?=$form_css?>","<?=$normaltext_css?>","<?=$heading_css?>","<?=$extratext_css?>","<?=$required_css?>");
	$myForm->Set_Method("<?=$f_method?>","<?=$f_encode_type?>");
	$myForm->Set_Alignment("<?=$f_align?>");
	$myForm->Set_Script("<?=$f_script?>");
	$myForm->Set_Dimentions("<?=$f_width?>","<?=$col1_width?>","<?=$col1_wrap?>","<?=$col2_width?>","<?=$col2_wrap?>");
	$myForm->Set_Button_Alignment("<?=$but_preset?>","<?=$but_align?>",<?=$but_break?>,<?=$but_space?>);
	$myForm->add_hidden_element("<?=$primary_key?>",$<?=$primary_key?>);
	$myForm->add_hidden_element("field",$field);
	$myForm->add_hidden_element("req",$req);
	$myForm->add_hidden_element("old_file",$<?=$database_row?>[$field]);
	$myForm->add_hidden_element("action","<?=$update_file_action?>");
	$myForm->add_hidden_element("max_show","$max_show");
	$myForm->add_hidden_element("page_start","$page_start");
	$myForm->Set_Max_Upload($max_file_size);
	$myForm->Set_Error($error);
	$myForm->add_file_element("New file","","file","","<?=$t_size?>","<?=$upload_css?>",$req,"dual","right","left","middle","top",$document_directory,$document_url,"0");
	$myForm->add_button_element("submit","Upload file","<?=$buttonelement_css?>");
	$myForm->add_button_element("submit","Cancel","<?=$buttonelement_css?>");
	$form_code=$myForm->Generate_Form();
	echo "&lt;center&gt;&lt;span class=\"<?=$heading_css?>\"&gt;Upload a new file&lt;/span&gt;&lt;br&gt;&lt;br&gt;Please choose a new file to upload (This action will overwrite the existing file on the server)&lt;br&gt;&lt;br&gt;";
	echo $form_code;
}


} //End of [if ($action=="<?=$update_file_action?>")]


<?php }?>

<?php if ($dbh_options=="Yes") {?>
//Close database connection
mysqli_close($<?=$database_handler?>);
<?php }?>


<?php
echo "?&gt;";
echo "</pre>";
}


if ($action!="generate") {
	my_X_BOTTOM();
};

mysqli_close($dbh);

function get_db_list($name,$current,$dbh) {
global $database_name;
$q="Show databases";
$result=mysqli_query($dbh,$q) or sql_error($database_name,$q,mysqli_errno($dbh),mysqli_error($dbh));

$retval="<select name=\"$name\" class=\"selectfield\" onChange=\"MM_jumpMenu('parent',this,0)\">";
if ($current=="") {
	$retval.="<option value=\"code_gen.php?action=&dbase=\" selected>Choose a database</option>";
}


while ($row=mysqli_fetch_row($result)) {
	if ($current==$row[0]) {
	$retval.="<option value=\"code_gen.php?action=&dbase=".$row[0]."\" selected>".htmlspecialchars($row[0])."</option>";
	} else {
	$retval.="<option value=\"code_gen.php?action=&dbase=".$row[0]."\">".htmlspecialchars($row[0])."</option>";
	}


}
$retval.="</select>";
mysqli_free_result($result);
return $retval;
}

function get_table_list($name,$current,$db,$dbh) {
global $database_name;
$q="show tables";

mysqli_select_db($dbh,$db);
$result=mysqli_query($dbh,$q) or sql_error($database_name,$q,mysqli_errno($dbh),mysqli_error($dbh));
$retval="<select name=\"$name\" class=\"selectfield\" onChange=\"MM_jumpMenu('parent',this,0)\">";
if ($current=="") {
	$retval.="<option value=\"code_gen.php?action=&dbase=$db&table=\" selected>Choose a table</option>";
}
while ($row=mysqli_fetch_row($result)) {
	if ($current==$row[0]) {
	$retval.="<option value=\"code_gen.php?action=&dbase=$db&table=".$row[0]."\" selected>".htmlspecialchars($row[0])."</option>";
	} else {
	$retval.="<option value=\"code_gen.php?action=&dbase=$db&table=".$row[0]."\">".htmlspecialchars($row[0])."</option>";
	}


}
$retval.="</select>";
mysqli_free_result($result);
return $retval;
}

function select_list_key($name,$current,$options) {
$retval="<select name=\"$name\" class=\"selectfield\">\n";
reset($options);
if ($current=="") {
$current=$options[0];
}


foreach($options as $key => $val){
if ("$key"=="$current") {
	$retval.="<option selected value=\"$key\">$val</option>\n";
	} else {
	$retval.="<option value=\"$key\">$val</option>\n";
	}

}
$retval=$retval."</select>\n";

return $retval;	
}


function sql_error($database,$query,$errorno,$error) {
global $siteadmin,$site_URL;
echo "<span class=\"heading\"><center>SQL Error</center><br><Br></span>";
echo "<span class=\"normaltext\"><ul>";
echo "<span class=\"normaltextbold\">Mysql Error:</span> $errorno <Br>";
echo "<span class=\"normaltextbold\">Error Description:</span> $error <br>";
echo "<span class=\"normaltextbold\">Query:</span> $query<br>";
echo "<span class=\"normaltextbold\">Database:</span> $database<br>";
echo "<span class=\"normaltextbold\">Site:</span> $site_URL<br><br>";
echo "Please alert the site administrator (<a href=\"mailto:$siteadmin?subject=SQL Error\">$siteadmin</a>) of this problem, please include the above information in the email.</span></ul><br>";
die();
}


function get_special_type($name){
$type=strtolower($name);
$retval="standard";
if (ereg("ref_",$type)) {
//This is an integer
$retval="ref";
}

if (ereg("xmail_",$type)) {
//This is an integer
$retval="xmail";
}

if (ereg("xhidden_",$type)) {
//This is an integer
$retval="xhidden";
}

if (ereg("xreadonly_",$type)) {
//This is an integer
$retval="xreadonly";
}

if (ereg("xenv_",$type)) {
//This is an integer
$retval="xenv";
}

if (ereg("xurl_",$type)) {
//This is an integer
$retval="xurl";
}

if (ereg("xfserver_",$type)) {
//This is an integer
$retval="xfserver";
}

if (ereg("ximg_",$type)) {
//This is an integer
$retval="ximg";
}

if (ereg("xfile_",$type)) {
//This is an integer
$retval="xfile";
}

if (ereg("xlink_",$type)) {
//This is an integer
$retval="xlink";
}

if (ereg("xip_",$type)) {
//This is an integer
$retval="xip";
}

if (ereg("xnow_",$type)) {
//This is an integer
$retval="xnow";
}

if (ereg("xoption_",$type)) {
//This is an integer
$retval="xoption";
}

if (ereg("xhtml_",$type)) {
//This is an integer
$retval="xhtml";
}

if (ereg("xdualcat_",$type)) {
//This is an integer
$retval="xdualcat";
}

return $retval;
}


function get_type($type){
//Prepare the type
$type=strtolower($type);
//Lets chuck all the brackets
$val = explode("\(",$type);
$type=$val[0];
//Now lets compare

if (ereg("int",$type)) {
//This is an integer
$retval="int";
}

if (ereg("varchar",$type)) {
//This is an integer
$retval="varchar";
}

if ((ereg("text",$type))|(ereg("blob",$type))) {
//This is an integer
$retval="blob";
}

if (ereg("decimal",$type)) {
//This is an integer
$retval="decimal";
}

if (ereg("date",$type)) {
//This is an integer
$retval="date";
}

if (ereg("time",$type)) {
//This is an integer
$retval="time";
}

if (ereg("datetime",$type)) {
//This is an integer
$retval="datetime";
}

if (ereg("enum",$type)) {
//This is an integer
$retval="enum";
}

if (ereg("timestamp",$type)) {
//This is an integer
$retval="datetime";
}
return $retval;
};

function get_nicename($name) {
$result=eregi_replace ("ref_","", $name);
$result=eregi_replace ("req_","", $result);
$result=eregi_replace ("req_","", $result);
$result=eregi_replace ("xmail_","", $result);
$result=eregi_replace ("xhidden_","", $result);
$result=eregi_replace ("xreadonly_","", $result);
$result=eregi_replace ("xenv_","", $result);
$result=eregi_replace ("xurl_","", $result);
$result=eregi_replace ("ximg_","", $result);
$result=eregi_replace ("xfile_","", $result);
$result=eregi_replace ("xlink_","", $result);
$result=eregi_replace ("xdualcat_","", $result);
$result=eregi_replace ("xip_","", $result);
$result=eregi_replace ("xnow_","", $result);
$result=eregi_replace ("xoption_","", $result);
$result=eregi_replace ("xhtml_","", $result);
$result=eregi_replace ("xfserver_","", $result);
$result=eregi_replace ("_"," ", $result);
return $result;
}

function is_required($name) {
$type=strtolower($name);
if (ereg("req_",$type)) {
//This is an integer
$retval=1;
} else {
$retval=0;
}

return $retval;
}


function set_options($info,$table_ar,$ar_name,$dbh) {
global $dbase,$table;
//print_r($info);
//echo $info['Field']."<br><br>\n";
//print_r($table_ar);
$type=get_type($info['Type']);
$spec_type=get_special_type($info['Field']);

if (strtolower($info['Extra'])=="auto_increment") {
$spec_type="id_field";
}
echo "<tr>";
if ($table_ar[$info['Field']]["element_type"]=="") {
//Have to setup the field type
//echo print_array_form($table_ar,$ar_name);
$opt_val=get_field_types($info['Field'],$info['Default'],$type,$spec_type,$ar_name,$table_ar);
} else {
//echo print_array_form($table_ar,$ar_name);
$opt_val=get_field_options($info['Field'],$info['Default'],$type,$info['Type'],$spec_type,$ar_name,$table_ar,$dbh);
}
/*
 (<?php print_r($info)?>:<?=$type?>:<?=$spec_type?>)
*/
?>
<td width="1%" nowrap class="darktblfield" valign="top"><span class="normaltext"><span class="normaltextbold"><?=htmlspecialchars(stripslashes($info['Field']))?>&nbsp;</span>
<?php if ($table_ar[$info['Field']]["element_type"]!="") {
echo "<br>Element type: ".$table_ar[$info['Field']]["element_type"]."&nbsp;";
}?>
<br>Field type: <?=$type?>&nbsp;<br>
Special type: <?=$spec_type?>&nbsp;
</span></td>
<td class="lighttblfield" valign="top"><span class="normaltext"><?=$opt_val?></span></td>
</tr>
<?php


}

function get_field_types($field,$default,$type,$spec_type,$ar_name,$ar){
global $set_action;
$set_action="";
switch($type) {
	case "int":if ($spec_type=="id_field") {
			$options=array('hidden');
			} else {
			$options=array('integer','text','hidden');
		}
		break;
	case "decimal": $options=array('decimal','text','hidden');
		break;
	case "blob":  switch($spec_type) {
						case "xhtml": $options=array('wysiwyg','textarea','text','hidden');
						break;

						default: $options=array('textarea','text','wysiwyg','hidden');
										break;
		}
		break;
	case "varchar": switch($spec_type) {
				case "normal": $options=array('text','hidden','password');
						break;
				case "xmail": $options=array('email','text','hidden','password');
						break;
				case "xreadonly": $options=array('readonly','text','hidden','password');
						break;
				case "xenv": $options=array('hidden');
						break;
				case "xurl": $options=array('url','text','hidden','password');
						break;
				case "xfserver": $options=array('url','text','hidden','password');
						break;
				case "ximg": $options=array('image','text','hidden','password');
						break;
				case "xfile": $options=array('file','text','hidden','password');
						break;		
				case "xip": $options=array('ip','text','hidden','password');
						break;
				case "xoption": $options=array('option','text','hidden','password');
						break;
				case "xlink": $options=array('link','text','hidden','password');
						break;
				case "xhtml": $options=array('wysiwyg','textarea','text','hidden','password');
						break;
				default : $options=array('text','hidden','textarea','readonly','email','url','ip','image','file','password');
		}
			
		break;
	case "date": $options=array('date','hidden');
		break;
	case "time": $options=array('time','hidden');
		break;
	case "datetime": $options=array('datetime','hidden');
		break;	
	case "enum": $options=array('enum','text','hidden');
		break;
	default :$options=array("text");
}

$retval=select_list("$ar_name"."[".$field."]["."element_type"."]",$ar[$field]["element_type"],$options);
return $retval;
}

function get_field_options($field,$default,$type,$type_orig,$spec_type,$ar_name,$ar,$dbh){
global $dbase,$table;
//print_r($ar[$field]);
$nice=get_nicename($field);
$req=is_required($field);
if ($req) {
$show_req="checked";
} else {
$show_req="";
}

if ($spec_type=="xmail") {
$is_email="checked";
} else {
$is_email="";
}

if ($spec_type=="xip") {
$ar[$field]["default_type"]="IP ADDRESS";
}

if ($spec_type!="xhtml") {
$HTML="checked";
} else {
$HTML="";
}

if ($ar[$field]["element_type"]=="readonly") {
$readonly="checked";
} else {
$readonly="";
}



$def_options=array('Blank','Variable','Fixed','IP ADDRESS','IP FORWARD FOR','NOW','0');
	switch ($ar[$field]["element_type"]) {
		case "hidden":if ($spec_type=="id_field") {
		$retval="Server assigned value (ID FIELD:Auto Increment)";
		} else {
			    $retval="<table width=\"100%\" border=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"30%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
		}
			break;
		case "textarea":
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test unique:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_unique\"> (Entry must be unique)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test number:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_number\"> (Entry must be a number)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Force lower case:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"force_lower_case\"></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Strip HTML:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"strip_html\" $HTML></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			break;
		case "wysiwyg":
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Force lower case:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"force_lower_case\"></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Strip HTML:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"strip_html\"></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";

					$retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Allow (left center right) align:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"html_align\"> (Allow user to use tables in WYSIWIG editor)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";


					$retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Allow table usage:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"html_tables\" checked> (Allow user to use tables in WYSIWIG editor)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Allow image uploads:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"html_image_upload\" checked> (Allow user to upload an image via the WYSIWIG Editor)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Allow Youtube / Vimeo embed:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"html_youtube_insert\">  (Allow user to embed a youtube or vimeo video clip via the WYSIWIG Editor)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";

			    $retval.="<tr>";

			    $retval.="</table>";
			break;			
		case "integer":
			    $int="checked";
			    $floor="checked";
			    $def_options=array('Blank','Variable','Fixed','0');
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test unique:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_unique\"> (Entry must be unique)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test number:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_number\" $int> (Entry must be a number)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";	
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Floor:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"floor\" $floor> (Discard anything after the decimal point)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";    
			    $retval.="</table>";
			break;
		case "decimal":
			    $int="checked";
			    $deval=str_replace("decimal(","",$type_orig);
			    $deval=str_replace(")","",$deval);
			    $dar=explode(",",$deval);
			    $deval=$dar[1];
			    $def_options=array('Blank','Variable','Fixed','0');
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test unique:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_unique\"> (Entry must be unique)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test number:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_number\" $int> (Entry must be a number)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";	
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Floor:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"floor\" $floor> (Discard anything after the decimal point)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";	    
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Round number:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"round\" $round> <input type=\"text\" name=\""."$ar_name"."[".$field."]["."actions"."]["."round_value"."]"."\" class=\"textfield\" value=\"$deval\"> Number of decimal points to round to</span></span></td>";
			    $retval.="<td colspan=\"1\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    
			 break;
		case "enum" :
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".get_enum_list($default,"$ar_name"."[".$field."]["."default_type"."]",$type_orig)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $e_options=array('Select list','Radio list');
			    $ar[$field]["enum_type"]="Select list";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Display type:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."enum_type"."]",$ar[$field]["enum_type"],$e_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			break;
		case "date":
			    $def_options=array('Blank','Variable','Fixed','NOW');
			    $ar[$field]["default_type"]="NOW";
			    $valid_date="checked";
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid date:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_date\" $valid_date></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    break;
		case "time":
			    $def_options=array('Blank','Variable','Fixed','NOW');
			    $ar[$field]["default_type"]="NOW";
			    $valid_time="checked";
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr><tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid time:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_time\" $valid_time></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    break;
		case "datetime":
			    $def_options=array('Blank','Variable','Fixed','NOW');
			    $ar[$field]["default_type"]="NOW";
			    $valid_date="checked";
			    $valid_time="checked";
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr><tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid date:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_date\" $valid_date></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid time:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_time\" $valid_time></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    break;
		case "link":
			    $def_options=array('First value','Not available','Variable','Fixed');
			    $ar[$field]["default_type"]="First value";
			    $show_na="checked";
			    $na_option="Not Available";
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Not available:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"na\" $show_na> <input type=\"text\" name=\""."$ar_name"."[".$field."]["."actions"."]["."na_value"."]"."\" class=\"textfield\" value=\"$na_option\"> Not available descriptor</span></span></td>";
			    $retval.="<td colspan=\"1\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    break;
		case "option":$retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			     $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    break;
		case "file": $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			    break;
		case "image":$thumb_options=array('Aspect ratio thumb','Strict Thumb');
			    $ar[$field]["thumb"]="Aspect ratio thumb";  
		            $img_options=array('Do nothing','Reduce size to match specified - Aspect ratio','Reduce size to match specified - Strict');
		            $full="Reduce size to match specified - Aspect ratio";    
		            $val_ar=explode("|",$default);
		            $thumb_dim=$val_ar[0];
		            $img_dim=$val_ar[1];
		            if (strpos($thumb_dim,"!")!==false) {
		            $ar[$field]["thumb"]="Strict Thumb";
		            $thumb_dim=str_replace("!","",$thumb_dim);
		            }
		            if (strpos($img_dim,"!")!==false) {
		            $full="Reduce size to match specified - Strict";    
		            $img_dim=str_replace("!","",$img_dim);
		            }
		            
		            $t_ar=explode("x",$thumb_dim);
		            $i_ar=explode("x",$img_dim);
		            $ar[$field]["thumb_x"]=$t_ar[0];
		            $ar[$field]["thumb_y"]=$t_ar[1];
		            $ar[$field]["max_x"]=$i_ar[0];
		            $ar[$field]["max_y"]=$i_ar[1];
		            
		            if ($ar[$field]["thumb_x"]<1) {
		            $ar[$field]["thumb_x"]="100";
		            }
		        
		            if ($ar[$field]["thumb_y"]<1) {
		            $ar[$field]["thumb_y"]="100";
		            }
		            
		            if ($ar[$field]["max_x"]<1) {
		            $ar[$field]["max_x"]="500";
		            }
		        
		            if ($ar[$field]["max_y"]<1) {
		            $ar[$field]["max_y"]="500";
		            }
		        
		            $ar[$field]["img"]="Reduce size to match specified"; 
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Thumbnail X:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."thumb_x"."]"."\" value=\"".$ar[$field]["thumb_x"]."\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Thumbnail Y:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."thumb_y"."]"."\" value=\"".$ar[$field]["thumb_y"]."\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Max X:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."max_x"."]"."\" value=\"".$ar[$field]["max_x"]."\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Max Y:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."max_y"."]"."\" value=\"".$ar[$field]["max_y"]."\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Thumbnail options:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."thumb"."]",$ar[$field]["thumb"],$thumb_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Image options:&nbsp;</td><td width=\"30%\">".select_list("$ar_name"."[".$field."]["."img"."]",$full,$img_options)."</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			     break;
		default:
			    $retval="<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\">";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Form heading:&nbsp;</span></div></td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."heading"."]"."\" value=\"$nice\" class=\"textfield\"></span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Additional text:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."additional_text"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default value:&nbsp;</span></div></td><td width=\"25%\">".select_list("$ar_name"."[".$field."]["."default_type"."]",$ar[$field]["default_type"],$def_options)."</span></td>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Default extra:&nbsp;</td><td width=\"30%\"><input type=\"text\" name=\""."$ar_name"."[".$field."]["."default_extra"."]"."\" value=\"\" class=\"textfield\"></span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test required field:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_req\" $show_req></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid email address:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_email\" $is_email></span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid password:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_password\"> (Minimum 6 chars)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid password (Strict):&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_password_strict\"> (Must contain both numbers and alphanumericals)</span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test valid URL:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_url\"> (Must contain http://, https:// or ftp://)</span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test unique:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_unique\"> (Entry must be unique)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Test number:&nbsp;</span></div></td><td width=\"25%\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."test"."][]"."\" value=\"is_number\"> (Entry must be a number)</span></span></td>";
			    $retval.="<td colspan=\"2\"><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Force lower case:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"force_lower_case\"></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Strip HTML:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"strip_html\" $HTML></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="<tr>";
			    $retval.="<td width=\"20%\" nowrap><div align=\"right\"><span class=\"normaltextbold\">Readonly:&nbsp;</span></div></td><td colspan=\"2\"><span class=\"normaltext\"><input type=\"checkbox\" name=\""."$ar_name"."[".$field."]["."actions"."][]"."\" value=\"readonly\" $readonly></span></span></td>";
			    $retval.="<td><span class=\"normaltext\">&nbsp;</span></td>";
			    $retval.="</tr>";
			    $retval.="</table>";
			break;
	
	}
	
return $retval;
}



function print_array_form($ar,$name) {
$retval="";
if (is_array($ar)) {
foreach($ar as $key => $val){
if (!is_array($val)) {
$retval.="<input type=\"hidden\" name=\"$name"."[".$key."]"."\" value=\"$val\">\n";
} else {
	
	//while (list($key1,$val1) = each($val)) {
	foreach($val as $key1 => $val1){
	$retval.="<input type=\"hidden\" name=\"$name"."[".$key."][".$key1."]\" value=\"$val1\">\n";	
	}
	
}

}
}
return $retval;
}

function get_enum_list($current,$name,$type){
$val = explode("(",$type);
$valst=$val[1];
$ln=strlen($valst)-3;
$st=substr($valst,1,$ln);
$values=explode("','",$st);

$retval="<select name=\"$name\" class=\"selectfield\">";
foreach($values as $key => $val){
//while (list ($key, $val) = each ($values)) {
if ($val == $current) { 
$retval.="<option value=\"$val\" selected>$val</option>";
} else {
$retval.="<option value=\"$val\">$val</option>";
}

}

$retval.="</select>";
return $retval;
}




function has_type($ar,$type) {
$retval=false;

foreach($ar as $key => $val){
if ($ar[$key]["element_type"]==$type) {
	$retval=true;
	}
}

return $retval;
}

function find_key($table,$dbh) {
global $dbase;
$retval="";
$q="Describe $table";
mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($database_name,$q,mysqli_errno($dbh),mysqli_error($dbh));
while ($row=mysqli_fetch_assoc($result)) {
if (($row['Key']=="PRI")&($row['Extra']=="auto_increment")) {
$retval=$row['Field'];
}

}
mysqli_free_result($result);
return $retval;
}

function gen_default($ar,$dbh){
global $table;
$list="";
reset($ar);
foreach($ar as $key => $val){
	$ar[$key]['default_extra']=stripslashes($ar[$key]['default_extra']);
	$varname="cg_".$key;
	//Remmember to do the code_ bits that need to be done on point of insert i.e. ~cg~_REMOTE_ADDR, ~cg~_IP FORWARD FOR, cg_NOW if hidden value
switch ($ar[$key]['element_type']) {
	case "hidden":
	switch ($ar[$key]["default_type"]) {
		case "": $list.="";
			break;
		case "Variable": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=".$ar[$key]['default_extra'].";\n";
			 $list.="			}\n\n";
			break;
		case "Fixed": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_extra']."\";\n";
			 $list.="			}\n\n";
			break;
		case "IP ADDRESS": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"~cg~_REMOTE_ADDR\";\n";
			 $list.="			}\n\n";
			break;
		case "IP FORWARD FOR": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"~cg~_IP_FORWARD_FOR\";\n";
			 $list.="			}\n\n";
			break;
		case "NOW":
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"~cg~_NOW\";\n";
			 $list.="			}\n\n";
			break;
		case "0": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=0;\n";
			 $list.="			}\n\n";
			break;
		default: $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"\";\n";
			 $list.="			}\n\n";
			break;
		}
	break;
	case "enum":
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_type']."\";\n";
			 $list.="			}\n\n";
	break;
	case "link":
	switch ($ar[$key]["default_type"]) {
		
		case "Variable": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=".$ar[$key]['default_extra'].";\n";
			 $list.="			}\n\n";
			break;
		case "Fixed": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_extra']."\";\n";
			 $list.="			}\n\n";
			break;
	
		case "First value": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".get_xlink_first_value($key,$table,$dbh)."\";\n";
			 $list.="			}\n\n";
			break;
		case "Not available": 
			 
			 if (in_array("na",$ar[$key]["actions"])) {
			 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"0\";\n";
			 $list.="			}\n\n";
			} else {
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".get_xlink_first_value($key,$table,$dbh)."\";\n";
			 $list.="			}\n\n";
			}
			
			break;
		default: $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"\";\n";
			 $list.="			}\n\n";
			break;
		}
	
	break;
	case "date":
	switch ($ar[$key]["default_type"]) {
		case "blank": $list.="";
			break;
		case "Variable": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=".$ar[$key]['default_extra'].";\n";
			 $list.="			}\n\n";
			break;
		case "Fixed": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_extra']."\";\n";
			 $list.="			}\n\n";
			break;
		default: $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."cg_date=getdate();\n";
			 $list.="			\$"."cg_year=\$"."cg_date['year'];\n";
			 $list.="			\$"."cg_month=cg_leading_zero(\$"."cg_date['mon']);\n";
			 $list.="			\$"."cg_day=cg_leading_zero(\$"."cg_date['mday']);\n";
			 $list.="			\$"."$varname=\"\$"."cg_year-\$"."cg_month-\$"."cg_day\";\n";
			 $list.="			}\n\n";
			break;	
	}
	break;	
	case "time":
	switch ($ar[$key]["default_type"]) {
		case "blank": $list.="";
			break;
		case "Variable": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=".$ar[$key]['default_extra'].";\n";
			 $list.="			}\n\n";
			break;
		case "Fixed": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_extra']."\";\n";
			 $list.="			}\n\n";
			break;
		default: $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."cg_date=getdate();\n";
			 $list.="			\$"."cg_hour=\$"."cg_date['hours'];\n";
			 $list.="			\$"."cg_minute=cg_leading_zero(\$"."cg_date['minutes']);\n";
			 $list.="			\$"."cg_second=cg_leading_zero(\$"."cg_date['seconds']);\n";
			 $list.="			\$"."$varname=\"\$"."cg_hour:\$"."cg_minute:\$"."cg_second\";\n";
			 $list.="			}\n\n";
			break;	
	}
	break;	
	case "datetime":
	switch ($ar[$key]["default_type"]) {
		case "blank": $list.="";
			break;
		case "Variable": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=".$ar[$key]['default_extra'].";\n";
			 $list.="			}\n\n";
			break;
		case "Fixed": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_extra']."\";\n";
			 $list.="			}\n\n";
			break;
		default: $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."cg_date=getdate();\n";
			 $list.="			\$"."cg_hour=\$"."cg_date['hours'];\n";
			 $list.="			\$"."cg_minute=cg_leading_zero(\$"."cg_date['minutes']);\n";
			 $list.="			\$"."cg_second=cg_leading_zero(\$"."cg_date['seconds']);\n";
			 $list.="			\$"."cg_year=\$"."cg_date['year'];\n";
			 $list.="			\$"."cg_month=cg_leading_zero(\$"."cg_date['mon']);\n";
			 $list.="			\$"."cg_day=cg_leading_zero(\$"."cg_date['mday']);\n";
			 $list.="			\$"."$varname=\"\$"."cg_year-\$"."cg_month-\$"."cg_day \$"."cg_hour:\$"."cg_minute:\$"."cg_second\";\n";
			 $list.="			}\n\n";
			break;	
	}
	break;
	default:
	switch ($ar[$key]["default_type"]) {
		case "": $list.="";
			break;
		case "Variable": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=".$ar[$key]['default_extra'].";\n";
			 $list.="			}\n\n";
			break;
		case "Fixed": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"".$ar[$key]['default_extra']."\";\n";
			 $list.="			}\n\n";
			break;
		case "IP ADDRESS": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\$"."_SERVER['REMOTE_ADDR'];\n";
			 $list.="			}\n\n";
			break;
		case "IP FORWARD FOR": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\$"."_SERVER['HTTP_X_FORWARDED_FOR'];\n";
			 $list.="			}\n\n";
			break;
		case "0": 
			 $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=0;\n";
			 $list.="			}\n\n";
			break;
		default: $list.="			if (\$"."$varname==\"\") {\n";
			 $list.="			\$"."$varname=\"\";\n";
			 $list.="			}\n\n";
			break;
		}
	break;
        }
}
$retval=$list;
return $retval;
}

function get_xlink_first_value($key,$table,$dbh) {
global $dbase;
$q="Describe $table";
mysqli_select_db($dbh,$dbase);
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));
while ($row=mysqli_fetch_assoc($result)) {
if ($row['Field']==$key) {
$default=$row['Default'];
break;
}
}
mysqli_free_result($result);

$vals=explode(":",$default);
$q="select ".$vals[1].",".$vals[2]." from ".$vals[0]." order by ".$vals[2]." limit 0,1";
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));
$row=mysqli_fetch_row($result);
mysqli_free_result($result);

//echo "Hello $q\n$row[0]";
return $row[0];
}

function gen_form($dbase,$table,$ar,$primary_key,$add_colon,$dbh){
global $normaltext_css,$heading_css,$extratext_css,$required_css,$textelement_css,$areaelement_css,$buttonelement_css,$selectelement_css,$form_css,$max_size,$file_dir,$file_url,$img_dir,$img_url,$f_action,$f_script,$del_file_action,$really_del_file_action,$update_file_action,$update_image_action,$del_image_action,$upload_css,$date_css,$REDACTOR_Fields;
$retval="";
reset($ar);
$database_started="0";
foreach($ar as $key => $val){
//Configure the defaults
if ($add_colon=="Yes") {
		$head=$ar[$key]['heading'].":&nbsp;";
		} else {
		$head=$ar[$key]['heading']."&nbsp;";
		}
		if (is_array($ar[$key]['test'])) {
		if (in_array("is_req",$ar[$key]['test'])) {
			$req="1";
		} else {
			$req="0";
		}
		} else {
		$req="0";
		}

		if (is_array($ar[$key]['actions'])) {
		if (in_array("readonly",$ar[$key]['actions'])) {
			$readonly="1";
		} else {
			$readonly="0";
		}
		} else {
		$readonly="0";
		}
	
		
		$extra=$ar[$key]['additional_text'];
//Now lets do the actual form_u assignments		

	switch ($ar[$key]['element_type']) {
	case "hidden":if ($key!==$primary_key){
			$retval.="	\$"."myForm->add_hidden_element(\"cg_".$key."\",\$"."cg_".$key.");\n";
			}
		break;
	case "password": $retval.="	\$"."myForm->add_password_element(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\$"."t_size".",\$"."t_max".",\"$textelement_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\");\n";
		break;
	case "textarea": $retval.="	\$"."myForm->add_textarea_element(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\$"."ta_cols".",\$"."ta_rows".",\"$areaelement_css\",$req,\"dual\",\"right\",\"left\",\"top\",\"top\");\n";
		break;
		case "wysiwyg": 
					
		$retval.="	\$"."myForm->add_html_element(\"$head\",\"cg_".$key."\",\$"."cg_".$key.",$req,\"dual\",\"right\",\"left\",\"top\",\"top\");\n";
	if (!is_array($REDACTOR_Fields)){
	$REDACTOR_Fields=array();
	}
	array_push($REDACTOR_Fields,$key);
	//	$retval.="	\$"."myForm->add_hidden_element(\"cg_".$key."\",\$"."cg_".$key.");\n";
		break;
	/*case "html": $retval.="	\$"."myForm->add_textarea_element(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\$"."ta_cols".",\$"."ta_rows".",\"$areaelement_css\",$req,\"dual\",\"right\",\"left\",\"top\",\"top\");\n";
	
		break;*/
	case "enum": if ($database_started<1) {
			$retval.=start_dbh("dbh");
			$retval.="	\$"."myForm->set_database_name(\$"."database_name);\n";
			$database_started=1;
		}
			if ($ar[$key]['enum_type']=="Select list") {
			$retval.="	\$"."myForm->add_select_element_enum_dbh(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\"$selectelement_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\",\"$table\",\"$key\");\n";
			} else {
			$retval.="	\$"."myForm->add_radio_element_enum_dbh(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\"$selectelement_css\",$req,\"dual\",\"right\",\"left\",\"top\",\"top\",\"2\",\"$table\",\"$key\");\n";
			}
		
			break;
	case "link": 	$default=get_default($table,$key,$dbh);
			$default_ar=explode(":",$default);
			$retval.="\n 	//Get $key options\n";
			$q_write="select ".$default_ar[1].",".$default_ar[2]." from ".$default_ar[0]." order by ".$default_ar[2];
			if (is_array($ar[$key]['actions'])) {
			if (in_array("na",$ar[$key]['actions'])) {
			$retval.="	\$cg_options=cg_get_options(\"$q_write\",1,\"".$ar[$key]["actions"]["na_value"]."\",\$dbh);\n";
			} else {
			$retval.="	\$cg_options=cg_get_options(\"$q_write\",\"\",\"\",\$dbh);\n";
			}
			} else {
			$retval.="	\$cg_options=cg_get_options(\"$q_write\",\"\",\"\",\$dbh);\n";
			}
		
			$retval.="	\$myForm->add_select_element(\"$head\",\"$extra\",\"cg_"."$key\",\$cg_"."$key,\"$selectelement_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\",\$cg_options,\"1\");\n";
			$retval.="	\$cg_options=\"\";\n";
			$retval.="	//Done with $key options\n\n";
			break;
	case "option": 	$default=get_default($table,$key,$dbh);
			$default_ar=explode(":",$default);
			$retval.="\n 	//Get $key options\n";
			$q_write="select ".$default_ar[1].",".$default_ar[2]." from ".$default_ar[0]." order by ".$default_ar[2];
			$retval.="	\$cg_options=cg_get_options(\"$q_write\",\"\",\"\",\$dbh);\n";
			$retval.="	\$myForm->add_checklist_element(\"$head\",\"$extra\",\"cg_"."$key\",\$cg_"."$key,\"$selectelement_css\",$req,\"dual\",\"right\",\"left\",\"top\",\"top\",2,2,\$cg_options,\"1\");\n";
			$retval.="	\$cg_options=\"\";\n";
			$retval.="	//Done with $key options\n\n";
			break;
	case "date":	$retval.="	\$cg_date_vals=cg_split_date(\$cg_$key);\n";
			$retval.="	\$myForm->add_date_element(\"$head\",\"$extra\",\"cg_$key\",\$cg_date_vals[\"year\"],\$cg_date_vals[\"month\"],\$cg_date_vals[\"day\"],\"$date_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\",0);\n";
			$retval.="	\$cg_date_vals=\"\";\n";
			break;
	case "time":	$retval.="	\$cg_date_vals=cg_split_date(\$cg_$key);\n";
			$retval.="	\$myForm->add_time_element(\"$head\",\"$extra\",\"cg_$key\",\$cg_date_vals[\"hour\"],\$cg_date_vals[\"minute\"],\$cg_date_vals[\"second\"],\"$date_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\",0);\n";
			$retval.="	\$cg_date_vals=\"\";\n";
			break;
	case "datetime":
			$retval.="	\$cg_date_vals=cg_split_date(\$cg_$key);\n";
			$retval.="	\$myForm->add_datetime_element(\"$head\",\"$extra\",\"cg_$key\",\$cg_date_vals[\"year\"],\$cg_date_vals[\"month\"],\$cg_date_vals[\"day\"],\$cg_date_vals[\"hour\"],\$cg_date_vals[\"minute\"],\$cg_date_vals[\"second\"],\"$date_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\",0);\n";
			$retval.="	\$cg_date_vals=\"\";\n";
			break;
	case "file":

		if (!$req) {
	$remove_link="&lt;a href=\\\"$f_script?action=$del_file_action&id=\$"."$primary_key&field=$key&page_start=\$page_start\\\" class=\\\"btn btn-danger\\\"&gt;Delete&lt;/a&gt;";
	} else {
	$remove_link="";
	}
	if (!$req) {
	$edit_link="&lt;a href=\\\"$f_script?action=$update_file_action&id=\$"."$primary_key&field=$key&req=0&page_start=\$page_start\\\" class=\\\"btn btn-primary\\\"&gt;Edit&lt;/a&gt;";
	} else {
	$edit_link="&lt;a href=\\\"$f_script?action=$update_file_action&id=\$"."$primary_key&field=$key&req=1&page_start=\$page_start\\\" class=\\\"btn btn-primary\\\"&gt;Edit&lt;/a&gt;";
	}

	$retval.="
	if (\$id<1) {
	 \$myForm->add_file_element(\"$head\",\"$extra\",\"cg_$key\",\$cg_$key,\"\$t_size\",\"$upload_css\",\"$req\",\"dual\",\"right\",\"left\",\"middle\",\"top\",\$document_directory,\$document_url,$req);
	} else {
		if (\$cg_"."$key!=\"\") {
			\$my_display_file_name=\"&lt;a href=\\\"\$document_url\".\$cg_"."$key.\"\\\" target=\\\"_blank\\\"&gt;\$cg_"."$key&lt;/a&gt; - $edit_link $remove_link\";
		} else {
			\$my_display_file_name=\"No file uploaded - $edit_link\";
		}
			
	 \$myForm->add_customtext_with_header(\"$head\",\"&lt;span class=\\\"$normaltext_css\\\"&gt;\$my_display_file_name &lt;/span&gt;\",\"$req\",\"dual\",\"right\",\"left\",\"middle\",\"middle\");
	 \$"."myForm->add_hidden_element(\"cg_".$key."\",\$"."cg_".$key.");
	}\n\n";
			break;
	case "image":	if (!$req) {
	$remove_link="&lt;a href=\\\"$f_script?action=$del_image_action&id=\$"."$primary_key&field=$key&max_show=$max_show&page_start=\$page_start&max_show=\$max_show\\\" class=\\\"btn btn-danger\\\"&gt;Delete&lt;/a&gt;";
	} else {
	$remove_link="";
	}
	
	$tx=$ar[$key]['thumb_x'];
	$ty=$ar[$key]['thumb_y'];
	$maxx=$ar[$key]['max_x'];
	$maxy=$ar[$key]['max_y'];
	
	if ($ar[$key]['thumb']=="Aspect ratio thumb") {
	$taspect=1;
	} else {
	$taspect=0;
	}
	
	if ($ar[$key]['img']=="Do nothing") {
	$source_resize=0;
	} elseif ($ar[$key]['img']=="Reduce size to match specified - Aspect ratio") {
	$source_resize=1;
	} else {
	$source_resize=2;
	}
	
	
	
	if (!$req) {
	$edit_link="&lt;a href=\\\"$f_script?action=$update_image_action&id=\$"."$primary_key&field=$key&req=0&page_start=\$page_start&tx=$tx&ty=$ty&maxx=$maxx&maxy=$maxy&taspect=$taspect&source_resize=$source_resize&max_show=\$max_show\\\" class=\\\"btn btn-primary\\\"&gt;Edit&lt;/a&gt;";
	} else {
	$edit_link="&lt;br&gt;&lt;a href=\\\"$f_script?action=$update_image_action&id=\$"."$primary_key&field=$key&req=1&page_start=\$page_start&tx=$tx&ty=$ty&maxx=$maxx&maxy=$maxy&taspect=$taspect&source_resize=$source_resize&max_show=\$max_show\\\" class=\\\"btn btn-primary\\\"&gt;Edit&lt;/a&gt;";
	}
	
	$theKey="\$cg_".$key;
	
	$url="&lt;img src=\\\"\$image_url\".\"tn_\".$theKey.\"\\\" border=\\\"0\\\"&gt;";
	$retval.="
	if (\$id<1) {
	 \$myForm->add_file_element(\"$head\",\"$extra\",\"cg_$key\",\$cg_$key,\"\$t_size\",\"$upload_css\",\"$req\",\"dual\",\"right\",\"left\",\"middle\",\"top\",\$document_directory,\$document_url,$req);
	} else {
		if (\$cg_"."$key!=\"\") {
			\$my_display_file_name=\"&lt;a href=\\\"\$image_url\".\$cg_"."$key.\"\\\" target=\\\"_blank\\\"&gt;$url&lt;/a&gt;&lt;br&gt;&lt;br&gt; $edit_link $remove_link\";
		} else {
			\$my_display_file_name=\"No file uploaded - $edit_link\";
		}
			
	 \$myForm->add_customtext_with_header(\"$head\",\"&lt;span class=\\\"$normaltext_css\\\"&gt;\$my_display_file_name &lt;/span&gt;\",\"$req\",\"dual\",\"right\",\"left\",\"middle\",\"middle\");
	 \$"."myForm->add_hidden_element(\"cg_".$key."\",\$"."cg_".$key.");
	}\n\n";
			break;
	default:	 if ($readonly=="1") {
			 $retval.="	\$"."myForm->add_readonly_element(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\$"."t_size".",\$"."t_max".",\"$textelement_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\");\n";
			 } else {
			 $retval.="	\$"."myForm->add_text_element(\"$head\",\"$extra\",\"cg_".$key."\",\$"."cg_".$key.",\$"."t_size".",\$"."t_max".",\"$textelement_css\",$req,\"dual\",\"right\",\"left\",\"middle\",\"top\");\n";
			 }
		break;
	}
	
		
}

if ((has_type($ar,"image"))|(has_type($ar,"file"))) {
			$retval.="	\$myForm->Set_Max_Upload(\$max_file_size);\n";
	}
$retval.="	\$myForm->Set_Error(\$error);\n";
return $retval;
}

function start_dbh($name) {
$retval="	\$"."myForm->connect_dbh(\$"."$name);\n";
return $retval;
}

function get_default($table,$key,$dbh) {
global $dbase;
$q="Describe $table";
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));
while ($row=mysqli_fetch_assoc($result)) {
if ($row['Field']==$key) {
$default=$row['Default'];
break;
}
}
mysqli_free_result($result);

return $default;
}

function fix_date_times($ar,$dbh) {
reset($ar);
$retval="\n	// Consolidating date,time and numerical variables\n";
foreach($ar as $key => $val){
	switch ($ar[$key]["element_type"]) {
		case "date": 
			$retval.="	\$cg_".$key."=\$cg_".$key."_year.\"-\".cg_leadingzero(\$cg_".$key."_month).\"-\".cg_leadingzero(\$cg_".$key."_day);\n";
			break;
		case "time": 
			$retval.="	\$cg_".$key."=\$cg_".$key."_hour.\":\".cg_leadingzero(\$cg_".$key."_minute).\":\".cg_leadingzero(\$cg_".$key."_second);\n";
			break;
		case "datetime":
			$retval.="	\$cg_".$key."=\$cg_".$key."_year.\"-\".cg_leadingzero(\$cg_".$key."_month).\"-\".cg_leadingzero(\$cg_".$key."_day).\" \".\$cg_".$key."_hour.\":\".cg_leadingzero(\$cg_".$key."_minute).\":\".cg_leadingzero(\$cg_".$key."_second);\n";
			break;
		case "integer":
			$retval.="	if (\$cg_".$key."==\"\") {\n";
			$retval.="	\$cg_".$key."=\"0\";\n";
			$retval.="	}\n";
			break;
		case "decimal":
			$retval.="	if (\$cg_".$key."==\"\") {\n";
			$retval.="	\$cg_".$key."=\"0\";\n";
			$retval.="	}\n";
			break;
		default: break;
	}
	
}
$retval.="	// Done consolidating date,time and numerical variables\n\n";
return $retval;

}


function gen_tests($ar,$dbh){
global $submit_name,$required_css,$primary_key,$table;
reset($ar);
$retval="\n	//Test validity of submitted information\n";
foreach($ar as $key => $val){

if (is_array($ar[$key]['test'])) {
	if (in_array("is_req",$ar[$key]['test'])) {
		
		if (($ar[$key]["element_type"]!="image")&($ar[$key]["element_type"]!="file")&($ar[$key]["element_type"]!="date")&($ar[$key]["element_type"]!="time")&($ar[$key]["element_type"]!="datetime")&($ar[$key]["element_type"]!="option")) {
	$retval.="		if ((\$error==\"\")&(\$cg_$key==\"\")) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be supplied.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
		}
		
		if (($ar[$key]["element_type"]=="option")) {
	$retval.="		if ((\$error==\"\")&(!is_array(\$cg_".$key."))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be supplied. Choose at least one option.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
		}	
	
		if (($ar[$key]["element_type"]=="date")) {
	$retval.="		if ((\$error==\"\")&((\$cg_".$key."_year<\"1\")|(\$cg_".$key."_month<\"1\")|(\$cg_".$key."_day<\"1\"))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be supplied.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
		}
	
		if (($ar[$key]["element_type"]=="time")) {
	$retval.="		if ((\$error==\"\")&((\$cg_".$key."_hour==\"\")|(\$cg_".$key."_minute==\"\")|(\$cg_".$key."_second==\"\"))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be supplied.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
		}
			
	}
	
		if (in_array("is_number",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(!is_numeric(\$cg_".$key."))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be a numeric value.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
		}
	
		if (in_array("is_email",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(\$cg_$key!=\"\")&(!cg_is_email(\$cg_".$key."))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be a valid email address.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
		}
		
		if (in_array("is_password",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(strlen(\$cg_".$key.")<6)) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be at least 6 characters.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
	
		}
		
			if (in_array("is_password_strict",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(!cg_test_strict(\$cg_".$key."))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must contain both characters as well as a numerical values.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
	
		}
		
		if (in_array("is_url",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(!cg_test_url(\$cg_".$key.")<1)) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be a valid URL (Including the protocol i.e. http://).&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
	
		}
		if (in_array("is_unique",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(!cg_is_unique(\"$primary_key\",\$$primary_key,\"$table\",\"$key\",\$cg_$key,\$dbh))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; must be a unique value (There is already a field in the database containing the same value).&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
	
		}
		if (in_array("is_date",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(!checkdate(\$cg_".$key."_month,\$cg_".$key."_day,\$cg_".$key."_year))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; is an invalid date.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
	
		}
		
		if (in_array("is_time",$ar[$key]['test'])) {
	$retval.="		if ((\$error==\"\")&(!cg_check_time(\$cg_".$key."_hour,\$cg_".$key."_minute,\$cg_".$key."_second))) {\n";
	$retval.="		\$$submit_name=\"\";\n";
	$retval.="		\$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: &amp;quot;".htmlspecialchars(stripslashes($ar[$key]['heading']))."&amp;quot; is an invalid time.&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
	$retval.="		}\n";
	
		}
}
} //End of the while loop
$retval.="	//Done testing validity of submitted information\n\n";
return $retval;
}

function gen_actions($ar,$dbh) {
reset($ar);
$retval="\n	//Perform variable actions\n";
foreach($ar as $key => $val){

if (is_array($ar[$key]['actions'])) {
	if (in_array("force_lower_case",$ar[$key]['actions'])) {
	$retval.="		\$cg_$key=strtolower(\$cg_$key);\n";	
	} 
	
	if (in_array("strip_html",$ar[$key]['actions'])) {
	$retval.="		\$cg_$key=strip_tags(\$cg_$key);\n";	
	} 
	if (in_array("floor",$ar[$key]['actions'])) {
	$retval.="		\$cg_$key=floor(\$cg_$key);\n";	
	} 
	if (in_array("round",$ar[$key]['actions'])) {
	$retval.="		\$cg_$key=round(\$cg_$key,".$ar[$key]['actions']['round_value'].");\n";	
	} 
} // End of is_array
} //End of while
$retval.="	//Done performing variable actions\n\n";
return $retval;
}

function gen_file_upload($ar,$dbh) {
global $submit_name,$required_css;
$retval="";
if (has_type($ar,"file")) {
	$retval.="\n	//Handle file uploads\n";
	$retval.="	if (\$id<1) {\n";
reset ($ar);
foreach($ar as $key => $val){

	if ($ar[$key]['element_type']=="file") {
		if (is_array($ar[$key]['test'])) {
					if (in_array("is_req",$ar[$key]['test'])) {
						$retval.="		if (\$error==\"\") {\n";
						$retval.="			\$cg_".$key."_class = new File_and_Image_Uploader(\$document_directory,\$_FILES['cg_".$key."'],\$max_file_size,true);\n";
					} else {
						$retval.="		if (\$error==\"\") {\n";
						$retval.="			\$cg_".$key."_class = new File_and_Image_Uploader(\$document_directory,\$_FILES['cg_".$key."'],\$max_file_size,false);\n";
					}
	} else {
			$retval.="\n		if (\$error==\"\") {\n";
			$retval.="			\$cg_".$key."_class = new File_and_Image_Uploader(\$document_directory,\$_FILES['cg_".$key."'],\$max_file_size,false);\n";
	}
	
			$retval.="			\$cg_".$key."_class->Files_Deny(\"htm\");\n";
			$retval.="			\$cg_".$key."_class->Files_Deny(\"html\");\n";
			$retval.="			\$cg_".$key."_class->Files_Deny(\"js\");\n";
			$retval.="			\$cg_".$key."_class->Files_Deny(\"php\");\n";
			$retval.="			\$cg_".$key."_class->Files_Deny(\"cgi\");\n";
			$retval.="			\$cg_".$key."_class->Files_Deny(\"pl\");\n";
			$retval.="			\$cg_".$key."_class->Save_File();\n";
			$retval.="			\$cg_".$key."_class->Cleanup();\n";
			$retval.="			\$cg_".$key." = \$cg_".$key."_class->File_Name;\n";
			$retval.="			    if (\$cg_".$key."_class->Error>0) {\n";
			$retval.="				    \$submit=\"\";\n";
			$retval.="				    \$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: \".\$cg_".$key."_class->Error_Message.\"&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
			$retval.="			    }\n";
			$retval.="		}\n";

	}	//End of it is a file.
}	// End while
	$retval.="	}\n";
	$retval.="\n	//Done with file upload\n";
} // End has type file
return $retval;
}


function gen_img_upload($ar,$dbh) {
global $submit_name,$required_css;
$retval="";
if (has_type($ar,"image")) {
	$retval.="\n	//Handle image uploads\n";
	$retval.="	if (\$id<1) {\n";
reset ($ar);
foreach($ar as $key => $val){
	if ($ar[$key]['element_type']=="image") {
		if (is_array($ar[$key]['test'])) {
					if (in_array("is_req",$ar[$key]['test'])) {
						$retval.="		if (\$error==\"\") {\n";
						$retval.="			\$cg_".$key."_class = new File_and_Image_Uploader(\$image_directory,\$_FILES['cg_".$key."'],\$max_file_size,true);\n";
					} else {
						$retval.="		if (\$error==\"\") {\n";
						$retval.="			\$cg_".$key."_class = new File_and_Image_Uploader(\$image_directory,\$_FILES['cg_".$key."'],\$max_file_size,false);\n";
					}
	} else {
			$retval.="		if (\$error==\"\") {\n";
			$retval.="			\$cg_".$key."_class = new File_and_Image_Uploader(\$image_directory,\$_FILES['cg_".$key."'],\$max_file_size,false);\n";
	}
	
			$retval.="			\$cg_".$key."_class->Files_Allow(\"jpg\");\n";
			$retval.="			\$cg_".$key."_class->Files_Allow(\"gif\");\n";
			$retval.="			\$cg_".$key."_class->Files_Allow(\"png\");\n";
			$retval.="			\$cg_".$key."_class->Get_Image_Info();\n";
if ($ar[$key]['img']!="Do nothing") {
			if ($ar[$key]['img']=="Reduce size to match specified - Aspect ratio") {
			$retval.="			\$cg_".$key."_class->Resize_Source_Image(".$ar[$key]['max_x'].",".$ar[$key]['max_y'].",true);\n";
			} else {
			$retval.="			\$cg_".$key."_class->Resize_Source_Image(".$ar[$key]['max_x'].",".$ar[$key]['max_y'].",false);\n";
			}
			
}
			
if ($ar[$key]['thumb']=="Aspect ratio thumb") {
		$retval.="			\$cg_".$key."_class->Make_Thumbnail(\"tn_\",".$ar[$key]['thumb_x'].",".$ar[$key]['thumb_y'].",true);\n";
} else {
		$retval.="			\$cg_".$key."_class->Make_Thumbnail(\"tn_\",".$ar[$key]['thumb_x'].",".$ar[$key]['thumb_y'].",false);\n";
}

			
			
			
			$retval.="			\$cg_".$key."_class->Save_File();\n";
			$retval.="			\$cg_".$key."_class->Cleanup();\n";
			$retval.="			\$cg_".$key." = \$cg_".$key."_class->File_Name;\n";
			$retval.="		  	    if (\$cg_".$key."_class->Error>0) {\n";
			$retval.="			  	    \$submit=\"\";\n";
			$retval.="		  		    \$error=\"&lt;br&gt;&lt;span class=\\\"$required_css\\\"&gt;&lt;center&gt;Submission error: \".\$cg_".$key."_class->Error_Message.\"&lt;/center&gt;&lt;br&gt;&lt;/span&gt;\";\n";
			$retval.="		  	    }\n";
			$retval.="		}\n";
		

	}	//End of it is a file.
}	// End while
	$retval.="	}\n";
	$retval.="\n	//Done with image upload\n";
} // End has type file
return $retval;
}

function gen_insert($table,$primary_key,$dbh){
global $dbase, $database_handler,$database_query,$database_result,$database_name_handler;
$ar=array();
$q="describe $table";
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));

while ($row=mysqli_fetch_assoc($result)) {
array_push($ar,$row['Field']);
}
mysqli_free_result($result);


$table_cols="(";
reset($ar);
foreach($ar as $key => $val){
$table_cols.="`$val`, ";
}

$table_cols=substr($table_cols,0,strlen($table_cols)-2);
$table_cols.=") ";

$retval="		\$".$database_query."=\"insert into $table $table_cols VALUES (";
reset($ar);
foreach($ar as $key => $val){
	if ($val==$primary_key) {
	$retval.="NULL,";
	} else {
	$retval.="\".cg_fix_insert(\$cg_".$val.").\",";
	}

	
}
$retval=substr($retval,0,strlen($retval)-3);
$retval.=".\")\";\n";

$retval.="		\$".$database_result."=mysqli_query(\$".$database_handler.",\$".$database_query.") or cg_sql_error(\$".$database_name_handler.",\$".$database_query.",mysqli_errno(\$".$database_handler."),mysqli_error(\$".$database_handler."));\n";
$retval.="		\$".$database_query."=\"select last_insert_id() from $table\";\n";
$retval.="		\$".$database_result."=mysqli_query(\$".$database_handler.",\$".$database_query.") or cg_sql_error(\$".$database_name_handler.",\$".$database_query.",mysqli_errno(\$".$database_handler."),mysqli_error(\$".$database_handler."));\n";
$retval.="		\$cg_tmp_insert_ar=mysqli_fetch_row(\$".$database_result.");\n";
$retval.="		mysqli_free_result(\$".$database_result.");\n";
$retval.="		//Assign the last insert id to \$".$primary_key."\n";
$retval.="		\$".$primary_key."=\$cg_tmp_insert_ar[0];\n";

return $retval;
}

function gen_update($table,$primary_key,$dbh){
global $dbase, $database_handler,$database_query,$database_result,$database_name_handler;
$ar=array();
$q="describe $table";
$result=mysqli_query($dbh,$q) or sql_error($dbase,$q,mysqli_errno($dbh),mysqli_error($dbh));

while ($row=mysqli_fetch_assoc($result)) {
array_push($ar,$row['Field']);
}
mysqli_free_result($result);
$retval="		\$".$database_query."=\"update $table set ";
reset($ar);
foreach($ar as $key => $val){
	if ($val==$primary_key) {
	$retval.="";
	} else {
	$retval.="$val=\".cg_fix_insert(\$cg_".$val.").\", ";
	}

	
}
$retval=substr($retval,0,strlen($retval)-4);
$retval.=".\" where $primary_key='\$$primary_key'\";\n";
$retval.="		\$".$database_result."=mysqli_query(\$".$database_handler.",\$".$database_query.") or cg_sql_error(\$".$database_name_handler.",\$".$database_query.",mysqli_errno(\$".$database_handler."),mysqli_error(\$".$database_handler."));\n";

return $retval;
}

?>