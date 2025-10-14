<?php
 // created: 2021-08-13 17:06:58
$dictionary['Lead']['fields']['become_partner_receive_info_c']['labelValue']='Would you like to receive information on becoming an Avant member (for Partner)?';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['dependency']='and(isInList($membership_class_c,createList("Cpl","Fam","FamX")),
equal($is_partner_avant_member_c,"No"))';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['required_formula']='';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['readonly_formula']='';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['visibility_grid']='';

 ?>