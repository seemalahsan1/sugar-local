<?php

if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class CRMS_Utilities extends SugarApi
{
    /**
     * Register the API endpoint
     * @return type
     */
    public function registerApiRest()
    {
        return array(
            'userPreferences' => array(
                'reqType' => 'POST',
                'noLoginRequired' => false,
                'path' => array('CRMS_Utilities','user-pref'),
                'method' => 'updUserPreferences',
                'shortHelp' => 'Update user preferences',
                'longHelp' => 'Update user preferences',
            ),
        );
    }
 
    public function updUserPreferences($api=null, array $args=null)
    {
		// global variable to access user details
		global $current_user;

		$errorThrown = false;
		$error = '';
		
		$users = !empty($args['user_list']) ? $args['user_list'] : '';
		if(!is_array($users) || count($users) <= 0){
			$errorThrown = true;
			$error = 'Invalid user';
		}

		$action = !empty($args['action']) ? $args['action'] : '';
		$actionData = explode('|', $action);
		if(is_array($actionData) && count($actionData) == 2){
			$preference = $actionData[0];
			$preferenceValue = $actionData[1];
		}
		else{
			$errorThrown = true;
			$error = 'Invalid action';
		}

		foreach ($users as $user) {
			if (!empty($user)) {
				$user = BeanFactory::retrieveBean('Users', $user);
				$user->setPreference($preference, $preferenceValue);
				$user->savePreferencesToDB();
				$user->save();
			}
		}
		
		return array(
			'errorThrown' => $errorThrown,
			'error' => $error,
			'msg' => ''
		);
    }
}

