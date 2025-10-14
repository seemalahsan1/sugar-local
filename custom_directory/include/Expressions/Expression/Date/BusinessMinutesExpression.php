<?php
/*
 * Your installation or use of this SugarCRM file is subject to the applicable
 * terms available at
 * http://support.sugarcrm.com/Resources/Master_Subscription_Agreements/.
 * If you do not agree to all of the applicable terms or do not have the
 * authority to bind the entity as an authorized representative, then do not
 * install or use this SugarCRM file.
 *
 * Copyright (C) SugarCRM Inc. All rights reserved.
 */
/**
 * <b>BusinessMinutes(String name, DateTime datetime, Integer minutes)</b><br>
 * Returns the BusinessMinutes in datetime format.
 */
require_once 'include/Expressions/Expression/Date/DateExpression.php';

class BusinessMinutesExpression extends DateExpression
{
	/**
	 * Returns the entire enumeration bare.
	 */
    function evaluate() {
        $params = $this->getParameters();
        $businessCentreID = $params[0]->evaluate();
        $datetime = $params[1]->evaluate();
        $businessMinutes = $params[2]->evaluate();
        $dateCreated = $this->context->date_entered;

        if(empty($businessMinutes) || empty($businessCentreID)) {
            return $dateCreated;
        } else {
            return $this->getBusinessMinutes($businessCentreID, $datetime, $businessMinutes) ?? $dateCreated;
        }
    }

    /**
	 * Returns the JS Equivalent of the evaluate function.
	 */
	static function getJSEvaluate() {
		return <<<EOQ
		    var d = SUGAR.util.DateUtils.getUserTime();
		    d.setSeconds(0);

		    // if we're calling this from Sidecar, we need to pass back the date
            // as a string, not a Date object otherwise it won't validate properly
            if (this.context.view) {
                d = App.date.format(d, 'Y-m-d H:i:s');
            }

		    return d;
EOQ;
	}

	/**
	 * Returns the opreation name that this Expression should be
	 * called by.
	 */
	static function getOperationName() {
		return "BusinessMinutes";
	}

	/**
	 * Returns the maximum number of parameters needed.
	 */
	static function getParamCount() {
		return 3;
	}

    /**
     * All parameters have to be a date.
     */
    public static function getParameterTypes()
    {
        return [AbstractExpression::$STRING_TYPE, AbstractExpression::$DATE_TYPE, 'number'];
    }

	/**
	 * Returns the String representation of this Expression.
	 */
	function toString() {
	}

    function getBusinessMinutes($businessCentreID,$caseRaisedDate, $businessMinutes ) {
        global $current_user;

        $users = \BeanFactory::retrieveBean('BusinessCenters');
        $query = new \SugarQuery();
        $query->select(['id']);
        $query
            ->from($users)
            ->where()
            ->equals('name', $businessCentreID);
        $query->limit(1);
        $rows = $query->execute();
        
        $retrieveBusinessCentre = BeanFactory::retrieveBean('BusinessCenters', $rows[0]['id']);
        if(empty($retrieveBusinessCentre)) return NULL;
        $min = $businessMinutes;
        $userTimezone = $GLOBALS['current_user']->getPreference('timezone');
        $dbDateTimeObj = new DateTime($caseRaisedDate, new DateTimeZone('UTC'));
        $dbDateTimeObj->setTimezone(new DateTimeZone($userTimezone));
        $startdatetime = $dbDateTimeObj->format("Y-m-d H:i:s");
        $workdays = $this->getWorkdays($retrieveBusinessCentre);
        $holidays = $this->getHolidays($retrieveBusinessCentre);
        $finalDate = $this->getSLADate($workdays, $holidays, $startdatetime, $min, $retrieveBusinessCentre);

        // $data = [];
        // $data['start'] = $startdatetime;
        // $data['minutes'] = $min;
        // $data['end'] = $finalDate;
        // $data['msg'] = "End datetime after $min minutes from $startdatetime is: " . $data['end'] . "Final Date : " .$startdatetime. '$formattedDate: '.$formattedDate;
        return $finalDate;
    }

