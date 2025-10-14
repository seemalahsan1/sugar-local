<?php
 // created: 2024-07-08 19:14:07
$dictionary['Opportunity']['fields']['member_code_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['member_code_c']['labelValue']='Member Code';
$dictionary['Opportunity']['fields']['member_code_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.5',
  'searchable' => true,
);
$dictionary['Opportunity']['fields']['member_code_c']['calculated']='true';
$dictionary['Opportunity']['fields']['member_code_c']['formula']='related($opportunities_ll_life_lead_1,"member_code_c")';
$dictionary['Opportunity']['fields']['member_code_c']['enforced']='true';
$dictionary['Opportunity']['fields']['member_code_c']['dependency']='';
$dictionary['Opportunity']['fields']['member_code_c']['required_formula']='';
$dictionary['Opportunity']['fields']['member_code_c']['readonly_formula']='';

 ?>