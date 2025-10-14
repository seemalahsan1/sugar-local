<?php
 // created: 2017-09-05 21:07:24
$dictionary['mem_Membership']['fields']['name']['len']='255';
$dictionary['mem_Membership']['fields']['name']['audited']=false;
$dictionary['mem_Membership']['fields']['name']['massupdate']=false;
$dictionary['mem_Membership']['fields']['name']['importable']='false';
$dictionary['mem_Membership']['fields']['name']['duplicate_merge']='disabled';
$dictionary['mem_Membership']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['mem_Membership']['fields']['name']['merge_filter']='disabled';
$dictionary['mem_Membership']['fields']['name']['unified_search']=false;
$dictionary['mem_Membership']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['mem_Membership']['fields']['name']['calculated']='true';
$dictionary['mem_Membership']['fields']['name']['formula']='concat($membership_id,"- ",$leadname_c)';
$dictionary['mem_Membership']['fields']['name']['enforced']=true;

 ?>