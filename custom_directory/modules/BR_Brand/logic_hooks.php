<?php

$hook_version = 1;
$hook_array = Array();
$hook_array['before_save'] = Array();
$hook_array['before_save'][] = Array(2, 'Update Related Leads Picture', 'custom/modules/BR_Brand/beforeBrandSave.php', 'beforeBrandSave', 'updateRelatedLeadsPicture');
?>