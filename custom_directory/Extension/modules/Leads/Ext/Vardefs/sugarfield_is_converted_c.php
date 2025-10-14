<?php
 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['is_converted_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['is_converted_c']['labelValue']='Is Converted';
$dictionary['Lead']['fields']['is_converted_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['is_converted_c']['calculated']='true';
$dictionary['Lead']['fields']['is_converted_c']['formula']='ifElse($membership_converted_c,"Already Converted to Membership","")';
$dictionary['Lead']['fields']['is_converted_c']['enforced']='true';
$dictionary['Lead']['fields']['is_converted_c']['dependency']='';

 ?>