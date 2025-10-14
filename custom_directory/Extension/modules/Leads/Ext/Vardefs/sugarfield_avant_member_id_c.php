<?php
 // created: 2023-04-11 15:27:09
$dictionary['Lead']['fields']['avant_member_id_c']['labelValue']='Avant Membership ID';
$dictionary['Lead']['fields']['avant_member_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['avant_member_id_c']['enforced']='';
$dictionary['Lead']['fields']['avant_member_id_c']['dependency']='or(equal($avant_member_c,"AvMem"),equal($brand_select_c,"YDR2"),equal($brand_select_c,"LEC"))';
$dictionary['Lead']['fields']['avant_member_id_c']['required_formula']='';
$dictionary['Lead']['fields']['avant_member_id_c']['readonly_formula']='';

 ?>