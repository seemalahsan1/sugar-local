<?php
 // created: 2021-08-06 16:44:48
$dictionary['Lead']['fields']['partner_receive_info_list_c']['labelValue']='Information On (for Partner)';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['dependency']='and(isInList($membership_class_c,createList("Cpl","Fam","FamX")),
equal($is_partner_avant_member_c,"No"),
equal($become_partner_receive_info_c,"Yes")
)';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['required_formula']='';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['readonly_formula']='';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['visibility_grid']='';

 ?>