<?php
 // created: 2018-05-28 12:21:45
$dictionary['Lead']['fields']['max_member_old_age_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['max_member_old_age_c']['labelValue']='Max Member Old Age';
$dictionary['Lead']['fields']['max_member_old_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['max_member_old_age_c']['calculated']='1';
$dictionary['Lead']['fields']['max_member_old_age_c']['formula']='rollupMax($leads_contacts_1,"age_c")';
$dictionary['Lead']['fields']['max_member_old_age_c']['enforced']='1';
$dictionary['Lead']['fields']['max_member_old_age_c']['dependency']='';

 ?>