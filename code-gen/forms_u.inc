<?

//Forms Unit
//forms_u.inc
//Easy to use HTML form constructor.

//Class usage
//Constructor $myForm=new Form($alignment,$width)
//Updated 4 June May 2018
class Form
{

    var $width = "100%";
    var $error_text = "";
    var $alignment = "center";
    var $form_name = "form1";
    var $method = "post";
    var $class = "";
    var $normal_text_class = "";
    var $heading_class = "";
    var $extra_class = "";
    var $required_class = "";
    var $enctype = "";
    var $col1_width = "50%";
    var $col1_wrap = "nowrap";
    var $col2_width = "50%";
    var $col2_wrap = "";
    var $button_spacing = "2";
    var $button_top_break = "0";
    var $but_preset = "1"; //1 - Single column, 2 - Duel colomn, button in first column, 3 - Duel column, buttons in second column
    var $but_alignment = "1";
    var $elements = array();
    var $dbh;
    var $database_name;
    var $script;
    var $max_upload = 0;
    var $customt_head = 0;
    var $Set_IDs = "Yes";

    // Constructor function
    function __construct($form_name, $class, $normaltext_class, $heading_class, $extra_class, $required_class, $Set_IDs = "Yes")
    {
        $this->form_name = $form_name;
        $this->class = $class;
        $this->normal_text_class = $normaltext_class;
        $this->heading_class = $heading_class;
        $this->extra_class = $extra_class;
        $this->required_class = $required_class;
        if ($Set_IDs == "Yes") {
            $this->Set_IDs = "Yes";
        } else {
            $this->Set_IDs = "No";
        }
    }

    function Set_Method($method, $enctype)
    {
        $this->method = $method;
        $this->enctype = $enctype;
    }

    function Set_Script($script)
    {
        $this->script = $script;

    }

    function Set_Max_Upload($size)
    {
        $this->max_upload = $size;
    }

    function Set_Alignment($alignment)
    {
        $this->alignment = $alignment;
    }

    function Set_Button_Alignment($preset, $alignment, $br, $spacing)
    {
        $this->but_preset = $preset;
        $this->but_alignment = $alignment;
        $this->button_top_break = $br;
        $this->button_spacing = $spacing;
    }

    function Set_Dimentions($width, $col1, $c1_wrap, $col2, $c2_wrap)
    {
        $this->width = $width;
        $this->col1_width = $col1;
        $this->col2_width = $col2;
        $this->col1_wrap = $c1_wrap;
        $this->col2_wrap = $c2_wrap;
    }

    function Set_Error($error)
    {
        $this->error_text = $error;
    }


    function add_hidden_element($name, $value)
    {
        $temp = new Form_Element("hidden", $name, $value, "", $this->Set_IDs);
        array_push($this->elements, $temp);
    }

