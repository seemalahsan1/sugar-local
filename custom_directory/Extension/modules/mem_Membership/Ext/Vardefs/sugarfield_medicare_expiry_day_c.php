<?php
 // created: 2020-03-07 09:45:41
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['labelValue']='Medicare Expiry Day';
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['enforced']='';
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['dependency']='equal($medicare_card_type_c,"Blue")';

 ?>