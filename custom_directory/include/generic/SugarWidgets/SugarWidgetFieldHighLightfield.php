<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

require_once 'include/generic/SugarWidgets/SugarWidgetFieldenum.php';

/**
 * @author Emil Kilhage <emil.kilhage@addoptify.com>
 */
class SugarWidgetFieldHighLightfield extends SugarWidgetFieldEnum
{
	
	 function queryFilterone_of($layout_def) {
		$arr = array ();
		foreach ($layout_def['input_name0'] as $value)
        {
            $arr[] = $this->reporter->db->quoted($value);
		}
		$str = implode(",", $arr);
		return $this->_get_column_select($layout_def)." IN (".$str.")\n";
	}

	 function queryFilternot_one_of($layout_def) {
		$arr = array ();
		foreach ($layout_def['input_name0'] as $value)
        {
            $arr[] = $this->reporter->db->quoted($value);
		}
		$str = implode(",", $arr);
		return $this->_get_column_select($layout_def)." NOT IN (".$str.")\n";
	}
	 function queryFilterequals($layout_def) {
        $input_name0 = $this->getInputValue($layout_def);
		return $this->_get_column_select($layout_def)." = ".$this->reporter->db->quoted($input_name0)."\n";
	}
	
	
	 function queryFilteris($layout_def) {
        $input_name0 = $this->getInputValue($layout_def);
		return $this->_get_column_select($layout_def)." = ".$this->reporter->db->quoted($input_name0)."\n";
	}

	 function queryFilteris_not($layout_def) {
        $input_name0 = $this->reporter->db->quoted($this->getInputValue($layout_def));
        $field_name = $this->_get_column_select($layout_def);
        return "{$field_name} <> {$input_name0} OR ({$field_name} IS NULL AND {$input_name0} IS NOT NULL)";
	}
	  function queryFilterEmpty($layout_def)
    {
        $column = $this->_get_column_select($layout_def);
        return "(coalesce(" . $this->reporter->db->convert($column, "length") . ",0) = 0 OR $column = '^^')";
    }

     function queryFilterNot_Empty($layout_def)
    {
        $column = $this->_get_column_select($layout_def);
        return "(coalesce(" . $this->reporter->db->convert($column, "length") . ",0) > 0 AND $column != '^^' )\n";
    }
  
    function displayList($layout_def)
    {
        return parent::displayListPlain($layout_def);
    }


}
