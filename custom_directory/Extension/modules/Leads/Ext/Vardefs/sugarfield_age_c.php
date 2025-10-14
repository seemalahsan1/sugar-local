<?php
 // created: 2019-04-17 13:35:04
$dictionary['Lead']['fields']['age_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['age_c']['labelValue']='Age';
$dictionary['Lead']['fields']['age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['age_c']['calculated']='true';
$dictionary['Lead']['fields']['age_c']['formula']='ifElse(equal($birthdate,""),
		0,
		ageCalculator($birthdate)
		)';
$dictionary['Lead']['fields']['age_c']['enforced']='true';
$dictionary['Lead']['fields']['age_c']['dependency']='';

 ?>