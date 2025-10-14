<?php
 // created: 2018-08-29 15:19:35
$dictionary['Call']['fields']['name']['audited']=false;
$dictionary['Call']['fields']['name']['massupdate']=false;
$dictionary['Call']['fields']['name']['comments']='Brief description of the call';
$dictionary['Call']['fields']['name']['importable']='false';
$dictionary['Call']['fields']['name']['duplicate_merge']='disabled';
$dictionary['Call']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['name']['merge_filter']='disabled';
$dictionary['Call']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.41',
  'searchable' => true,
);
$dictionary['Call']['fields']['name']['calculated']='1';
$dictionary['Call']['fields']['name']['formula']='concat("Follow up ","#",toString(timestamp(now())))';
$dictionary['Call']['fields']['name']['enforced']=true;

 ?>