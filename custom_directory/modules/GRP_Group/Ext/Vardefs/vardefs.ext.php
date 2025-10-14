<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/grp_group_rq_rate_quote_1_GRP_Group.php

// created: 2018-04-18 13:10:33
$dictionary["GRP_Group"]["fields"]["grp_group_rq_rate_quote_1"] = array (
  'name' => 'grp_group_rq_rate_quote_1',
  'type' => 'link',
  'relationship' => 'grp_group_rq_rate_quote_1',
  'source' => 'non-db',
  'module' => 'RQ_Rate_Quote',
  'bean_name' => 'RQ_Rate_Quote',
  'vname' => 'LBL_GRP_GROUP_RQ_RATE_QUOTE_1_FROM_GRP_GROUP_TITLE',
  'id_name' => 'grp_group_rq_rate_quote_1grp_group_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/grp_group_leads_1_GRP_Group.php

// created: 2018-03-22 12:12:02
$dictionary["GRP_Group"]["fields"]["grp_group_leads_1"] = array (
  'name' => 'grp_group_leads_1',
  'type' => 'link',
  'relationship' => 'grp_group_leads_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_GRP_GROUP_TITLE',
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_group_type_c.php

 // created: 2017-11-24 13:20:32
$dictionary['GRP_Group']['fields']['group_type_c']['labelValue']='Group Type';
$dictionary['GRP_Group']['fields']['group_type_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['GRP_Group']['fields']['group_type_c']['enforced']='';
$dictionary['GRP_Group']['fields']['group_type_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_isactive_c.php

 // created: 2017-11-24 13:19:31
$dictionary['GRP_Group']['fields']['isactive_c']['labelValue']='IsActive';
$dictionary['GRP_Group']['fields']['isactive_c']['enforced']='';
$dictionary['GRP_Group']['fields']['isactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/grp_group_mem_membership_1_GRP_Group.php

// created: 2017-11-24 15:13:27
$dictionary["GRP_Group"]["fields"]["grp_group_mem_membership_1"] = array (
  'name' => 'grp_group_mem_membership_1',
  'type' => 'link',
  'relationship' => 'grp_group_mem_membership_1',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => 'mem_Membership',
  'vname' => 'LBL_GRP_GROUP_MEM_MEMBERSHIP_1_FROM_GRP_GROUP_TITLE',
  'id_name' => 'grp_group_mem_membership_1grp_group_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_group_code_c.php

 // created: 2017-11-24 13:18:56
$dictionary['GRP_Group']['fields']['group_code_c']['labelValue']='Group Code';
$dictionary['GRP_Group']['fields']['group_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['GRP_Group']['fields']['group_code_c']['enforced']='';
$dictionary['GRP_Group']['fields']['group_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_frequencies_c.php

 // created: 2017-11-24 13:21:56
$dictionary['GRP_Group']['fields']['frequencies_c']['labelValue']='Frequencies';
$dictionary['GRP_Group']['fields']['frequencies_c']['dependency']='';
$dictionary['GRP_Group']['fields']['frequencies_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_effective_date_c.php

 // created: 2017-11-24 13:20:02
$dictionary['GRP_Group']['fields']['effective_date_c']['labelValue']='Effective Date';
$dictionary['GRP_Group']['fields']['effective_date_c']['enforced']='';
$dictionary['GRP_Group']['fields']['effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_name.php

 // created: 2017-11-24 13:19:15
$dictionary['GRP_Group']['fields']['name']['len']='255';
$dictionary['GRP_Group']['fields']['name']['audited']=false;
$dictionary['GRP_Group']['fields']['name']['massupdate']=false;
$dictionary['GRP_Group']['fields']['name']['unified_search']=false;
$dictionary['GRP_Group']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['GRP_Group']['fields']['name']['calculated']=false;

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_brand_select_c.php

 // created: 2020-03-07 10:40:56
$dictionary['GRP_Group']['fields']['brand_select_c']['labelValue']='Brand';
$dictionary['GRP_Group']['fields']['brand_select_c']['dependency']='';
$dictionary['GRP_Group']['fields']['brand_select_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/make_search_disable.php


$dictionary['GRP_Group']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['GRP_Group']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);

?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/more_readonly_fields.php

//crmupdate
//crmupdate

$dictionary['GRP_Group']['fields']['brand_select_c']['readonly']=true;




?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_isdefault_c.php

 // created: 2017-11-24 13:21:25
$dictionary['GRP_Group']['fields']['isdefault_c']['labelValue']='Is Default';
$dictionary['GRP_Group']['fields']['isdefault_c']['enforced']='';
$dictionary['GRP_Group']['fields']['isdefault_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_ispayrollnumberrequired_c.php

 // created: 2017-11-24 13:20:50
$dictionary['GRP_Group']['fields']['ispayrollnumberrequired_c']['labelValue']='Is Payroll Number Required';
$dictionary['GRP_Group']['fields']['ispayrollnumberrequired_c']['enforced']='';
$dictionary['GRP_Group']['fields']['ispayrollnumberrequired_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/sugarfield_payrollnumbertype_c.php

 // created: 2017-11-24 13:21:07
$dictionary['GRP_Group']['fields']['payrollnumbertype_c']['labelValue']='Payroll Number Type';
$dictionary['GRP_Group']['fields']['payrollnumbertype_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['GRP_Group']['fields']['payrollnumbertype_c']['enforced']='';
$dictionary['GRP_Group']['fields']['payrollnumbertype_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/GRP_Group/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['GRP_Group']['full_text_search']=false;

?>
