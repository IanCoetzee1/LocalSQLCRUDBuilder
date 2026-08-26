<?php
require "maintain_variables.inc";

$env_file=__DIR__."/.env";
$env=file_exists($env_file) ? parse_ini_file($env_file) : array();

//if(empty($_GET['token']) || $_GET['token'] !== $_SESSION['token'])
//{
//echo "You may not access this page. Please make use of the UCP control panel.";
//die;
//}

my_X_TOP();

if ($submit) {

$dbh= mysqli_connect( $server, $username, $password, $database_name) or $connect=1;
$error="";
if ($connect==1) {
$error=$database_name."Connect to $server failed, using the username ($username).<br> MySQL Error number:".mysqli_errno().
"<br>Mysql Error: ".mysqli_error()."";
$submit="";
	} else {
		if (!mysqli_select_db($dbh,$database)) {
		$error=$database_name."Database $database does not exist on $server.<br> MySQL Error number:".mysqli_errno().
			"<br>Mysql Error: ".mysqli_connect_error()."";
		$submit="";
		} else {
		$_SESSION['db_server']=$server;
		$_SESSION['db_db']=$database;
		$_SESSION['db_user']=$username;
		$_SESSION['db_password']=$password;
		location("code_gen.php?$action=start");

		}
	}

}


if (!$submit) {
if ($server=="") {
	$server=isset($env['DB_HOST']) ? $env['DB_HOST'] : "localhost";
}
if ($database=="") {
	$database=isset($env['DB_NAME']) ? $env['DB_NAME'] : "mysql";
}

if ($username=="") {
	$username=isset($env['DB_USER']) ? $env['DB_USER'] : "root";
}

if ($password=="") {
	$password=isset($env['DB_PASSWORD']) ? $env['DB_PASSWORD'] : "";
}

?>
<center><span class="normaltextbold">[<a href="javascript:window.close();">Close</a>] PHP Code Generator</span></center><hr>

<form action="index.php" method="get">
<table width="90%" border="0" align="center">
<tr>
<td colspan="2"><div><span class="normaltextbold">Database server login</span><br>
<?php if ($error){?>	<span class="requiredfield">Error: <?=$error?></span><br><?php }?>&nbsp;</div></td>

</tr>

<tr>
<td width="10%" nowrap><div align="right"><span class="normaltextbold">Server: </span></div></td>
<td><input type="text" name="server" value="<?=$server?>" class="textfield"></td>
</tr>
<tr>
<td width="10%"  nowrap><div align="right"><span class="normaltextbold">Database: </span></div></td>
<td><input type="text" name="database" value="<?=$database?>" class="textfield"></td>
</tr>
<tr>
<td width="10%" nowrap><div align="right"><span class="normaltextbold">Username: </span></div></td>
<td><input type="text" name="username" value="<?=$username?>" class="textfield"></td>
</tr>
<tr>
<td width="10%" nowrap><div align="right"><span class="normaltextbold">Password: </span></div></td>
<td><input type="text" name="password" value="<?=$password?>" class="textfield"></td>
</tr>
<tr>
<td width="10%" nowrap><div align="right"><span class="normaltextbold">&nbsp;</span></div></td>
<td><input type="submit" name="submit" value="Login" class="buttonfield"></td>

</tr>
</table>
<input type="hidden" name="token" value="<?=$_GET['token']?>">
</form>

<?php

}

my_X_BOTTOM();

?>