    function add_text_element($heading, $extra_text, $name, $value, $length, $max, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $tr_id = "")
    {
        $temp = new Form_Element("text", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Max_Chars($max);
        $temp->Set_Width($length);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        $temp->Set_TR_ID($tr_id);
        array_push($this->elements, $temp);
    }

    function add_readonly_element($heading, $extra_text, $name, $value, $length, $max, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2)
    {
        $temp = new Form_Element("readonly", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Max_Chars($max);
        $temp->Set_Width($length);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }


    function add_password_element($heading, $extra_text, $name, $value, $length, $max, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2)
    {
        $temp = new Form_Element("password", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Max_Chars($max);
        $temp->Set_Width($length);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }

    function add_file_element($heading, $extra_text, $name, $value, $length, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $dir, $url, $show_default)
    {
        $temp = new Form_Element("file", $name, $value, $class, $this->Set_IDs);
        $this->method = "post";
        $this->enctype = "multipart/form-data";
        $temp->Set_Width($length);
        $temp->Set_Dir_Url($dir, $url);
        $temp->Set_Show_Default($show_default);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }

    function add_image_element($heading, $extra_text, $name, $value, $length, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $dir, $url, $show_default)
    {
        $temp = new Form_Element("image", $name, $value, $class, $this->Set_IDs);
        $this->method = "post";
        $this->enctype = "multipart/form-data";
        $temp->Set_Width($length);
        $temp->Set_Dir_Url($dir, $url);
        $temp->Set_Show_Default($show_default);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }

    function add_textarea_element($heading, $extra_text, $name, $value, $length, $height, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2)
    {
        $temp = new Form_Element("textarea", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Width($length);
        $temp->Set_Height($height);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }

    function add_select_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $options, $keys, $multiselect = "No", $enclose_in_div_name = "")
    {
        $temp = new Form_Element("dropdown", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Options($options, $keys);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        if (strtolower($multiselect) != "no") {
            $temp->multiselect = "Yes";
        } else {
            $temp->multiselect = "No";
        }
        if ($enclose_in_div_name != "") {
            $temp->enclose_in_div = $enclose_in_div_name;
        }
        array_push($this->elements, $temp);
    }

    function add_radio_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $options, $keys)
    {
        $temp = new Form_Element("radio", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Options($options, $keys);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        $temp->Set_Option_Layout($spaces, $layout);
        array_push($this->elements, $temp);
    }

    function add_checklist_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $options, $keys)
    {
        $temp = new Form_Element("checklist", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Options($options, $keys);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        $temp->Set_Option_Layout($spaces, $layout);
        array_push($this->elements, $temp);
    }

    function add_customtext_element($text, $tr_id = "")
    {
        $temp = new Form_Element("customtext", "customtext", "", $this->normal_text_class, $this->Set_IDs);
        $temp->Set_Extra_Text($text, $this->normal_text_class);
        $temp->Set_TR_ID($tr_id);
        array_push($this->elements, $temp);
    }

    function add_customtext_with_header($heading, $extra_text, $required, $layout_type, $align1, $align2, $valign1, $valign2, $include_tr_td_id = "Yes", $tr_id = "")
    {
        $temp = new Form_Element("customtext_heading", "customtext_heading", "", $this->normal_text_class);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        if ($include_tr_td_id == "Yes") {
            $temp->Set_Show_ID("Yes");
            $temp->Set_TR_ID($tr_id);
        } else {
            $temp->Set_Show_ID("No");
            $temp->Set_TR_ID($tr_id);
        }
        array_push($this->elements, $temp);
    }

    function add_date_element($heading, $extra_text, $name, $value_year, $value_month, $value_day, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $show_default)
    {
        $temp = new Form_Element("date", $name, $value, $class, $this->Set_IDs);
        //echo "Year: $value_year Month:$value_month Day: $value_day";
        $temp->Set_Date($value_year, $value_month, $value_day, $show_default);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }

    function add_time_element($heading, $extra_text, $name, $value_hour, $value_minute, $value_second, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $show_default)
    {
        $temp = new Form_Element("time", $name, $value, $class, $this->Set_IDs);
        $temp->Set_Time($value_hour, $value_minute, $value_second, $show_default);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }

    function add_datetime_element($heading, $extra_text, $name, $value_year, $value_month, $value_day, $value_hour, $value_minute, $value_second, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $show_default)
    {
        $temp = new Form_Element("datetime", $name, $value, $class, $this->Set_IDs);
        //echo "Year: $value_year Month:$value_month Day: $value_day";
        $temp->Set_Date($value_year, $value_month, $value_day, $show_default);
        $temp->Set_Time($value_hour, $value_minute, $value_second, $show_default);
        $temp->Set_Required($required, $this->required_class);
        $temp->Set_Heading($heading, $this->heading_class);
        $temp->Set_Extra_Text($extra_text, $this->extra_class);
        $temp->Set_Alignment($layout_type, $align1, $align2);
        $temp->Set_Valignment($valign1, $valign2);
        array_push($this->elements, $temp);
    }


    function add_button_element($name, $value, $class)
    {
        $temp = new Form_Element("button", $name, $value, $class, $this->Set_IDs);
        array_push($this->elements, $temp);
    }

    //#########################
    //Database enabled routines
    //#########################
    function connect_dbh($dbh)
    {
        $this->dbh = $dbh;
    }

    function set_database_name($name)
    {
        $this->database_name = $name;
    }

    function add_select_element_dbh($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $table, $id, $field, $where, $order, $na, $na_desc)
    {
        $keys = 1;
        $options = $this->get_options($table, $id, $field, $where, $order, $na, $na_desc);
        $this->add_select_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $options, $keys);
    }

    function add_radio_element_dbh($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $table, $id, $field, $where, $order, $na, $na_desc)
    {
        $keys = 1;
        $options = $this->get_options($table, $id, $field, $where, $order, $na, $na_desc);
        $this->add_radio_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $options, $keys);
    }

    function add_select_element_enum_dbh($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $table, $field)
    {
        $keys = 0;
        $r_ar = $this->get_enum_options($table, $field);
        $default = $r_ar[0];
        $options = $r_ar[1];
        if ($value == "") {
            $value = $default;
        }

        $this->add_select_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $options, $keys);
    }

    function add_radio_element_enum_dbh($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $table, $field)
    {
        $keys = 0;
        $r_ar = $this->get_enum_options($table, $field);
        $default = $r_ar[0];
        $options = $r_ar[1];
        if ($value == "") {
            $value = $default;
        }

        $this->add_radio_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $options, $keys);
    }

    function add_checklist_element_dbh($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $table, $id, $field, $where, $order)
    {
        $keys = 1;
        $options = $this->get_options($table, $id, $field, $where, $order, 0, "");
        $this->add_checklist_element($heading, $extra_text, $name, $value, $class, $required, $layout_type, $align1, $align2, $valign1, $valign2, $layout, $spaces, $options, $keys);
    }

    //Private functions
    function get_options($table, $id, $field, $where, $order, $na, $na_desc)
    {
        $options = array();
        if ($where != "") {
            $where_ln = "where $where";
        } else {
            $where_ln = "";
        }

        if ($order != "") {
            $order_ln = "order by $order ";
        } else {
            $order_ln = "";
        }


        $q = "select $id,$field from $table $where_ln $order_ln";
        $result = mysqli_query($this->dbh, $q) or sql_error($this->database_name, $this->database_name, mysqli_errno($this->dbh), mysqli_error($this->dbh));
        if ($na > 0) {
            $options[0] = $na_desc;
        }

        while ($row = mysqli_fetch_assoc($result)) {
            $options[$row[$id]] = $row[$field];
        }

        return $options;
    }


