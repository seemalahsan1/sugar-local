<?php
 // created: 2024-03-21 18:20:22
$dictionary['Opportunity']['fields']['ll_first_name_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['ll_first_name_c']['labelValue']='Life Lead First Name';
$dictionary['Opportunity']['fields']['ll_first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ll_first_name_c']['calculated']='true';
$dictionary['Opportunity']['fields']['ll_first_name_c']['formula']='related($opportunities_life_contacts_1,"first_name")';
$dictionary['Opportunity']['fields']['ll_first_name_c']['enforced']='true';
$dictionary['Opportunity']['fields']['ll_first_name_c']['dependency']='';
$dictionary['Opportunity']['fields']['ll_first_name_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ll_first_name_c']['readonly_formula']='';

 ?>