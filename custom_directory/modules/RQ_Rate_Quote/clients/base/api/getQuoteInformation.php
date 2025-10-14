<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class getQuoteInformation extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('RQ_Rate_Quote', 'getQuoteInformation'),

                //endpoint variables
                'jsonParams' => array('filter'),

                //method to call
                'method' => 'getQuoteInformationFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getQuoteInformation',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getQuoteInformationFunc($api, $args)
    {

			
			global $current_user;
			$response=array();
			$response['status']="Error";
			$response['msg']="";
			
			$GLOBALS['log']->fatal("Current user is  " .  $current_user->first_name);
			$GLOBALS['log']->fatal("api argument parameter  " .  json_encode($args));
			
			$policy_start_date=$args['policy_start_date'];
			$policy_start_date=explode("/",$policy_start_date);
			$policy_start_date=$policy_start_date[2] ."/" . $policy_start_date[1] . "/" . $policy_start_date[0] ;
			
			//$state_dropdown=$args['state_dropdown'];
			//$class_dropdown=$args['class_dropdown'];
			//$hospital_dropdown=$args['hospital_dropdown'];
			//$extra_dropdown=$args['extra_dropdown'];
			$max_age=$args['max_age'];
			$rebate_tier_dropdown=$args['rebate_tier_dropdown'];
			//$rebate_level_dropdown=$args['rebate_level_dropdown'];
			$lhc_percentage=$args['lhc_percentage'];
			$retained_age_based_discount_percentage=$args['retained_age_based_discount_percentage'];
			$payment_frequency=$args['payment_frequency'];
			$is_discount_included=$args['is_discount_included'];
			$lead_id=$args["lead_id"];
			if(!empty($lead_id))
			{
				
				$lead_bean=BeanFactory::retrieveBean('Leads',$lead_id);
				
				if(empty($lead_bean))
				{
					$response['status']="Error";
					$response['msg']="Lead Record Cannot be fectched. Pleas try again";
					return $response;		
				}
				
				if(property_exists($lead_bean,"avant_member_c"))
				{
					$eligibility_reasoncode=$lead_bean->avant_member_c;
				}
				
				if(property_exists($lead_bean,"eligilibilty_detail_c"))
				{
					$eligibility_subreasoncode=$lead_bean->avant_member_c;
				}
				
				
				
								
				$group_code=$lead_bean->group_code_c;
				$branch_code=$lead_bean->branch_selection_c;
				$location_code=$lead_bean->location_selection_c;
				$site_code=$lead_bean->site_selection_c;
				$agency_code=$lead_bean->agent_selection_c;
			
			}
			else
			{
				$eligibility_reasoncode=$args['eligibility_reasoncode'];
				$eligibility_subreasoncode=$args['eligibility_subreasoncode'];
				$group_code=$args['group_code'];
				$branch_code=$args['branch_code'];
				$location_code=$args['location_code'];
				$site_code=$args['site_code'];
				$agency_code=$args['agency_code'];
			}
			
			$GLOBALS['log']->fatal("printy abd per value received " .  $retained_age_based_discount_percentage);
			
			$sql= "select name, parameter_value from cp_configuration_parameters where name in ('Multi_Brand' ,'Brand_Name','AgentCode','Branch_Code','Location_Code','Site_Code','Adult_Age') and deleted=0";
			$result_config_param=$GLOBALS['db']->query($sql);
			if(mysqli_num_rows($result_config_param)>0)
			{
				$config_param=array();
				while($row = $result_config_param->fetch_assoc())
				{
					$config_param[$row['name']]=$row['parameter_value'];
				}
			}
			
			
			
			//$email_address=$lead_bean->emailAddress->getPrimaryAddress($lead_bean);
			
			if($lhc_percentage>0)
			{
				$lhc_percentage=($lhc_percentage/100);
			}
			
			
			$sql="select fields_can_be_ignored_c, fields_can_be_ignored_curr_c from ac_allowed_combination A, ac_allowed_combination_cstm B
					where A.id=B.id_c and A.deleted=0 Limit 1";	
			$result=$GLOBALS['db']->query($sql);
			if(mysqli_num_rows($result)==0)
			{
				$response['status']="Error";
				$response['msg']="No Allowed Combination Record Found, Please check.";
				return $response;
				
			}
			if(mysqli_num_rows($result)> 1)
			{
				$response['status']="Error";
				$response['msg']="Found more than 1 record : " . mysqli_num_rows($result). " in Allowed Combination which is not acceptable. There should be only 1 record to process";
				return $response;		

			}
			$row=$result->fetch_assoc();
			$fields_can_be_ignored=$row['fields_can_be_ignored_c'];			
			$fields_can_be_ignored=str_replace("^","",$fields_can_be_ignored);
			$fields_can_be_ignored=explode(",",$fields_can_be_ignored);
		
			$fields_can_be_ignored_current=$row['fields_can_be_ignored_curr_c'];			
			$fields_can_be_ignored_current=str_replace("^","",$fields_can_be_ignored_current);
			$fields_can_be_ignored_current=explode(",",$fields_can_be_ignored_current);
			/**********Some more validation *********/
			$input_validation_flag=0;
			$input_validation_msg="";
			
			
			
			
			/* if(empty($email_address))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Email Address at Lead Level <br>";
			} */
			
			
			
			if(empty($policy_start_date))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Policy Start Date <br>";
			}
			 else if($policy_start_date < date("Y/m/d"))
			{
				$GLOBALS['log']->fatal("Polci Staty date $policy_start_date");
				$input_validation_flag=1;
				$input_validation_msg .= "Policy Start Date has to be Today or Future Date <br>";
			} 
			
						
			if(empty($args['state_dropdown']))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "State <br>";
				
			}
			
			$GLOBALS['log']->fatal("asasasa:$is_discount_included"); 
			/* if($is_discount_included=="")
			{
				$input_validation_flag=1;
				$input_validation_msg .= "is Discount Included<br>";
				
			} */
			
			if(empty($args['class_dropdown']))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Membership Class <br>";
				
			}
			
			
			if(empty($args['hospital_dropdown']) && empty($args['extra_dropdown']))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Atleast Hospital set code or Extra set Code <br>";
			}	
						
						
			if(empty($args['max_age']))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Max Age <br>";
			}
						
			if(empty($args['rebate_tier_dropdown']))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Rebate Tier <br>";
			}
			
			
			if($args['rebate_level_dropdown']=="")
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Rebate Level <br>";
			}
			
			if($args['lhc_percentage']=="")
			{
				$input_validation_flag=1;
				$input_validation_msg .= "LHC Percentage <br>";
			}
			else if($args['lhc_percentage'] > 70 || $args['lhc_percentage']  < 0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "LHC Percentage value allowed from 0 to 70 <br>";
			}
			
			if($args['retained_age_based_discount_percentage']=="")
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Retained Age Based Discount Percentage <br>";
			}
			
			if(empty($args['payment_frequency']))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Payment Frequency <br>";
			}
				
			
			
			
			
			if(!in_array("flag_eligibilityReasonCode",$fields_can_be_ignored_current) && strlen($eligibility_reasoncode)==0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Eligibility Reason Code at Lead Level <br>";
			}
			if(!in_array("flag_SubEligibilityReasonCode",$fields_can_be_ignored_current) && strlen($eligibility_subreasoncode)==0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Eligibility Sub Reason Code at Lead Level <br>";
			}
			if(!in_array("flag_branchCode",$fields_can_be_ignored_current) && strlen($branch_code)==0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Branch Code at Lead Level <br>";
			}
			if(!in_array("flag_locationCode",$fields_can_be_ignored_current) && strlen($location_code)==0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Location Code at Lead Level <br>";
			}
			if(!in_array("flag_siteCode",$fields_can_be_ignored_current) && strlen($site_code)==0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Site Code at Lead Level <br>";
			}
			if(!in_array("flag_agencyCode",$fields_can_be_ignored_current) && strlen($agency_code)==0)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Agency Code at Lead Level <br>";
			}
			//$GLOBALS['log']->fatal("Adult age is " . $config_param['Adult_Age'] .  " and max age is $max_age");
			/* if($config_param['Adult_Age'] >  $max_age)
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Max Age is less than Adult age(" . $config_param['Adult_Age'] . ")<br>";
			} */
			
			if($input_validation_flag)
			{
				$response['status']="Error";
				$response['msg']="Quote cannot be calculated as following inputs are missing: <br>" . $input_validation_msg;
				return $response;		
			}
			
			/*********Getting Current Quote *****************************************************/
						
			
			$state_dropdown= in_array("flag_state",$fields_can_be_ignored_current)?"ALL":$args['state_dropdown'];
			$class_dropdown=in_array("flag_membershipClassCode",$fields_can_be_ignored_current)?"ALL":$args['class_dropdown'];
			$hospital_dropdown=in_array("flag_combinedSetCode",$fields_can_be_ignored_current)?"ALL":$args['hospital_dropdown'];
			$extra_dropdown=in_array("flag_combinedSetCode",$fields_can_be_ignored_current)?"ALL":$args['extra_dropdown'];
			$rebate_level_dropdown=in_array("flag_rebate_level",$fields_can_be_ignored_current)?"ALL":$args['rebate_level_dropdown'];
			$retained_age_based_discount_percentage=in_array("flag_retained_age_based_discount",$fields_can_be_ignored_current)?"0":$args['retained_age_based_discount_percentage'];	
			
			$current_eligibility_reasoncode=in_array("flag_eligibilityReasonCode",$fields_can_be_ignored_current)?"ALL":$eligibility_reasoncode;
			$current_eligibility_subreasoncode=in_array("flag_SubEligibilityReasonCode",$fields_can_be_ignored_current)?"ALL":$eligibility_subreasoncode;
			$current_group_code=in_array("flag_groupCode",$fields_can_be_ignored_current)?"ALL":$group_code;
			$current_branch_code=in_array("flag_branchCode",$fields_can_be_ignored_current)?"ALL":$branch_code;
			$current_location_code=in_array("flag_locationCode",$fields_can_be_ignored_current)?"ALL":$location_code;
			$current_site_code=in_array("flag_siteCode",$fields_can_be_ignored_current)?"ALL":$site_code;
			$current_agency_code=in_array("flag_agencyCode",$fields_can_be_ignored_current)?"ALL":$agency_code;	
			
			
			
			
			$sql="select 
				id, effective_date_c, qi_quote_information_id_c quote_information_c, product_rate_code_c,product_rate_code_desc_c,hambs_effective_date_c 
				from pqd_productratequotedetail A, pqd_productratequotedetail_cstm B
				where
				A.id=B.id_c
				and
				A.deleted=0
				and
				B.membership_class_c ='$class_dropdown'
				and
				ifnull(B.hospital_setcode_c,'') ='$hospital_dropdown'
				and
				ifnull(B.ancillary_setcode_c,'') ='$extra_dropdown'
				and
				B.state_c ='$state_dropdown'
				and
				B.rebate_level_c ='$rebate_level_dropdown'
				and
				ifnull(B.is_discount_included_c,0) ='$is_discount_included'
				and
				B.eligibilityreasoncode_c ='$current_eligibility_reasoncode'
				and
				B.eligibilitysubreasoncode_c ='$current_eligibility_subreasoncode'
				and
				B.group_code_c ='$current_group_code'
				and
				B.agency_code_c ='$current_agency_code'
				and
				B.branch_code_c ='$current_branch_code'
				and
				B.location_code_c ='$current_location_code'
				and
				B.site_code_c ='$current_site_code'
				and
				B.retained_age_based_discount_c='$retained_age_based_discount_percentage'
				and hambs_effective_date_c <= '$policy_start_date'
				and product_rate_code_c is not null
				and product_rate_code_available_c=1
				and command_exec_status_c='Fetching Quote Information Completed'
				order by product_rate_code_c asc, hambs_effective_date_c desc, effective_date_c desc
				";
			$GLOBALS['log']->fatal("SQL is  " .  $sql);
			$result=$GLOBALS['db']->query($sql);
			/* if(mysqli_num_rows($result)==0)
			{
				$response['status']="Error";
				$response['msg']="Found No Current Product Against the given input, please check your inputs and try again";
				return $response;		
			} */
			$current_offer=array();
			$current_effective_date="";
			$current_another_effective_date="";
			$temp_product_code="";
			$current_no_of_products=0;
			while($row=$result->fetch_assoc())
			{
				if($temp_product_code<>$row['product_rate_code_c'])
				{
					$current_effective_date="";
					$current_another_effective_date="";
					$temp_product_code=$row['product_rate_code_c'];
				}
				if($current_effective_date=="")
				{
					$current_effective_date = $row['hambs_effective_date_c'];
				}
				else if($current_effective_date<>$row['hambs_effective_date_c'])
				{
					continue;
				}
				if($current_another_effective_date=="")
				{
					$current_another_effective_date=$row['effective_date_c'];
				}
				else if($current_another_effective_date<>$row['effective_date_c'])
				{
					continue;
				}
				$current_offer[$current_no_of_products]['product_detail_id'] = $row['id'];
				$current_offer[$current_no_of_products]['quote_information_id'] = $row['quote_information_c'];
				$current_offer[$current_no_of_products]['product_rate_code'] = $row['product_rate_code_c'];
				$current_offer[$current_no_of_products]['product_rate_code_desc'] = $row['product_rate_code_desc_c'];
				$current_no_of_products++;
			}	
			$current_offer['no_of_products']=$current_no_of_products;		
			$current_no_of_output=0;
			for($i=0;$i<$current_no_of_products;$i++)
			{
				$sql="select grossamount_c,discountamount_c,lhcloadingamount_c,rebateamount_c,subsidyamount_c,netamount_c,
				hos_grossamount_c, hos_discountamount_c,hos_lhcloadingamount_c,hos_rebateamount_c,hos_subsidyamount_c,hos_netamount_c,
				anc_grossamount_c,anc_discountamount_c,anc_lhcloadingamount_c,anc_rebateamount_c,anc_subsidyamount_c,anc_netamount_c,D.id,B.hambs_effective_date_c,
				hos_abdamount_c, anc_abdamount_c, abdamount_c
				from qi_quote_information A, qi_quote_information_cstm B, qi_quote_information_pr_product_rates_1_c C,
				pr_product_rates D, pr_product_rates_cstm E
				where
				A.id=B.id_c
				and
				A.id=C.qi_quote_information_pr_product_rates_1qi_quote_information_ida
				and
				C.qi_quote_information_pr_product_rates_1pr_product_rates_idb = D.id
				and
				D.id=E.id_c
				and
				A.deleted=0
				and
				C.deleted=0
				and
				D.deleted=0
				and
				A.id='" . $current_offer[$i]['quote_information_id'] ."'
				and
				E.payment_frequency_c = '$payment_frequency' 
				and hambs_effective_date_c <= '$policy_start_date'
				and quote_information_available_c=1
				order by hambs_effective_date_c desc
				Limit 1";
				$GLOBALS['log']->fatal("Quot euinformation sql is : $sql");
				$result=$GLOBALS['db']->query($sql);
				if(mysqli_num_rows($result)==0)
				{
					unset($current_offer[$i]);
					continue;
				}
				$row=$result->fetch_assoc();
				$temp=array();
				$temp['product_detail_id']=$current_offer[$i]['product_detail_id'];
				$temp['quote_information_id']=$current_offer[$i]['quote_information_id'];
				$temp['product_rate_code']=$current_offer[$i]['product_rate_code'];
				$temp['product_rate_code_desc']=$current_offer[$i]['product_rate_code_desc'];
				
				$temp['effective_date']=date('d/m/Y',strtotime($row['hambs_effective_date_c']));
				$temp['product_rate_id']=$row['id'];
				$temp['grossamount_c']= $row['grossamount_c'];
				$temp['discountamount_c']=$row['discountamount_c'];
				$temp['lhcloadingamount_c']=$row['lhcloadingamount_c'];
				$temp['rebateamount_c']= $row['rebateamount_c'];
				$temp['subsidyamount_c']= $row['subsidyamount_c'];
				$temp['netamount_c']= $row['netamount_c'];
				$temp['hos_grossamount_c']= $row['hos_grossamount_c'];
				$temp['hos_discount_amount_c']= $row['hos_discountamount_c'];
				$temp['hos_lhcloadingamount_c']= $row['hos_lhcloadingamount_c'];
				$temp['hos_rebateamount_c']= $row['hos_rebateamount_c'];
				$temp['hos_subsidyamount_c']= $row['hos_subsidyamount_c'];
				$temp['hos_netamount_c']= $row['hos_netamount_c'];
				$temp['anc_grossamount_c']= $row['anc_grossamount_c'];
				$temp['anc_discountamount_c']= $row['anc_discountamount_c'];
				$temp['anc_lhcloadingamount_c']= $row['anc_lhcloadingamount_c'];
				$temp['anc_rebateamount_c']= $row['anc_rebateamount_c'];
				$temp['anc_subsidyamount_c']= $row['anc_subsidyamount_c'];
				$temp['anc_netamount_c']= $row['anc_netamount_c'];
				$temp['rebate_level']= $rebate_tier_dropdown;
				$temp['hos_abdamount_c']= $row['hos_abdamount_c'];
				$temp['anc_abdamount_c']= $row['anc_abdamount_c'];
				$temp['abdamount_c']= $row['abdamount_c'];

				
				
				if($lhc_percentage>0)
				{
					$hos_lhcloadingamount_c=bcdiv(($row['hos_grossamount_c'] * $lhc_percentage),1,2);
			
					
					
					$temp['hos_netamount_c'] = $row['hos_netamount_c'] + $hos_lhcloadingamount_c;
					$temp['netamount_c'] = $row['netamount_c'] + $hos_lhcloadingamount_c;
				
					
					
					 if($hos_lhcloadingamount_c>0 && $temp['hos_subsidyamount_c'] >0)
					{
						$temp_subsidy_rate = round(($temp['hos_subsidyamount_c'] / ($temp['hos_grossamount_c'] - 
											$temp['hos_discount_amount_c'] - $temp['hos_abdamount_c'])), 2);
						$temp_subsidy_increment = 	round( ($temp_subsidy_rate * 	$hos_lhcloadingamount_c),2);					
						
						$temp['hos_subsidyamount_c'] = bcdiv(($temp['hos_subsidyamount_c'] + $temp_subsidy_increment),1,2);
						$temp['subsidyamount_c'] = bcdiv(($temp['subsidyamount_c'] + $temp_subsidy_increment),1,2);
						
						$temp['hos_netamount_c'] = $temp['hos_netamount_c'] - $temp_subsidy_increment;
						$temp['netamount_c'] = $temp['netamount_c'] - $temp_subsidy_increment;
												
					} 
					
					$temp['hos_lhcloadingamount_c'] =  number_format($hos_lhcloadingamount_c,2) ;
					$temp['lhcloadingamount_c'] =  number_format($hos_lhcloadingamount_c,2) ;
					$temp['lhc_percentage'] =  number_format($lhc_percentage,2) ;
					$temp['hos_netamount_c'] =   number_format((round( $temp['hos_netamount_c']/0.05)* 0.05),2); 
					$temp['netamount_c'] =   number_format((round( $temp['netamount_c']/0.05)* 0.05),2); 

					
				}
				else{
										$temp['lhc_percentage'] =  0 ;

				}
				$current_offer[$i]['output']=$temp;
				$current_no_of_output++;
			}
			/* if($current_no_of_output==0)
			{
				$response['status']="Error";
				$response['msg']="Found No Current Rate Against the given input, please check your inputs and try again";
				return $response;
			} */
			$current_offer['no_of_products']=$current_no_of_output;	
			
			$response['status']="OK";
			$response['current_product_count']=$current_no_of_output;
			$response['current_product_output']=$current_offer;
			
			/*****************End of getting Current Quote********************/
			
			/********* Getting Future Quote ************************************************/
			//$GLOBALS['log']->fatal("future ignore " . json_encode($fields_can_be_ignored));		
			
			
			
			$state_dropdown= in_array("flag_state",$fields_can_be_ignored)?"ALL":$args['state_dropdown'];
			$class_dropdown=in_array("flag_membershipClassCode",$fields_can_be_ignored)?"ALL":$args['class_dropdown'];
			$hospital_dropdown=in_array("flag_combinedSetCode",$fields_can_be_ignored)?"ALL":$args['hospital_dropdown'];
			$extra_dropdown=in_array("flag_combinedSetCode",$fields_can_be_ignored)?"ALL":$args['extra_dropdown'];
			$rebate_level_dropdown=in_array("flag_rebate_level",$fields_can_be_ignored)?"ALL":$args['rebate_level_dropdown'];
			$retained_age_based_discount_percentage=in_array("flag_retained_age_based_discount",$fields_can_be_ignored)?"0":$args['retained_age_based_discount_percentage'];
			
			$future_eligibility_reasoncode=in_array("flag_eligibilityReasonCode",$fields_can_be_ignored)?"ALL":$eligibility_reasoncode;
			$future_eligibility_subreasoncode=in_array("flag_SubEligibilityReasonCode",$fields_can_be_ignored)?"ALL":$eligibility_subreasoncode;
			$future_group_code=in_array("flag_groupCode",$fields_can_be_ignored)?"ALL":$group_code;
			$future_branch_code=in_array("flag_branchCode",$fields_can_be_ignored)?"ALL":$branch_code;
			$future_location_code=in_array("flag_locationCode",$fields_can_be_ignored)?"ALL":$location_code;
			$future_site_code=in_array("flag_siteCode",$fields_can_be_ignored)?"ALL":$site_code;
			$future_agency_code=in_array("flag_agencyCode",$fields_can_be_ignored)?"ALL":$agency_code;			 
			
			
			
			$sql="select 
				id, effective_date_c, qi_quote_information_id_c quote_information_c, product_rate_code_c,product_rate_code_desc_c, hambs_effective_date_c 
				from pqd_productratequotedetail A, pqd_productratequotedetail_cstm B
				where
				A.id=B.id_c
				and
				A.deleted=0
				and
				B.membership_class_c ='$class_dropdown'
				and
				ifnull(B.hospital_setcode_c,'') ='$hospital_dropdown'
				and
				ifnull(B.ancillary_setcode_c,'') ='$extra_dropdown'
				and
				B.state_c ='$state_dropdown'
				and
				B.rebate_level_c ='$rebate_level_dropdown'
				and
				ifnull(B.is_discount_included_c,0) ='$is_discount_included'
				and
				B.eligibilityreasoncode_c ='$future_eligibility_reasoncode'
				and
				B.eligibilitysubreasoncode_c ='$future_eligibility_subreasoncode'
				and
				B.group_code_c ='$future_group_code'
				and
				B.agency_code_c ='$future_agency_code'
				and
				B.branch_code_c ='$future_branch_code'
				and
				B.location_code_c ='$future_location_code'
				and
				B.site_code_c ='$future_site_code'
				and
				B.retained_age_based_discount_c='$retained_age_based_discount_percentage'
				and hambs_effective_date_c > '$policy_start_date'
				and product_rate_code_c is not null
				and command_exec_status_c='Fetching Quote Information Completed'
				and product_rate_code_available_c=1
				order by product_rate_code_c asc, hambs_effective_date_c asc, effective_date_c desc
				";
			$GLOBALS['log']->fatal("SQL is  " .  $sql);
			$result=$GLOBALS['db']->query($sql);
			if(mysqli_num_rows($result)==0)
			{
				$response['future_product_count']=$current_no_of_products;
				
			}
			$future_offer=array();
			$future_effective_date="";
			$future_another_effective_date="";
			$temp_product_code="";
			$future_no_of_products=0;
			while($row=$result->fetch_assoc())
			{
				if($temp_product_code<>$row['product_rate_code_c'])
				{
					$future_effective_date="";
					$future_another_effective_date="";
					$temp_product_code=$row['product_rate_code_c'];
				}
				if($future_effective_date=="")
				{
					$future_effective_date = $row['hambs_effective_date_c'];
				}
				else if($future_effective_date<>$row['hambs_effective_date_c'])
				{
					continue;
				}
				if($future_another_effective_date=="")
				{
					$future_another_effective_date=$row['effective_date_c'];
				}
				else if($future_another_effective_date<>$row['effective_date_c'])
				{
					continue;
				}
				
				$future_offer[$future_no_of_products]['product_detail_id'] = $row['id'];
				$future_offer[$future_no_of_products]['quote_information_id'] = $row['quote_information_c'];
				$future_offer[$future_no_of_products]['product_rate_code'] = $row['product_rate_code_c'];
				$future_offer[$future_no_of_products]['product_rate_code_desc'] = $row['product_rate_code_desc_c'];
				
				
				$future_no_of_products++;
				
			}
			
			$future_offer['no_of_products']=$future_no_of_products;		
			$future_no_of_output=0;
			for($i=0;$i<$future_no_of_products;$i++)
			{
				$sql="select grossamount_c,discountamount_c,lhcloadingamount_c,rebateamount_c,subsidyamount_c,netamount_c,
				hos_grossamount_c, hos_discountamount_c,hos_lhcloadingamount_c,hos_rebateamount_c,hos_subsidyamount_c,hos_netamount_c,
				anc_grossamount_c,anc_discountamount_c,anc_lhcloadingamount_c,anc_rebateamount_c,anc_subsidyamount_c,anc_netamount_c,D.id, B.hambs_effective_date_c,
				hos_abdamount_c, anc_abdamount_c, abdamount_c
				from qi_quote_information A, qi_quote_information_cstm B, qi_quote_information_pr_product_rates_1_c C,
				pr_product_rates D, pr_product_rates_cstm E
				where
				A.id=B.id_c
				and
				A.id=C.qi_quote_information_pr_product_rates_1qi_quote_information_ida
				and
				C.qi_quote_information_pr_product_rates_1pr_product_rates_idb = D.id
				and
				D.id=E.id_c
				and
				A.deleted=0
				and
				C.deleted=0
				and
				D.deleted=0
				and
				A.id='" . $future_offer[$i]['quote_information_id'] ."'
				and
				E.payment_frequency_c = '$payment_frequency' 
				and B.hambs_effective_date_c > '$policy_start_date'
				and quote_information_available_c=1
				order by B.hambs_effective_date_c asc
				Limit 1";
				$GLOBALS['log']->fatal("Future pr rate sql is $sql"); 
				$result=$GLOBALS['db']->query($sql);
				if(mysqli_num_rows($result)==0)
				{
					unset($future_offer[$i]);
					continue;
				}
				$row=$result->fetch_assoc();
				$temp=array();
				$temp['product_detail_id']=$future_offer[$i]['product_detail_id'];
				$temp['quote_information_id']=$future_offer[$i]['quote_information_id'];
				$temp['product_rate_code']=$future_offer[$i]['product_rate_code'];
				$temp['product_rate_code_desc']=$future_offer[$i]['product_rate_code_desc'];
				$temp['effective_date']=date('d/m/Y',strtotime($row['hambs_effective_date_c']));
				$temp['product_rate_id']=$row['id'];
				$temp['grossamount_c']=  $row['grossamount_c'];
				$temp['discountamount_c']= $row['discountamount_c'];
				$temp['lhcloadingamount_c']= $row['lhcloadingamount_c'];
				$temp['rebateamount_c']= $row['rebateamount_c'];
				$temp['subsidyamount_c']= $row['subsidyamount_c'];
				$temp['netamount_c']= $row['netamount_c'];
				$temp['hos_grossamount_c']= $row['hos_grossamount_c'];
				$temp['hos_discount_amount_c']= $row['hos_discountamount_c'];
				$temp['hos_lhcloadingamount_c']= $row['hos_lhcloadingamount_c'];
				$temp['hos_rebateamount_c']= $row['hos_rebateamount_c'];
				$temp['hos_subsidyamount_c']= $row['hos_subsidyamount_c'];
				$temp['hos_netamount_c']= $row['hos_netamount_c'];
				$temp['anc_grossamount_c']= $row['anc_grossamount_c'];
				$temp['anc_discountamount_c']= $row['anc_discountamount_c'];
				$temp['anc_lhcloadingamount_c']= $row['anc_lhcloadingamount_c'];
				$temp['anc_rebateamount_c']= $row['anc_rebateamount_c'];
				$temp['anc_subsidyamount_c']= $row['anc_subsidyamount_c'];
				$temp['anc_netamount_c']= $row['anc_netamount_c'];
				$temp['rebate_level']= $rebate_tier_dropdown;
				$temp['hos_abdamount_c']= $row['hos_abdamount_c'];
				$temp['anc_abdamount_c']= $row['anc_abdamount_c'];
				$temp['abdamount_c']= $row['abdamount_c'];


							
				if($lhc_percentage>0)
				{
					$hos_lhcloadingamount_c=bcdiv(($row['hos_grossamount_c'] * $lhc_percentage),1,2);
			
					
					
					$temp['hos_netamount_c'] = $row['hos_netamount_c'] + $hos_lhcloadingamount_c;
					$temp['netamount_c'] = $row['netamount_c'] + $hos_lhcloadingamount_c;
				
					
					
					 if($hos_lhcloadingamount_c>0 && $temp['hos_subsidyamount_c'] >0)
					{
						
					
						$temp_subsidy_rate = round(($temp['hos_subsidyamount_c'] / ($temp['hos_grossamount_c'] - 
											$temp['hos_discount_amount_c'] - $temp['hos_abdamount_c'])), 2);
						$temp_subsidy_increment = 	round( ($temp_subsidy_rate * 	$hos_lhcloadingamount_c),2);					
						
						$temp['hos_subsidyamount_c'] = bcdiv(($temp['hos_subsidyamount_c'] + $temp_subsidy_increment),1,2);
						$temp['subsidyamount_c'] = bcdiv(($temp['subsidyamount_c'] + $temp_subsidy_increment),1,2);
						
						$temp['hos_netamount_c'] = $temp['hos_netamount_c'] - $temp_subsidy_increment;
						$temp['netamount_c'] = $temp['netamount_c'] - $temp_subsidy_increment;
											
					} 
					
					$temp['hos_lhcloadingamount_c'] =  number_format($hos_lhcloadingamount_c,2) ;
					$temp['lhcloadingamount_c'] =  number_format($hos_lhcloadingamount_c,2) ;
					$temp['lhc_percentage'] =  number_format($lhc_percentage,2) ;
					$temp['hos_netamount_c'] =   number_format((round( $temp['hos_netamount_c']/0.05)* 0.05),2); 
					$temp['netamount_c'] =   number_format((round( $temp['netamount_c']/0.05)* 0.05),2); 
					

				}
				else
				{
										$temp['lhc_percentage'] =  0 ;

				}
				
				$future_offer[$i]['output']=$temp;
				$future_no_of_output++;
			}
			$GLOBALS['log']->fatal("future no of outoput " . $future_no_of_output . " offer array is " . json_encode($future_offer)); 
			
			if($future_no_of_output==0)
			{
				$response['future_product_count']=0;
				
			}
			else
			{	$response['future_product_count']=$future_no_of_output;
				$response['future_product_count']=$future_no_of_output;
				$response['future_product_output']=$future_offer;
			
			}	
			
			/*****************End of getting Future Quote********************/
			
			if($response['current_product_count']==0 && $response['future_product_count']==0)
			{
				$response['status']="Error";
				$response['msg']="Found No Current or Future Product Against the given input, please check your inputs and try again";
				return $response;		
			}
			
			
					
			
			return $response;
			
			//$lead_bean = BeanFactory::retrieveBean("Leads", $leadid);
			
		
			
	}


				



}