    function get_enum_options($table, $field)
    {
        $q = "Describe $table";
        $result = mysqli_query($this->dbh, $q) or sql_error($this->database_name, $this->database_name, mysqli_errno($this->dbh), mysqli_error($this->dbh));
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['Field'] == $field) {
                $default = $row['Default'];
                $type = $row['Type'];
                break;
            }

        }
        $val = explode("(", $type);
        $valst = $val[1];
        $ln = strlen($valst) - 3;
        $st = substr($valst, 1, $ln);
        $values = explode("','", $st);
        $retval[0] = $default;
        $retval[1] = $values;
        return $retval;
    }


    function sql_error($database, $query, $errorno, $error)
    {
        global $siteadmin, $site_URL;
        echo "<ul>Forms Class SQL error";
        echo "<ul>";
        echo "Mysql Error: $errorno <Br>";
        echo "Error Description: $error <br>";
        echo "Query: $query<br>";
        echo "Database: $database<br>";
        echo "</ul></ul>";
        die();
    }


    //#########################
    //End of database routines
    //#########################

    function gen_spacing($num)
    {
        $retval = "";
        for ($i = 0; $i < $num; $i++) {
            $retval .= "&nbsp;";
        }
        return $retval;
    }


    function Item_line($item)
    {

        $retval = "";
        if ($item->required == "1") {
            $req_text = "<span class=\"" . $this->required_class . "\">*</span> ";
        } else {
            $req_text = "";
        }


        if ($item->display_type == "single") {

            if ($item->extra_text != "") {
                $extra = "<span class=\"" . $item->extra_text_class . "\"><br>" . htmlspecialchars(stripslashes($item->extra_text)) . "</span>";
            } else {
                $extra = "";
            }

            $retval .= "<tr id=\"tr_" . $item->name . "\">
	<td colspan=\"2\" id=\"td1_" . $item->name . "\"><div align=\"" . $item->col1_align . "\"><span class=\"" . $item->heading_class . "\">$req_text" . htmlspecialchars(stripslashes($item->heading)) . "</span>$extra<br>" . $item->Get_Element() . "</div></td>
	</tr>\n";


        } else {

            if ($item->extra_text != "") {
                if ($item->type != "customtext_heading") {
                    $extra = "<br>" . htmlspecialchars(stripslashes($item->extra_text));
                } else {
                    $extra = stripslashes($item->extra_text);
                }

            } else {
                $extra = "";
            }
            if ($item->type != "customtext_heading") {
                if ($this->Set_IDs == "Yes") {
                    $retval .= "<tr id=\"tr_" . $item->name . "\">
	<td width=\"" . $this->col1_width . "\" " . $this->col1_wrap . " valign=\"" . $item->col1_valign . "\" id=\"td1_" . $item->name . "\"><span class=\"" . $item->heading_class . "\"><div align=\"" . $item->col1_align . "\">$req_text" . htmlspecialchars(stripslashes($item->heading)) . "</div></span></td>
	<td width=\"" . $this->col2_width . "\" " . $this->col2_wrap . " valign=\"" . $item->col2_valign . "\" id=\"td2_" . $item->name . "\"><div align=\"" . $item->col2_align . "\"><span class=\"" . $this->normal_text_class . "\">" . $item->Get_Element() . "</span><span class=\"" . $item->extra_text_class . "\">$extra</span></div></td>
	</tr>\n";
                } else {
                    $retval .= "<tr>
	<td width=\"" . $this->col1_width . "\" " . $this->col1_wrap . " valign=\"" . $item->col1_valign . "\"><span class=\"" . $item->heading_class . "\"><div align=\"" . $item->col1_align . "\">$req_text" . htmlspecialchars(stripslashes($item->heading)) . "</div></span></td>
	<td width=\"" . $this->col2_width . "\" " . $this->col2_wrap . " valign=\"" . $item->col2_valign . "\"><div align=\"" . $item->col2_align . "\"><span class=\"" . $this->normal_text_class . "\">" . $item->Get_Element() . "</span><span class=\"" . $item->extra_text_class . "\">$extra</span></div></td>
	</tr>\n";
                }
            } else {
                if (($this->Set_IDs == "Yes")) {
                    $this->customt_head++;
                    $customt_head = $this->customt_head;
                    if ($item->tr_id != "") {
                        $retval .= "<tr id=\"" . $item->tr_id . "\">
	<td id=\"td1_" . $item->name . "_" . $customt_head . "\" width=\"" . $this->col1_width . "\" " . $this->col1_wrap . " valign=\"" . $item->col1_valign . "\"><span class=\"" . $item->heading_class . "\"><div align=\"" . $item->col1_align . "\">$req_text" . htmlspecialchars(stripslashes($item->heading)) . "</div></span></td>
	<td id=\"td2_" . $item->name . "_" . $customt_head . "\" width=\"" . $this->col2_width . "\" " . $this->col2_wrap . " valign=\"" . $item->col2_valign . "\"><div align=\"" . $item->col2_align . "\"><span class=\"" . $this->normal_text_class . "\">$extra</span></div></td>
	</tr>\n";
                    } else {

                        $retval .= "<tr id=\"tr_" . $item->name . "_" . $customt_head . "\">
	<td id=\"td1_" . $item->name . "_" . $customt_head . "\" width=\"" . $this->col1_width . "\" " . $this->col1_wrap . " valign=\"" . $item->col1_valign . "\"><span class=\"" . $item->heading_class . "\"><div align=\"" . $item->col1_align . "\">$req_text" . htmlspecialchars(stripslashes($item->heading)) . "</div></span></td>
	<td id=\"td2_" . $item->name . "_" . $customt_head . "\" width=\"" . $this->col2_width . "\" " . $this->col2_wrap . " valign=\"" . $item->col2_valign . "\"><div align=\"" . $item->col2_align . "\"><span class=\"" . $this->normal_text_class . "\">$extra</span></div></td>
	</tr>\n";
                    }

                } else {
                    $retval .= "<tr>
	<td  width=\"" . $this->col1_width . "\" " . $this->col1_wrap . " valign=\"" . $item->col1_valign . "\"><span class=\"" . $item->heading_class . "\"><div align=\"" . $item->col1_align . "\">$req_text" . htmlspecialchars(stripslashes($item->heading)) . "</div></span></td>
	<td  width=\"" . $this->col2_width . "\" " . $this->col2_wrap . " valign=\"" . $item->col2_valign . "\"><div align=\"" . $item->col2_align . "\"><span class=\"" . $this->normal_text_class . "\">$extra</span></div></td>
	</tr>\n";
                }

            }


        }


        return $retval;
    }

    function Generate_Form()
    {

        if ($this->enctype == "") {
            if ($this->Set_IDs == "Yes") {
                $retval .= "<form action=\"" . $this->script . "\" name=\"" . $this->form_name . "\" method=\"" . $this->method . "\" id=\"" . $this->form_name . "\">\n";
            } else {
                $retval .= "<form action=\"" . $this->script . "\" name=\"" . $this->form_name . "\" method=\"" . $this->method . "\">\n";
            }
        } else {
            if ($this->Set_IDs == "Yes") {
                $retval .= "<form action=\"" . $this->script . "\" name=\"" . $this->form_name . "\" method=\"" . $this->method . "\" enctype=\"" . $this->enctype . "\" id=\"" . $this->form_name . "\">\n";
            } else {
                $retval .= "<form action=\"" . $this->script . "\" name=\"" . $this->form_name . "\" method=\"" . $this->method . "\" enctype=\"" . $this->enctype . "\">\n";
            }
        }
        $retval .= "<table width=\"" . $this->width . "\" align=\"" . $this->alignment . "\" class=\"" . $this->class . "\">\n<tbody>";
        //First lets do the hidden variables
        reset($this->elements);
        $num_elements = count($this->elements);

        for ($i = 0; $i < $num_elements; $i++) {
            if ($this->elements[$i]->type == "hidden") {
                if ($this->Set_IDs == "Yes") {
                    $retval .= "<input type=\"hidden\" id=\"" . $this->elements[$i]->name . "\" name=\"" . $this->elements[$i]->name . "\" value=\"" . $this->elements[$i]->value . "\">\n";
                } else {
                    $retval .= "<input type=\"hidden\" name=\"" . $this->elements[$i]->name . "\" value=\"" . $this->elements[$i]->value . "\">\n";
                }
            }

        }
        if ($this->max_upload > 0) {
            $retval .= "<input type=\"hidden\" name=\"MAX_FILE_SIZE\" value=\"" . $this->max_upload . "\" />\n";
        }

        //Done with the hidden variables

        //Next do the error text notifications
        if ($this->error_text != "") {
            $retval .= "<tr>\n<td colspan=\"2\">" . $this->error_text . "</td>\n</tr>\n";
        }

        //Normal form values
        reset($this->elements);
        for ($i = 0; $i < $num_elements; $i++) {
            if (($this->elements[$i]->type != "hidden") & ($this->elements[$i]->type != "button") & ($this->elements[$i]->type != "customtext")) {
                $retval .= $this->Item_line($this->elements[$i]);
            }

            if (($this->elements[$i]->type == "customtext")) {

                if ($this->Set_IDs == "Yes") {
                    if ($this->elements[$i]->tr_id != "") {
                        $retval .= "<tr id=\"" . $this->elements[$i]->tr_id . "\">
						<td colspan=\"2\"><span class=\"" . $this->elements[$i]->extra_text_class . "\">" . $this->elements[$i]->extra_text . "</span></td>
					</tr>";
                    } else {
                        $retval .= "<tr>
					<td colspan=\"2\"><span class=\"" . $this->elements[$i]->extra_text_class . "\">" . $this->elements[$i]->extra_text . "</span></td>
				</tr>";
                    }
                } else {
                    $retval .= "<tr>
		<td colspan=\"2\"><span class=\"" . $this->elements[$i]->extra_text_class . "\">" . $this->elements[$i]->extra_text . "</span></td>
		</tr>";
                }

            }


        }

        //Done with the normal values

        //Finally lets generate the buttons
        reset($this->elements);
        $num_but = 0;
        $but_ar = array();
        //Count the number of button elements.
        for ($i = 1; $i < $num_elements; $i++) {
            if ($this->elements[$i]->type == "button") {
                $but_ar[$num_but] = $this->elements[$i];
                $num_but++;
            }
        }

        reset($but_ar);

        if ($num_but > 0) {
            //Lets check if there are buttons

            if ($num_but == 1) {
                //Only one button
                $but_code = "<input type=\"submit\" name=\"" . $but_ar[0]->name . "\" value=\"" . $but_ar[0]->value . "\" class=\"" . $but_ar[0]->class . "\">";
            } else {
                //More than one button
                $spacing = $this->gen_spacing($this->button_spacing);
                $but_code = "";
                for ($i = 0; $i < $num_but; $i++) {
                    $but_code .= "<input type=\"submit\" name=\"" . $but_ar[$i]->name . "\" value=\"" . $but_ar[$i]->value . "\" class=\"" . $but_ar[$i]->class . "\">" . $spacing;
                }
                $but_code = substr($but_code, 0, strlen($but_code) - strlen($spacing));
            }

            if ($this->button_top_break > 0) {
                $brcode = "";
                for ($i = 0; $i < $this->button_top_break; $i++) {
                    $brcode .= "<br>\n";
                }
            } else {
                $brcode = "";
            }

            switch ($this->but_preset) {
                case 2:
                    $retval .= "<tr>
			<td width=\"" . $this->col1_width . "\"><div align=\"" . $this->but_alignment . "\"><span class=\"" . $this->normal_text_class . "\">$brcode" . $but_code . "</span></div></td>
			<td width=\"" . $this->col2_width . "\"><span class=\"" . $this->normal_text_class . "\">&nbsp;</span></td>
			</tr>";
                    break;
                case 3:
                    $retval .= "<tr>
			<td width=\"" . $this->col1_width . "\"><span class=\"" . $this->normal_text_class . "\">&nbsp;</span></td>
			<td width=\"" . $this->col2_width . "\"><div align=\"" . $this->but_alignment . "\"><span class=\"" . $this->normal_text_class . "\">$brcode" . $but_code . "</span></div></td></tr>";
                    break;
                default:
                    $retval .= "<tr><td colspan=\"2\"><div align=\"" . $this->but_alignment . "\"><span class=\"" . $this->normal_text_class . "\">$brcode" . $but_code . "</span></div></td></tr>";
                    break;
            }


        }


        $retval .= "</tbody>\n</table>\n</form>\n";
        return $retval;
    }


    function Print_Form()
    {
        //print_r($this);
        $form = $this->Generate_Form();
        echo "\n\n" . $form;
    }


}

