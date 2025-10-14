<?php
 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['follow_up_days_c']['labelValue']='follow up days';
$dictionary['Lead']['fields']['follow_up_days_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['follow_up_days_c']['enforced']='';
$dictionary['Lead']['fields']['follow_up_days_c']['dependency']='equal($followuplead_c,"Yes")';

 ?>