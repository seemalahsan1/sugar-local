<?php
 // created: 2023-11-29 19:09:11
$dictionary['Lead']['fields']['referred_by_existing_member_c']['labelValue']='Have you been referred by an existing member as part of our ‘Refer a Friend’ promotion?';
$dictionary['Lead']['fields']['referred_by_existing_member_c']['enforced']='';
$dictionary['Lead']['fields']['referred_by_existing_member_c']['dependency']='and(and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,""))),not(isInList($brand_select_c,createList("YDR2","LEC"))))';
$dictionary['Lead']['fields']['referred_by_existing_member_c']['readonly_formula']='';

 ?>