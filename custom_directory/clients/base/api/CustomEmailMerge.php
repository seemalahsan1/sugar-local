<?php


if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

SugarAutoLoader::load('custom/modules/pmse_Project/AWFCustomActionLogic.php');

class CustomEmailMerge extends SugarApi
{
    public function registerApiRest() {
        return array(
            array(
                'reqType' => 'GET',
                'path' => array('customv1', 'email', 'body', '?','?','?'),
                'pathVars' => array('', '', '', 'template_id','id','type'),
                'method' => 'getemailbody',
                'shortHelp' => 'customv1/email/body',
            ),	
			array(
                'reqType' => 'GET',
                'path' => array('customv1', 'email', 'subject', '?','?','?'),
                'pathVars' => array('', '', '', 'template_id','id','type'),
                'method' => 'getemailsubject',
                'shortHelp' => 'customv1/email/body',
            ),		
        );
    }
	
	public function getemailbody($api, $args) {

        if(empty($args['id'])) {
         //   return array('success' => false);
        }
		
		global $db;
		global $current_user;
		global $timedate;
		
		require_once('include/SugarPHPMailer.php');
		require_once("modules/Administration/Administration.php");
		
		$emailtemplate = new EmailTemplate();
		$emailtemplate = $emailtemplate->retrieve($args['template_id']);
		$bean_template = BeanFactory::getBean($args['type'],$args['id']);
		
		$parent_type = $args['type'];
		$parent_id = $args['id'];

		$emailtemplate->parsed_entities = null;
		$temp = array();
		$object_arr = array();
		
		if( !empty($parent_type) && !empty($parent_id) &&
				($parent_type == 'Accounts' ||
				$parent_type == 'Contacts' ||
				$parent_type == 'Leads' ||
				$parent_type == 'Users' ||
				$parent_type == 'RQ_Rate_Quote' ||
				$parent_type == 'Prospects')) {
			        $bean = BeanFactory::getBean($parent_type, $parent_id);
			        if(!empty($bean->id)) {
			            $object_arr[$bean->module_dir] = $bean->id;
                                    if ($parent_type == 'Leads' && strpos($emailtemplate->body_html,'$contact_save_for_later_link') !== false) {
                                        $sql = "SELECT parameter_value FROM cp_configuration_parameters where name='Leads_Save_For_Later_Link'";
                                        $config_param_result = $db->query($sql);
                                        $configParam = $db->fetchByAssoc($config_param_result);
                                        $url = $configParam['parameter_value'] . $bean->reference_no_c;
                                        $emailtemplate->body_html = str_replace('$contact_save_for_later_link', '<a href="' . $url . '">'.$url.'</a>', $emailtemplate->body_html);
                                    }
			        }
			}
			
		if (empty($object_arr)) {
                    $object_arr = array('Contacts' => '123');
                }
		$object_arr['Users'] = $current_user->id;
        if( !empty($parent_type) && !empty($parent_id) && $parent_type == 'Leads'
            && strpos($emailtemplate->body_html,'$contact_multi_quote_format_c') !== false) {
            $emailtemplate->body_html = str_replace('$contact_multi_quote_format_c', $bean->multi_quote_format_c, $emailtemplate->body_html);
        }

		$email_body = EmailTemplate::parse_template($emailtemplate->body_html, $object_arr, true);	
		
		/* $template_data = $emailtemplate->parse_email_template(
			array(
				"subject" => $emailtemplate->subject,
				"body_html" => $emailtemplate->body_html,
				"body" => $emailtemplate->body
				),
				$args['type'],
				$bean_template,
				$temp
			);
		$email_body = $template_data["body_html"];		
		$email_subject = $template_data["subject"]; */
		
		return $email_body;

    }
	
	public function getemailsubject($api, $args) {

         if(empty($args['id'])) {
         //   return array('success' => false);
        }
		
		global $db;
		global $current_user;
		global $timedate;
		
		require_once('include/SugarPHPMailer.php');
		require_once("modules/Administration/Administration.php");
		
		$emailtemplate = new EmailTemplate();
		$emailtemplate = $emailtemplate->retrieve($args['template_id']);
		$bean_template = BeanFactory::getBean($args['type'],$args['id']);
		
		$parent_type = $args['type'];
		$parent_id = $args['id'];

		$emailtemplate->parsed_entities = null;
		$temp = array();
		$object_arr = array();
		
		if( !empty($parent_type) && !empty($parent_id) &&
				($parent_type == 'Accounts' ||
				$parent_type == 'Contacts' ||
				$parent_type == 'Leads' ||
				$parent_type == 'Users' ||
				$parent_type == 'RQ_Rate_Quote' ||
				$parent_type == 'Prospects')) {
			        $bean = BeanFactory::getBean($parent_type, $parent_id);
			        if(!empty($bean->id)) {
			            $object_arr[$bean->module_dir] = $bean->id;
			        }
			}
			
		if (empty($object_arr)) {
                    $object_arr = array('Contacts' => '123');
                }
		$object_arr['Users'] = $current_user->id;

		$email_subject = EmailTemplate::parse_template($emailtemplate->subject, $object_arr, true);	
		
		/* $template_data = $emailtemplate->parse_email_template(
			array(
				"subject" => $emailtemplate->subject,
				"body_html" => $emailtemplate->body_html,
				"body" => $emailtemplate->body
				),
				$args['type'],
				$bean_template,
				$temp
			);
		$email_body = $template_data["body_html"];		
		$email_subject = $template_data["subject"]; */
		
		
		
		return $email_subject;

    }
	

}
