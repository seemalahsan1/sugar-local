<?php
 // created: 2025-09-24 18:51:56
$dictionary['Lead']['fields']['ineligibility_reason_c']['labelValue']='Ineligibility Reason old ';
$dictionary['Lead']['fields']['ineligibility_reason_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['ineligibility_reason_c']['enforced']='false';
$dictionary['Lead']['fields']['ineligibility_reason_c']['dependency']='equal($status,"NotEligible")';
$dictionary['Lead']['fields']['ineligibility_reason_c']['required_formula']='';
$dictionary['Lead']['fields']['ineligibility_reason_c']['readonly_formula']='';

 ?>