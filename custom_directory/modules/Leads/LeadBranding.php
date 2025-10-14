<?php

if (!defined('sugarEntry') || !sugarEntry)
    die('Not A Valid Entry Point');

Class LeadBranding {

    static $already_ran = false;
    static $already_ran_for_id = 0;

    function applyBranding(&$bean, $event, $argument) {

        if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) {
            $GLOBALS['log']->fatal('Lead Branding already run');
            return true;
        }

        self::$already_ran = true;
        self::$already_ran_for_id = $bean->id;

        /*
         * When the Brand is changed in a Lead,
         */
        if ($bean->brand_select_c != $bean->fetched_row['brand_select_c']) {
            
            /*
             *  All previous quotes will mark as Invalid and uncheck the field used_in_multiqute in the RQ_Rate_Quote  module.
             */
            if ($bean->load_relationship('leads_rq_rate_quote_1')) {
                $quotes = $bean->leads_rq_rate_quote_1->getBeans();
                foreach ($quotes as $key => $quote_id) {
                    $GLOBALS['db']->query("UPDATE rq_rate_quote_cstm SET used_in_multi_quote_template_c = 0, status_c = 'Invalid' WHERE id_C = '$quote_id->id'");
                }
            }
            
            /*
             * Clearing Some fields from Final Quote Tab on brand change
             */

            /*
             * Update Avator from Brand module
             */
            $bean->quote_state_c = null;
            $bean->membership_class_c = null;
            $bean->oldest_age_c = null;
            $bean->frequency_c = null;
            $bean->rebate_tier_c = null;
            $bean->rebate_percentage_c = null;
            $bean->hospital_setcode_c = null;
            $bean->ancillary_setcode_c = null;
            $bean->product_rate_code_c = null;
            $bean->product_rate_code_desc_c = null;
            $bean->hospital_set_rate_c = null;
            $bean->ancillary_set_rate_c = null;
            $bean->total_rate_c = null;
            $bean->est_lhc_amount_c = null;
            $bean->retained_age_based_discount_c = null;
            $bean->rq_rate_quote_id_c = null;
   
            

            $id = $bean->id;
            $db = $GLOBALS['db'];
            $brandImage = '';
            $qrBrandInfo = 'SELECT bc.brand_image_c
                FROM br_brand b
                JOIN br_brand_cstm bc ON b.id = bc.id_c
		WHERE brand_c = "' . $bean->brand_select_c . '" AND b.deleted = 0;';
            $rsBrandInfo = $db->query($qrBrandInfo);
            if (mysqli_num_rows($rsBrandInfo) > 0) {
                $brandInfo = array();
                while ($row = $rsBrandInfo->fetch_assoc()) {
                    $GLOBALS['log']->fatal('$row', $row);
                    $brandImage = $row['brand_image_c'];
                }
                $GLOBALS['log']->fatal('$brandImage', $brandImage);
                $bean->picture = $brandImage;
            }
        }
    }

}

?>