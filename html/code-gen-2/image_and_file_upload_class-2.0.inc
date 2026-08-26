<?php
/*
image_and_file_upload_class.inc - File and image uploading and image resizing class.
*/

//Provides
/* 
	Method: __Constructor
	Provides: Does basic error checking on the uploaded file, and also checks directory for write permissions
	Usage: 
			$class= new File_and_Image_Uploader($doc_dir,$file,$max_file_size,$required);
 				$doc_dir = Directory where file is to be stored after upload (Example: /wwwroot/www.webmagic.co.za/html/uploads/
 				$file = The file array variable i.e. $_FILES['cg_xfile_File']
 				$max_file_size = Maximum allowable file size in bytes
 				$required = Is this a required field (I.e. may the file field be left blank ? (true/false)
 	
 	Method: Get_Image_Info
 	Provides: Gets the source image's, dimentions and file type.
 	Usage:
 			$class->Get_Image_Info();
 	
 	Method: Resize_Source_Image
 	Provides: Resizes the source image file to a maximum height and width. If the image is smaller than the values specified, do nothing.
 	Usage:
 		$class->Resize_Source_Image($max_width,$max_height,$maintain_aspect_ratio);
 			$max_height = Maximum image height.
 			$max_width = Maximum image width.
 			$maintain_aspect_ratio = Maintain the Aspect ratio of the image (true/false)

	Method: Make_Thumbnail
	Provides: Creates a thumbnail, based on the current image
	Usage: 
		$class->Make_Thumbnail($prefix,$width,$height,$maintain_aspect_ratio);
			$prefix = Thumbnail file prefix i.e. "thumb_".
			$height = The height of the thumbnail.
			$width = The width of the thumbnail.
			$maintain_aspect_ratio = Maintain the Aspect ratio of the image (true/false)
				
 					
 	Method: Files_Deny
 	Provides: Sets file types that are denied (I.e. may not be uploaded). Also clears the Allowable file types array.
 	Usage: 
 			$class->Files_Deny($type); 
 				$type = The file extension that is not allowed to be uploaded i.e. "php".
 	
 	Method: Files_Allow
 	Provides: Sets file types that are allowed (I.e. only files of this type may be uploaded). Also clears the Denied file types array.
 	Usage: 
 			$class->Files_Allow($type); 
 				$type = The file extension that is allowed to be uploaded i.e. "php".		
 	
 	Method: Save_File
 	Provides: Moves the temporary file to the destination directory. Also checks if the file type is an allowable file in terms of files that may or may not be uploaded.
 	Usage: $class->Save_File();
 	
 	Method: Cleanup
 	Provides: Cleans the remporary file (Original upload) if it still exists on the server.
 	Usage:
 		$class->Cleanup();
*/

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

class File_and_Image_Uploader {
	
	public $Error;
	public $Error_Message;
	public $Original_File_Name;
	public $File_Name;
	
	public $Image_Type;
	public $Image_Width;
	public $Image_Height;
	
	private $Allowed_Files=array();
	private $Denied_Files=array();
	
	private $file_dir;	
	private $max_size;
	private $required;
	
	private $file_type;
	private $file_temp;
	private $file_name;
	private $file_error;
	private $file_size;
	private $file_extention;
	private $quality;
	private $quality_png;
	