;

class Form_Element
{
    var $type = "text";
    var $name = "name";
    var $value = "value";
    var $class = "class";
    var $keys = "0";
    var $options = array();
    var $max = "255";
    var $width = "30";
    var $height = "1";
    var $heading = "No heading";
    var $heading_class = "";
    var $extra_text = "";
    var $extra_text_class = "";
    var $required = 0;
    var $required_class = "";
    var $col1_align = "right";
    var $col2_align = "left";
    var $col1_valign = "top";
    var $col2_valign = "top";
    var $display_type = "dual";
    var $option_spacing = "2";
    var $option_layout = "1"; //1 - Next to each other, 2 - Below each other
    var $dbh;
    var $year;
    var $month;
    var $day;
    var $show_defailt = 0;
    var $directory;
    var $url;
    var $SetIDS;
    var $tr_id = "";
    #Used for Multiselect dropdown boxes"
    var $multiselect = "No";
    var $enclose_in_div = "";

    // Constructor function
    function __construct($type, $name, $value, $class, $SetIDS = "Yes")
    {
        $this->type = strtolower($type);
        $this->name = $name;
        if (is_array($value)) {
            $this->value = $value;
        } else {
            $this->value = stripslashes($value);
        }
        $this->class = $class;
        $this->SetIDS = $SetIDS;
    }

