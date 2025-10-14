<?php

array_push($job_strings, 'save_for_later_cron');

function save_for_later_cron()
{

	date_default_timezone_set('Australia/Melbourne');

	$now = new DateTime();
	$mins = $now->getOffset() / 60;
	$sgn = ($mins < 0 ? -1 : 1);
	$mins = abs($mins);
	$hrs = floor($mins / 60);
	$mins -= $hrs * 60;
	$offset = sprintf('%+d:%02d', $hrs * $sgn, $mins);
	$result = $GLOBALS['db']->query('SET time_zone = "' . $offset . '"');
	//$GLOBALS['log']->fatal("TimeNOW - ".$offset);
	//$GLOBALS['log']->fatal("TimeNOW2 - ".'SET time_zone = "'.$offset.'"');


	$query = "select id_c from leads_cstm where next_email_reminder_for_send_c = curdate()";
	$result = $GLOBALS['db']->query($query);

	if (mysqli_num_rows($result) > 0) {
		while ($row = $result->fetch_assoc()) {
			$program_bean = BeanFactory::retrieveBean("Leads", $row['id_c']);
			if ($program_bean) {
				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');
				$program_bean->reminder_application_maf_c = 1;
				$program_bean->save();
			}
		}
	}

	$query = "select id_c from leads_cstm where next_email_reminder_for_two_c = curdate()";
	$result = $GLOBALS['db']->query($query);

	if (mysqli_num_rows($result) > 0) {
		while ($row = $result->fetch_assoc()) {
			$program_bean = BeanFactory::retrieveBean("Leads", $row['id_c']);
			if ($program_bean) {
				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');
				$program_bean->schedule_agent_call_c = 1;
				$program_bean->save();
			}
		}
	}

	$query = "select id_c from leads_cstm where reminder_14_days_c = curdate()";
	$result = $GLOBALS['db']->query($query);

	if (mysqli_num_rows($result) > 0) {
		while ($row = $result->fetch_assoc()) {
			$program_bean = BeanFactory::retrieveBean("Leads", $row['id_c']);
			if ($program_bean) {
				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');
				$program_bean->reminder_completed_c = 1;
				$program_bean->save();
			}
		}
	}
	return true;
}
