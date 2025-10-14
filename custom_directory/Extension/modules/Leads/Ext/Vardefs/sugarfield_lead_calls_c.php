<?php
 // created: 2019-09-12 09:49:19
$dictionary['Lead']['fields']['lead_calls_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['lead_calls_c']['labelValue']='Lead Calls';
$dictionary['Lead']['fields']['lead_calls_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['lead_calls_c']['calculated']='1';
$dictionary['Lead']['fields']['lead_calls_c']['formula']='countConditional($calls_parent,"status",createList(
"Busy",
"Held",
"Left Message",
"Left Voicemail",
"No Answer",
"Planned",
"Fail",
"Restrictions"
)
)';
$dictionary['Lead']['fields']['lead_calls_c']['enforced']='1';
$dictionary['Lead']['fields']['lead_calls_c']['dependency']='';

 ?>