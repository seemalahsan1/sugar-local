<?php

class EmailParentLink 
{    
    public function linkEmailToParent($bean, $event, $arguments)
    {
        if ((is_array($bean->fetched_row) && isset($bean->fetched_row['state']) &&
                $bean->fetched_row['state'] === 'Archived') || $bean->state !== 'Archived') {
            return;
        }
        $this->handleCustomAssignment($bean, 'Opportunities', 'opportunity_number', 'inbound_email_opportunity_subject_macro');
        $this->handleCustomAssignment($bean, 'LL_Life_Lead', 'life_lead_number','inbound_email_lifelead_subject_macro');
        return true;
    }
    
    protected function handleCustomAssignment(&$bean, $moduleName, $fieldName, $configVar)
    {
        $moduleBean = BeanFactory::newBean($moduleName);
        $subject = $bean->name ?? '';
        if (!$modId = $this->getIdFromNumber($subject, $configVar, $moduleBean->table_name, $fieldName)) {
            return false;
        }
        $moduleBean->retrieve($modId);

        if (empty($moduleBean->id)) {
            return false;
        }

        $bean->parent_type = $moduleName;
        $bean->parent_id = $modId;

        global $db;
        $avant_primary_team_id = '';
        $avant_primary_team = '';
        $avant_primary_team = $db->getOne("SELECT parameter_value FROM cp_configuration_parameters where name = 'Avant Default Team'");
        if (!empty($avant_primary_team)) {
            $avant_primary_team_id = $db->getOne("select id from teams where lower(name) = lower('" . $avant_primary_team . "')");
        }
        if (
            empty($bean->assigned_user_id) ||
            (!empty($avant_primary_team_id) && $bean->team_id == $avant_primary_team_id && strpos(strtolower($bean->assigned_user_name), 'assigned') < 0)
        ) {
            $bean->assigned_user_id = $moduleBean->assigned_user_id;
        }
    }
    
    protected function getIdFromNumber($emailName, $configVar, $tablename, $fieldName): ?string
    {
        global $db;
        $exMacro = explode('%1', $this->getCustomEmailSubjectMacro($configVar));
        $open = $exMacro[0];
        $close = $exMacro[1];

        if ($sub = stristr($emailName, $open)) { // eliminate everything up to the beginning of the macro and return the rest
            // $sub is [CASE:XX] xxxxxxxxxxxxxxxxxxxxxx
            $sub2 = str_replace($open, '', $sub);
            // $sub2 is XX] xxxxxxxxxxxxxx
            $sub3 = substr($sub2, 0, strpos($sub2, $close));
            if (ltrim($sub3)) {
                $query = 'SELECT id FROM ' . $tablename . ' WHERE ' . $fieldName . ' = '
                    . $db->quoted($sub3) . ' AND deleted = 0';
                $r = $db->query($query, true);
                $a = $db->fetchByAssoc($r);
                if (!empty($a['id'])) {
                    return $a['id'];
                }
            }
        }
        return null;
    }
    
    function getCustomEmailSubjectMacro($configVariable)
    {
        global $sugar_config;
        return (isset($sugar_config[$configVariable]) && !empty($sugar_config[$configVariable])) ?
            $sugar_config[$configVariable] : '';
    }
}
