<?php

    if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

    class ProcessLeadRecord {
        function processLeadRecord($bean, $event, $arguments) {

			$GLOBALS['log']->fatal('processLeadRecord()'. $bean->id);

            $nameParts = [];
            if(!empty(trim($bean->first_name))){
                $nameParts[] = $bean->first_name;
            }
            if(!empty(trim($bean->middle_name_c))){
                $nameParts[] = $bean->middle_name_c;
            }
            if(!empty(trim($bean->last_name))){
                $nameParts[] = $bean->last_name;
            }
            $fullName = implode(' ', $nameParts);
			// $GLOBALS['log']->fatal('processLeadRecord() each field == '. $bean->first_name .' == '. $bean->middle_name_c .' == '. $bean->last_name);

            $bean->name = $fullName;
            $bean->full_name = $fullName;

			// $GLOBALS['log']->fatal('processLeadRecord() == '. $fullName);
			// $GLOBALS['log']->fatal('processLeadRecord() all of it == '. $bean->name .' == '. $bean->full_name);
        }
    }

?>