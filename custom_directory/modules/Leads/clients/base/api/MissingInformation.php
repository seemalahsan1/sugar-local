<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class MissingInformation extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MissingInformation' => array(
                //request GET
                'reqType' => 'GET',

                //endpoint path
                'path' => array('Leads', 'getMissingInformation','?'),

                //endpoint variables
                'pathVars' => array('', '','leads_id'),

                //method to call
                'method' => 'getMissingInformationFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getMissingInformation',
            ),
        );
    }

	public function getMissingInformationFunc($api, $args)
	{
		$tabs_mapping = array('1' => 'Personal Details',
			'2' => 'Previous Health Fund',
			'3' => 'Medicare',
			'4' => 'Final Quote',
			'5' => 'Compliance',
			'6' => 'Affiliations',
			'7' => 'Financial Info',
			'8' => 'Wrap Up',
			'9' => 'Show more',
			'10' => 'Other',
		);

		$lead_id=$args['leads_id'];
		if(empty($lead_id))
		{
			return "Cannot get Lead ID. Please try again.";
		}
		$lead_bean=BeanFactory::retrieveBean("Leads", $lead_id);
		if(empty($lead_bean))
		{
			return "Cannot Load Lead Info. Please try again";
		}
		$final=json_decode($lead_bean->description, true);
		
		$return_html="";
		
		$return_html .='<!DOCTYPE html>
						<html>
						<head>
							<meta charset="utf-8">
							<meta name="viewport" content="width=device-width, initial-scale=1.0">
							<title> Missing Information</title>
						</head>
						<body >

						<div class="container" style="max-height:300px; padding-left:10px;" id="Missing_Information_Dashlet">'; 
		if(isset($final) && !((isset($final['Lead']) && count($final['Lead'])==0) && (isset($final['Contact']) && count($final['Contact'])==0)))
		{
					
			if(is_array($final['Lead']) && count($final['Lead'])>0)
			{
				//echo '<h4 id="sh-errors-leads" style="cursor:pointer;">Information needed to convert to Member </h4>';
				$return_html .= '<h5 id="sh-errors-leads"><b>Lead Level</b></h5>';
				$return_html .= '<div id="container-errors-leads" style="padding-left:10px; margin-top:0">';
				foreach($final['Lead'] as $key=>$val)
				{	
					$return_html .= '<h5 id="tab-header-leads"><b>' . $tabs_mapping[$key] . '</b></h5>';
					foreach($val as $field){
						$return_html .= '<label style="cursor:auto;">' . trim($field) . '</label>' ;	
					}
					
				}
				$return_html .= '</div>';
			}

			if($final && isset($final['Contact']) && is_array($final['Contact']) && count($final['Contact'])>0)
			{
				//echo '<h5 style="position:relative;margin:0 auto;top:0px;left:0px;width:80%;height:80%;">Membership Person Level </h5>';
				
				foreach($final['Contact'] as $key=>$val)
				{	
					$return_html .= '<h5 id="sh-errors-'.$key.'"><b>' . $final['Contact'][$key]['name']  . '</b></h5>';
					$return_html .= '<div id="container-errors-'.$key.'" style="padding-left:10px; margin-top:0">';
					foreach($val as $key1=>$val1)
					{
						if($key1<>'name')
						{
							$return_html .= '<label style="cursor:auto;">' . trim($val1) . '</label>' ;
						}
					}
					$return_html .= '</div>';
					
				}
				
			}
		}
		
		$return_html .='</div></body></html>';
		
		return $return_html;
	}
}


?>
