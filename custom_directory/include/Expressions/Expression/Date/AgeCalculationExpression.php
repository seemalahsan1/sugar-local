<?php

	class AgeCalculationExpression extends NumericExpression {
		
		 function evaluate()
		{
			$params = $this->getParameters();

			$date = DateExpression::parse($this->getParameters()->evaluate());
			if(!$date) {
				return false;
			}
		
			$year=$date->format("Y");
			$month=$date->format("m");
			$day=$date->format("d");
			
			$current_year=date("Y");
			$current_month=date("m");
			$current_day=date("d");
			
			$age=$current_year - $year;
			
			if ($current_month < $month || ($current_month==$month && $current_day < $day)) 
			{
				  $age--;
			}
			
			return $age;
		}

		 // Define the javascript version of the function
		 static function getJSEvaluate()
		 {
			return <<<EOQ
			var time = this.getParameters().evaluate();
            if (!time) {
                return '';
            }
			
			

            //Clone the object to prevent possible issues with other operations on this variable.
            var d = new Date(time);
			
			var year = d.getFullYear();
			var month = d.getMonth();
			var day = d.getDate();
			var today = new Date();
			var age = today.getFullYear() - year;
			if (today.getMonth() < month || (today.getMonth() == month && today.getDate() < day)) {
			  age--;
			}
			
            return age;
EOQ;
		}

        static function getParamCount()
        {
            return 1; // we only accept a single parameter
        }

        static function getOperationName()
        {
            return "ageCalculator";
            // our function can be called by 'factorial'
        }
		/**
		 * All parameters have to be a date.
		 */
		static function getParameterTypes() {
			return array(AbstractExpression::$DATE_TYPE);
		}

		/**
		 * Returns the String representation of this Expression.
		 */
		function toString() {
		}
	}
?>