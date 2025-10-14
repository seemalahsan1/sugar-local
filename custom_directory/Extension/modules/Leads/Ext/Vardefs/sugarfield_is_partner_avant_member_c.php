<?php
 // created: 2025-05-07 07:26:10
$dictionary['Lead']['fields']['is_partner_avant_member_c']['labelValue']='is your partner a member of our parent company Avant for your medical indemnity insurance?';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['dependency']='and(
isInList($elidgability_c,createList("1. Medical Practitioner","2. Health Practitioner")),
isInList($membership_class_c,createList("Cpl","Fam","FamX"))
)';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['required_formula']='';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['readonly_formula']='';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['visibility_grid']=array (
);

 ?>