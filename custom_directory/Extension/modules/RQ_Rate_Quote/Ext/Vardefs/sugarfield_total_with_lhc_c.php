<?php
 // created: 2018-05-25 10:54:03
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['labelValue']='Total with LHC';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['formula']='add($total_rate_c,$est_lhc_amount_c)';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 ?>