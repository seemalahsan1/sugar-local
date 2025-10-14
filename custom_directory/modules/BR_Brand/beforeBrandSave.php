<?php

if (!defined('sugarEntry') || !sugarEntry)
    die('Not A Valid Entry Point');

Class beforeBrandSave {

    function updateRelatedLeadsPicture($bean, $event, $argument) {
        /*
         * When the Brand is changed, change lead picture in all leads using this brand
         */
        if ($bean->brand_c != $bean->fetched_row['brand_c'] || $bean->brand_image_c != $bean->fetched_row['brand_image_c']) {
            $GLOBALS['db']->query("UPDATE leads, leads_cstm SET leads.picture = '$bean->brand_image_c' WHERE leads.id = leads_cstm.id_c AND leads_cstm.brand_select_c = '$bean->brand_c' AND leads.deleted = 0");
        }
    }

}

?>