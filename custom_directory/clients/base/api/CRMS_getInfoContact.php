<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class CRMS_getInfoContact extends SugarApi
{
	/**
	 * Register the API endpoint
	 * @return type
	 */
	public function registerApiRest()
	{
		return array(
			'getInfoContact' => array(
				'reqType' => 'GET',
				'noLoginRequired' => false,
				'path' => array('getInfoContact', '?'),
				'pathVars' => array('', 'id'),
				'method' => 'getInfoContactFunc',
				'shortHelp' => 'Get Info Contact',
				'longHelp' => 'Get Info Contact',
			),
		);
	}

	public function getInfoContactFunc($api = null, array $args = null)
	{
		if (!empty($args['id'])) {
			// global variable to access user details
			global $db;
			$check_config_sql = "select parameter_value from cp_configuration_parameters where name='Member Upgrade Contact'";
			$check_config_query = $GLOBALS['db']->query($check_config_sql);
			$row_cnt = mysqli_num_rows($check_config_query);

			$config_template_sql = "select description from cp_configuration_parameters where name='Membership Upgrade Templates'";
			$config_template_query = $GLOBALS['db']->query($config_template_sql);
			$row_cnt_template = mysqli_num_rows($config_template_query);

			$email_template = BeanFactory::retrieveBean('EmailTemplates', $args['id']);

			if ($row_cnt > 0 and $row_cnt_template > 0) {
				$row_contact_info = $GLOBALS['db']->fetchByAssoc($check_config_query);
				$row_template_info = $GLOBALS['db']->fetchByAssoc($config_template_query);
				$found = 0;
				$templates = explode(",", $row_template_info['description']);
				foreach ($templates as $one_template) {
					if (trim($one_template) == $email_template->name) {
						$found = 1;
					}
				}
				if ($found == 1) {
					$row_contact_info_split = explode(" ", $row_contact_info['parameter_value']);

					$check_contact_sql = "select id from contacts where last_name='" . $row_contact_info_split[1] . "' and first_name='" . $row_contact_info_split[0] . "'";
					$check_contact_query = $GLOBALS['db']->query($check_contact_sql);
					$row_cnt = mysqli_num_rows($check_contact_query);
					$row = $GLOBALS['db']->fetchByAssoc($check_contact_query);
					if (!empty($row)) {
						return $row['id'];
					} else {
						return 0;
					}
				}
			}
		}
		return 0;
	}
}
