<?php

require_once 'include/Expressions/Expression/Boolean/BooleanExpression.php';

/**
* <b>getSalesStageList(createList("<role name 1>", "<role name 2>"))</b><br>
**/
class HasRoleExpression extends BooleanExpression
{
	public function evaluate()
	{
		throw new RuntimeException(__CLASS__ . "::" . __METHOD__ . " is not implemented yet");
	}

	/**
	* Returns the JS Equivalent of the evaluate function.
	*/
	public static function getJSEvaluate()
	{
		return <<<EOQ
		var params = this.getParameters();
    	var rolesParam = params.evaluate();

		if (App.user.get('type') == 'admin'){
			return SUGAR.expressions.Expression.TRUE;
		}

		roles = App.user.get('roles');

		for (var i = 0; i < rolesParam.length; i++) {			

			if (roles.indexOf(rolesParam[i]) != -1){
				return SUGAR.expressions.Expression.TRUE;
			}
		}
		return SUGAR.expressions.Expression.FALSE;
EOQ;
	}

	public static function getParamCount()
	{
		return 1;
	}

	/**
	* The first parameter is a number and the second is the list.
	*/
	public static function getParameterTypes()
	{
		return array(AbstractExpression::$ENUM_TYPE);
	}

	/**
	* Returns the opreation name that this Expression should be
	* called by.
	*/
	public static function getOperationName()
	{
		return "hasRole";
	}

	/**
	* Returns the String representation of this Expression.
	*/
	public function toString()
	{
	}
}

