<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class markQuoteforEmail extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('Leads', 'markQuoteforEmail'),

                //endpoint variables
                'jsonParams' => array('filter'),

                //method to call
                'method' => 'markQuoteforEmailFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'markQuoteforEmail',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function markQuoteforEmailFunc($api, $args)
    {

			
			global $current_user;
			$response=array();
			$response['status']="Error";
			$response['msg']="";
			
			
			//$GLOBALS['log']->fatal("api argument parameter  " .  json_encode($args));
			
			$lead_id=$args['lead_id'];
			$quote_list=$args['quote_list'];
			
						
			if(count($quote_list)==0)
			{
				$response['status']="Error";
				$response['msg']="At least 1 Quote need to be selected.";
				return $response;
			}	
			$in_quote_statement="";
			foreach($quote_list as $key => $val)
			{
				if(!empty($in_quote_statement))
				{
					$in_quote_statement .=",";
				}
				$in_quote_statement .="'$val'";
			}
			$lead_bean=BeanFactory::retrieveBean("Leads", $lead_id);
			if(empty($lead_bean))
			{
				$response['status']="Error";
				$response['msg']="Lead record cannot be fetached. Please try again.";
				return $response;
			}
			
			$sql="update leads_cstm A,  leads_rq_rate_quote_1_c B, rq_rate_quote C, rq_rate_quote_cstm D
					set
					D.used_in_multi_quote_template_c=1
					where
					A.id_c=B.leads_rq_rate_quote_1leads_ida
					and
					B.leads_rq_rate_quote_1rq_rate_quote_idb=C.id
					and
					C.id=D.id_c
					and
					A.id_c='$lead_id' and B.deleted=0 and C.deleted=0
					and
					C.id in ($in_quote_statement)";
			
			$GLOBALS['db']->query($sql);
			
			$sql="update leads_cstm A,  leads_rq_rate_quote_1_c B, rq_rate_quote C, rq_rate_quote_cstm D
					set
					D.used_in_multi_quote_template_c=0
					where
					A.id_c=B.leads_rq_rate_quote_1leads_ida
					and
					B.leads_rq_rate_quote_1rq_rate_quote_idb=C.id
					and
					C.id=D.id_c
					and
					A.id_c='$lead_id' and B.deleted=0 and C.deleted=0
					and
					C.id not in ($in_quote_statement)";
			
			$GLOBALS['db']->query($sql);
			
			require_once("custom/modules/RQ_Rate_Quote/multi_quote_formatting.php");
			
			$multi_qute_formatter = new Multi_Quote_Formatting();
			
			$lead_bean->multi_quote_format_c = $multi_qute_formatter->multiple_quote_template_formatter($lead_id);
			$GLOBALS['log']->fatal("forkat  asvaslass" . $lead_bean->multi_quote_format_c);
			
			$lead_bean->save();
			
			$response['status']="OK";
			$response['msg']="Lead record has been saved.";
			return $response;
			
			
			
		
			
	}


				



}