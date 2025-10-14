<?php
 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['card_exist_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['card_exist_c']['labelValue']='Card Exist';
$dictionary['Lead']['fields']['card_exist_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['card_exist_c']['calculated']='1';
$dictionary['Lead']['fields']['card_exist_c']['formula']='ifElse(equal($debit_account_type_c,"Credit Card")
,
ifElse(greaterThan(strlen($crn_number_c),0)
,
"Credit Card is attached with Final CRN"
,
ifElse(greaterThan(strlen($temp_crn_number_c),0)
,
"Credit Card is attached with temporary CRN"
,
"No Credit Card Attached"
)
)
,
"Credit Card is not required"
)';
$dictionary['Lead']['fields']['card_exist_c']['enforced']='1';
$dictionary['Lead']['fields']['card_exist_c']['dependency']='';

 ?>