<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_date_closed_timestamp.php

 // created: 2017-08-16 12:22:53
$dictionary['Opportunity']['fields']['date_closed_timestamp']['audited']=false;
$dictionary['Opportunity']['fields']['date_closed_timestamp']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['date_closed_timestamp']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['date_closed_timestamp']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['date_closed_timestamp']['formula']='rollupMax($revenuelineitems, "date_closed_timestamp")';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/denorm_account_name.php


// 'account_name'
$dictionary['Opportunity']['fields']['account_name']['is_denormalized'] = true;
$dictionary['Opportunity']['fields']['account_name']['denormalized_field_name'] = 'denorm_account_name';

// 'denorm_account_name'
$dictionary['Opportunity']['fields']['denorm_account_name']['name'] = 'denorm_account_name';
$dictionary['Opportunity']['fields']['denorm_account_name']['type'] = 'varchar';
$dictionary['Opportunity']['fields']['denorm_account_name']['dbType'] = 'varchar';
$dictionary['Opportunity']['fields']['denorm_account_name']['vname'] = 'LBL_ACCOUNT_NAME';
$dictionary['Opportunity']['fields']['denorm_account_name']['len'] = 255;
$dictionary['Opportunity']['fields']['denorm_account_name']['comment'] = 'Name of the Company';
$dictionary['Opportunity']['fields']['denorm_account_name']['unified_search'] = true;
$dictionary['Opportunity']['fields']['denorm_account_name']['full_text_search'] = array (
  'enabled' => true,
  'searchable' => true,
  'boost' => 1.91,
);
$dictionary['Opportunity']['fields']['denorm_account_name']['audited'] = true;
$dictionary['Opportunity']['fields']['denorm_account_name']['required'] = false;
$dictionary['Opportunity']['fields']['denorm_account_name']['importable'] = 'required';
$dictionary['Opportunity']['fields']['denorm_account_name']['duplicate_on_record_copy'] = 'always';
$dictionary['Opportunity']['fields']['denorm_account_name']['merge_filter'] = 'selected';
$dictionary['Opportunity']['fields']['denorm_account_name']['denorm_from_module'] = 'Accounts';
$dictionary['Opportunity']['fields']['denorm_account_name']['studio'] = false;

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/dupe_check.ext.php

