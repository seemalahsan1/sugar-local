<?php

class Multi_Quote_Formatting
{
	static $already_ran = false;
	static $already_ran_for_id = 0;


	function do_format_multi_quote($bean, $events, $arguments)
	{

		if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) {
			$GLOBALS['log']->fatal('Already run');
			return true;
		}
		self::$already_ran = true;

		self::$already_ran_for_id = $bean->id;

		//$GLOBALS['log']->fatal("in Rate Quotes After Save Logic hook for ID:" . $bean->id . ", arguments " . json_encode($arguments) . " , events" .  json_encode($events).  ", Session :" . json_encode($_SESSION) . ",platform " . $_SESSION['platform'] );

		if ($bean->from_itself == 1) {
			$GLOBALS['log']->fatal("Called internally so return");
			return;
		}

		if (empty($bean->leads_rq_rate_quote_1leads_ida)) {
			$GLOBALS['log']->fatal("Cannot get lead id for Rate Quote Bean :" . $bean->id);
			return;
		}
		$lead_bean = BeanFactory::retrieveBean('Leads', $bean->leads_rq_rate_quote_1leads_ida);

		if (empty($lead_bean)) {
			$GLOBALS['log']->fatal("Cannot get lead id for Rate Quote Bean :" . $bean->id);
			return;
		}

		if ($lead_bean->membership_converted_c == 1) {
			$GLOBALS['log']->fatal("LEad is already Converted, so no rate quote operation :");
			return;
		}



