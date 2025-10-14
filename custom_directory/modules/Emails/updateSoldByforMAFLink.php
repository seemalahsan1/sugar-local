<?php

class updateSoldByforMAFLink 
{
    public function updateSoldBy($bean, $event, $arguments)
    {
        global $current_user, $db;
        
        $sql = "SELECT parameter_value FROM cp_configuration_parameters where name='Leads_Save_For_Later_Link'";
	$config_param_result = $db->query($sql);
        $configParam = $db->fetchByAssoc($config_param_result);
	if ($bean->state !== 'Archived' || $config_param_result->num_rows == 0 || $bean->parent_type != 'Leads' 
                || empty($bean->parent_id)) {
            return;
	}

        $parentBean = BeanFactory::getBean('Leads', $bean->parent_id);
        if (strpos($bean->description_html, $configParam['parameter_value'] . $parentBean->reference_no_c) !== false) {
            $parentBean->user_id_c = $current_user->id;
            $parentBean->save();
        }
    }
}
