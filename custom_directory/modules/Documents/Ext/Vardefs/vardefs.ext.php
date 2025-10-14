<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Documents/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/Documents/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/Documents/Ext/Vardefs/make_search_disable.php


$dictionary['Document']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Document']['fields']['document_name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/Documents/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/Documents/Ext/Vardefs/ll_life_lead_documents_1_Documents.php

// created: 2023-11-14 11:15:27
$dictionary["Document"]["fields"]["ll_life_lead_documents_1"] = array (
  'name' => 'll_life_lead_documents_1',
  'type' => 'link',
  'relationship' => 'll_life_lead_documents_1',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'side' => 'right',
  'vname' => 'LBL_LL_LIFE_LEAD_DOCUMENTS_1_FROM_DOCUMENTS_TITLE',
  'id_name' => 'll_life_lead_documents_1ll_life_lead_ida',
  'link-type' => 'one',
);
$dictionary["Document"]["fields"]["ll_life_lead_documents_1_name"] = array (
  'name' => 'll_life_lead_documents_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LL_LIFE_LEAD_DOCUMENTS_1_FROM_LL_LIFE_LEAD_TITLE',
  'save' => true,
  'id_name' => 'll_life_lead_documents_1ll_life_lead_ida',
  'link' => 'll_life_lead_documents_1',
  'table' => 'll_life_lead',
  'module' => 'LL_Life_Lead',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["Document"]["fields"]["ll_life_lead_documents_1ll_life_lead_ida"] = array (
  'name' => 'll_life_lead_documents_1ll_life_lead_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LL_LIFE_LEAD_DOCUMENTS_1_FROM_DOCUMENTS_TITLE_ID',
  'id_name' => 'll_life_lead_documents_1ll_life_lead_ida',
  'link' => 'll_life_lead_documents_1',
  'table' => 'll_life_lead',
  'module' => 'LL_Life_Lead',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Documents/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Document']['full_text_search']=false;

?>
