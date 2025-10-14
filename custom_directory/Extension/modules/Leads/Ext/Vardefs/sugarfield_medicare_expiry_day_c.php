<?php
 // created: 2021-04-06 18:17:08
$dictionary['Lead']['fields']['medicare_expiry_day_c']['labelValue']='Medicare Expiry Day';
$dictionary['Lead']['fields']['medicare_expiry_day_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicare_expiry_day_c']['enforced']='';
$dictionary['Lead']['fields']['medicare_expiry_day_c']['dependency']='and(
equal($medicare_card_type_c,"Blue"),
greaterThan(strlen($medicarecardnumber_c),0),
or(equal($is_rebate_applicant_c,"yes"),isInList($rebate_tier_c,createList(4,1,2))
)
)';

 ?>