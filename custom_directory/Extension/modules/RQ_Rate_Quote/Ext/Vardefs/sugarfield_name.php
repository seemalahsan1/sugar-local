<?php
 // created: 2018-08-22 11:32:01
$dictionary['RQ_Rate_Quote']['fields']['name']['len']='150';
$dictionary['RQ_Rate_Quote']['fields']['name']['massupdate']=false;
$dictionary['RQ_Rate_Quote']['fields']['name']['comments']='Name of the Company';
$dictionary['RQ_Rate_Quote']['fields']['name']['importable']='false';
$dictionary['RQ_Rate_Quote']['fields']['name']['duplicate_merge']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['name']['merge_filter']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['name']['unified_search']=false;
$dictionary['RQ_Rate_Quote']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.75',
  'searchable' => true,
);
$dictionary['RQ_Rate_Quote']['fields']['name']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['name']['formula']='concat(related($leads_rq_rate_quote_1,"first_name")," ",related($leads_rq_rate_quote_1,"last_name")," - ",toString(timestamp(now())))';
$dictionary['RQ_Rate_Quote']['fields']['name']['enforced']=true;

 ?>