<?php
 // created: 2018-04-18 11:27:38
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['len']='100';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['massupdate']=false;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['comments']='The office phone number';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['importable']='false';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['duplicate_merge']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['merge_filter']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['unified_search']=false;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['full_text_search']=array (
  'enabled' => true,
  'boost' => '0.91',
  'searchable' => true,
);
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['formula']='related($leads_rq_rate_quote_1,"phone_work")';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['enforced']=true;

 ?>