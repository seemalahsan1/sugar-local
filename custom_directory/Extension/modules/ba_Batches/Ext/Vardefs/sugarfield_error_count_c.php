<?php
 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['error_count_c']['duplicate_merge_dom_value']=0;
$dictionary['ba_Batches']['fields']['error_count_c']['labelValue']='Error Count';
$dictionary['ba_Batches']['fields']['error_count_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['ba_Batches']['fields']['error_count_c']['calculated']='true';
$dictionary['ba_Batches']['fields']['error_count_c']['formula']='subtract($count_total_c,$success_count_c)';
$dictionary['ba_Batches']['fields']['error_count_c']['enforced']='true';
$dictionary['ba_Batches']['fields']['error_count_c']['dependency']='';

 ?>