		if ($arguments['isUpdate'] && isset($arguments['dataChanges']['used_in_multi_quote_template_c'])) {
			//$GLOBALS['log']->fatal("in else if");
			$lead_bean->multi_quote_format_c = $this->multiple_quote_template_formatter($lead_bean->id);
			$lead_bean->save();
		}
	}

	function multiple_quote_template_formatter($lead_id)
	{
		global $app_list_strings;
		$sql = "
	            select A.id, A.total_annual_premium, A.total_annual_premium_discounted, B.rebate_tier_c, B.retained_age_based_discount_c, B.lhc_percentage_c, B.product_rate_code_desc_c, hospital_set_rate_c, ancillary_set_rate_c, total_rate_c, membership_type_c, B.payment_frequency_c, B.state_c, hospital_setcode_c, ancillary_setcode_c, B.product_rate_code_c, D.hos_grossamount_c, D.anc_grossamount_c, B.rebate_tier_text_c, B.rebate_percentage_c, B.rebate_tier_c, B.total_subsidy_amount_c, B.brand_select_c
	            from rq_rate_quote A
	            inner join rq_rate_quote_cstm B on A.id = B.id_c and A.deleted=0
	            left outer join leads_rq_rate_quote_1_c C on A.id=C.leads_rq_rate_quote_1rq_rate_quote_idb and C.deleted=0
	            left outer join pr_product_rates_cstm D on B.pr_product_rates_id_c = D.id_C
	            where
	            C.leads_rq_rate_quote_1leads_ida='$lead_id'
	            and
	            B.used_in_multi_quote_template_c=1
	            order by C.quote_order asc
	            ";
	    $result = $GLOBALS['db']->query($sql);

	    if (mysqli_num_rows($result) == 0) {
	        return "";
	    }
	    else if(mysqli_num_rows($result) == 1) {
	    	$your_quote = '<span style="font-family: arial, helvetica, sans-serif; font-size: 10pt;"><strong>Your Quote:</strong></span><br><br>';
	    }
	    else if(mysqli_num_rows($result) > 1) {
	    	$your_quote = '<span style="font-family: arial, helvetica, sans-serif; font-size: 10pt;"><strong>Your Quotes:</strong></span><br><br>';
	    }

	    $format = "";
	    $format = $your_quote . $format;

	    while ($row = $result->fetch_assoc()) {
	        $td_style = '<td style="font-family: Arial; font-size: small;">';
	        $brand_style = $row['brand_select_c'] == 'YDR2' || $row['brand_select_c'] == 'LEC';
	        $contact_membership_class = $app_list_strings['membership_class_c_list'][$row['membership_type_c']];
	        $state = $app_list_strings['state_list'][$row['state_c']];
	        $frequency = $row['payment_frequency_c'];
	        $display_text = '<span style="font-family: arial, helvetica, sans-serif;">Based on our discussion, your quote for a <strong>' . $contact_membership_class . ' policy, </strong>living in <strong> ' . $state . '</strong>, paying<strong> '. $frequency .',</strong>';
	        if((!$row['retained_age_based_discount_c'] || $row['retained_age_based_discount_c'] == 0) && (!$row['lhc_percentage_c'] || $row['lhc_percentage_c'] == 0)) {
	        	$display_text .= ' with no <a href="https://www.privatehealth.gov.au/health_insurance/surcharges_incentives/lifetime_health_cover.htm">Lifetime Health Cover</a> loading is:';
	        }
	        else if(($row['retained_age_based_discount_c'] && $row['retained_age_based_discount_c'] != 0) && ($row['lhc_percentage_c'] && $row['lhc_percentage_c'] != 0)) {
	        	$display_text .= ' with a <a href="https://www.privatehealth.gov.au/health_insurance/surcharges_incentives/lifetime_health_cover.htm">Lifetime Health Cover</a> of '. $row['lhc_percentage_c'].'% as well as an Aged Based Discount of ' . $row['retained_age_based_discount_c'] . '% applies:';
	        }
	        else if(($row['retained_age_based_discount_c'] && $row['retained_age_based_discount_c'] != 0) && (!$row['lhc_percentage_c'] || $row['lhc_percentage_c'] == 0)) {
	        	$display_text .= ' with an Age Based Discount of ' . $row['retained_age_based_discount_c'] . '% applies:';
	        }
	        else if((!$row['retained_age_based_discount_c'] || $row['retained_age_based_discount_c'] == 0) && ($row['lhc_percentage_c'] && $row['lhc_percentage_c'] != 0)) {
	        	$display_text .= ' with a <a href="https://www.privatehealth.gov.au/health_insurance/surcharges_incentives/lifetime_health_cover.htm">Lifetime Health Cover</a> of '. $row['lhc_percentage_c'].'% applies:';
	        }

	        // if ($row['brand_select_c'] == 'Main' && number_format($row['total_subsidy_amount_c'], 2) > 0) {
	        // 	$display_text .= ' <br><br>The total saving of joining on this policy during this promotional period via the subsidy offered by Avant is : $'. number_format($row['total_subsidy_amount_c'], 2) . ' ' . $frequency;
	        // }
	        
	        $format .= $display_text . '</span></span>';
	        // Begin each quote with a new table
	        $format .= '<table style="border: 1px solid #0055A2; font-family: Arial; font-size: 10pt; margin-bottom: 20px;" border="1" cellspacing="2" cellpadding="5" align="left" width="100%"><tbody>';
	        $format .= '<tr style="background-color: #ff6600;">'
	                . $td_style . '<strong>Hospital:</strong></td>'
	                . $td_style . '<strong>Extras:</strong></td>'
	                . $td_style . '<strong>Rebate Tier:</strong></td>';
	        if($row['retained_age_based_discount_c'] && $row['retained_age_based_discount_c'] != 0) {
	        	$format .= $td_style . '<strong>ABD%</strong></td>';
	        }
	        if($row['lhc_percentage_c'] && $row['lhc_percentage_c'] != 0) {
	        	$format .= $td_style . '<strong>LHC%</strong></td>';
	        }       
	        $format .= $td_style . (($row['brand_select_c'] == 'YDR2' || $row['brand_select_c'] == 'LEC') ? '<strong>Standard Premium:</strong></td>' : '<strong>Hospital Premium:</strong></td>')
	                . $td_style . (($row['brand_select_c'] == 'YDR2' || $row['brand_select_c'] == 'LEC') ? '<strong>Your subsidised savings:</strong></td>' : '<strong>Extras Premium:</strong></td>');
	        $future_rate_quote = number_format($this->getFutureQuotes($lead_id , $row['id'], '', $row['product_rate_code_c']), 2);    
	        if ($row['brand_select_c'] == 'YDR2' || $row['brand_select_c'] == 'LEC') {
	        	$format .= $td_style . '<strong>What you pay:</strong></td>';
	        	if($future_rate_quote > 0 && $future_rate_quote && $future_rate_quote != 0) {
					$format .= $td_style . '<strong>Total Premium After April 1st:</strong></td>';	
				}
	        }
	        else {
	        	if($future_rate_quote == 0 || $future_rate_quote == '') {
					$format .= $td_style . '<strong>Total Premium:</strong></td>';	
				}
				else {
					$format .= $td_style . '<strong>Total Premium Before April 1st:</strong></td>';
				
					$format .= $td_style . '<strong>Total Premium After April 1st:</strong></td>';
				}
	        }
	        if($frequency && $frequency != 'Yearly' && number_format($row['total_annual_premium_discounted'], 2) != 0) {
	        	$format .= $td_style . '<strong>Total Annual Premium with 2.5% Discount:</strong></td>';

	        	if($future_rate_quote && $future_rate_quote != 0) {
	        		$format .= $td_style . '<strong>Total Annual Premium with 2.5% Discount After April 1st:</strong></td>';
	        	
	        	}
	        }       
	        $format .= '</tr>';        
	        // Content filling
	        $temp_frequency = $GLOBALS['app_list_strings']['frequency_list'][$row['payment_frequency_c']] ?? 'monthly';
	        if (strpos($temp_frequency, "ly")) {
	            $temp_frequency = substr($temp_frequency, 0, strpos($temp_frequency, "ly")) . "*";
	        }
	        $temp_frequency = strtolower($temp_frequency);

	        $temp_rebate = $row['rebate_tier_text_c'];
	        if (strpos($temp_rebate, ">")) {
	            $temp_rebate = substr($temp_rebate, 0, strpos($temp_rebate, ">"));
	        }
	        $temp_rebate = trim($temp_rebate);

	        // Row entries
	        $format .= '<tr>'
	                . $td_style . $GLOBALS['app_list_strings']['hospital_setcode_list'][$row['hospital_setcode_c']] . '</td>'
	                . $td_style . $GLOBALS['app_list_strings']['ancillary_setcode_list'][$row['ancillary_setcode_c']] . '</td>'
	                . $td_style . $temp_rebate . '</td>';
	        if($row['retained_age_based_discount_c'] && $row['retained_age_based_discount_c'] != 0) {
	        	$format .= $td_style . $row['retained_age_based_discount_c'] . '</td>';
	        }
	        if($row['lhc_percentage_c'] && $row['lhc_percentage_c'] != 0) {
	        	$format .= $td_style . $row['lhc_percentage_c'] . '</td>';
	        }
	        if ($row['brand_select_c'] == 'YDR2' || $row['brand_select_c'] == 'LEC') {
	            $format .= $td_style . '$' . number_format($row['total_rate_c'] + $row['total_subsidy_amount_c'], 2) . " per $temp_frequency</td>"
	                    . $td_style . '$' . number_format($row['total_subsidy_amount_c'], 2) . " per $temp_frequency</td>";
	        } else {
	            $format .= $td_style . '$' . number_format($row['hospital_set_rate_c'], 2) . " per $temp_frequency</td>"
	                    . $td_style . '$' . number_format($row['ancillary_set_rate_c'], 2) . " per $temp_frequency</td>";
	        }

	        if($future_rate_quote == 0 || $future_rate_quote == '') {
				$format .= "$td_style<strong>$" . number_format($row['total_rate_c'], 2) .  " per $temp_frequency</strong></td>";	
			}
			else {
				$format .= "$td_style<strong>$" . number_format($row['total_rate_c'], 2) .  " per $temp_frequency</strong></td>";
			
				$format .= "$td_style<strong>$" . number_format($this->getFutureQuotes($lead_id , $row['id'], '', $row['product_rate_code_c']), 2) .  " per $temp_frequency</strong></td>";
			}
			if($frequency && $frequency != 'Yearly' && number_format($row['total_annual_premium_discounted'], 2) != 0) {
	        	$format .= "$td_style$" . number_format($row['total_annual_premium_discounted'], 2) .  " per year*</td>";
	        	
	        	if($future_rate_quote && $future_rate_quote != 0) {
	        		$format .= "$td_style$" . number_format($this->getFutureQuotes($lead_id , $row['id'], 'Yearly', $row['product_rate_code_c']), 2)  .  " per year*</td>";
	        	
	        	}
	        }
			$format .= '</tr>';

	        // End the current table for this quote
	        $format .= '</tbody></table>';
	        if ($row['brand_select_c'] == 'Main' && number_format($row['total_subsidy_amount_c'], 2) > 0) {
			    $format .= '<span style="font-family: arial, helvetica, sans-serif; text-decoration: underline;">';
			    $format .= ' <br><br>The total saving of joining on this policy during this promotional period via the subsidy offered by Avant is : $'. number_format($row['total_subsidy_amount_c'], 2) . ' ' . $frequency . '</span><br><br>';
			}
	    }
		// Check if the last part of the string is '<br>' and remove it if it exists
		if (substr($format, -4) === '<br>') {
		    $format = substr($format, 0, -4); // Remove the last <br>
		}
	    return $format;
	}

	function getFutureQuotes($lead_id, $rate_quote_id, $frequency, $product_rate_code) {
		$rateQuoeteBean = BeanFactory::retrieveBean('RQ_Rate_Quote', $rate_quote_id);
		$date = new DateTime($rateQuoeteBean->policy_start_date_c);
		$formattedDate = $date->format('d\/m\/Y');
		$args = array(
			"policy_start_date"=> $formattedDate,
			"state_dropdown"=> $rateQuoeteBean->state_c,
			"class_dropdown"=> $rateQuoeteBean->membership_type_c,
			"hospital_dropdown"=> $rateQuoeteBean->hospital_setcode_c,
			"extra_dropdown"=> $rateQuoeteBean->ancillary_setcode_c,
			"rebate_tier_dropdown"=> $rateQuoeteBean->rebate_tier_c,
			"rebate_level_dropdown"=> $rateQuoeteBean->rebate_level_c,
			"lhc_percentage"=> $rateQuoeteBean->lhc_percentage_c,
			"retained_age_based_discount_percentage"=> $rateQuoeteBean->retained_age_based_discount_c,
			"payment_frequency"=> $frequency == '' ? $rateQuoeteBean->payment_frequency_c : 'Yearly',
			"is_discount_included"=> (bool) $rateQuoeteBean->is_discount_included_c,
			"max_age"=> $rateQuoeteBean->oldest_age_c,
			"lead_id" => $lead_id,
			"brand_select" => $rateQuoeteBean->brand_select_c,

		);
		require_once("custom/modules/RQ_Rate_Quote/clients/base/api/getQuoteInformationAlternate.php");
		$quoteObj = new getQuoteInformationAlternate();
		$response = $quoteObj->getQuoteInformationAlternateFunc($api,$args);
		$netAmount = $this->getNetAmount($response, $rateQuoeteBean->product_rate_code_c);
		return $netAmount;
	}

	function getNetAmount($response, $product_rate_code) {
	    // Check if the 'future_product_output' key exists and is an array
	    if (isset($response['future_product_output']) && is_array($response['future_product_output'])) {
	        // Loop through each item in 'future_product_output'
	        foreach ($response['future_product_output'] as $product) {
	            // Check if this product has a matching product_rate_code
	            if (isset($product['product_rate_code']) && $product['product_rate_code'] === $product_rate_code) {
	                // Check if 'output' exists and is an array
	                if (isset($product['output']) && is_array($product['output'])) {
	                    // Check if 'netamount_c' exists within 'output'
	                    if (isset($product['output']['netamount_c'])) {
	                        // Return the net amount if the product_rate_code matches
	                        return $product['output']['netamount_c'];
	                    } else {
	                        $GLOBALS['log']->fatal("Net amount not found in the output for product_rate_code: " . $product_rate_code);
	                        return null;
	                    }
	                } else {
	                    $GLOBALS['log']->fatal("Output array not found in the product data for product_rate_code: " . $product_rate_code);
	                }
	            }
	        }
	    } else {
	        $GLOBALS['log']->fatal("Future product output not found or is not an array.");
	    }
	    // Return null if no matching product_rate_code was found or errors occurred
	    return null;
	}


	function getYearlyCalculatedPremium($frequency, $total_prem) {
		// Initialize yearly premium
	    $total_y_prem = 0;
	    $total_prem = str_replace(',', '', $total_prem);

	    // Convert the cleaned string to a float
	    $total_prem = floatval($total_prem);
	    // Calculate yearly premium based on the payment frequency
	    if ($frequency == 'Monthly') {
	        $total_y_prem = ($total_prem / 30)  * 365; // 12 months in a year
	    } else if ($frequency == 'Quarterly') {
	        $total_y_prem = ($total_prem / 90) * 365; // 4 quarters in a year
	    } else if ($frequency == '6 Monthly' || $frequency == 'SixMonthly') {
	        $total_y_prem = ($total_prem / 182) * 365; // 2 six-month periods in a year
	    }

	    // Applying a 2.5% discount to the calculated yearly premium
	    $discounted_total_y_prem = $total_y_prem * 0.975; // 100% - 2.5% = 97.5% or 0.975 in decimal
	    $discounted_total_y_prem = round($discounted_total_y_prem, 2);

	    // Return the discounted yearly premium
	    return $discounted_total_y_prem;
	}


}