    function getWorkdays($retrieveBusinessCentre) {
        $workdays = [];
        $sunday = [];
        $monday = [];
        $tuesday = [];
        $wednesday = [];
        $thursday = [];
        $friday = [];
        $saturday = [];

        //Sunday
        $is_open_sunday = $retrieveBusinessCentre->is_open_sunday;
        $sunday_open_hour = $retrieveBusinessCentre->sunday_open_hour ? $retrieveBusinessCentre->sunday_open_hour : 0;
        $sunday_open_minutes = $retrieveBusinessCentre->sunday_open_minutes ? $retrieveBusinessCentre->sunday_open_minutes : 0;
        $sunday_close_hour = $retrieveBusinessCentre->sunday_close_hour ? $retrieveBusinessCentre->sunday_close_hour : 0;
        $sunday_close_minutes = $retrieveBusinessCentre->sunday_close_minutes ? $retrieveBusinessCentre->sunday_close_minutes : 0;

        if($is_open_sunday) {
            // $sunday = ['sunday']['status'] = 'active';
            $sunday = [
                'sunday' => [
                    'start'=> $sunday_open_hour. ':' .$sunday_open_minutes,
                    'end'=> $sunday_close_hour. ':' . $sunday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $sunday = [
                'sunday' => [
                    'start'=> $sunday_open_hour. ':' .$sunday_open_minutes,
                    'end'=> $sunday_close_hour. ':' . $sunday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        //Monday
        $is_open_monday = $retrieveBusinessCentre->is_open_monday;
        $monday_open_hour = $retrieveBusinessCentre->monday_open_hour ? $retrieveBusinessCentre->monday_open_hour : 0;
        $monday_open_minutes = $retrieveBusinessCentre->monday_open_minutes ? $retrieveBusinessCentre->monday_open_minutes : 0;
        $monday_close_hour = $retrieveBusinessCentre->monday_close_hour ? $retrieveBusinessCentre->monday_close_hour : 0;
        $monday_close_minutes = $retrieveBusinessCentre->monday_close_minutes ? $retrieveBusinessCentre->monday_close_minutes : 0;
        
        if($is_open_monday) {
            $monday = [
                'monday' => [
                    'start'=> $monday_open_hour. ':' .$monday_open_minutes,
                    'end'=> $monday_close_hour. ':' . $monday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $monday = [
                'monday' => [
                    'start'=> $monday_open_hour. ':' .$monday_open_minutes,
                    'end'=> $monday_close_hour. ':' . $monday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        //Tuesday
        $is_open_tuesday = $retrieveBusinessCentre->is_open_tuesday;
        $tuesday_open_hour = $retrieveBusinessCentre->tuesday_open_hour ? $retrieveBusinessCentre->tuesday_open_hour : 0;
        $tuesday_open_minutes = $retrieveBusinessCentre->tuesday_open_minutes ? $retrieveBusinessCentre->tuesday_open_minutes : 0;
        $tuesday_close_hour = $retrieveBusinessCentre->tuesday_close_hour ? $retrieveBusinessCentre->tuesday_close_hour : 0;
        $tuesday_close_minutes = $retrieveBusinessCentre->tuesday_close_minutes ? $retrieveBusinessCentre->tuesday_close_minutes : 0;

        if($is_open_tuesday) {
            $tuesday = [
                'tuesday' => [
                    'start'=> $tuesday_open_hour. ':' .$tuesday_open_minutes,
                    'end'=> $tuesday_close_hour. ':' . $tuesday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $tuesday = [
                'tuesday' => [
                    'start'=> $tuesday_open_hour. ':' .$tuesday_open_minutes,
                    'end'=> $tuesday_close_hour. ':' . $tuesday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        //Wednesday
        $is_open_wednesday = $retrieveBusinessCentre->is_open_wednesday;
        $wednesday_open_hour = $retrieveBusinessCentre->wednesday_open_hour ? $retrieveBusinessCentre->wednesday_open_hour : 0;
        $wednesday_open_minutes = $retrieveBusinessCentre->wednesday_open_minutes ? $retrieveBusinessCentre->wednesday_open_minutes : 0;
        $wednesday_close_hour = $retrieveBusinessCentre->wednesday_close_hour ? $retrieveBusinessCentre->wednesday_close_hour : 0;
        $wednesday_close_minutes = $retrieveBusinessCentre->wednesday_close_minutes ? $retrieveBusinessCentre->wednesday_close_minutes : 0;

        if($is_open_wednesday) {
            $wednesday = [
                'wednesday' => [
                    'start'=> $wednesday_open_hour. ':' .$wednesday_open_minutes,
                    'end'=> $wednesday_close_hour. ':' . $wednesday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $wednesday = [
                'wednesday' => [
                    'start'=> $wednesday_open_hour. ':' .$wednesday_open_minutes,
                    'end'=> $wednesday_close_hour. ':' . $wednesday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        //Thursday
        $is_open_thursday = $retrieveBusinessCentre->is_open_thursday;
        $thursday_open_hour = $retrieveBusinessCentre->thursday_open_hour ? $retrieveBusinessCentre->thursday_open_hour : 0;
        $thursday_open_minutes = $retrieveBusinessCentre->thursday_open_minutes ? $retrieveBusinessCentre->thursday_open_minutes : 0;
        $thursday_close_hour = $retrieveBusinessCentre->thursday_close_hour ? $retrieveBusinessCentre->thursday_close_hour : 0;
        $thursday_close_minutes = $retrieveBusinessCentre->thursday_close_minutes ? $retrieveBusinessCentre->thursday_close_minutes : 0; 

        if($is_open_thursday) {
            $thursday = [
                'thursday' => [
                    'start'=> $thursday_open_hour. ':' .$thursday_open_minutes,
                    'end'=> $thursday_close_hour. ':' . $thursday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $thursday = [
                'thursday' => [
                    'start'=> $thursday_open_hour. ':' .$thursday_open_minutes,
                    'end'=> $thursday_close_hour. ':' . $thursday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        //Friday
        $is_open_friday = $retrieveBusinessCentre->is_open_friday;
        $friday_open_hour = $retrieveBusinessCentre->friday_open_hour ? $retrieveBusinessCentre->friday_open_hour : 0;
        $friday_open_minutes = $retrieveBusinessCentre->friday_open_minutes ? $retrieveBusinessCentre->friday_open_minutes : 0;
        $friday_close_hour = $retrieveBusinessCentre->friday_close_hour ? $retrieveBusinessCentre->friday_close_hour : 0;
        $friday_close_minutes = $retrieveBusinessCentre->friday_close_minutes ? $retrieveBusinessCentre->friday_close_minutes : 0; 

        if($is_open_friday) {
            $friday = [
                'friday' => [
                    'start'=> $friday_open_hour. ':' .$friday_open_minutes,
                    'end'=> $friday_close_hour. ':' . $friday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $friday = [
                'friday' => [
                    'start'=> $friday_open_hour. ':' .$friday_open_minutes,
                    'end'=> $friday_close_hour. ':' . $friday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        //Saturday
        $is_open_saturday = $retrieveBusinessCentre->is_open_saturday;
        $saturday_open_hour = $retrieveBusinessCentre->saturday_open_hour ? $retrieveBusinessCentre->saturday_open_hour : 0;
        $saturday_open_minutes = $retrieveBusinessCentre->saturday_open_minutes ? $retrieveBusinessCentre->saturday_open_minutes : 0;
        $saturday_close_hour = $retrieveBusinessCentre->saturday_close_hour ? $retrieveBusinessCentre->saturday_close_hour : 0;
        $saturday_close_minutes = $retrieveBusinessCentre->saturday_close_minutes ? $retrieveBusinessCentre->saturday_close_minutes : 0;

        if($is_open_saturday) {
            $saturday = [
                'saturday' => [
                    'start'=> $saturday_open_hour. ':' .$saturday_open_minutes,
                    'end'=> $saturday_close_hour. ':' . $saturday_close_minutes,
                    'status' => 'active',
                ]
            ];
        } else {
            $saturday = [
                'saturday' => [
                    'start'=> $saturday_open_hour. ':' .$saturday_open_minutes,
                    'end'=> $saturday_close_hour. ':' . $saturday_close_minutes,
                    'status' => 'inactive'
                ]
            ];
        }

        $workdays = array_merge($sunday, $monday, $tuesday, $wednesday, $thursday, $friday, $saturday);
        foreach($workdays as $key => $value){
            $workdays[$key]['total'] = $this->getTotalMinutes($value['start'], $value['end']);
        }

        return $workdays;
    }
    
    function getHolidays($retrieveBusinessCentre) {
        $businessHolidayList = [];
        if($retrieveBusinessCentre->load_relationship('business_holidays')) {
            $relatedBeans = $retrieveBusinessCentre->business_holidays->getBeans();
            foreach($relatedBeans as $key => $value) {
                array_push($businessHolidayList, $value->holiday_date);
            }
        }
        return $businessHolidayList;
    }
    
    function getTotalMinutes($start, $end){
        $start = new DateTime($start);
        $end = new DateTime($end);
        $interval = $start->diff($end);
        $total = $interval->format('%h') * 60 + $interval->format('%i');
        return $total;
    }
    
    function isHoliday($date, $retrieveBusinessCentre){
        $holidays = $this->getHolidays($retrieveBusinessCentre);
        if(in_array($date, $holidays)){
            return true;
        }
        return false;
    }
    
    function getSLADate(array $workdays, array $holidays, string $startdatetime, int $totaltime, $retrieveBusinessCentre) {
        if ($totaltime <= 0) {
            return $startdatetime;
        }
        // Convert $startdatetime to a DateTimeImmutable object
        $start = new DateTimeImmutable($startdatetime);
        do {
            // $GLOBALS['log']->fatal($totaltime);
            // Check if the current day is a workday
            if($this->isHoliday($start->format("Y-m-d"), $retrieveBusinessCentre)){
                $start = $start->modify("+1 day");
                $start = $start->setTime(0, 00);
                continue;
            } elseif(!array_key_exists(strtolower($start->format("l")), $workdays)){
                $start = $start->modify("+1 day");
                $start = $start->setTime(0, 00);
                continue;
            } else {
                $day = strtolower($start->format("l"));
                // check if day is active
                $dayStatus = $workdays[$day]['status'] ?? 'active';
                if($dayStatus == 'inactive'){
                    $start = $start->modify("+1 day");
                    $start = $start->setTime(0, 00);
                    # inactive start date
                    continue;
                }
                
                $start_time = $workdays[$day]['start'];
                $end_time = $workdays[$day]['end'];
                $total = $workdays[$day]['total'];
                $start_time = new DateTime($start_time);
                $end_time = new DateTime($end_time);

                $start_time = $start_time->setDate($start->format("Y"), $start->format("m"), $start->format("d"));
                $end_time = $end_time->setDate($start->format("Y"), $start->format("m"), $start->format("d"));
    
                if($start < $start_time){
                    $start = $start->setTime($start_time->format("H"), $start_time->format("i"));
                    $total = $this->getTotalMinutes($start_time->format("H:i"), $end_time->format("H:i"));
                } 
                elseif($start > $end_time){
                    $start = $start->modify("+1 day");
                    $start = $start->setTime(0, 00);
                    continue;
                }
                else {
                    $total = $this->getTotalMinutes($start->format("H:i"), $end_time->format("H:i"));
                }
                
                if($totaltime <= $total){
                    $start = $start->modify("+$totaltime minutes");
                    $totaltime -= $total;
                } else {
                    $start = $start->setTime($end_time->format("H"), $end_time->format("i"));
                    $start = $start->modify("+1 day");
                    $start = $start->setTime(0, 00);
                    $totaltime -= $total;
                }
            }
        } while($totaltime > 0);

        $userTimezone = $GLOBALS['current_user']->getPreference('timezone');
        $userDateTimeObj = DateTime::createFromFormat('Y-m-d H:i:s', $start->format("Y-m-d H:i:s"), new DateTimeZone($userTimezone));
        $userDateTimeObj->setTimezone(new DateTimeZone('UTC'));
        return $userDateTimeObj->format("Y-m-d H:i:s");
    }
}

?>