	public function __construct($directory,$file,$max_size,$required,$jpg_quality=80,$png_quality=2) {
			
			//print_r($file);
			//die;
			$this->quality = $jpg_quality;
			$this->quality_png=$png_quality;			
			$this->File_Name="";
			$last_char=substr($directory,strlen($directory)-1,1);
				if ($last_char!="/") {
				$directory.="/";
				}
			
			$this->file_dir=$directory;
			$this->file_field=$file;
			$this->max_size=$max_size;
			$this->required=$required;
			
			$this->file_type=$file['type'];
			$this->file_temp=$file['tmp_name'];
			$this->file_name=$file['name'];
			$this->file_size=$file['size'];
			$this->file_error=$file['error'];
						
			$nice_max_size=$this->max_size/1024;
			$nice_max_size.=" Kbytes";
			
			//We need to test if the directory exists where the result is to be saved
			$last_char=substr($this->file_dir,strlen($this->file_dir)-1,1);
			if ($last_char=="/") {
			$test_dir=substr($this->file_dir,0,strlen($this->file_dir)-1);
			} else {
			$test_dir=$this->file_dir;
			}
			
			if (!file_exists($test_dir)) {
						$this->file_error=5;
			} else {			
				if (!is_dir($test_dir)) {
						$this->file_error=6;
				} else { 
				
				if (!is_writable($test_dir)) {
						$this->file_error=7;
				}				
				}			
			}
			
			
			//Continue
			
			
			
			if ($this->file_error) {
						//print_r($this->file_error);
						//die;
						switch($this->file_error) {
											case "1": $this->Error=1;
																$this->Error_Message="The uploaded file size exceeds the maximum allowable file size (As defined by the server).";
														break;
											case "2": $this->Error=2;
																$this->Error_Message="The uploaded file size exceeds the maximum allowable file size ($nice_max_size).";
														break;			
											case "3": $this->Error=3;
																$this->Error_Message="The file was only partially uploaded or the upload timed out.";
														break;
											case "4": if ($this->required) {
																				$this->Error=4;
																				$this->Error_Message="No file uploaded.";
																} else {
																				$this->Error=0;
																				$this->Error_Message="";
																}
																
														break;
											case "5": $this->Error=5;
																$this->Error_Message="The destination directory does not exist ($test_dir).";
														break;
											case "6": $this->Error=6;
																$this->Error_Message="The destination directory is not a directory ($test_dir).";
														break;		
											case "7": $this->Error=7;
																$this->Error_Message="The destination directory is not writable ($test_dir).";
														break;			
											default: $this->Error=101;
															 $this->Error_Message="Unknown file upload error";
														break;
						}
						
						
			}
			
			//No error - Continue
			if (!$this->file_error) {
					//Set the original filename
					$this->Original_File_Name=$this->file_name;
					//Get the original file names extension
					$this->file_extention=$this->get_extention($this->file_name);
					//Get the target file name
					$this->File_Name=$this->get_file_name($this->file_dir,$this->file_extention);
			}		
			
	}
	
public function Save_File() {
				
				if (count($this->Denied_Files)>0) {
								if (in_array($this->file_extention,$this->Denied_Files)) {
										$this->Error=8;
										$this->Error_Message="You are not allowed to upload files with a .".$this->file_extention." file extension.";
								}
				}
				
				if (count($this->Allowed_Files)>0) {
								if ((!in_array($this->file_extention,$this->Allowed_Files))&($this->file_extention!="")) {
										reset($this->Allowed_Files);
										$list="";
										while (list ($key, $val) = each ($this->Allowed_Files)) {
										$list.=".".$val.", ";
										}
										$list=substr($list,0,strlen($list)-2);
										$this->Error=9;
										$this->Error_Message="You are only allowed to upload files with one of the following file extensions ($list).";
								}
				}
				
				if (!$this->file_error) {
						if (!move_uploaded_file($this->file_temp, $this->file_dir.$this->File_Name)) {
								//echo "Trying to upload ".$this->file_temp." ".$this->file_dir.$this->File_Name;
								$this->Error=10;
								$this->Error_Message="Unknown file system error. Could not save destination file. (Temp File: ".$this->file_temp." Final file: ".$this->file_dir.$this->File_Name.")";
						};
				}
				
}

public function Get_Image_Info() {
if ((!$this->Error)&(!$this->file_error)) {
list($img_width, $img_height, $img_type, $img_attr) = getimagesize($this->file_temp);
/*
Image types.
------------
     		1 => 'GIF',
        2 => 'JPG',
        3 => 'PNG',
        4 => 'SWF',
        5 => 'PSD',
        6 => 'BMP',
        7 => 'TIFF(intel byte order)',
        8 => 'TIFF(motorola byte order)',
        9 => 'JPC',
        10 => 'JP2',
        11 => 'JPX',
        12 => 'JB2',
        13 => 'SWC',
        14 => 'IFF',
        15 => 'WBMP',
        16 => 'XBM'
*/
	$this->Image_Type=$img_type;
	$this->Image_Width=$img_width;
	$this->Image_Height=$img_height;
	
	if (($this->Image_Type<1)|($this->Image_Type>3)) {
				$this->Error=11;
				$this->Error_Message="The file uploaded is not a recognized image format.";
	}

}	
}

public function Resize_Source_Image($max_width,$max_height,$maintain_aspect_ratio) {
if ((!$this->Error)&(!$this->file_error)) {
	if ($maintain_aspect_ratio) {
			   $hscale = $this->Image_Height / $max_height;
   			 $wscale = $this->Image_Width / $max_width;
   		if (($hscale > 1) || ($wscale > 1)) {
       $scale = ($hscale > $wscale)?$hscale:$wscale;
   		} else {
       $scale = 1;
   		}
   		$newwidth = $this->Image_Width / $scale;
   		$newheight= $this->Image_Height / $scale;
   
	} else {
			$newwidth=$max_width;
			$newheight=$max_height;
	} // End of strict
		
	
	switch($this->Image_Type) {
						case "1": $this->thumb_gif($this->file_temp,$newwidth,$newheight);
									break;
						case "2": $this->thumb_jpeg($this->file_temp,$newwidth,$newheight);
									break;
						case "3": $this->thumb_png($this->file_temp,$newwidth,$newheight);
									break;
						default: $this->thumb_jpeg($this->file_temp,$newwidth,$newheight);
									break;
	}
	


}	// End of no error
} //End of Resize_Source_Image

public function Make_Thumbnail($prefix,$max_width,$max_height,$maintain_aspect_ratio) {
if ((!$this->Error)&(!$this->file_error)) {	
$new_file=$this->file_dir.$prefix.$this->File_Name;

	if (!copy($this->file_temp,$new_file)) {
				$this->Set_Error(16,"Could not create thumbnail");
	};
	
	list($width, $height, $type, $attr) = getimagesize($new_file);
	
	if (!$this->Error) {	
	if ($maintain_aspect_ratio) {
			   $hscale = $height / $max_height;
   			 $wscale = $width / $max_width;
   		if (($hscale > 1) || ($wscale > 1)) {
       $scale = ($hscale > $wscale)?$hscale:$wscale;
   		} else {
       $scale = 1;
   		}
   		$newwidth = $width / $scale;
   		$newheight= $height / $scale;
   
	} else {
			$newwidth=$max_width;
			$newheight=$max_height;
	} // End of strict
		
	
	switch($this->Image_Type) {
						case "1": $this->thumb_gif($new_file,$newwidth,$newheight);
									break;
						case "2": $this->thumb_jpeg($new_file,$newwidth,$newheight);
									break;
						case "3": $this->thumb_png($new_file,$newwidth,$newheight);
									break;
						default: $this->thumb_jpeg($new_file,$newwidth,$newheight);
									break;
	}
	

}
}	// End of no error

}

public function Files_Allow($type) {
$type=strtolower($type);
$this->Denied_Files=array();
array_push($this->Allowed_Files,$type);
}

public function Files_Deny($type) {
$type=strtolower($type);
$this->Allowed_Files=array();
array_push($this->Denied_Files,$type);
}

public function Cleanup() {
		if (file_exists($this->file_temp)) {
		unlink($this->file_temp);
		}
}


private function get_extention($ext) {
		$ar=explode(".",$ext);
		return strtolower($ar[count($ar)-1]);
}

private function extract_file_name($file_name) {
	$ar=explode(".",$file_name);
	reset($ar);
	$name="";

if (count($ar)>1) {

	for ($i=0;$i<(count($ar)-1);$i++) {
		$name.=$ar[$i].".";
	}
	$name=substr($name,0,strlen($name)-1);

} else {
	$name=$ar[0];
}


	return $name;
}


private function get_file_name($dir,$ext) {

//$ls_command="ls -A --width=1 ".$dir."*.".$ext;
//exec($ls_command,$ar);

/*
$ar=$this->mydir($dir,$ext);
reset($ar);
$max=0;
$files=array();
		while (list ($key, $val) = each ($ar)) {
			$fname=$this->extract_file_name($val);
			$fname=str_replace($dir,"",$fname);
						
				if (is_numeric($fname)) {
					if ($fname>$max) {
					$max=$fname;
					}
					
					array_push($files,$fname);
				}
			
		}

$max=$max+1;
$new_name=$max;

for ($i=0;$i<=$max;$i++) {
		if (!in_array($i,$files)) {
			$new_name=$i;
			break;
		}
}
*/






$new_name=ereg_replace("[^a-z0-9._]", "", ereg_replace(" ", "_", ereg_replace("%20", "_", strtolower($this->Original_File_Name))));
if (file_exists($dir.$new_name)) {
$pre=0;
$fn=$pre."_".$new_name;

while (file_exists($dir.$fn)) {
$pre++;
$fn=$pre."_".$new_name;
}

$new_name=$fn;
}
//$this->file["name"] = $new_name;

return $new_name;
}

private function mydir($dir,$ext) {
$d=dir($dir);
$ar=array();
while (false !== ($entry = $d->read())) {
$ext_ar=explode(".",$entry);   
$entry_ext=$ext_ar[count($ext_ar)-1];
 
 if ($ext==$entry_ext) {
   array_push($ar,$entry);
  }
}
$d->close();
return $ar;
}


private function thumb_jpeg($image_name,$new_width,$new_height) 
{ 
    
    $destimg=imagecreatetruecolor($new_width,$new_height) or $this->Set_Error(12,"Could not create image."); 

    if (!$this->Error) {$srcimg=ImageCreateFromJPEG($image_name) or $this->Set_Error(13,"Could not open source image."); };

    if (!$this->Error) {imagecopyresampled($destimg,$srcimg,0,0,0,0,$new_width,$new_height,ImageSX($srcimg),ImageSY($srcimg)) or $this->Set_Error(14,"Could not resize image."); };

    if (!$this->Error) {ImageJPEG($destimg,$image_name,$this->quality) or $this->Set_Error(15,"Could not save image.");};
} 

private function thumb_gif($image_name,$new_width,$new_height) 
{ 
    
    $destimg=imagecreatetruecolor($new_width,$new_height) or $this->Set_Error(12,"Could not create image."); 

    if (!$this->Error) {$srcimg=ImageCreateFromGIF($image_name) or $this->Set_Error(13,"Could not open source image."); };

    if (!$this->Error) {imagecopyresampled($destimg,$srcimg,0,0,0,0,$new_width,$new_height,ImageSX($srcimg),ImageSY($srcimg)) or $this->Set_Error(14,"Could not resize image."); };

    if (!$this->Error) {ImageGIF($destimg,$image_name,$this->quality) or $this->Set_Error(15,"Could not save image.");};
} 

private function thumb_png($image_name,$new_width,$new_height) 
{ 
    
    $destimg=imagecreatetruecolor($new_width,$new_height) or $this->Set_Error(12,"Could not create image."); 

    if (!$this->Error) {$srcimg=ImageCreateFromPNG($image_name) or $this->Set_Error(13,"Could not open source image."); };

    if (!$this->Error) {imagecopyresampled($destimg,$srcimg,0,0,0,0,$new_width,$new_height,ImageSX($srcimg),ImageSY($srcimg)) or $this->Set_Error(14,"Could not resize image."); };

    if (!$this->Error) {ImagePNG($destimg,$image_name,$this->quality_png) or $this->Set_Error(15,"Could not save image.");};
} 

private function Set_Error($code,$description) {
	$this->Error=$code;
	$this->Error_Message=$description;
}


} // End of class
	
?>