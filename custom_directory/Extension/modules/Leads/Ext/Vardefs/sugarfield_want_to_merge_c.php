<?php
 // created: 2018-07-16 10:29:18
$dictionary['Lead']['fields']['want_to_merge_c']['labelValue']='Want to Merge';
$dictionary['Lead']['fields']['want_to_merge_c']['enforced']='';
$dictionary['Lead']['fields']['want_to_merge_c']['dependency']='and
(
not(equal($already_merged_c,1)),
not(equal($status,"Stop"))
)';

 ?>