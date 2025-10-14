<?php
	if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
    Class Email_Bean_Relation{
        static $already_ran = false;
        static $already_ran_for_id = 0;

        function do_email_bean_relation(&$bean, $event, $argument){
            $GLOBALS['log']->fatal('In Email logic Hook');
            global $db;
            if(self::$already_ran == true && self::$already_ran_for_id == $bean->id)
            {
                $GLOBALS['log']->fatal('Already run');
                return true;
            }
            self::$already_ran = true;
            self::$already_ran_for_id = $bean->id;
			
			
			$GLOBALS['log']->fatal('In Email logic Hooks, getting arguments ' .  json_encode($argument));
			//$GLOBALS['log']->fatal('In Email logic Hooks, getting events ' .  json_encode($event));
			$GLOBALS['log']->fatal('In Email logic Hooks, getting bean, parentid ' .  $bean->parent_id . ", parent module" . $bean->parent_type . ", status " . $bean->status . ", type" . $bean->type );
			 
			//if($bean->status=="archived" && $bean->type=="archived" && $bean->parent_type=="CM_Plan")
			
			if($bean->status=="archived" && $bean->type=="archived" && !$argument['isUpdate'])
			{
								
				$sql="select count(*) as total from emails_beans where email_id='" . $bean->id ."' and bean_id='" . $bean->parent_id ."' and bean_module='" . $bean->parent_type . "' and deleted=0";

				
				$result=$GLOBALS['db']->query($sql);
				
				$row=$result->fetch_assoc();
				if($row)
				{
					if($row['total']==0)
					{
						$GLOBALS['log']->fatal("In total is 0");
						$sql="insert into emails_beans(id,email_id,bean_id,bean_module,date_modified,deleted) values(uuid(),'" . $bean->id . "', '" . $bean->parent_id . "','". $bean->parent_type . "', utc_timestamp(),0)";
							
						$result=$GLOBALS['db']->query($sql);
						
					}
					else
					{
						$GLOBALS['log']->fatal("If total is not 0");
					}
				}
				else
				{
					$GLOBALS['log']->fatal("In Row Else");
				}
			} 
        }
		
		
	

    }




