<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_name.php

 // created: 2018-05-04 11:29:04
$dictionary['CRD_CardToken']['fields']['name']['len']='255';
$dictionary['CRD_CardToken']['fields']['name']['audited']=false;
$dictionary['CRD_CardToken']['fields']['name']['massupdate']=false;
$dictionary['CRD_CardToken']['fields']['name']['importable']='false';
$dictionary['CRD_CardToken']['fields']['name']['duplicate_merge']='disabled';
$dictionary['CRD_CardToken']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['CRD_CardToken']['fields']['name']['merge_filter']='disabled';
$dictionary['CRD_CardToken']['fields']['name']['unified_search']=false;
$dictionary['CRD_CardToken']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['CRD_CardToken']['fields']['name']['calculated']='true';
$dictionary['CRD_CardToken']['fields']['name']['formula']='concat(related($leads_crd_cardtoken_1,"name"),"-",toString($expiry_month_c),"-",toString($expiry_year_c))';
$dictionary['CRD_CardToken']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_card_holder_name_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['card_holder_name_c']['labelValue']='Card Holder Name';
$dictionary['CRD_CardToken']['fields']['card_holder_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['card_holder_name_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['card_holder_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_agreement_detail_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['labelValue']='Agreement Detail';
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['dependency']='isInList($card_type_c,createList("JCB","Diners","American Express"))';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_card_type_c.php

 // created: 2018-05-23 16:13:31
$dictionary['CRD_CardToken']['fields']['card_type_c']['labelValue']='Card Type';
$dictionary['CRD_CardToken']['fields']['card_type_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['card_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_from_lead_c.php

 // created: 2018-07-12 10:12:42
$dictionary['CRD_CardToken']['fields']['from_lead_c']['labelValue']='From Lead';
$dictionary['CRD_CardToken']['fields']['from_lead_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['from_lead_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_expiry_month_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['expiry_month_c']['labelValue']='Expiry Month';
$dictionary['CRD_CardToken']['fields']['expiry_month_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['expiry_month_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/leads_crd_cardtoken_1_CRD_CardToken.php

// created: 2017-12-04 17:07:43
$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1"] = array (
  'name' => 'leads_crd_cardtoken_1',
  'type' => 'link',
  'relationship' => 'leads_crd_cardtoken_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'side' => 'right',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_CRD_CARDTOKEN_TITLE',
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link-type' => 'one',
);
$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1_name"] = array (
  'name' => 'leads_crd_cardtoken_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link' => 'leads_crd_cardtoken_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1leads_ida"] = array (
  'name' => 'leads_crd_cardtoken_1leads_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_CRD_CARDTOKEN_TITLE_ID',
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link' => 'leads_crd_cardtoken_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_response_text_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['response_text_c']['labelValue']='Response Text';
$dictionary['CRD_CardToken']['fields']['response_text_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['response_text_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['response_text_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_valid_status_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['valid_status_c']['labelValue']='Valid Status';
$dictionary['CRD_CardToken']['fields']['valid_status_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['valid_status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_crn_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['crn_c']['labelValue']='CRN';
$dictionary['CRD_CardToken']['fields']['crn_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['crn_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['crn_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_cardno_c.php

 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['cardno_c']['labelValue']='CardNo';
$dictionary['CRD_CardToken']['fields']['cardno_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['cardno_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['cardno_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/leads_crd_cardtoken_1_CRD_CardToken_required.php

// created: 2017-12-04 17:07:43

$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1_name"]["required"] = true;

?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/make_search_disable.php


$dictionary['CRD_CardToken']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['CRD_CardToken']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);

?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_lead_card_no_c.php

 // created: 2023-09-21 18:26:07
$dictionary['CRD_CardToken']['fields']['lead_card_no_c']['labelValue']='Lead Card No';
$dictionary['CRD_CardToken']['fields']['lead_card_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['lead_card_no_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['lead_card_no_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['lead_card_no_c']['required_formula']='';
$dictionary['CRD_CardToken']['fields']['lead_card_no_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['CRD_CardToken']['full_text_search']=false;

?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_expiry_year_c.php


$dictionary['CRD_CardToken']['fields']['expiry_year_c']['labelValue']='Expiry Year';
$dictionary['CRD_CardToken']['fields']['expiry_year_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['expiry_year_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['expiry_year_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['expiry_year_c']['help']='Enter 4 digits for year';


 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_temp_crn_c.php

 // created: 2025-04-10 18:35:05
$dictionary['CRD_CardToken']['fields']['temp_crn_c']['labelValue']='Temporary CRN';
$dictionary['CRD_CardToken']['fields']['temp_crn_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['temp_crn_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['temp_crn_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['temp_crn_c']['required_formula']='';
$dictionary['CRD_CardToken']['fields']['temp_crn_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Vardefs/sugarfield_card_status_c.php

 // created: 2025-04-10 18:35:23
$dictionary['CRD_CardToken']['fields']['card_status_c']['labelValue']='Card Status';
$dictionary['CRD_CardToken']['fields']['card_status_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['card_status_c']['dependency']='';
$dictionary['CRD_CardToken']['fields']['card_status_c']['required_formula']='';
$dictionary['CRD_CardToken']['fields']['card_status_c']['readonly_formula']='';
$dictionary['CRD_CardToken']['fields']['card_status_c']['visibility_grid']=array (
);

 
?>
