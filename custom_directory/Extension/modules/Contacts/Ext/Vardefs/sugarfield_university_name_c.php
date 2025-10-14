<?php

$dictionary['Contact']['fields']['university_name_c']['labelValue']='University name';
$dictionary['Contact']['fields']['university_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['university_name_c']['enforced']='';
$dictionary['Contact']['fields']['university_name_c']['dependency']='and(
isWithinRange($age_c,21,31)
,equal($full_time_student_c, "Yes")
)';
$dictionary['Contact']['fields']['university_name_c']['required_formula']='';
$dictionary['Contact']['fields']['university_name_c']['readonly_formula']='';
$dictionary['Contact']['fields']['university_name_c']['required']=true;


 ?>