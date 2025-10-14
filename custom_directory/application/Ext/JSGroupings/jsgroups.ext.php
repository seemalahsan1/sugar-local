<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/application/Ext/JSGroupings/assign_target_list_action.php


foreach ($js_groupings as $key => $groupings)
{
    foreach  ($groupings as $file => $target)
    {
         //if the target grouping is found
        if ($target == 'include/javascript/pmse.designer.min.js')
        {
            //append the custom JavaScript file
            $js_groupings[$key]['custom/include/javascript/pmse/assign_target_list_action.js'] = 'include/javascript/pmse.designer.min.js';
        }
        break;
    }
}
?>
<?php
// Merged from custom/Extension/application/Ext/JSGroupings/addCssLoaderPlugin.php


if (isset($js_groupings)) {
    // Loop through the groupings to find grouping file you want to append to
    foreach ($js_groupings as $key => $groupings) {
        foreach  ($groupings as $file => $target) {
            // if the target grouping is found
            if ($target == 'include/javascript/sugar_grp7.min.js') {
                // append the custom JavaScript file to existing grouping
                $js_groupings[$key]['custom/include/javascript/sugar7/plugins/CssLoader.js'] = 'include/javascript/sugar_grp7.min.js';
            }

            break;
        }
    }
}

?>
