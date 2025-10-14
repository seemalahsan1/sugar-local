<?php
 // created: 2020-03-07 09:45:40
$dictionary['mem_Membership']['fields']['leadname_c']['duplicate_merge_dom_value']=0;
$dictionary['mem_Membership']['fields']['leadname_c']['labelValue']='LeadName';
$dictionary['mem_Membership']['fields']['leadname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['leadname_c']['calculated']='1';
$dictionary['mem_Membership']['fields']['leadname_c']['formula']='related($mem_membership_leads,"full_name")';
$dictionary['mem_Membership']['fields']['leadname_c']['enforced']='1';
$dictionary['mem_Membership']['fields']['leadname_c']['dependency']='';

 ?>