$dictionary['Opportunity']['fields']['renewal']['studio'] = false;
$dictionary['Opportunity']['fields']['renewal_parent_name']['studio'] = false;
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_mrkto2_fiscal_year_c.php

 // created: 2024-02-06 10:15:29

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_mrkto2_fiscal_quarter_c.php

 // created: 2024-02-06 10:15:29

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_mrkto2_forecastcategoryname_c.php

 // created: 2024-02-06 10:15:29

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_mrkto2_expected_revenue_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['mrkto2_expected_revenue_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_probability.php

 // created: 2024-02-06 10:45:21
$dictionary['Opportunity']['fields']['probability']['audited']=true;
$dictionary['Opportunity']['fields']['probability']['massupdate']=false;
$dictionary['Opportunity']['fields']['probability']['comments']='The probability of closure';
$dictionary['Opportunity']['fields']['probability']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['probability']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['probability']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['probability']['reportable']=true;
$dictionary['Opportunity']['fields']['probability']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['probability']['min']=false;
$dictionary['Opportunity']['fields']['probability']['max']=false;
$dictionary['Opportunity']['fields']['probability']['disable_num_format']='';
$dictionary['Opportunity']['fields']['probability']['studio']=true;
$dictionary['Opportunity']['fields']['probability']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['probability']['importable']='required';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_amount.php

 // created: 2024-02-06 10:45:21
$dictionary['Opportunity']['fields']['amount']['required']=true;
$dictionary['Opportunity']['fields']['amount']['audited']=true;
$dictionary['Opportunity']['fields']['amount']['massupdate']=true;
$dictionary['Opportunity']['fields']['amount']['comments']='Unconverted amount of the opportunity';
$dictionary['Opportunity']['fields']['amount']['duplicate_merge']='disabled';
$dictionary['Opportunity']['fields']['amount']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['amount']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['amount']['calculated']=false;
$dictionary['Opportunity']['fields']['amount']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['amount']['readonly']=false;
$dictionary['Opportunity']['fields']['amount']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['amount']['importable']='required';
$dictionary['Opportunity']['fields']['amount']['enable_range_search']='1';
$dictionary['Opportunity']['fields']['amount']['default']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_best_case.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['best_case']['audited']=true;
$dictionary['Opportunity']['fields']['best_case']['massupdate']=true;
$dictionary['Opportunity']['fields']['best_case']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['best_case']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['best_case']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['best_case']['calculated']=false;
$dictionary['Opportunity']['fields']['best_case']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['best_case']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['best_case']['readonly']=false;
$dictionary['Opportunity']['fields']['best_case']['default']='';
$dictionary['Opportunity']['fields']['best_case']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_date_closed.php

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
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_worst_case.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['worst_case']['audited']=true;
$dictionary['Opportunity']['fields']['worst_case']['massupdate']=true;
$dictionary['Opportunity']['fields']['worst_case']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['worst_case']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['worst_case']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['worst_case']['calculated']=false;
$dictionary['Opportunity']['fields']['worst_case']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['worst_case']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['worst_case']['readonly']=false;
$dictionary['Opportunity']['fields']['worst_case']['default']='';
$dictionary['Opportunity']['fields']['worst_case']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_service_start_date.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['service_start_date']['audited']=false;
$dictionary['Opportunity']['fields']['service_start_date']['massupdate']=false;
$dictionary['Opportunity']['fields']['service_start_date']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['service_start_date']['comments']='Service start date field.';
$dictionary['Opportunity']['fields']['service_start_date']['importable']='false';
$dictionary['Opportunity']['fields']['service_start_date']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['service_start_date']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['service_start_date']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['service_start_date']['calculated']=false;
$dictionary['Opportunity']['fields']['service_start_date']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['service_start_date']['related_fields']=array (
);
$dictionary['Opportunity']['fields']['service_start_date']['studio']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_sales_status.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['sales_status']['audited']=false;
$dictionary['Opportunity']['fields']['sales_status']['massupdate']=false;
$dictionary['Opportunity']['fields']['sales_status']['importable']=false;
$dictionary['Opportunity']['fields']['sales_status']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['sales_status']['reportable']=false;
$dictionary['Opportunity']['fields']['sales_status']['calculated']=false;
$dictionary['Opportunity']['fields']['sales_status']['dependency']=false;
$dictionary['Opportunity']['fields']['sales_status']['studio']=false;
$dictionary['Opportunity']['fields']['sales_status']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_commit_stage.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['commit_stage']['audited']=false;
$dictionary['Opportunity']['fields']['commit_stage']['massupdate']=true;
$dictionary['Opportunity']['fields']['commit_stage']['options']='';
$dictionary['Opportunity']['fields']['commit_stage']['comments']='Forecast commit ranges: Include, Likely, Omit etc.';
$dictionary['Opportunity']['fields']['commit_stage']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['commit_stage']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['commit_stage']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['commit_stage']['reportable']=true;
$dictionary['Opportunity']['fields']['commit_stage']['dependency']=false;
$dictionary['Opportunity']['fields']['commit_stage']['studio']=true;
$dictionary['Opportunity']['fields']['commit_stage']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['commit_stage']['calculated']=true;
$dictionary['Opportunity']['fields']['commit_stage']['formula']='forecastCommitStage($probability)';
$dictionary['Opportunity']['fields']['commit_stage']['importable']=true;
$dictionary['Opportunity']['fields']['commit_stage']['enforced']=false;
$dictionary['Opportunity']['fields']['commit_stage']['related_fields']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_closed_revenue_line_items.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['audited']=false;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['massupdate']=false;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['reportable']=false;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['min']=false;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['max']=false;
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['disable_num_format']='';
$dictionary['Opportunity']['fields']['closed_revenue_line_items']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_total_revenue_line_items.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['total_revenue_line_items']['audited']=false;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['massupdate']=false;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['total_revenue_line_items']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['total_revenue_line_items']['reportable']=false;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['min']=false;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['max']=false;
$dictionary['Opportunity']['fields']['total_revenue_line_items']['disable_num_format']='';
$dictionary['Opportunity']['fields']['total_revenue_line_items']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_closed_won_revenue_line_items.php

 // created: 2023-12-07 13:30:43
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['audited']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['massupdate']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['reportable']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['enable_range_search']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['min']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['max']=false;
$dictionary['Opportunity']['fields']['closed_won_revenue_line_items']['disable_num_format']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_structure_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_structure_c']['labelValue']='Trauma Structure';
$dictionary['Opportunity']['fields']['trauma_structure_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['trauma_structure_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_structure_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_structure_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_structure_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_ownership_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['tpd_ownership_c']['labelValue']='TPD Ownership';
$dictionary['Opportunity']['fields']['tpd_ownership_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['tpd_ownership_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_ownership_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_ownership_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_ownership_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_occupation_type_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['tpd_occupation_type_c']['labelValue']='TPD Occupation Type';
$dictionary['Opportunity']['fields']['tpd_occupation_type_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['tpd_occupation_type_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_occupation_type_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_occupation_type_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_occupation_type_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_income_protection_ownership__c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['income_protection_ownership__c']['labelValue']='Income Protection Ownership';
$dictionary['Opportunity']['fields']['income_protection_ownership__c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['income_protection_ownership__c']['enforced']='';
$dictionary['Opportunity']['fields']['income_protection_ownership__c']['dependency']='';
$dictionary['Opportunity']['fields']['income_protection_ownership__c']['required_formula']='';
$dictionary['Opportunity']['fields']['income_protection_ownership__c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_policy_start_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['policy_start_c']['labelValue']='Policy Start';
$dictionary['Opportunity']['fields']['policy_start_c']['enforced']='';
$dictionary['Opportunity']['fields']['policy_start_c']['dependency']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['policy_start_c']['required_formula']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['policy_start_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_income_protection_sum_insure_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['income_protection_sum_insure_c']['labelValue']='Income Protection Sum Insured';
$dictionary['Opportunity']['fields']['income_protection_sum_insure_c']['enforced']='';
$dictionary['Opportunity']['fields']['income_protection_sum_insure_c']['dependency']='';
$dictionary['Opportunity']['fields']['income_protection_sum_insure_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['income_protection_sum_insure_c']['required_formula']='';
$dictionary['Opportunity']['fields']['income_protection_sum_insure_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_reinstatement_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_reinstatement_c']['labelValue']='Trauma Reinstatement';
$dictionary['Opportunity']['fields']['trauma_reinstatement_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['trauma_reinstatement_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_reinstatement_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_reinstatement_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_reinstatement_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_sum_insured_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_sum_insured_c']['labelValue']='Trauma Sum Insured';
$dictionary['Opportunity']['fields']['trauma_sum_insured_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_sum_insured_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_sum_insured_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['trauma_sum_insured_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_sum_insured_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_cover_premium_waiver_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['life_cover_premium_waiver_c']['labelValue']='Life Cover Premium Waiver';
$dictionary['Opportunity']['fields']['life_cover_premium_waiver_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_cover_premium_waiver_c']['enforced']='';
$dictionary['Opportunity']['fields']['life_cover_premium_waiver_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_cover_premium_waiver_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_cover_premium_waiver_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_ownership_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_ownership_c']['labelValue']='Trauma Ownership';
$dictionary['Opportunity']['fields']['trauma_ownership_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['trauma_ownership_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_ownership_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_ownership_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_ownership_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_outcome_comment_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['outcome_comment_c']['labelValue']='Outcome Comment';
$dictionary['Opportunity']['fields']['outcome_comment_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['outcome_comment_c']['enforced']='';
$dictionary['Opportunity']['fields']['outcome_comment_c']['dependency']='';
$dictionary['Opportunity']['fields']['outcome_comment_c']['required_formula']='';
$dictionary['Opportunity']['fields']['outcome_comment_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_cover_ownership_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['life_cover_ownership_c']['labelValue']='Life Cover Ownership';
$dictionary['Opportunity']['fields']['life_cover_ownership_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_cover_ownership_c']['enforced']='';
$dictionary['Opportunity']['fields']['life_cover_ownership_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_cover_ownership_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_cover_ownership_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_monthly_cover_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_monthly_cover_c']['labelValue']='Income Protection Monthly Cover';
$dictionary['Opportunity']['fields']['ip_monthly_cover_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_monthly_cover_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_monthly_cover_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_monthly_cover_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_monthly_cover_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_benefit_period_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_benefit_period_c']['labelValue']='Income Protection Benefit Period';
$dictionary['Opportunity']['fields']['ip_benefit_period_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_benefit_period_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_benefit_period_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_benefit_period_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_benefit_period_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_premium_waiver_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['tpd_premium_waiver_c']['labelValue']='TPD Premium Waiver';
$dictionary['Opportunity']['fields']['tpd_premium_waiver_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['tpd_premium_waiver_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_premium_waiver_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_premium_waiver_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_premium_waiver_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_premium_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_premium_c']['labelValue']='Trauma Premium';
$dictionary['Opportunity']['fields']['trauma_premium_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_premium_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_premium_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['trauma_premium_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_premium_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_consent_expires_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['consent_expires_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['consent_expires_c']['labelValue']='Consent Expires';
$dictionary['Opportunity']['fields']['consent_expires_c']['calculated']='true';
$dictionary['Opportunity']['fields']['consent_expires_c']['formula']='maxRelatedDate($opportunities_cons_consent_management_1,"consent_expiry_c")';
$dictionary['Opportunity']['fields']['consent_expires_c']['enforced']='true';
$dictionary['Opportunity']['fields']['consent_expires_c']['dependency']='';
$dictionary['Opportunity']['fields']['consent_expires_c']['required_formula']='';
$dictionary['Opportunity']['fields']['consent_expires_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/lcam_life_campaign_opportunities_1_Opportunities.php

// created: 2023-12-07 16:56:07
$dictionary["Opportunity"]["fields"]["lcam_life_campaign_opportunities_1"] = array (
  'name' => 'lcam_life_campaign_opportunities_1',
  'type' => 'link',
  'relationship' => 'lcam_life_campaign_opportunities_1',
  'source' => 'non-db',
  'module' => 'LCAM_Life_Campaign',
  'bean_name' => 'LCAM_Life_Campaign',
  'side' => 'right',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_OPPORTUNITIES_1_FROM_OPPORTUNITIES_TITLE',
  'id_name' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
  'link-type' => 'one',
);
$dictionary["Opportunity"]["fields"]["lcam_life_campaign_opportunities_1_name"] = array (
  'name' => 'lcam_life_campaign_opportunities_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_OPPORTUNITIES_1_FROM_LCAM_LIFE_CAMPAIGN_TITLE',
  'save' => true,
  'id_name' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
  'link' => 'lcam_life_campaign_opportunities_1',
  'table' => 'lcam_life_campaign',
  'module' => 'LCAM_Life_Campaign',
  'rname' => 'name',
);
$dictionary["Opportunity"]["fields"]["lcam_life_campaign_opportunities_1lcam_life_campaign_ida"] = array (
  'name' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_OPPORTUNITIES_1_FROM_OPPORTUNITIES_TITLE_ID',
  'id_name' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
  'link' => 'lcam_life_campaign_opportunities_1',
  'table' => 'lcam_life_campaign',
  'module' => 'LCAM_Life_Campaign',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_pay_by_rollover_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_pay_by_rollover_c']['labelValue']='Income Protection Pay by RollOver';
$dictionary['Opportunity']['fields']['ip_pay_by_rollover_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_pay_by_rollover_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_pay_by_rollover_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_pay_by_rollover_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_pay_by_rollover_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/opportunities_life_contacts_1_Opportunities.php

// created: 2023-12-07 10:44:48
$dictionary["Opportunity"]["fields"]["opportunities_life_contacts_1"] = array (
  'name' => 'opportunities_life_contacts_1',
  'type' => 'link',
  'relationship' => 'opportunities_life_contacts_1',
  'source' => 'non-db',
  'module' => 'Life_Contacts',
  'bean_name' => 'Life_Contacts',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_OPPORTUNITIES_TITLE',
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_policy_number_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['policy_number_c']['labelValue']='Policy Number';
$dictionary['Opportunity']['fields']['policy_number_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.5',
  'searchable' => true,
);
$dictionary['Opportunity']['fields']['policy_number_c']['enforced']='';
$dictionary['Opportunity']['fields']['policy_number_c']['dependency']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['policy_number_c']['required_formula']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['policy_number_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_cover_pay_by_rollover_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['life_cover_pay_by_rollover_c']['labelValue']='Life Cover Pay by Rollover';
$dictionary['Opportunity']['fields']['life_cover_pay_by_rollover_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_cover_pay_by_rollover_c']['enforced']='';
$dictionary['Opportunity']['fields']['life_cover_pay_by_rollover_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_cover_pay_by_rollover_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_cover_pay_by_rollover_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_premium_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['tpd_premium_c']['labelValue']='TPD Premium';
$dictionary['Opportunity']['fields']['tpd_premium_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_premium_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_premium_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['tpd_premium_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_premium_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_priority_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_priority_c']['labelValue']='Income Protection Priority';
$dictionary['Opportunity']['fields']['ip_priority_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_priority_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_priority_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_priority_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_priority_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_consent_days_left_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['consent_days_left_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['consent_days_left_c']['labelValue']='Consent days left';
$dictionary['Opportunity']['fields']['consent_days_left_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['consent_days_left_c']['calculated']='true';
$dictionary['Opportunity']['fields']['consent_days_left_c']['formula']='daysUntil($consent_expires_c)';
$dictionary['Opportunity']['fields']['consent_days_left_c']['enforced']='true';
$dictionary['Opportunity']['fields']['consent_days_left_c']['dependency']='';
$dictionary['Opportunity']['fields']['consent_days_left_c']['required_formula']='';
$dictionary['Opportunity']['fields']['consent_days_left_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/opportunities_ll_life_lead_1_Opportunities.php

// created: 2023-12-07 16:39:51
$dictionary["Opportunity"]["fields"]["opportunities_ll_life_lead_1"] = array (
  'name' => 'opportunities_ll_life_lead_1',
  'type' => 'link',
  'relationship' => 'opportunities_ll_life_lead_1',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'vname' => 'LBL_OPPORTUNITIES_LL_LIFE_LEAD_1_FROM_OPPORTUNITIES_TITLE',
  'id_name' => 'opportunities_ll_life_lead_1opportunities_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_cover_premium_c.php


$dictionary['Opportunity']['fields']['life_cover_premium_c'] = array(
    'labelValue' => 'Life Cover Premium',
    'dependency' => '',
    'related_fields' => 
    array (
        0 => 'currency_id',
        1 => 'base_rate',
  ),
    'required' => false,
    'name' => 'life_cover_premium_c',
    'vname' => 'LBL_LIFE_COVER_PREMIUM_C',
    // 'dbType' => 'currency',
    'type' => 'currency',
    'len' => '26,2',
    'massupdate' => false,
    'default' => NULL,
    'no_default' => false,
    'comments' => '',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => false,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'enable_range_search' => false,
    // 'precision' => 2,
    // 'len' => 5,
    // 'size' => '5',
    'enable_range_search' => false,
    'convertToBase' => true,
    'showTransactionalAmount' => true,
    // 'precision' => 2,
    
);
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_pay_by_rollover_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['tpd_pay_by_rollover_c']['labelValue']='TPD Pay by Rollover';
$dictionary['Opportunity']['fields']['tpd_pay_by_rollover_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['tpd_pay_by_rollover_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_pay_by_rollover_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_pay_by_rollover_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_pay_by_rollover_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_premium_waiver_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_premium_waiver_c']['labelValue']='Trauma Premium Waiver';
$dictionary['Opportunity']['fields']['trauma_premium_waiver_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['trauma_premium_waiver_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_premium_waiver_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_premium_waiver_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_premium_waiver_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_increase_claim_benefit_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_increase_claim_benefit_c']['labelValue']='Income Protection Increase Claim Benefit';
$dictionary['Opportunity']['fields']['ip_increase_claim_benefit_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_increase_claim_benefit_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_increase_claim_benefit_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_increase_claim_benefit_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_increase_claim_benefit_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_cover_structure_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['life_cover_structure_c']['labelValue']='Life Cover Structure';
$dictionary['Opportunity']['fields']['life_cover_structure_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_cover_structure_c']['enforced']='';
$dictionary['Opportunity']['fields']['life_cover_structure_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_cover_structure_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_cover_structure_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_insurer_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['insurer_c']['labelValue']='Insurer';
$dictionary['Opportunity']['fields']['insurer_c']['dependency']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['insurer_c']['required_formula']='equal($sales_process_c,"Closed Won")';
$dictionary['Opportunity']['fields']['insurer_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['insurer_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_waiting_period_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['ip_waiting_period_c']['labelValue']='Income Protection Waiting Period';
$dictionary['Opportunity']['fields']['ip_waiting_period_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_waiting_period_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_waiting_period_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_waiting_period_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_waiting_period_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_income_protection_premium_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['income_protection_premium_c']['labelValue']='Income Protection Premium';
$dictionary['Opportunity']['fields']['income_protection_premium_c']['enforced']='';
$dictionary['Opportunity']['fields']['income_protection_premium_c']['dependency']='';
$dictionary['Opportunity']['fields']['income_protection_premium_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['income_protection_premium_c']['required_formula']='';
$dictionary['Opportunity']['fields']['income_protection_premium_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/opportunities_cons_consent_management_1_Opportunities.php

// created: 2023-12-07 10:36:00
$dictionary["Opportunity"]["fields"]["opportunities_cons_consent_management_1"] = array (
  'name' => 'opportunities_cons_consent_management_1',
  'type' => 'link',
  'relationship' => 'opportunities_cons_consent_management_1',
  'source' => 'non-db',
  'module' => 'Cons_Consent_Management',
  'bean_name' => 'Cons_Consent_Management',
  'vname' => 'LBL_OPPORTUNITIES_CONS_CONSENT_MANAGEMENT_1_FROM_OPPORTUNITIES_TITLE',
  'id_name' => 'opportunities_cons_consent_management_1opportunities_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/opportunity_number_c.php


$dictionary['Opportunity']['fields']['opportunity_number']['audited']=false;
$dictionary['Opportunity']['fields']['opportunity_number']['name'] = 'opportunity_number';
$dictionary['Opportunity']['fields']['opportunity_number']['vname'] = 'LBL_OPPORTUNITY_NUMBER';
$dictionary['Opportunity']['fields']['opportunity_number']['type'] = 'int';
$dictionary['Opportunity']['fields']['opportunity_number']['readonly'] = true;
$dictionary['Opportunity']['fields']['opportunity_number']['len'] = 11;
$dictionary['Opportunity']['fields']['opportunity_number']['duplicate_merge'] = 'disabled';
$dictionary['Opportunity']['fields']['opportunity_number']['disable_num_format'] = true;
$dictionary['Opportunity']['fields']['opportunity_number']['duplicate_on_record_copy'] = 'no';
$dictionary['Opportunity']['fields']['opportunity_number']['importable'] = 'false';
$dictionary['Opportunity']['fields']['opportunity_number']['audited'] = false;
$dictionary['Opportunity']['fields']['opportunity_number']['reportable'] = false;


?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_sum_insured_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['tpd_sum_insured_c']['labelValue']='TPD sum insured';
$dictionary['Opportunity']['fields']['tpd_sum_insured_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_sum_insured_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_sum_insured_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['tpd_sum_insured_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_sum_insured_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_structure_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_structure_c']['labelValue']='Income Protection Structure';
$dictionary['Opportunity']['fields']['ip_structure_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_structure_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_structure_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_structure_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_structure_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_cover_sum_insured_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['duplicate_merge_dom_value']='1';
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['labelValue']='Life Cover Sum Insured';
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['unified_search']=false;
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['convertToBase'] = true;
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['showTransactionalAmount'] = true;
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['type'] = 'currency';
$dictionary['Opportunity']['fields']['life_cover_sum_insured_c']['len'] = '26,2';

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_trauma_priority_c.php

 // created: 2024-02-06 10:15:30
$dictionary['Opportunity']['fields']['trauma_priority_c']['labelValue']='Trauma Priority';
$dictionary['Opportunity']['fields']['trauma_priority_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['trauma_priority_c']['enforced']='';
$dictionary['Opportunity']['fields']['trauma_priority_c']['dependency']='';
$dictionary['Opportunity']['fields']['trauma_priority_c']['required_formula']='';
$dictionary['Opportunity']['fields']['trauma_priority_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ip_accident_benefit_c.php

 // created: 2024-02-06 10:15:28
$dictionary['Opportunity']['fields']['ip_accident_benefit_c']['labelValue']='Income Protection Accident Benefit';
$dictionary['Opportunity']['fields']['ip_accident_benefit_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ip_accident_benefit_c']['enforced']='';
$dictionary['Opportunity']['fields']['ip_accident_benefit_c']['dependency']='';
$dictionary['Opportunity']['fields']['ip_accident_benefit_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ip_accident_benefit_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_tpd_structure_c.php

 // created: 2024-02-06 10:15:29
$dictionary['Opportunity']['fields']['tpd_structure_c']['labelValue']='TPD Structure';
$dictionary['Opportunity']['fields']['tpd_structure_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['tpd_structure_c']['enforced']='';
$dictionary['Opportunity']['fields']['tpd_structure_c']['dependency']='';
$dictionary['Opportunity']['fields']['tpd_structure_c']['required_formula']='';
$dictionary['Opportunity']['fields']['tpd_structure_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ll_first_name_c.php

 // created: 2024-03-21 18:20:22
$dictionary['Opportunity']['fields']['ll_first_name_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['ll_first_name_c']['labelValue']='Life Lead First Name';
$dictionary['Opportunity']['fields']['ll_first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ll_first_name_c']['calculated']='true';
$dictionary['Opportunity']['fields']['ll_first_name_c']['formula']='related($opportunities_life_contacts_1,"first_name")';
$dictionary['Opportunity']['fields']['ll_first_name_c']['enforced']='true';
$dictionary['Opportunity']['fields']['ll_first_name_c']['dependency']='';
$dictionary['Opportunity']['fields']['ll_first_name_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ll_first_name_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ll_last_name_c.php

 // created: 2024-03-21 18:21:18
$dictionary['Opportunity']['fields']['ll_last_name_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['ll_last_name_c']['labelValue']='Life Lead Last Name';
$dictionary['Opportunity']['fields']['ll_last_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['ll_last_name_c']['calculated']='true';
$dictionary['Opportunity']['fields']['ll_last_name_c']['formula']='related($opportunities_life_contacts_1,"last_name")';
$dictionary['Opportunity']['fields']['ll_last_name_c']['enforced']='true';
$dictionary['Opportunity']['fields']['ll_last_name_c']['dependency']='';
$dictionary['Opportunity']['fields']['ll_last_name_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ll_last_name_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_sales_stage.php

 // created: 2024-04-23 18:26:07
$dictionary['Opportunity']['fields']['sales_stage']['required']=true;
$dictionary['Opportunity']['fields']['sales_stage']['audited']=true;
$dictionary['Opportunity']['fields']['sales_stage']['massupdate']=true;
$dictionary['Opportunity']['fields']['sales_stage']['comments']='Indication of progression towards closure';
$dictionary['Opportunity']['fields']['sales_stage']['importable']='required';
$dictionary['Opportunity']['fields']['sales_stage']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['sales_stage']['duplicate_merge_dom_value']=1;
$dictionary['Opportunity']['fields']['sales_stage']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['sales_stage']['reportable']=true;
$dictionary['Opportunity']['fields']['sales_stage']['calculated']=false;
$dictionary['Opportunity']['fields']['sales_stage']['dependency']=false;
$dictionary['Opportunity']['fields']['sales_stage']['studio']=false;
$dictionary['Opportunity']['fields']['sales_stage']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['sales_stage']['default']='Lead';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_forecasted_likely.php

 // created: 2024-04-23 18:36:12
$dictionary['Opportunity']['fields']['forecasted_likely']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['forecasted_likely']['comments']='Rollup of included RLIs on the Opportunity';
$dictionary['Opportunity']['fields']['forecasted_likely']['duplicate_merge']='disabled';
$dictionary['Opportunity']['fields']['forecasted_likely']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['forecasted_likely']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['forecasted_likely']['calculated']=true;
$dictionary['Opportunity']['fields']['forecasted_likely']['formula']='ifElse(equal(indexOf($commit_stage, forecastIncludedCommitStages()), -1), 0, $amount)';
$dictionary['Opportunity']['fields']['forecasted_likely']['enforced']=true;
$dictionary['Opportunity']['fields']['forecasted_likely']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_lost.php

 // created: 2024-04-23 18:36:12
$dictionary['Opportunity']['fields']['lost']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['lost']['options']='numeric_range_search_dom';
$dictionary['Opportunity']['fields']['lost']['comments']='Rollup of lost RLIs on the Opportunity';
$dictionary['Opportunity']['fields']['lost']['duplicate_merge']='disabled';
$dictionary['Opportunity']['fields']['lost']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['lost']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['lost']['formula']='ifElse(equal(indexOf($sales_stage, forecastOnlySalesStages(false, true, false)), -1), 0, $amount)';
$dictionary['Opportunity']['fields']['lost']['studio']=true;
$dictionary['Opportunity']['fields']['lost']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/customer_journey_parent.php

// created: 2024-04-23 18:36:38
VardefManager::createVardef('Opportunities', 'Opportunity', [
                                'customer_journey_parent',
                        ]);
?>
<?php
// Merged from modules/Opportunities/Ext/Vardefs/MarketoFields.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

// Marketo Fields
$dictionary['Opportunity']['fields']['mkto_sync'] =
    array(
        'name' => 'mkto_sync',
        'vname' => 'LBL_MKTO_SYNC',
        'type' => 'bool',
        'default' => '0',
        'comment' => 'Should the Lead be synced to Marketo',
        'massupdate' => true,
        'audited' => true,
        'duplicate_merge' => true,
        'reportable' => true,
        'importable' => 'true',
    );

$dictionary['Opportunity']['fields']['mkto_id'] =
    array(
        'name' => 'mkto_id',
        'vname' => 'LBL_MKTO_ID',
        'audited' => true,
        'calculated' => false,
        'comment' => 'Associated Marketo Lead ID',
        'default' => null,
        'disable_num_format' => true,
        'duplicate_merge' => true,
        'enable_range_search' => true,
        'full_text_search' =>
            array(
                'boost' => 3,
            ),
        'importable' => 'false',
        'mass_update' => false,
        'max' => false,
        'merge_filter' => 'disabled',
        'min' => false,
        'options' => 'numeric_range_search_dom',
        'readonly' => true,
        'reportable' => true,
        'type' => 'int',
        'unified_search' => true,
        'duplicate_on_record_copy' => 'no',
    );

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_outcome_c.php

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
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_sales_process_c.php

 // created: 2024-05-21 19:32:51
$dictionary['Opportunity']['fields']['sales_process_c']['labelValue']='Sales Process';
$dictionary['Opportunity']['fields']['sales_process_c']['enforced']='';
$dictionary['Opportunity']['fields']['sales_process_c']['dependency']='';
$dictionary['Opportunity']['fields']['sales_process_c']['required_formula']='';
$dictionary['Opportunity']['fields']['sales_process_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['sales_process_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_date_of_birth_c.php

 // created: 2024-06-03 18:23:11
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['labelValue']='Date of Birth';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['calculated']='true';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['formula']='related($opportunities_ll_life_lead_1,"life_date_of_birth_c")';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['enforced']='true';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['pii']='1';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_date_of_birth_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_mobile_c.php

 // created: 2024-06-03 18:25:36
$dictionary['Opportunity']['fields']['life_mobile_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['life_mobile_c']['labelValue']='Mobile phone';
$dictionary['Opportunity']['fields']['life_mobile_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_mobile_c']['calculated']='true';
$dictionary['Opportunity']['fields']['life_mobile_c']['formula']='related($opportunities_ll_life_lead_1,"phone_mobile")';
$dictionary['Opportunity']['fields']['life_mobile_c']['enforced']='true';
$dictionary['Opportunity']['fields']['life_mobile_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_mobile_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_mobile_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Opportunity']['full_text_search']=false;

?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_not_proceeding_reason_c.php

 // created: 2024-07-03 20:39:22
$dictionary['Opportunity']['fields']['not_proceeding_reason_c']['labelValue']='Not proceeding reason';
$dictionary['Opportunity']['fields']['not_proceeding_reason_c']['enforced']='';
$dictionary['Opportunity']['fields']['not_proceeding_reason_c']['dependency']='';
$dictionary['Opportunity']['fields']['not_proceeding_reason_c']['required_formula']='equal($outcome_c,"Not Proceeding")';
$dictionary['Opportunity']['fields']['not_proceeding_reason_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['not_proceeding_reason_c']['visibility_grid']=array (
  'trigger' => 'outcome_c',
  'values' => 
  array (
    'Attempted' => 
    array (
      0 => '',
    ),
    'Contact Call Back' => 
    array (
      0 => '',
    ),
    'Not Proceeding' => 
    array (
      0 => '',
      1 => 'No Contact',
      2 => 'No Response',
      3 => 'Price',
      4 => 'Price Loading',
      5 => 'Underwriting Outcome',
      6 => 'Referred to advice',
      7 => 'Took Cover Elsewhere',
    ),
    'Contact Estimate' => 
    array (
      0 => '',
    ),
    'Contact Quote' => 
    array (
      0 => '',
    ),
    'Contact Not Proceeding' => 
    array (
      0 => '',
      1 => 'No Contact',
      2 => 'No Response',
      3 => 'Price',
      4 => 'Price Loading',
      5 => 'Underwriting Outcome',
      6 => 'Referred to advice',
      7 => 'Took Cover Elsewhere',
    ),
    'Contact Application' => 
    array (
      0 => '',
    ),
    'Contact TI Booked' => 
    array (
      0 => '',
    ),
    'Follow Up' => 
    array (
      0 => '',
    ),
    'Completed' => 
    array (
      0 => '',
    ),
    'Move To Application' => 
    array (
      0 => '',
    ),
    'Still In Underwriter' => 
    array (
      0 => '',
    ),
    'Suspense' => 
    array (
      0 => '',
    ),
    'Underwriting Completed' => 
    array (
      0 => '',
    ),
    'Attempt No Contact' => 
    array (
      0 => '',
    ),
    'Contact Member' => 
    array (
      0 => '',
    ),
    'Contact Insurer' => 
    array (
      0 => '',
    ),
    'Move To Underwriter' => 
    array (
      0 => '',
    ),
    'Sale' => 
    array (
      0 => '',
    ),
    'Continue Follow Up' => 
    array (
      0 => '',
    ),
    'Insurer Declined' => 
    array (
      0 => '',
    ),
    'Insurer Not Proceeding' => 
    array (
      0 => '',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_next_followup_c.php

 // created: 2024-07-03 21:26:04
$dictionary['Opportunity']['fields']['next_followup_c']['options']='date_range_search_dom';
$dictionary['Opportunity']['fields']['next_followup_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['next_followup_c']['labelValue']='Next FollowUp';
$dictionary['Opportunity']['fields']['next_followup_c']['calculated']='true';
$dictionary['Opportunity']['fields']['next_followup_c']['formula']='related($calls,"date_start")';
$dictionary['Opportunity']['fields']['next_followup_c']['enforced']='true';
$dictionary['Opportunity']['fields']['next_followup_c']['dependency']='';
$dictionary['Opportunity']['fields']['next_followup_c']['required_formula']='';
$dictionary['Opportunity']['fields']['next_followup_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['next_followup_c']['enable_range_search']='1';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_sale_button_c.php

 // created: 2024-07-03 21:43:27
$dictionary['Opportunity']['fields']['life_sale_button_c']['labelValue']='Sale completed';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_annual_premium_c.php

 // created: 2024-07-03 21:51:29
$dictionary['Opportunity']['fields']['life_annual_premium_c']['labelValue']='Annual premium';
$dictionary['Opportunity']['fields']['life_annual_premium_c']['enforced']='';
$dictionary['Opportunity']['fields']['life_annual_premium_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_annual_premium_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['life_annual_premium_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_annual_premium_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_total_premiums_c.php

 // created: 2024-07-03 21:52:21
$dictionary['Opportunity']['fields']['total_premiums_c']['options']='numeric_range_search_dom';
$dictionary['Opportunity']['fields']['total_premiums_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['total_premiums_c']['labelValue']='Total Premiums';
$dictionary['Opportunity']['fields']['total_premiums_c']['calculated']='1';
$dictionary['Opportunity']['fields']['total_premiums_c']['formula']='add($income_protection_premium_c,$life_cover_premium_c,$trauma_premium_c,$tpd_premium_c,$life_annual_premium_c)';
$dictionary['Opportunity']['fields']['total_premiums_c']['enforced']='1';
$dictionary['Opportunity']['fields']['total_premiums_c']['dependency']='';
$dictionary['Opportunity']['fields']['total_premiums_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['total_premiums_c']['required_formula']='';
$dictionary['Opportunity']['fields']['total_premiums_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['total_premiums_c']['enable_range_search']='1';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_ll_email_c.php

 // created: 2024-07-08 18:34:42
$dictionary['Opportunity']['fields']['ll_email_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['ll_email_c']['labelValue']='Email Address';
$dictionary['Opportunity']['fields']['ll_email_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.5',
  'searchable' => true,
);
$dictionary['Opportunity']['fields']['ll_email_c']['calculated']='1';
$dictionary['Opportunity']['fields']['ll_email_c']['formula']='related($opportunities_life_contacts_1,"email")';
$dictionary['Opportunity']['fields']['ll_email_c']['enforced']='1';
$dictionary['Opportunity']['fields']['ll_email_c']['dependency']='';
$dictionary['Opportunity']['fields']['ll_email_c']['required_formula']='';
$dictionary['Opportunity']['fields']['ll_email_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_lead_group_c.php

 // created: 2024-07-08 19:09:21
$dictionary['Opportunity']['fields']['lead_group_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['lead_group_c']['labelValue']='Lead Group';
$dictionary['Opportunity']['fields']['lead_group_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['lead_group_c']['calculated']='true';
$dictionary['Opportunity']['fields']['lead_group_c']['formula']='related($opportunities_ll_life_lead_1,"lead_group_c")';
$dictionary['Opportunity']['fields']['lead_group_c']['enforced']='true';
$dictionary['Opportunity']['fields']['lead_group_c']['dependency']='';
$dictionary['Opportunity']['fields']['lead_group_c']['required_formula']='';
$dictionary['Opportunity']['fields']['lead_group_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_lead_source.php

 // created: 2024-07-08 19:10:02
$dictionary['Opportunity']['fields']['lead_source']['len']=100;
$dictionary['Opportunity']['fields']['lead_source']['audited']=false;
$dictionary['Opportunity']['fields']['lead_source']['massupdate']=true;
$dictionary['Opportunity']['fields']['lead_source']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['lead_source']['comments']='Source of the opportunity';
$dictionary['Opportunity']['fields']['lead_source']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['lead_source']['duplicate_merge_dom_value']='1';
$dictionary['Opportunity']['fields']['lead_source']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['lead_source']['calculated']=false;
$dictionary['Opportunity']['fields']['lead_source']['dependency']=false;
$dictionary['Opportunity']['fields']['lead_source']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_life_lead_source_c.php

 // created: 2024-07-08 19:10:53
$dictionary['Opportunity']['fields']['life_lead_source_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['life_lead_source_c']['labelValue']='Life Lead Source';
$dictionary['Opportunity']['fields']['life_lead_source_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Opportunity']['fields']['life_lead_source_c']['calculated']='true';
$dictionary['Opportunity']['fields']['life_lead_source_c']['formula']='related($opportunities_ll_life_lead_1,"lead_source_c")';
$dictionary['Opportunity']['fields']['life_lead_source_c']['enforced']='true';
$dictionary['Opportunity']['fields']['life_lead_source_c']['dependency']='';
$dictionary['Opportunity']['fields']['life_lead_source_c']['required_formula']='';
$dictionary['Opportunity']['fields']['life_lead_source_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_member_code_c.php

 // created: 2024-07-08 19:14:07
$dictionary['Opportunity']['fields']['member_code_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['member_code_c']['labelValue']='Member Code';
$dictionary['Opportunity']['fields']['member_code_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.5',
  'searchable' => true,
);
$dictionary['Opportunity']['fields']['member_code_c']['calculated']='true';
$dictionary['Opportunity']['fields']['member_code_c']['formula']='related($opportunities_ll_life_lead_1,"member_code_c")';
$dictionary['Opportunity']['fields']['member_code_c']['enforced']='true';
$dictionary['Opportunity']['fields']['member_code_c']['dependency']='';
$dictionary['Opportunity']['fields']['member_code_c']['required_formula']='';
$dictionary['Opportunity']['fields']['member_code_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_opportunity_type.php

 // created: 2024-07-08 19:14:30
$dictionary['Opportunity']['fields']['opportunity_type']['default']='New Business';
$dictionary['Opportunity']['fields']['opportunity_type']['len']=100;
$dictionary['Opportunity']['fields']['opportunity_type']['massupdate']=true;
$dictionary['Opportunity']['fields']['opportunity_type']['hidemassupdate']=false;
$dictionary['Opportunity']['fields']['opportunity_type']['comments']='Type of opportunity (ex: Existing, New)';
$dictionary['Opportunity']['fields']['opportunity_type']['duplicate_merge']='enabled';
$dictionary['Opportunity']['fields']['opportunity_type']['duplicate_merge_dom_value']='1';
$dictionary['Opportunity']['fields']['opportunity_type']['merge_filter']='disabled';
$dictionary['Opportunity']['fields']['opportunity_type']['calculated']=false;
$dictionary['Opportunity']['fields']['opportunity_type']['dependency']=false;
$dictionary['Opportunity']['fields']['opportunity_type']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_mrkto2_is_won_c.php

 // created: 2025-01-08 16:10:21
$dictionary['Opportunity']['fields']['mrkto2_is_won_c']['enforced']='false';
$dictionary['Opportunity']['fields']['mrkto2_is_won_c']['readonly']='true';

 
?>
<?php
// Merged from custom/Extension/modules/Opportunities/Ext/Vardefs/sugarfield_mrkto2_is_closed_c.php

 // created: 2025-01-08 16:11:00
$dictionary['Opportunity']['fields']['mrkto2_is_closed_c']['enforced']='true';
$dictionary['Opportunity']['fields']['mrkto2_is_closed_c']['readonly']='true';

 
?>
