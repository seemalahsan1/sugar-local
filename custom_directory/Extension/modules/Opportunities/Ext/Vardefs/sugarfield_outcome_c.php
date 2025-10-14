<?php
 // created: 2024-05-21 19:32:29
$dictionary['Opportunity']['fields']['outcome_c']['labelValue']='Outcome';
$dictionary['Opportunity']['fields']['outcome_c']['enforced']='';
$dictionary['Opportunity']['fields']['outcome_c']['dependency']='';
$dictionary['Opportunity']['fields']['outcome_c']['required_formula']='';
$dictionary['Opportunity']['fields']['outcome_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['outcome_c']['visibility_grid']=array (
  'trigger' => 'sales_process_c',
  'values' => 
  array (
    'Lead' => 
    array (
      0 => 'Attempted',
      1 => 'Contact Call Back',
      2 => 'Contact Estimate',
      3 => 'Contact Quote',
      4 => 'Contact Not Proceeding',
    ),
    'Estimate' => 
    array (
      0 => 'Attempted',
      1 => 'Contact Call Back',
      2 => 'Contact Estimate',
      3 => 'Contact Quote',
      4 => 'Contact Not Proceeding',
    ),
    'Insurer Quote' => 
    array (
      0 => 'Attempted',
      1 => 'Contact Call Back',
      2 => 'Contact Application',
      3 => 'Contact TI Booked',
      4 => 'Contact Not Proceeding',
    ),
    'Telehealth Interview' => 
    array (
      0 => 'Follow Up',
      1 => 'Move To Application',
      2 => 'Not Proceeding',
    ),
    'Application' => 
    array (
      0 => 'Follow Up',
      1 => 'Completed',
      2 => 'Not Proceeding',
    ),
    'Underwriting' => 
    array (
      0 => 'Still In Underwriter',
      1 => 'Suspense',
      2 => 'Underwriting Completed',
      3 => 'Insurer Not Proceeding',
      4 => 'Not Proceeding',
    ),
    'Suspense' => 
    array (
      0 => 'Attempted No Contact',
      1 => 'Contact Member',
      2 => 'Contact Insurer',
      3 => 'Move To Underwriter',
      4 => 'Not Proceeding',
    ),
    'Finalise' => 
    array (
      0 => 'Sale',
      1 => 'Insurer Declined',
      2 => 'Not Proceeding',
      3 => 'Continue Follow Up',
    ),
    'Closed Lost' => 
    array (
      0 => 'Not Proceeding',
    ),
    'Insurer Declined' => 
    array (
      0 => 'Insurer Declined',
    ),
    'Closed Won' => 
    array (
      0 => 'Sale',
    ),
  ),
);

 ?>