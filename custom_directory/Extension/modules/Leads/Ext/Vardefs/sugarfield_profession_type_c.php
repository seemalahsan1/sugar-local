<?php
 // created: 2025-09-24 19:07:04
$dictionary['Lead']['fields']['profession_type_c']['labelValue']='Profession Type';
$dictionary['Lead']['fields']['profession_type_c']['enforced']='';
$dictionary['Lead']['fields']['profession_type_c']['dependency']='and(
equal($status,"NotEligible"),
equal($ineligibility_reason_new_c,"Not Eligible Profession")
)';
$dictionary['Lead']['fields']['profession_type_c']['required_formula']='';
$dictionary['Lead']['fields']['profession_type_c']['readonly_formula']='';
$dictionary['Lead']['fields']['profession_type_c']['visibility_grid']=array (
);

 ?>