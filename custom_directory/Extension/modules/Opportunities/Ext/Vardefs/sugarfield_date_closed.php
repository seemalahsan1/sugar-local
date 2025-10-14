<?php
 // created: 2024-02-12 10:36:41
$dictionary['Opportunity']['fields']['date_closed']['required']=true;
$dictionary['Opportunity']['fields']['date_closed']['audited']=true;
$dictionary['Opportunity']['fields']['date_closed']['massupdate']=true;
$dictionary['Opportunity']['fields']['date_closed']['comments']='Expected or actual date the oppportunity will close';
$dictionary['Opportunity']['fields']['date_closed']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['date_closed']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['date_closed']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['date_closed']['calculated']='true';
$dictionary['Opportunity']['fields']['date_closed']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['date_closed']['importable']='required';

$dictionary['Opportunity']['fields']['date_closed']['formula']='ifElse(
isInList($sales_process_c,
createList("Closed Won","Closed Lost","Insurer Declined")),now(),$date_closed)';
$dictionary['Opportunity']['fields']['date_closed']['enforced']=true;
$dictionary['Opportunity']['fields']['date_closed']['related_fields']=array (
);
 ?>