<?php

   if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

   class Update_lead_marketo
   {
		static $already_ran = false;
		static $already_ran_for_id = 0;
		function do_Update_lead_marketo($bean, $event, $arguments)
		{
			if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) {
				$GLOBALS['log']->fatal('Update_lead_marketo');
				return true;
			}
	
			self::$already_ran = true;
			self::$already_ran_for_id = $bean->id;
			$GLOBALS['log']->fatal('Marketo :'.$bean->mkto_sync);
			
			//store as a new bean property
	//		$bean->stored_fetched_row_c = $bean->fetched_row;
			if(empty($bean->fetched_row)) { // new record
				
				if(empty($bean->mkto_sync) || $bean->mkto_sync ==false){
					if(!empty($bean->email)){
						$bean->mkto_sync =true;
					}
					
					
				}
				//$GLOBALS['log']->fatal('Sara Bean New Bean ==='.$bean->name);	
			}
			/*else{
				if(empty($bean->mkto_sync) || $bean->mkto_sync ==false){
					if(!empty($bean->email) && ($bean->status =='New' || $bean->status =='Assigned' )){
						$bean->mkto_sync =true;
					}
					
					
				}
			}*/
			
		}
   }

?>