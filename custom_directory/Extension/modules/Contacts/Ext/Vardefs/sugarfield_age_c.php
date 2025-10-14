<?php
 // created: 2020-03-07 09:47:07
$dictionary['Contact']['fields']['age_c']['duplicate_merge_dom_value']=0;
$dictionary['Contact']['fields']['age_c']['labelValue']='Age';
$dictionary['Contact']['fields']['age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['age_c']['calculated']='1';
$dictionary['Contact']['fields']['age_c']['formula']='ifElse(equal($birthdate,""),
0,
ageCalculator($birthdate)
)';
$dictionary['Contact']['fields']['age_c']['enforced']='1';
$dictionary['Contact']['fields']['age_c']['dependency']='';

 ?>