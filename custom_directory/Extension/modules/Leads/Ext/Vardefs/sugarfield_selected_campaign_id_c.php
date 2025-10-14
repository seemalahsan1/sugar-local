<?php
 // created: 2020-05-08 11:18:07
$dictionary['Lead']['fields']['selected_campaign_id_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['selected_campaign_id_c']['labelValue']='Selected Campaign ID';
$dictionary['Lead']['fields']['selected_campaign_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['selected_campaign_id_c']['calculated']='1';
$dictionary['Lead']['fields']['selected_campaign_id_c']['formula']='related($campaign_leads,"promotion_id_c")';
$dictionary['Lead']['fields']['selected_campaign_id_c']['enforced']='1';
$dictionary['Lead']['fields']['selected_campaign_id_c']['dependency']='and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,"")))';

 ?>