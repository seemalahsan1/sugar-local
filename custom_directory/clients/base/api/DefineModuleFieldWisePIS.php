<?php

class DefineModuleFieldWisePIS extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            'DefineModuleFieldWisePIS' => array(
                'reqType' => 'GET',
                'path' => array('definemoulefieldwisepis'), //,'?' ,'?'),
                //'pathVars' => array('','module' , 'dictionary_name'),
                'method' => 'getmoulefieldwisepis',
                'shortHelp' => 'Retrieves field wise Personal information and search index',
                'longHelp' => '',
            ),           
        );
    }

    function getmoulefieldwisepis($api, $args)
    {
        $response = array();
        
		$module_name=$args['module'];
		$dictionary_name = $args['dictionary_name'];
		
		$fields_tobe_made_searchable=$args['search_fields'];
		$fields_tobe_made_personal=$args['personal_fields'];
		
		if(!empty($fields_tobe_made_searchable))
		{
			$fields_tobe_made_searchable = explode("," , $fields_tobe_made_searchable);
		}
		if(!empty($fields_tobe_made_personal))
		{
			$fields_tobe_made_personal = explode("," , $fields_tobe_made_personal);
		}
		
		///$GLOBALS['log']->fatal("searchabele" . print_r($fields_tobe_made_searchable, true) . " and personal are " .  print_r($fields_tobe_made_personal, true));
		
		//return true;
		
		//$GLOBALS['log']->fatal("define PIS for module " . $module_name . " and dictionary name " . $dictionary_name);
		
		$module_bean = BeanFactory::GetBean($module_name);
		
		//$GLOBALS['log']->fatal("start of API Arg  "  . print_r($module_bean->field_defs, true));
		//return true;
		//$GLOBALS['log']->fatal(print_r($module_bean->field_defs, true));
		
		
		$searchable_type = array("name" , "varchar" , "text", "phone" , "url" , "fullname" ,"email");
		
		$not_be_considered_type = array("id" , "assigned_user_name" ,"relate", "bool" , "link"  , "image", "tag" , "collection" , "locked_fields", "team_list" , "currency_id");
		$not_to_be_considered_field = array("base_rate" , "email1", "email2" , "email_addresses_non_primary", "email_and_name1","alt_address_street_2" , "alt_address_street_3" , "primary_address_street_2" , "primary_address_street_3");
		
		
		
		
		$all_types ="";
		$custom_fields="";
		$final_field_list="";
		
		$custom_field_list=array();
		$stock_field_list=array();
		foreach($module_bean->field_defs as $key => $value)
		{
			$temp_searchable_flag=0;
			$temp_current_search_status=0;
			$temp_current_pii_status=0;
			if(in_array($key,$not_to_be_considered_field))
			{
				continue;
			}
			if(!isset($value["type"]) || in_array($value["type"],$not_be_considered_type ))
			{
				continue;
			}
			
			if(in_array( $value["type"], $searchable_type))
			{
				$temp_searchable_flag=1;
			}
			if(isset($value["full_text_search"]["enabled"]) && $value["full_text_search"]["enabled"])
			{
				$temp_current_search_status=1;
			}
			if(isset($value["pii"]) && $value["pii"])
			{
				$temp_current_pii_status=1;
			}
			
			
			if(isset($value['source']) && $value['source'] =="custom_fields")
			{
				
				$custom_field_list[]= array( "field" => $key , "searchable" => $temp_searchable_flag, "current_search_status" => $temp_current_search_status, "current_pii_status" => $temp_current_pii_status );
			}
			else
			{
				$stock_field_list[]=array( "field" => $key , "searchable" => $temp_searchable_flag, "current_search_status" => $temp_current_search_status, "current_pii_status" => $temp_current_pii_status);
			}
			//$GLOBALS['log']->fatal($value["type"] );
			$all_types = $all_types . $value["type"] . "\n";
			$final_field_list = $final_field_list . $key . "\n";
		}
		
		//$GLOBALS['log']->fatal("Stock Field Array " . print_r($stock_field_list, true));
		//$GLOBALS['log']->fatal("Custom Field Array " . print_r($custom_field_list, true));
		//$GLOBALS['log']->fatal("personal field list:" . print_r($fields_tobe_made_personal, true));
		//return true;
		
		$response=array();
		
		
		$response['personal_vardef']= self::get_prepared_vardef_for_personal($module_name, $dictionary_name,$stock_field_list,$custom_field_list,$fields_tobe_made_personal);
		$response['searchable_vardef']=self::get_prepared_vardef_for_search($module_name, $dictionary_name, $stock_field_list,$custom_field_list,$fields_tobe_made_searchable);
		
		
		
		
		
		
        return $response;
    }
	
	function get_prepared_vardef_for_personal($module_name, $dictionary_name, $stock_field_list,$custom_field_list,$fields_tobe_made_personal)
	{
		$response=array( "msg" => "", "vardef_conent_to_make_personal" => "", "vardef_conent_not_to_make_personal" => "" , "sql_content" => "");
		if(count($fields_tobe_made_personal)==0)
		{
			$response["msg"]="no input field given to made personal.\n";
		}
		if(count($stock_field_list)==0)
		{
			$response["msg"]= $response["msg"] . "no stock field to operate for personbal information";
		}
		if(count($custom_field_list)==0)
		{
			$response["msg"]= $response["msg"] . "no custom field to operate for personbal information";
		}
		foreach($stock_field_list as $stock_field)
		{
			$attr = $stock_field["field"];
			
			if(in_array($attr, $fields_tobe_made_personal))
			{
				
			   if(!$stock_field["current_pii_status"])
			   {				   
					$response["vardef_conent_to_make_personal"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'audited\']=true;' . PHP_EOL;
					$response["vardef_conent_to_make_personal"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'pii\']=true;'  . PHP_EOL;
			   }
				
			}
			else
			{
				if($stock_field["current_pii_status"])
				{
					$response["vardef_conent_not_to_make_personal"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'pii\']=false;'  . PHP_EOL;
				}
			}
		}
		
		foreach($custom_field_list as $custom_field)
		{
			$attr = $custom_field["field"];
			if(in_array($attr, $fields_tobe_made_personal))
			{
				if(!$custom_field["current_pii_status"])
				{				
					$response["vardef_conent_to_make_personal"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'audited\']=true;' . PHP_EOL;
					$response["vardef_conent_to_make_personal"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'pii\']=true;' . PHP_EOL;
					$response["sql_content"] .="update fields_meta_data set audited=1 where custom_module='$module_name' and name='$attr'; \n";
				}
			}
			else
			{
				
				if($custom_field["current_pii_status"])
				{
					$response["vardef_conent_not_to_make_personal"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'pii\']=false;' . PHP_EOL;
				}
			}
		}
		
		
		
		
		$path="custom/clients/base/api/";
		$start="<?php" . PHP_EOL;
		$end = "?>" . PHP_EOL;
		file_put_contents( $path . $module_name. "_make_personal_info_enable.php" , $start . $response["vardef_conent_to_make_personal"] .$end );
		file_put_contents( $path . $module_name. "_make_personal_info_disable.php" , $start . $response["vardef_conent_not_to_make_personal"] .$end );
		if(!empty($response["sql_content"]))
		{
			file_put_contents( $path . $module_name. "_make_personal_info_enable_sql.php" , $start . $response["sql_content"] . $end );
		}
		return $response;
		
	}
	
	
	
	function get_prepared_vardef_for_search($module_name, $dictionary_name, $stock_field_list,$custom_field_list,$fields_tobe_made_searchable)
	{
		$response=array( "msg" => "", "vardef_conent_to_make_searchable" => "", "vardef_conent_not_to_make_searchable" => "");
		if(count($fields_tobe_made_searchable)==0)
		{
			$response["msg"]="no input field given to made searchable.\n";
		}
		if(count($stock_field_list)==0)
		{
			$response["msg"]= $response["msg"] . "no stock field to operate for search";
		}
		if(count($custom_field_list)==0)
		{
			$response["msg"]= $response["msg"] . "no custom field to operate for search";
		}
		$total_field_list=array_merge($stock_field_list , $custom_field_list);
		
		foreach($total_field_list as $stock_field)
		{
			$attr = $stock_field["field"];
			if($stock_field["searchable"])
			{
				if(in_array($attr, $fields_tobe_made_searchable))
				{
					if(!$stock_field["current_search_status"])
					{						
						$response["vardef_conent_to_make_searchable"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'full_text_search\']=array(\'enabled\' => true, \'boost\' => \'1\', \'searchable\' => true,);' . PHP_EOL;
					}
					
				}
				else
				{
					if($stock_field["current_search_status"])
					{
						$response["vardef_conent_not_to_make_searchable"] .=  '$dictionary[\'' . $dictionary_name . '\'][\'fields\'][\'' . $attr . '\'][\'full_text_search\']=array(\'enabled\' => \'0\',\'boost\' => \'1\',\'searchable\' => false,);'  . PHP_EOL;
					}
				}
			}
		}
		
		
		
		$path="custom/clients/base/api/";
		$start="<?php" . PHP_EOL;
		$end = "?>" . PHP_EOL;
		
		file_put_contents( $path . $module_name. "_make_global_search_enable.php" , $start . $response["vardef_conent_to_make_searchable"]  . $end);
		file_put_contents( $path . $module_name. "_make_global_search_disable.php" , $start . $response["vardef_conent_not_to_make_searchable"]  . $end);
		
		
		return $response;
		
	}
	
	
	
}