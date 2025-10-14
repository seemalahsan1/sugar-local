<?php

class CustomMetaDataManagerBase  extends MetaDataManager {
    protected function getConfigs()
    {
        global $sugar_config;
        $configs = parent::getConfigs();
        $configs['inboundEmailLifeLeadSubjectMacro'] = $sugar_config['inbound_email_lifelead_subject_macro'];
        $configs['inboundEmailOpportunitySubjectMacro'] = $sugar_config['inbound_email_opportunity_subject_macro'];

        return $configs;
    }
}

