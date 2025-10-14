<?php

class UpdateSoldByInLead 
{
    public function updateSoldBy($bean, $event, $arguments)
    {
        global $current_user, $db;
        
        $sql = "select description from cp_configuration_parameters where name='Sold_By_Update_Email_Params'";
	$config_param_result = $db->query($sql);
	if ($bean->state !== 'Archived' || $config_param_result->num_rows == 0 || $bean->parent_type != 'Leads' || empty($bean->parent_id)) {
            return;
	}
        $configParam = $db->fetchByAssoc($config_param_result);
        $configParam = json_decode($configParam['description'], true);

        $parentBean = BeanFactory::getBean('Leads', $bean->parent_id);
        if ($bean->name == $configParam['email_subject'] && $parentBean->lead_source == 'LEC Upload') {
            $isInfoEmail = false;
            $toAddres = $bean->to->getBeans();
            foreach ($toAddres as $addr) {
                $query = 'SELECT email_address FROM email_addresses WHERE id = ' 
                        . $db->quoted($addr->email_address_id) . ' AND deleted = 0';
                $r = $db->query($query, true);
                $a = $db->fetchByAssoc($r);
                if ($a['email_address'] == $configParam['email_recipient_address']) {
                    $isInfoEmail = true;
                }
            }
            if ($isInfoEmail) {
                $parentBean->user_id_c = $current_user->id;
                $parentBean->save();
            }
        }
    }
}