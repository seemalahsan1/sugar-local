<?php
 // created: 2021-08-06 16:44:13
$dictionary['Lead']['fields']['member_receive_info_list_c']['labelValue']='Information On';
$dictionary['Lead']['fields']['member_receive_info_list_c']['dependency']='and(isInList($elidgability_c,createList("1. Medical Practitioner")),
	equal($avant_member_c,"NonAv"),
	equal($become_member_receive_info_c,"Yes"))';
$dictionary['Lead']['fields']['member_receive_info_list_c']['required_formula']='';
$dictionary['Lead']['fields']['member_receive_info_list_c']['readonly_formula']='';
$dictionary['Lead']['fields']['member_receive_info_list_c']['visibility_grid']='';

 ?>