<?php
 // created: 2021-04-06 18:16:26
$dictionary['Lead']['fields']['additional_authority_c']['labelValue']='Additional Authority';
$dictionary['Lead']['fields']['additional_authority_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['additional_authority_c']['enforced']='';
$dictionary['Lead']['fields']['additional_authority_c']['dependency']='equal($authority_level_c,"Yes")';

 ?>