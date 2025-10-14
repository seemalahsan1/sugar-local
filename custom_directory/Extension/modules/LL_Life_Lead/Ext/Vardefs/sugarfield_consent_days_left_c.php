<?php
 // created: 2024-02-06 10:03:03
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['duplicate_merge_dom_value']=0;
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['labelValue']='Consent days left';
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['calculated']='true';
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['formula']='daysUntil($consent_expires_c)';
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['enforced']='true';
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['dependency']='';
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['required_formula']='';
$dictionary['LL_Life_Lead']['fields']['consent_days_left_c']['readonly_formula']='';

 ?>