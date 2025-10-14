<?php
 // created: 2018-04-27 14:37:45
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['audited']=false;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['massupdate']=false;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['comments']='The state used for billing address';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['importable']='false';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['duplicate_merge']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['merge_filter']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['unified_search']=false;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['formula']='related($leads_rq_rate_quote_1,"primary_address_state")';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['enforced']=true;

 ?>