<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/LCAM_Life_Campaign/Ext/Vardefs/lcam_life_campaign_ll_life_lead_1_LCAM_Life_Campaign.php

// created: 2023-12-07 13:41:00
$dictionary["LCAM_Life_Campaign"]["fields"]["lcam_life_campaign_ll_life_lead_1"] = array (
  'name' => 'lcam_life_campaign_ll_life_lead_1',
  'type' => 'link',
  'relationship' => 'lcam_life_campaign_ll_life_lead_1',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_LL_LIFE_LEAD_1_FROM_LCAM_LIFE_CAMPAIGN_TITLE',
  'id_name' => 'lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/LCAM_Life_Campaign/Ext/Vardefs/sugarfield_description.php

 // created: 2023-12-07 13:41:43
$dictionary['LCAM_Life_Campaign']['fields']['description']['audited']=false;
$dictionary['LCAM_Life_Campaign']['fields']['description']['massupdate']=false;
$dictionary['LCAM_Life_Campaign']['fields']['description']['hidemassupdate']=false;
$dictionary['LCAM_Life_Campaign']['fields']['description']['comments']='Full text of the campaign and offer';
$dictionary['LCAM_Life_Campaign']['fields']['description']['duplicate_merge']='enabled';
$dictionary['LCAM_Life_Campaign']['fields']['description']['duplicate_merge_dom_value']='1';
$dictionary['LCAM_Life_Campaign']['fields']['description']['merge_filter']='disabled';
$dictionary['LCAM_Life_Campaign']['fields']['description']['unified_search']=false;
$dictionary['LCAM_Life_Campaign']['fields']['description']['full_text_search']=array (
  'enabled' => true,
  'boost' => '0.5',
  'searchable' => true,
);
$dictionary['LCAM_Life_Campaign']['fields']['description']['calculated']=false;
$dictionary['LCAM_Life_Campaign']['fields']['description']['rows']='6';
$dictionary['LCAM_Life_Campaign']['fields']['description']['cols']='80';

 
?>
<?php
// Merged from custom/Extension/modules/LCAM_Life_Campaign/Ext/Vardefs/lcam_life_campaign_opportunities_1_LCAM_Life_Campaign.php

// created: 2023-12-07 16:56:07
$dictionary["LCAM_Life_Campaign"]["fields"]["lcam_life_campaign_opportunities_1"] = array (
  'name' => 'lcam_life_campaign_opportunities_1',
  'type' => 'link',
  'relationship' => 'lcam_life_campaign_opportunities_1',
  'source' => 'non-db',
  'module' => 'Opportunities',
  'bean_name' => 'Opportunity',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_OPPORTUNITIES_1_FROM_LCAM_LIFE_CAMPAIGN_TITLE',
  'id_name' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/LCAM_Life_Campaign/Ext/Vardefs/sugarfield_status_c.php

 // created: 2024-02-06 10:06:52
$dictionary['LCAM_Life_Campaign']['fields']['status_c']['labelValue']='Status';
$dictionary['LCAM_Life_Campaign']['fields']['status_c']['dependency']='';
$dictionary['LCAM_Life_Campaign']['fields']['status_c']['required_formula']='';
$dictionary['LCAM_Life_Campaign']['fields']['status_c']['readonly_formula']='';
$dictionary['LCAM_Life_Campaign']['fields']['status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/LCAM_Life_Campaign/Ext/Vardefs/module_names_and_icons_admin.php

 // created: 2024-04-23 20:15:25
$dictionary['LCAM_Life_Campaign']['display_type']='icon';
$dictionary['LCAM_Life_Campaign']['icon']='sicon-campaigns-lg';
$dictionary['LCAM_Life_Campaign']['color']='ocean';

?>
<?php
// Merged from custom/Extension/modules/LCAM_Life_Campaign/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['LCAM_Life_Campaign']['full_text_search']=true;

?>
