<?php
 // created: 2024-07-08 19:10:53
$dictionary['Opportunity']['fields']['life_lead_source_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['life_lead_source_c']['labelValue']='Life Lead Source';
$dictionary['Opportunity']['fields']['life_lead_source_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_lead_source_c']['calculated']='true';
$dictionary['Opportunity']['fields']['life_lead_source_c']['formula']='related($opportunities_ll_life_lead_1,"lead_source_c")';
$dictionary['Opportunity']['fields']['life_lead_source_c']['enforced']='true';
$dictionary['Opportunity']['fields']['life_lead_source_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_lead_source_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_lead_source_c']['readonly_formula']='';

 ?>