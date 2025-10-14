<?php
 // created: 2019-03-07 18:42:14
$dictionary['Lead']['fields']['allowed_no_of_members_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['allowed_no_of_members_c']['labelValue']='Allowed No of Members';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['allowed_no_of_members_c']['calculated']='true';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['formula']='getDropdownValue("member_class_wise_count_list",$membership_class_c)';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['enforced']='true';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['dependency']='';

 ?>