    function Set_Date($year, $month, $day, $default)
    {
        $this->year = $year;
        $this->month = $month;
        $this->day = $day;

        if (($year == "") & ($month == "") & ($day == "") & ($default > 0)) {
            $d = getdate();
            $this->year = $d['year'];
            $this->month = $d['mon'];
            $this->day = $d['mday'];
            $this->value = $value;
        }


    }

    function Set_Time($hour, $minute, $second, $default)
    {
        $this->hour = $hour;
        $this->minute = $minute;
        $this->second = $second;

        if (($hour == "") & ($minute == "") & ($second == "") & ($default > 0)) {
            $d = getdate();
            $this->hour = $d['hours'];
            $this->minute = $d['minutes'];
            $this->second = $d['seconds'];
            $this->value = $value;
        }


    }


    function Set_Options($options, $keys)
    {
        if (is_array($options)) {
            $this->options = $options;
        } else {
            $this->options = array("$options");
        }
        $this->keys = $keys;
    }

    function Set_Option_Layout($spaces, $layout)
    {
        $this->option_spacing = $spaces;
        $this->option_layout = $layout;
    }


    function Set_Max_Chars($max_chars)
    {
        if ($max_chars > 0) {
            $this->max = $max_chars;
        }

    }

    function Set_Show_Default($value)
    {
        $this->show_default = $value;
    }

    function Set_Dir_Url($dir, $url)
    {
        $this->directory = $dir;
        $this->url = $url;
    }


    function Set_Heading($heading, $class)
    {
        $this->heading = $heading;
        $this->heading_class = $class;
    }

    function Set_Show_ID($id)
    {
        $this->SetIDS = $id;
    }


    function Set_Extra_Text($extra, $class)
    {
        $this->extra_text = $extra;
        $this->extra_text_class = $class;
    }

    function Set_TR_ID($theid)
    {
        $this->tr_id = $theid;
    }

    function Set_Required($set, $class)
    {
        $this->required = $set;
        $this->required_class = $class;
    }

    function Set_Alignment($type, $col1, $col2)
    {
        $this->col1_align = $col1;
        $this->col2_align = $col2;
        $this->display_type = $type;
    }

    function Set_Valignment($col1, $col2)
    {
        $this->col1_valign = $col1;
        $this->col2_valign = $col2;

    }


    function Set_Width($w)
    {
        if ($w > 0) {
            $this->width = $w;
        }

    }

    function Set_Height($h)
    {
        if ($h > 0) {
            $this->height = $h;
        }

    }

    function gen_spacing($num)
    {
        $retval = "";
        for ($i = 0; $i < $num; $i++) {
            $retval .= "&nbsp;";
        }
        return $retval;
    }

    function test_in_array($value, $opt)
    {
        $retval = 0;
        if (is_array($opt)) {
            if (in_array($value, $opt)) {
                $retval = 1;
            }


        } else {

            if ($value == $opt) {
                $retval = 1;
            }


        }

        return $retval;
    }


