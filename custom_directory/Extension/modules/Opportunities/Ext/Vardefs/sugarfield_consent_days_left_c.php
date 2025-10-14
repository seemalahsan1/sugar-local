<?php
 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['consent_days_left_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['consent_days_left_c']['labelValue']='Consent days left';
$dictionary['Opportunity']['fields']['consent_days_left_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['consent_days_left_c']['calculated']='true';
$dictionary['Opportunity']['fields']['consent_days_left_c']['formula']='daysUntil($consent_expires_c)';
$dictionary['Opportunity']['fields']['consent_days_left_c']['enforced']='true';
$dictionary['Opportunity']['fields']['consent_days_left_c']['dependency']='';
$dictionary['Opportunity']['fields']['consent_days_left_c']['required_formula']='';
$dictionary['Opportunity']['fields']['consent_days_left_c']['readonly_formula']='';

 ?>