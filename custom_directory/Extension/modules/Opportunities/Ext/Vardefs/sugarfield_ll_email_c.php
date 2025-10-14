<?php
 // created: 2024-07-08 18:34:42
$dictionary['Opportunity']['fields']['ll_email_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['ll_email_c']['labelValue']='Email Address';
$dictionary['Opportunity']['fields']['ll_email_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.5',
  'searchable' => true,
);
$dictionary['Opportunity']['fields']['ll_email_c']['calculated']='1';
$dictionary['Opportunity']['fields']['ll_email_c']['formula']='related($opportunities_life_contacts_1,"email")';
$dictionary['Opportunity']['fields']['ll_email_c']['enforced']='1';
$dictionary['Opportunity']['fields']['ll_email_c']['dependency']='';
$dictionary['Opportunity']['fields']['ll_email_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ll_email_c']['readonly_formula']='';

 ?>