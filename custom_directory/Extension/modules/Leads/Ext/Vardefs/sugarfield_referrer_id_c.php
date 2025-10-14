<?php
 // created: 2020-04-28 09:10:09
$dictionary['Lead']['fields']['referrer_id_c']['labelValue']='Referrer ID';
$dictionary['Lead']['fields']['referrer_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['referrer_id_c']['enforced']='';
$dictionary['Lead']['fields']['referrer_id_c']['dependency']='and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,"")),$referred_by_existing_member_c)';

 ?>