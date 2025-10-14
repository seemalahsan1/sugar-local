<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class getAllExistingQuote extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request type
                'reqType' => 'GET',

                //endpoint path
                'path' => array('Leads', 'getAllExistingQuote', '?'),

                //endpoint variables
                'pathVars' => array('', '', 'leadid'),

                //method to call
                'method' => 'getAllExistingQuoteFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getAllExistingQuote',
            ),
            //PUT
            'updateQuotesOrder' => array(
                //request type
                'reqType' => 'POST',

                //endpoint path
                'path' => array('Leads', 'updateQuotesOrder', '?'),

                //endpoint variables
                'pathVars' => array('', '', 'leadid'),

                //method to call
                'method' => 'updateQuotesOrder',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'updateQuotesOrder',
            ),
        );
    }
    /**
     * Method to be used to update quotes orders
     */
    public function updateQuotesOrder($api, $args)
    {
        $lead_id = $args['leadid'];
        foreach ($args['quotes_ids'] as $order => $quotes_id) {
            $GLOBALS['db']->query("UPDATE leads_rq_rate_quote_1_c SET quote_order = '$order' where leads_rq_rate_quote_1rq_rate_quote_idb = '$quotes_id' AND leads_rq_rate_quote_1leads_ida = '$lead_id'");
        }
    }
    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getAllExistingQuoteFunc($api, $args)
    {

			global $db;
			$lead_id = $args['leadid'];
			$response = array();
			$response["count"]=0;
			$response["quote_info"]=array();
			
			/******* get all existing Quote information */

			$sql="select B.quote_order, C.id, C.name, D.total_rate_c, D.state_c, D.membership_type_c,D.hospital_setcode_c,D.ancillary_setcode_c, D.hospital_set_rate_c,D.ancillary_set_rate_c, D.product_rate_code_desc_c, ifnull(D.used_in_multi_quote_template_c,0) as used_in_multi_quote_template_c, D.product_rate_code_c,D.payment_frequency_c
			from leads A, leads_rq_rate_quote_1_c B,  rq_rate_quote C, rq_rate_quote_cstm D
			where
			A.id=B.leads_rq_rate_quote_1leads_ida
			and
			B.leads_rq_rate_quote_1rq_rate_quote_idb=C.id
			and
			C.id=D.id_c
			and
			A.id='$lead_id' and B.deleted=0 AND D.status_c != 'Invalid' AND C.deleted=0 order by B.quote_order asc";
			
			$result_existing_quote=$GLOBALS['db']->query($sql);		
			
			
			if(mysqli_num_rows($result_existing_quote) > 0 )
			{
				$response["count"]= mysqli_num_rows($result_existing_quote);
				while($row=$result_existing_quote->fetch_assoc())
				{
					$response["quote_info"][]=array(
						"quote_id" => $row["id"],
						"quote_name" => $row["name"],
						"quote_total" => number_format($row["total_rate_c"],2),
						"quote_state" => $GLOBALS['app_list_strings']['state_list'][$row["state_c"]],
						"quote_class" => $GLOBALS['app_list_strings']['membership_class_c_list'][$row["membership_type_c"]],
						"quote_hos_prod" => $GLOBALS['app_list_strings']['hospital_setcode_list'][$row["hospital_setcode_c"]],
						"quote_extra_prod" => $GLOBALS['app_list_strings']['ancillary_setcode_list'][$row["ancillary_setcode_c"]],
						"quote_hos_rate" => $row["hospital_set_rate_c"],
						"quote_extra_rate" => $row["ancillary_set_rate_c"],
						"quote_product_rate_code_desc" => $row["product_rate_code_desc_c"],
						"quote_product_rate_code" => $row["product_rate_code_c"],
						"quote_used_in_multi_quote_template" =>$row['used_in_multi_quote_template_c'],
						"quote_payment_frequency" =>$GLOBALS['app_list_strings']['frequency_list'][$row['payment_frequency_c']]
						
						
						
					);
				}
			}
			
	
		
		
			return $response;   
		
			
	}


				



}