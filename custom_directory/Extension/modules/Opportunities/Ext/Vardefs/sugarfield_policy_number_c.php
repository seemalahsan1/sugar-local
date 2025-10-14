<?php
 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['policy_number_c']['labelValue']='Policy Number';
$dictionary['Opportunity']['fields']['policy_number_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.5',
  'searchable' => true,
);
$dictionary['Opportunity']['fields']['policy_number_c']['enforced']='';
$dictionary['Opportunity']['fields']['policy_number_c']['dependency']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['policy_number_c']['required_formula']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['policy_number_c']['readonly_formula']='';

 ?>