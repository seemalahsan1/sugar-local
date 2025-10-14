AdamActivity.prototype.customContextMenuActions = function() {
    return [{
        name: 'ASSIGN_TARGET_LIST',
        text: 'Assign Target List',
		cssStyle : 'adam-menu-icon-configure',
    },{
        name: 'REMOVE_TARGET_LIST',
        text: 'Remove from Target List',
		cssStyle : 'adam-menu-icon-configure',
    },{
        name: 'CUSTOMER_JOURNEY_STATUS',
        text: 'Change Customer Journey Status',
		cssStyle : 'adam-menu-icon-configure',
    }]
};

AdamActivity.prototype.customGetAction = function(type, w) {
    switch (type) {
		
		case 'CUSTOMER_JOURNEY_STATUS':
		
			var changeFieldsFn = function() {
                $(".pmse-form-error")
                    .removeClass('pmse-form-error-on')
                    .addClass('pmse-form-error-off');
                App.alert.show('upload', {level: 'process', title: 'LBL_LOADING', autoclose: false});

                combo_users1.proxy.url = 'customac/pmse_Project/CrmData/customer_journey_steps_1/' + combo_users.value;
                // Call type set to CF to distinguish from Add Related Record
                var data = combo_users1.proxy.getData({call_type: 'CF'}, {
                    success: function(data) {
                        App.alert.dismiss('upload');
                        if (data) {
							combo_users1.removeOptions();
							combo_users2.removeOptions();
                            combo_users1.setOptions(data.result,true);
							
							var initialModule1 = data.result[0].value;
							combo_users2.proxy.url = 'customac/pmse_Project/CrmData/customer_journey_steps_2/' + initialModule1;
							// Call type set to CF to distinguish from Add Related Record
							var data = combo_users2.proxy.getData({call_type: 'CF'}, {
								success: function(data) {
									App.alert.dismiss('upload');
									if (data) {
										combo_users2.removeOptions();
										combo_users2.setOptions(data.result,true);
									}

								}
							});
							
                        }

                    }
                });

            };
			
			var changeFieldsFn1 = function() {
                $(".pmse-form-error")
                    .removeClass('pmse-form-error-on')
                    .addClass('pmse-form-error-off');
                App.alert.show('upload', {level: 'process', title: 'LBL_LOADING', autoclose: false});

                combo_users2.proxy.url = 'customac/pmse_Project/CrmData/customer_journey_steps_2/' + combo_users1.value;
                // Call type set to CF to distinguish from Add Related Record
                var data = combo_users2.proxy.getData({call_type: 'CF'}, {
                    success: function(data) {
                        App.alert.dismiss('upload');
                        if (data) {
							combo_users2.removeOptions();
                            combo_users2.setOptions(data.result,true);
                        }

                    }
                });

            };
		
            var combo_users = new ComboboxField({
                label: 'Customer Journey Status',
                name: 'act_assign_team',
                submit: true,
				change: changeFieldsFn,
				label: 'Template',                            
				proxy: new SugarProxy({
                    url: 'customac/pmse_Project/CrmData/customer_journey_steps/12',
					uid: this.id,
					callback: null
                }),
                placeholder: translate('LBL_PA_FORM_COMBO_ASSIGN_TO_USER_HELP_TEXT')
            });
			
			var combo_users1 = new ComboboxField({
                label: 'Customer Journey Status',
                name: 'act_reassign_team',
                submit: true,
				change: changeFieldsFn1,
				label: 'Stage',                            
				proxy: new SugarProxy({
                    url: 'customac/pmse_Project/CrmData/customer_journey_steps_1/12',
					uid: this.id,
					callback: null
                }),
                placeholder: translate('LBL_PA_FORM_COMBO_ASSIGN_TO_USER_HELP_TEXT')
            });
			
			var combo_users2 = new ComboboxField({
                label: 'Customer Journey Status',
                name: 'act_assign_user',
                submit: true,
				label: 'Workflow',                            
				proxy: new SugarProxy({
                    url: 'customac/pmse_Project/CrmData/customer_journey_steps_2/12',
					uid: this.id,
					callback: null
                }),
                placeholder: translate('LBL_PA_FORM_COMBO_ASSIGN_TO_USER_HELP_TEXT')
            });
            
			
			 var hiddenMethod = new HiddenField({
                name: 'act_value_based_assignment',
                initialValue: 'customer_journey_status'
            });
           
		    var proxy = new SugarProxy({
                url: 'pmse_Project/ActivityDefinition/' + this.id,
                uid: this.id,
                callback: null
            });
			
        
            var items = [combo_users, hiddenMethod,combo_users1,combo_users2];
            var labelWidth = '40%';
            var actionText = translate('LBL_PMSE_CONTEXT_MENU_SETTINGS');
            var actionCSS = 'adam-menu-icon-configure';			
            var callback = {
                'loaded': function(data) {
					
					self.canvas.emptyCurrentSelection();
					
                    combo_users.proxy.getData({
                        cardinality: 'one'
                    }, {
                        success: function(modules) {
                            if (modules && modules.success) {
                                combo_users.setOptions(modules.result,true);
								var initialModule = combo_users.getSelectedData().value;
								
                                console.log(initialModule);
								console.log(combo_users.getSelectedData().value);
                                combo_users1.proxy.uid = this.id;
                                combo_users1.proxy.url = 'customac/pmse_Project/CrmData/customer_journey_steps_1/'+initialModule;
                                // Call type set to CF to distinguish from Add Related Record
                                combo_users1.proxy.getData({cardinality: 'one'}, {
                                    success: function(fields) {
                                        if (fields) {
                                            combo_users1.setOptions(fields.result,true);
											console.log(combo_users1);
											console.log(combo_users1.getSelectedData());
											if (combo_users1.getSelectedData()) {
												var initialModule1 = combo_users1.getSelectedData().value;
											}
                                
											combo_users2.proxy.uid = this.id;
											combo_users2.proxy.url = 'customac/pmse_Project/CrmData/customer_journey_steps_2/'+initialModule1;
											// Call type set to CF to distinguish from Add Related Record
											combo_users2.proxy.getData({cardinality: 'one'}, {
												success: function(fields2) {
													if (fields2) {
														combo_users2.setOptions(fields2.result);
														App.alert.dismiss('upload');
														w.html.style.display = 'inline';
													}

												}
											});
                                        }

                                    }
                                });
                                
                              
                            }
                        }
                    });
					            
                }
            };
            action = {
                proxy: proxy,
                items: items,
                labelWidth: labelWidth,
                actionText: actionText,
                actionCSS: actionCSS,
                callback: callback
            };
			break;
		
        case 'ASSIGN_TARGET_LIST':
            var combo_users = new SearchableCombobox({
                label: 'Assign Target List',
                name: 'act_assign_user',
                submit: true,
                searchURL: 'ProspectLists?filter[0][$and][0][name][$starts]={%TERM%}&fields=id,name&max_num={%PAGESIZE%}&offset={%OFFSET%}',
                searchValue: 'id',
                searchLabel: 'name',
                required: true,
                placeholder: translate('LBL_PA_FORM_COMBO_ASSIGN_TO_USER_HELP_TEXT')
            });
            
			
			 var hiddenMethod = new HiddenField({
                name: 'act_value_based_assignment',
                initialValue: 'assign_target_list'
            });
           
            var proxy = new SugarProxy({
                url: 'pmse_Project/ActivityDefinition/' + this.id,
                uid: this.id,
                callback: null
            });
            var items = [combo_users, hiddenMethod];
            var labelWidth = '40%';
            var actionText = translate('LBL_PMSE_CONTEXT_MENU_SETTINGS');
            var actionCSS = 'adam-menu-icon-configure';			
            var callback = {
                'loaded': function(data) {
                    var users,
                        nValue = false,
                        usersProxy = new SugarProxy(),
                        aUsers = [{'text': 'Select...', 'value': ''}];
                    self.canvas.emptyCurrentSelection();
                    usersProxy.url = 'customv1/pmse_Project/CrmData/ProspectList/' + data.act_assign_user;

                    if (data && data.act_assign_user) {
                        usersProxy.getData(null, {
                            success: function(users) {
                                console.log(users);
                                    theMatch = {
                                        text: users,
                                        value: data.act_assign_user
                                    };
                               
								
								
								

                                combo_users.setValue(theMatch);
                                App.alert.dismiss('upload');
                                w.html.style.display = 'inline';
                            }
                        });
                    } else {
                        App.alert.dismiss('upload');
                        w.html.style.display = 'inline';
                    }
					            
                }
            };
            action = {
                proxy: proxy,
                items: items,
                labelWidth: labelWidth,
                actionText: actionText,
                actionCSS: actionCSS,
                callback: callback
            };
			break;
           
		case 'REMOVE_TARGET_LIST':
            var combo_users = new SearchableCombobox({
                label: 'Remove from Target List',
                name: 'act_assign_user',
                submit: true,
                searchURL: 'ProspectLists?filter[0][$and][0][name][$starts]={%TERM%}&fields=id,name&max_num={%PAGESIZE%}&offset={%OFFSET%}',
                searchValue: 'id',
                searchLabel: 'name',
                required: true,
                placeholder: translate('LBL_PA_FORM_COMBO_ASSIGN_TO_USER_HELP_TEXT')
            });
            
			
			 var hiddenMethod = new HiddenField({
                name: 'act_value_based_assignment',
                initialValue: 'remove_target_list'
            });
           
            var proxy = new SugarProxy({
                url: 'pmse_Project/ActivityDefinition/' + this.id,
                uid: this.id,
                callback: null
            });
            var items = [combo_users, hiddenMethod];
            var labelWidth = '40%';
            var actionText = translate('LBL_PMSE_CONTEXT_MENU_SETTINGS');
            var actionCSS = 'adam-menu-icon-configure';
            var callback = {
                'loaded': function(data) {
                    var users,
                        nValue = false,
                        usersProxy = new SugarProxy(),
                        aUsers = [{'text': 'Select...', 'value': ''}];
                    self.canvas.emptyCurrentSelection();
                    usersProxy.url = 'customv1/pmse_Project/CrmData/ProspectList/' + data.act_assign_user;

                    if (data && data.act_assign_user) {
                        usersProxy.getData(null, {
                            success: function(users) {
                                console.log(users);
                                    theMatch = {
                                        text: users,
                                        value: data.act_assign_user
                                    };
                               
								
								
								

                                combo_users.setValue(theMatch);
                                App.alert.dismiss('upload');
                                w.html.style.display = 'inline';
                            }
                        });
                    } else {
                        App.alert.dismiss('upload');
                        w.html.style.display = 'inline';
                    }
					            
                }
            };
            action = {
                proxy: proxy,
                items: items,
                labelWidth: labelWidth,
                actionText: actionText,
                actionCSS: actionCSS,
                callback: callback
            };
           break;
    }
	 return action;
};

/**
 * Needed to define the modal that pops up with a form
 * @param {string} type The action type
 * @return {object} Definition needed for a modal
 */
AdamActivity.prototype.customGetWindowDef = function(type) {
    switch(type) {
        case 'ASSIGN_TARGET_LIST':
            var wWidth = 500;
            var wHeight = 150;
            var wTitle = 'Assign Target List: ' + this.getName();
            return {wWidth: wWidth, wHeight: wHeight, wTitle: wTitle};
			break;
			
		case 'REMOVE_TARGET_LIST':
            var wWidth = 500;
            var wHeight = 150;
            var wTitle = 'Remove from Target List: ' + this.getName();
            return {wWidth: wWidth, wHeight: wHeight, wTitle: wTitle};
			break;
			
		case 'CUSTOMER_JOURNEY_STATUS':
            var wWidth = 500;
            var wHeight = 350;
            var wTitle = 'Change Customer Journey Status: ' + this.getName();
            return {wWidth: wWidth, wHeight: wHeight, wTitle: wTitle};
			break;	
    }
}