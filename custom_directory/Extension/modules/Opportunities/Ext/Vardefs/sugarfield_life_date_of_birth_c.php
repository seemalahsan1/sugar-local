<?php
 // created: 2024-06-03 18:23:11
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['labelValue']='Date of Birth';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['calculated']='true';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['formula']='related($opportunities_ll_life_lead_1,"life_date_of_birth_c")';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['enforced']='true';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['pii']='1';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['readonly_formula']='';

 ?>