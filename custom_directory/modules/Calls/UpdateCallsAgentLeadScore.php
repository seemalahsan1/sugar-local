<?php

class UpdateCallsAgentLeadScore 
{
    public function updateCallsAgentLeadScoreFunc($bean, $event, $arguments)
    {
        $bean->error_module_name = 'Calls';

        // Check if the error checkbox is checked
        if ($bean->call_error && (!isset($bean->fetched_row['call_error']) || !$bean->fetched_row['call_error'])) {
            // If 'error' is checked now and was not checked before, update error_date
            $bean->error_date = date('Y-m-d H:i:s');
        }
        if ($bean->parent_type != 'Leads' || empty($bean->parent_id)) {
                return;
    	}
        $parentBean = BeanFactory::getBean('Leads', $bean->parent_id);
        $bean->agent_lead_score_c = $parentBean->agent_lead_score_c;
        $parentBean->save();
    }
}