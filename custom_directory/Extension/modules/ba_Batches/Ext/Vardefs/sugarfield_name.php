<?php
 // created: 2019-05-07 10:53:21
$dictionary['ba_Batches']['fields']['name']['len']='255';
$dictionary['ba_Batches']['fields']['name']['audited']=false;
$dictionary['ba_Batches']['fields']['name']['massupdate']=false;
$dictionary['ba_Batches']['fields']['name']['importable']='false';
$dictionary['ba_Batches']['fields']['name']['duplicate_merge']='disabled';
$dictionary['ba_Batches']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['ba_Batches']['fields']['name']['merge_filter']='disabled';
$dictionary['ba_Batches']['fields']['name']['unified_search']=false;
$dictionary['ba_Batches']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['ba_Batches']['fields']['name']['calculated']='true';
$dictionary['ba_Batches']['fields']['name']['formula']='concat($record_type_c,"-",$filename_c)';
$dictionary['ba_Batches']['fields']['name']['enforced']=true;

 ?>