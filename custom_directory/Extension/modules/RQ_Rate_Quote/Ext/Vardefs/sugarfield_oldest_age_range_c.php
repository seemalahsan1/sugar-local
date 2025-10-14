<?php
 // created: 2019-03-07 19:04:13
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['labelValue']='Oldest Age Range';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['formula']='ifElse(
isWithinRange($oldest_age_c,0,64),
1,
ifElse(
isWithinRange($oldest_age_c,65,69),
2,
3
)
)';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['dependency']='';

 ?>