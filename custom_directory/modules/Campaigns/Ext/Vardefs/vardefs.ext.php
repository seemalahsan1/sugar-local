<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/sugarfield_referral_campaign_c.php

 // created: 2019-09-02 10:03:16
$dictionary['Campaign']['fields']['referral_campaign_c']['labelValue']='Referral Campaign';
$dictionary['Campaign']['fields']['referral_campaign_c']['enforced']='';
$dictionary['Campaign']['fields']['referral_campaign_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/sugarfield_actual_end_date_c.php

 // created: 2019-09-02 10:06:17
$dictionary['Campaign']['fields']['actual_end_date_c']['duplicate_merge_dom_value']=0;
$dictionary['Campaign']['fields']['actual_end_date_c']['labelValue']='Actual End Date';
$dictionary['Campaign']['fields']['actual_end_date_c']['calculated']='true';
$dictionary['Campaign']['fields']['actual_end_date_c']['formula']='addDays($end_date,1)';
$dictionary['Campaign']['fields']['actual_end_date_c']['enforced']='true';
$dictionary['Campaign']['fields']['actual_end_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/make_search_disable.php


$dictionary['Campaign']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Campaign']['fields']['objective']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Campaign']['fields']['content']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/sugarfield_promotion_id_c.php

 // created: 2020-04-16 11:25:49
$dictionary['Campaign']['fields']['promotion_id_c']['labelValue']='Promotion ID';
$dictionary['Campaign']['fields']['promotion_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Campaign']['fields']['promotion_id_c']['enforced']='';
$dictionary['Campaign']['fields']['promotion_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/sugarfield_lead_validation_c.php

 // created: 2023-04-06 18:12:43
$dictionary['Campaign']['fields']['lead_validation_c']['labelValue']='Enable Lead Validation On';
$dictionary['Campaign']['fields']['lead_validation_c']['dependency']='';
$dictionary['Campaign']['fields']['lead_validation_c']['required_formula']='';
$dictionary['Campaign']['fields']['lead_validation_c']['readonly_formula']='';
$dictionary['Campaign']['fields']['lead_validation_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/sugarfield_ten_weeks_free_gift_c.php

 // created: 2023-11-29 19:08:02
$dictionary['Campaign']['fields']['ten_weeks_free_gift_c']['default']='Please Choose 10 Weeks Free as Gift';
$dictionary['Campaign']['fields']['ten_weeks_free_gift_c']['massupdate']=false;
$dictionary['Campaign']['fields']['ten_weeks_free_gift_c']['hidemassupdate']=false;
$dictionary['Campaign']['fields']['ten_weeks_free_gift_c']['rows']='4';
$dictionary['Campaign']['fields']['ten_weeks_free_gift_c']['cols']='20';

 
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/campagin_custom_fields.php


$dictionary["Campaign"]["fields"]['avant_campaign_c'] = array(
  'name' => 'avant_campaign_c',
  'vname' => 'LBL_AVANT_CAMPAIGN',
  'type' => 'text',
  'help' => '',
  'default' => 'Please Select (AVANT) Campaign',
  'importable' => 'true',
  'labelValue' => 'Please Select AVANT Campaign',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);

$dictionary["Campaign"]["fields"]['choose_joining_gift_c'] = array(
  'name' => 'choose_joining_gift_c',
  'vname' => 'LBL_CHOOSE_JOINING_GIFT',
  'type' => 'text',
  'help' => '',
  'default' => 'Choose Your Joining Gift',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);

$dictionary["Campaign"]["fields"]['non_avant_free_gift_c'] = array(
  'name' => 'non_avant_free_gift_c',
  'vname' => 'LBL_NON_AVANT_FREE_GIFT',
  'type' => 'text',
  'help' => '',
  'default' => 'Please Choose (Non Avant) Weeks Free as Gift',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);

$dictionary["Campaign"]["fields"]['eligible_for_joining_gift_c'] = array(
  'name' => 'eligible_for_joining_gift_c',
  'vname' => 'LBL_ELIGIBLE_FOR_JOINING_GIFT',
  'type' => 'text',
  'help' => '',
  'default' => 'Lead is not Eligible for a joining gift',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);

$dictionary["Campaign"]["fields"]['nonavant_campaign_c'] = array(
  'name' => 'nonavant_campaign_c',
  'vname' => 'LBL_NONAVANT_CAMPAIGN',
  'type' => 'text',
  'help' => '',
  'default' => 'Please Select (Non Avant) Campaign',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);

$dictionary["Campaign"]["fields"]['avant_free_gift_c'] = array(
  'name' => 'avant_free_gift_c',
  'vname' => 'LBL_AVANT_FREE_GIFT',
  'type' => 'text',
  'help' => '',
  'default' => 'Please Choose (AVANT) Weeks Free as Gift',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);
?>
<?php
// Merged from custom/Extension/modules/Campaigns/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Campaign']['full_text_search']=false;

?>
