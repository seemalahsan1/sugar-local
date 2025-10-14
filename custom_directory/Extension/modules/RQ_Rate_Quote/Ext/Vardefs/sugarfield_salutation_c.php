<?php
 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['labelValue']='Title:';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['formula']='related($leads_rq_rate_quote_1,"salutation")';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['dependency']='';

 ?>