<?php

// $dictionary['LL_Life_Lead']['activity_enabled']=true;

$dictionary['Activity']['fields']['ll_life_lead'] = array(
    'name' => 'll_life_lead',
    'type' => 'link',
    'relationship' => 'll_life_lead_activities',
    'vname' => 'LBL_LL_LIFE_LEAD_ACTIVITIES',
    'module' => 'Activities',
    'bean_name' => 'Activity',
    'source' => 'non-db',
);