    function Get_Element()
    {
        $retval = "";

        switch ($this->type) {
            case "hidden":

                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"hidden\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" id=\"" .
                        $this->name
                        . "\">";
                } else {
                    $retval = "<input type=\"hidden\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . ">";
                }
                break;
            case "text":
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"text\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" maxlength=\"" .
                        $this->max
                        . "\" size=\"" .
                        $this->width
                        . "\" class=\"" .
                        $this->class
                        . "\" id=\"" .
                        $this->name
                        . "\">";
                } else {
                    $retval = "<input type=\"text\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" maxlength=\"" .
                        $this->max
                        . "\" size=\"" .
                        $this->width
                        . "\" class=\"" .
                        $this->class
                        . "\">";
                }
                break;
            case "readonly":
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"text\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" maxlength=\"" .
                        $this->max
                        . "\" size=\"" .
                        $this->width
                        . "\" class=\"" .
                        $this->class
                        . "\" id=\"" .
                        $this->name
                        . "\" READONLY>";
                    break;
                } else {
                    $retval = "<input type=\"text\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" maxlength=\"" .
                        $this->max
                        . "\" size=\"" .
                        $this->width
                        . "\" class=\"" .
                        $this->class
                        . "\" READONLY>";
                }
            case "password":
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"password\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" maxlength=\"" .
                        $this->max
                        . "\" size=\"" .
                        $this->width
                        . "\" class=\"" .
                        $this->class
                        . "\" id=\"" .
                        $this->name
                        . "\">";
                } else {
                    $retval = "<input type=\"password\" name=\"" .
                        $this->name
                        . "\" value=\"" .
                        $this->value
                        . "\" maxlength=\"" .
                        $this->max
                        . "\" size=\"" .
                        $this->width
                        . "\" class=\"" .
                        $this->class
                        . "\">";
                }
                break;
            case "textarea":
                if ($this->SetIDS == "Yes") {
                    $retval = "<textarea name=\"" .
                        $this->name
                        . "\" class=\"" .
                        $this->class
                        . "\" rows=\"" .
                        $this->height
                        . "\" cols=\"" .
                        $this->width
                        . "\" id=\"" . $this->name . "\">" .
                        $this->value
                        . "</textarea>";
                } else {
                    $retval = "<textarea name=\"" .
                        $this->name
                        . "\" class=\"" .
                        $this->class
                        . "\" rows=\"" .
                        $this->height
                        . "\" cols=\"" .
                        $this->width
                        . "\">" .
                        $this->value
                        . "</textarea>";
                }
                break;
            case "dropdown":

                //Lets turn the value into an array
                if (!is_array($this->value)) {
                    $this->value = array($this->value);
                }

                $dropdown_name = $this->name;

                if ($this->multiselect == "Yes") {
                    $mselect = "multiple";
                    if (strpos($this->name, "[]") === false) {
                        $dropdown_name = $this->name . "[]";
                    }

                } else {
                    $mselect = "";
                    $dropdown_name = $this->name;
                }

                if ($this->enclose_in_div != "") {
                    $dropdiv_start = "<div id=\"" . $this->enclose_in_div . "\">";
                    $dropdiv_end = "</div>";
                } else {
                    $dropdiv_start = "";
                    $dropdiv_end = "";
                }

                if ($this->SetIDS == "Yes") {
                    $retval = $dropdiv_start . "<select name=\"" . $dropdown_name . "\" id=\"" . $this->name . "\" " . $mselect . " class=\"" . $this->class . "\">" . $dropdiv_end;
                    reset($this->options);
                    //use keys
                    if ($this->keys > 0) {

                        foreach ($this->options as $key => $val) {

                            $val = stripslashes($val);
                            if (count($this->value) < 1) {
                                $this->value = array($key);
                            }

                            //if ($key==$this->value) {
                            if (in_array($key, $this->value)) {
                                $retval .= "<option value=\"$key\" selected>$val</option>\n";
                            } else {
                                $retval .= "<option value=\"$key\">$val</option>\n";
                            }


                        }

                    } else {
                        //dont use keys;
                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if (count($this->value) < 1) {
                                $this->value = array($val);
                            }
                            //if ($val==$this->value) {
                            if (in_array($val, $this->value)) {
                                $retval .= "<option value=\"$val\" selected>$val</option>\n";
                            } else {
                                $retval .= "<option value=\"$val\">$val</option>\n";
                            }


                        }
                    }
                    $retval .= "</select>";
                } else {
                    $retval = $dropdiv_start . "<select name=\"" . $dropdown_name . "\" " . $mselect . " class=\"" . $this->class . "\">" . $dropdiv_end;
                    reset($this->options);

                    if ($this->keys > 0) {
                        //use keys

                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if (count($this->value) < 1) {
                                $this->value = array($key);
                            }

                            if (in_array($key, $this->value)) {

                                $retval .= "<option value=\"$key\" selected>$val</option>\n";
                            } else {
                                $retval .= "<option value=\"$key\">$val</option>\n";
                            }


                        }

                    } else {
                        //dont use keys;
                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if (count($this->value) < 1) {
                                $this->value = array($val);
                            }
                            if (in_array($val, $this->value)) {
                                $retval .= "<option value=\"$val\" selected>$val</option>\n";
                            } else {
                                $retval .= "<option value=\"$val\">$val</option>\n";
                            }

                        }
                    }


                    $retval .= "</select>";
                }
                break;
            case "radio":
                reset($this->options);
                if ($this->SetIDS == "Yes") {
                    //Lets work out the spacing issues;
                    if ($this->option_layout == "2") {
                        $space = "<br>\n";
                    } else {
                        $space = $this->gen_spacing($this->option_spacing);
                    }
                    $retval = "";
                    if ($this->keys > 0) {
                        //use keys
                        $my_count = 1;
                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if ($this->value == "") {
                                $this->value = "$key";
                            }
                            if ($key == $this->value) {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" id=" . $this->name . "_" . $my_count . " value=\"$key\" checked> " . htmlspecialchars($val) . $space;
                            } else {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" id=" . $this->name . "_" . $my_count . " value=\"$key\"> " . htmlspecialchars($val) . $space;
                            }

                            $my_count++;
                        }

                    } else {
                        //dont use keys;
                        $my_count = 1;
                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if ($this->value == "") {
                                $this->value = $val;
                            }
                            if ($val == $this->value) {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" id=" . $this->name . "_" . $my_count . " value=\"$val\" checked> " . htmlspecialchars($val) . $space;
                            } else {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" id=" . $this->name . "_" . $my_count . " value=\"$val\"> " . htmlspecialchars($val) . $space;
                            }

                            $my_count++;
                        }
                    }

                    $retval = substr($retval, 0, strlen($retval) - strlen($space));
                } else {
                    //Lets work out the spacing issues;
                    if ($this->option_layout == "2") {
                        $space = "<br>\n";
                    } else {
                        $space = $this->gen_spacing($this->option_spacing);
                    }
                    $retval = "";
                    if ($this->keys > 0) {
                        //use keys
                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if ($this->value == "") {
                                $this->value = "$key";
                            }
                            if ($key == $this->value) {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" value=\"$key\" checked> " . htmlspecialchars($val) . $space;
                            } else {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" value=\"$key\"> " . htmlspecialchars($val) . $space;
                            }


                        }

                    } else {
                        //dont use keys;
                        foreach ($this->options as $key => $val) {
                            $val = stripslashes($val);
                            if ($this->value == "") {
                                $this->value = $val;
                            }
                            if ($val == $this->value) {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" value=\"$val\" checked> " . htmlspecialchars($val) . $space;
                            } else {
                                $retval .= "<input type=\"radio\" name=\"" . $this->name . "\" value=\"$val\"> " . htmlspecialchars($val) . $space;
                            }


                        }
                    }

                    $retval = substr($retval, 0, strlen($retval) - strlen($space));
                }
                break;
            case "checklist":
                reset($this->options);

                //Lets work out the spacing issues;
                if ($this->option_layout == "2") {
                    $space = "<br>\n";
                } else {
                    $space = $this->gen_spacing($this->option_spacing);
                }
                $retval = "";
                if ($this->keys > 0) {
                    //use keys
                    $count = 1;
                    foreach ($this->options as $key => $val) {
                        $val = stripslashes($val);
                        $key = "$key";
                        if ($this->test_in_array($key, $this->value)) {
                            $retval .= "<input type=\"checkbox\" id=\"" . $this->name . "_" . $key . "\" name=\"" . $this->name . "[]\" value=\"$key\" checked> " . htmlspecialchars($val) . $space;
                        } else {
                            $retval .= "<input type=\"checkbox\" id=\"" . $this->name . "_" . $key . "\"name=\"" . $this->name . "[]\" value=\"$key\"> " . htmlspecialchars($val) . $space;
                        }
                        $count++;

                    }

                } else {
                    //dont use keys;
                    $count = 1;
                    foreach ($this->options as $key => $val) {
                        $val = stripslashes($val);
                        if ($this->test_in_array($val, $this->value)) {
                            $retval .= "<input type=\"checkbox\" id=\"" . $this->name . "_" . $val . "\" name=\"" . $this->name . "[]\" value=\"$val\" checked> " . htmlspecialchars($val) . $space;
                        } else {
                            $retval .= "<input type=\"checkbox\" id=\"" . $this->name . "_" . $val . "\" name=\"" . $this->name . "[]\" value=\"$val\"> " . htmlspecialchars($val) . $space;
                        }
                        $count++;

                    }
                }

                $retval = substr($retval, 0, strlen($retval) - strlen($space));
                break;
            case "button":
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"submit\" name=\"" . $this->name . "\" value=\"" . $this->value . "\" class=\"" . $this->class . "\" id=\"" . $this->name . "\">";
                } else {
                    $retval = "<input type=\"submit\" name=\"" . $this->name . "\" value=\"" . $this->value . "\" class=\"" . $this->class . "\">";
                }
                break;
            case "customtext":
                $retval = "&nbsp;";
                break;
            case "customtext_heading":
                $retval = "&nbsp;";
                break;
            case "date":
                $this->day = $this->leading_zero($this->day);
                $this->month = $this->leading_zero($this->month);
                $day = $this->name . "_day";
                $month = $this->name . "_month";
                $year = $this->name . "_year";
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"text\" name=\"$year\" value=\"" . $this->year . "\" maxlength=\"4\" size=\"4\" class=\"" . $this->class . "\" id=\"$year\">";
                    $retval .= " - <input type=\"text\" name=\"$month\" value=\"" . $this->month . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$month\">";
                    $retval .= " - <input type=\"text\" name=\"$day\" value=\"" . $this->day . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$day\">";
                    $retval .= " (yyyy-mm-dd)";
                } else {
                    $retval = "<input type=\"text\" name=\"$year\" value=\"" . $this->year . "\" maxlength=\"4\" size=\"4\" class=\"" . $this->class . "\">";
                    $retval .= " - <input type=\"text\" name=\"$month\" value=\"" . $this->month . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " - <input type=\"text\" name=\"$day\" value=\"" . $this->day . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " (yyyy-mm-dd)";
                }
                break;
            case "time":
                $this->second = $this->leading_zero($this->second);
                $this->minute = $this->leading_zero($this->minute);
                $this->hour = $this->leading_zero($this->hour);
                $second = $this->name . "_second";
                $minute = $this->name . "_minute";
                $hour = $this->name . "_hour";
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"text\" name=\"$hour\" value=\"" . $this->hour . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$hour\">";
                    $retval .= " : <input type=\"text\" name=\"$minute\" value=\"" . $this->minute . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$minute\">";
                    $retval .= " : <input type=\"text\" name=\"$second\" value=\"" . $this->second . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$second\">";
                    $retval .= " (hh-mm-ss)";
                } else {
                    $retval = "<input type=\"text\" name=\"$hour\" value=\"" . $this->hour . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" >";
                    $retval .= " : <input type=\"text\" name=\"$minute\" value=\"" . $this->minute . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " : <input type=\"text\" name=\"$second\" value=\"" . $this->second . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " (hh-mm-ss)";
                }
                break;
            case "datetime":

                $this->day = $this->leading_zero($this->day);
                $this->month = $this->leading_zero($this->month);
                $day = $this->name . "_day";
                $month = $this->name . "_month";
                $year = $this->name . "_year";
                $this->second = $this->leading_zero($this->second);
                $this->minute = $this->leading_zero($this->minute);
                $this->hour = $this->leading_zero($this->hour);
                $second = $this->name . "_second";
                $minute = $this->name . "_minute";
                $hour = $this->name . "_hour";
                if ($this->SetIDS == "Yes") {
                    $retval = "<input type=\"text\" name=\"$year\" value=\"" . $this->year . "\" maxlength=\"4\" size=\"4\" class=\"" . $this->class . "\" id=\"$year\">";
                    $retval .= " - <input type=\"text\" name=\"$month\" value=\"" . $this->month . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$month\">";
                    $retval .= " - <input type=\"text\" name=\"$day\" value=\"" . $this->day . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$day\">";
                    $retval .= " (yyyy-mm-dd) ";
                    $retval .= "<input type=\"text\" name=\"$hour\" value=\"" . $this->hour . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$hour\">";
                    $retval .= " : <input type=\"text\" name=\"$minute\" value=\"" . $this->minute . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$minute\">";
                    $retval .= " : <input type=\"text\" name=\"$second\" value=\"" . $this->second . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\" id=\"$second\">";
                    $retval .= " (hh-mm-ss)";
                } else {
                    $retval = "<input type=\"text\" name=\"$year\" value=\"" . $this->year . "\" maxlength=\"4\" size=\"4\" class=\"" . $this->class . "\">";
                    $retval .= " - <input type=\"text\" name=\"$month\" value=\"" . $this->month . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " - <input type=\"text\" name=\"$day\" value=\"" . $this->day . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " (yyyy-mm-dd) ";
                    $retval .= "<input type=\"text\" name=\"$hour\" value=\"" . $this->hour . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " : <input type=\"text\" name=\"$minute\" value=\"" . $this->minute . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " : <input type=\"text\" name=\"$second\" value=\"" . $this->second . "\" maxlength=\"2\" size=\"2\" class=\"" . $this->class . "\">";
                    $retval .= " (hh-mm-ss)";

                }
                break;
            case "file":
                if ($this->SetIDS == "Yes") {
                    $retval .= "<input type=\"file\" name=\"" .
                        $this->name
                        . "\" class=\"" .
                        $this->class
                        . "\" id=\"" .
                        $this->name
                        . "\">";
                    $retval .= "<input type=\"hidden\" name=\"" .
                        $this->name
                        . "_cg_old_value\" value=\"" . $this->value . "\" id=\"" .
                        $this->name
                        . "_cg_old_value\">";
                } else {
                    $retval .= "<input type=\"file\" name=\"" .
                        $this->name
                        . "\" class=\"" .
                        $this->class
                        . "\">";
                    $retval .= "<input type=\"hidden\" name=\"" .
                        $this->name
                        . "_cg_old_value\" value=\"" . $this->value . "\" >";
                }
                break;
            case "image":
                if ($this->SetIDS == "Yes") {
                    $retval .= "<input type=\"file\" name=\"" .
                        $this->name
                        . "\" class=\"" .
                        $this->class
                        . "\" id=\"" .
                        $this->name
                        . "\">";
                    $retval .= "<input type=\"hidden\" name=\"" .
                        $this->name
                        . "_cg_old_value\" value=\"" . $this->value . "\" id=\"" .
                        $this->name
                        . "\"_cg_old_value\">";
                } else {
                    $retval .= "<input type=\"file\" name=\"" .
                        $this->name
                        . "\" class=\"" .
                        $this->class
                        . "\" >";
                    $retval .= "<input type=\"hidden\" name=\"" .
                        $this->name
                        . "_cg_old_value\" value=\"" . $this->value . "\">";
                }
                break;
            default:
                $retval = "Unsuported Form Element type (Forms Class error#1:" . $this->type . ")";
                break;
        }

        return $retval;
    }

    function leading_zero($st)
    {
        if (strlen($st) < 2) {
            $st = "0" . $st;
        }
        return $st;
    }

}


?>
