<?php
// Do not store anything in this file that is not part of the array or the hook version.  This file will	
// be automatically rebuilt in the future. 
 $hook_version = 1; 
$hook_array = Array(); 
$hook_array['before_save'] = Array(); 
$hook_array['before_save'][] = Array(1, 'mark_used_rate_quote', 'custom/modules/RQ_Rate_Quote/mark_used_rate_quote.php','Mark_Used_Rate_Quote', 'do_mark_used_rate_quote');

$hook_array['after_save'] = Array(); 
$hook_array['after_save'][] = Array(1, 'Multi Quote Format', 'custom/modules/RQ_Rate_Quote/multi_quote_formatting.php','Multi_Quote_Formatting', 'do_format_multi_quote');


?>