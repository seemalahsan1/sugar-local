<?php
 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['callcounter_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['callcounter_c']['labelValue']='CallCounter';
$dictionary['Call']['fields']['callcounter_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['callcounter_c']['calculated']='1';
$dictionary['Call']['fields']['callcounter_c']['formula']='ifElse(equal($status,"Complete"),1,0)';
$dictionary['Call']['fields']['callcounter_c']['enforced']='1';
$dictionary['Call']['fields']['callcounter_c']['dependency']='';

 ?>