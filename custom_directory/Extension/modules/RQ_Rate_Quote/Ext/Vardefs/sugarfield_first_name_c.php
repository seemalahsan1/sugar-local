<?php
 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['labelValue']='First Name';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['formula']='related($leads_rq_rate_quote_1,"first_name")';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['dependency']='';

 ?>