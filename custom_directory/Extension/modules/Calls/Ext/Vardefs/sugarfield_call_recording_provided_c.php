<?php
 // created: 2024-10-10 22:10:08
$dictionary['Call']['fields']['call_recording_provided_c']['labelValue']='Call Recording Provided';
$dictionary['Call']['fields']['call_recording_provided_c']['enforced']='';
$dictionary['Call']['fields']['call_recording_provided_c']['dependency']='ifElse(and(equal($status,"Held"),equal($direction,"Outbound")),true,false)';
$dictionary['Call']['fields']['call_recording_provided_c']['required_formula']='';
$dictionary['Call']['fields']['call_recording_provided_c']['readonly_formula']='';
$dictionary['Call']['fields']['call_recording_provided_c']['visibility_grid']=array (
);

 ?>