<?php
 // created: 2024-02-27 18:28:15
$dictionary['Lead']['fields']['medicarecardnumber_c']['labelValue']='Medicare Card Number';
$dictionary['Lead']['fields']['medicarecardnumber_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicarecardnumber_c']['formula']='equal($is_rebate_applicant_c,"yes")';
$dictionary['Lead']['fields']['medicarecardnumber_c']['enforced']='false';
$dictionary['Lead']['fields']['medicarecardnumber_c']['required_formula']='equal($is_rebate_applicant_c,"yes")';
$dictionary['Lead']['fields']['medicarecardnumber_c']['readonly_formula']='';

 ?>