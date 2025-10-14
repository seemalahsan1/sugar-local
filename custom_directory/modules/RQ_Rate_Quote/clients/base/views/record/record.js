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
({
    extendsFrom: 'RecordView',

    /**
     * @inheritdoc
     */
    initialize: function (options) {
        this.plugins = _.union(this.plugins || [], ['HistoricalSummary']);
        this._super('initialize', [options]);
        this.collection.on('data:sync:complete', this.set_initial_values, this);
    },
    _render: function () {
        this._super("_render");
        var self = this;
        setTimeout(function () {
            var status = self.model.get("status_c");
            if (status == 'Invalid') {
                $('[name = "edit_button"]').parent().html('<a class="btn btn-primary">Invalid</a>');
            }
        }, 2000);

    },
    set_initial_values: function ()
    {
        this.previous_state = this.model.get("state_c");
        this.previous_membership = this.model.get("membership_type_c");
        this.previous_hospital = this.model.get("hospital_setcode_c");
        this.previous_ancillary = this.model.get("ancillary_setcode_c");
    },

    handleSave: function ()
    {
        var state = "";
        var membershipclass = "";
        var hospitalcode = "";
        var ancillarycode = "";

        var state = this.model.get("state_c");
        var membershipclass = this.model.get("membership_type_c");
        var hospitalcode = this.model.get("hospital_setcode_c");
        var ancillarycode = this.model.get("ancillary_setcode_c");

        console.log("previous values " + this.previous_state + "," + this.previous_membership + "," + this.previous_hospital + "," + this.previous_ancillary);

        console.log("current values " + state + "," + membershipclass + "," + hospitalcode + "," + ancillarycode);


        console.log("asncillat " + ancillarycode + ", Hospital  " + hospitalcode);
        if (state == this.previous_state && membershipclass == this.previous_membership && hospitalcode == this.previous_hospital && ancillarycode == this.previous_ancillary)
        {
            this._super('handleSave');
            return;
        }

        var flag = 0;
        var msg = "To generate Product Rate Code, following inputs are required:" + "<br>";
        if (typeof state === 'undefined' || state == "")
        {
            flag = 1;
            msg = msg + "State <br>";
        }
        if (typeof membershipclass === 'undefined' || membershipclass == "")
        {
            flag = 1;
            msg = msg + "Membership Type <br>";
        }
        if ((typeof hospitalcode === 'undefined' || hospitalcode == "" || hospitalcode == null) && (typeof ancillarycode === 'undefined' || ancillarycode == "" || ancillarycode == null))
        {
            flag = 1;
            msg = msg + "Atleast either Hospital Set Code or Ancillary Set Code<br>";
        }
        /*
         if(typeof hospitalcode === 'undefined' || hospitalcode=="")
         {
         flag=1;
         msg = msg + "Hospital Set Code <br>";
         }
         if(typeof ancillarycode === 'undefined' || ancillarycode=="")
         {
         flag=1;
         msg = msg + "Ancillary Set Code <br>";
         }*/

        if (flag == 1)
        {
            app.alert.show('show_error_for_rate_code_input_missing', {
                level: 'error',
                messages: msg,

            });
        } else
        {
            var self = this;
            app.alert.show('api_in_process', {
                level: 'process',
                title: 'Please wait...' //change title to modify display from 'Loading...'
            });
            app.api.call('create', app.api.buildURL('Leads/getRateCode/'), {state: state, membershipclass: membershipclass, hospitalcode: hospitalcode, ancillarycode: ancillarycode}, {
                success: _.bind(function (response)
                {
                    app.alert.dismiss('api_in_process');
                    console.log("return value is ");
                    console.log(response);
                    if (response.status == "OK")
                    {

                        if (response.count == 1)
                        {
                            self.model.set("product_rate_code_c", response.rate_code[0].product_rate_code);
                            self.model.set("product_rate_code_desc_c", response.rate_code[0].product_rate_description);
                            self._super('handleSave');
                        } else
                        {
                            console.log("no save as miltuple");
                            console.log(response.rate_code);

                            /////// start
                            dialog = '<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"> <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button><h4 class="modal-title" id="myModalLabel">Select Product Rate Code from the following options:</h4></div><div class="modal-body">';

                            confirmation_msg = "";
                            $.each(response.rate_code, function (index, value) {
                                console.log("in loop");
                                console.log(index);
                                console.log(value);
                                console.log(value.product_rate_code + " " + value.product_rate_description);
                                if (confirmation_msg === "")
                                {
                                    confirmation_msg = confirmation_msg + '<select id="product_rate_code_selection">';
                                    confirmation_msg = confirmation_msg +
                                            '<option value="' + value.product_rate_code + '" data-name="' + value.product_rate_description + '" selected>' + value.product_rate_description + '</option>';
                                    /* confirmation_msg= confirmation_msg + '<input type="radio" name="product_rate_code_selection" value="' + value.product_rate_code +'" data-name="' + value.product_rate_description + '" checked="checked">'+ value.product_rate_description +'</input><br>'; */
                                } else
                                {
                                    confirmation_msg = confirmation_msg + '<option value="' + value.product_rate_code + '" data-name="' + value.product_rate_description + '">' + value.product_rate_description + '</option>';
                                    /* confirmation_msg= confirmation_msg + '<input type="radio" name="product_rate_code_selection" value="' + value.product_rate_code +'" data-name="' + value.product_rate_description + '">'+ value.product_rate_description +'</input><br>'; */
                                }


                            });

                            confirmation_msg = confirmation_msg + '</select>';
                            console.log(confirmation_msg);
                            dialog = dialog + confirmation_msg;


                            dialog = dialog + '<br></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal" id="cofirmation_dialog_close">Close</button><button type="button" class="btn btn-primary" id="cofirmation_dialog" name="cofirmation_dialog">Save</button></div> </div><!-- /.modal-content -->     </div><!-- /.modal-dialog --> </div><!-- /.modal -->';


                            console.log(dialog);
                            if ($("#myModal").length)
                            {
                                console.log("Already exist");
                                $('#myModal').remove();
                                $("body").append(dialog);
                            } else
                            {
                                console.log("does not exist, so append");
                                $("body").append(dialog);
                            }

                            $('#cofirmation_dialog_close').click(function (event)
                            {
                                console.log("in close button");
                                $('#myModal').remove();
                            });

                            self = this;



                            $('#cofirmation_dialog').click(function (event)
                            {

                                console.log("in click event");



                                console.log("in click event");



                                selected_rate_code = "";
                                /* selected_rate_code=$('input[name="product_rate_code_selection"]:checked').val();
                                 console.log($('input[name="product_rate_code_selection"]:checked'));
                                 
                                 console.log($('input[name="product_rate_code_selection"]:checked').val());
                                 
                                 selected_rate_code_desc=$('input[name="product_rate_code_selection"]:checked').data('name');
                                 
                                 console.log($('input[name="product_rate_code_selection"]:checked').data('name')); */

                                selected_rate_code = document.getElementById('product_rate_code_selection').value;

                                selected_rate_code_desc = document.querySelector('#product_rate_code_selection option[value=' + selected_rate_code + ']').innerHTML;

                                $('#myModal').modal('toggle');
                                $('#myModal').remove();
                                if (typeof selected_rate_code != "undefined" && selected_rate_code != "")
                                {
                                    self.model.set("product_rate_code_c", selected_rate_code);
                                    self.model.set("product_rate_code_desc_c", selected_rate_code_desc);
                                    self._super('handleSave');

                                }

                            });


                            $("#myModal").modal();

                            //// end 


                        }





                    } else
                    {
                        self.$('div[data-name=hospital_setcode_c]').addClass('edit error');
                        self.$('div[data-name=ancillary_setcode_c]').addClass('edit error');
                        self.$('div[data-name=membership_type_c]').addClass('edit error');
                        self.$('div[data-name=state_c]').addClass('edit error');
                        app.alert.show('show_error_for_quote_api', {
                            level: 'error',
                            messages: response.error,

                        });
                    }

                }, this)
            });



        }

    },

})
