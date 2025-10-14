<?php
 // created: 2021-08-13 17:08:27
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['labelValue']='Avant Membership ID (Spouse)';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['enforced']='';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['dependency']='and(isInList($membership_class_c,createList("Cpl","Fam","FamX")),
equal($is_partner_avant_member_c,"Yes"))';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['required_formula']='';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['readonly_formula']='';

 ?>