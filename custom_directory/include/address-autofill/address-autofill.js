if (typeof config_params == "undefined") {
    config_params = null;
    var url = App.api.buildURL('configParameters', 'address-autofill', {});
    App.api.call("read", url, null, {
        success: function (res) {
            config_json = JSON.parse(res);
            if (config_json.key) {
                config_params = config_json;
                $.getScript('https://maps.googleapis.com/maps/api/js?key=' + config_params.key + '&libraries=places&callback=initautocomplete');
            } else {
                console.log('There is an error in the configuration parameter address-autofill')
            }
        },
        error: function (res) {
            console.log('There is an error in the configuration parameter address-autofill', res);
        },
    });

} else {
    var timer = 0;
    if (my_self.type == "preview") {
        timer = 3000;
    }
    setTimeout(function () {
        initautocomplete();
    }, timer);
}
function initautocomplete() {
    if (typeof config_params != "undefined") {
        var modules = config_params.modules;
        $.each(modules, function (module, arr) {
            /*
             * As configured in the CP_Configuration_Parameters module so enabling google address search for this module
             */
            if (module == my_self.options.module) {
                $.each(arr, function (index, value) {
                    if (typeof value.type != 'undefined' && typeof value.fields != 'undefined') {
                        addAddressListener(value);
                    }
                });//arr loop
            }//module end
        });//modules loop
    }
}//initautocomplete end

function addAddressListener(value) {
    var options = {
        componentRestrictions: {country: 'au'}
    };
    var street = null;
    var street_field = null;
    var fields = value.fields;
    if (value.type == 'multiple') {
        street_field = fields.street.name;
        street = $(fields.street.field_type + '[name="' + street_field + '"]');
    } else if (value.type == 'single') {
        street_field = fields.address.name;
        street = $(fields.address.field_type + '[name="' + street_field + '"]');
    }
    if (street.length > 0 && street_field) {
        var autocomplete1 = new google.maps.places.Autocomplete(
                street[0], options
                );
        autocomplete1.addListener('place_changed', function () {
            var street_name = '';
            var place = autocomplete1.getPlace();
            var full_address = '';
            if (value.type == 'multiple') {
                $.each(place.address_components, function (key, element) {
                    if (jQuery.inArray('subpremise', element.types) !== -1) {
                        street_name += element.long_name + '/';
                    }

                    if (jQuery.inArray('street_number', element.types) !== -1) {
                        street_name += element.long_name + '  ';
                    }

                    if (jQuery.inArray('route', element.types) !== -1) {
                        street_name += element.long_name;
                    }
                    full_address = street_name;
                    if (jQuery.inArray('locality', element.types) !== -1 && fields.city.name) {
                        $(fields.city.field_type + '[name="' + fields.city.name + '"]').val(element.long_name);
                        if (my_self) {
                            my_self.model.set(fields.city.name, element.long_name);
                        }
                    }
                    if (jQuery.inArray('administrative_area_level_1', element.types) !== -1 && fields.state.name) {
                        $(fields.state.field_type + '[name="' + fields.state.name + '"]').val(element.short_name);
                        if (my_self) {
                            my_self.model.set(fields.state.name, element.short_name);
                        }
                    }
                    if (jQuery.inArray('postal_code', element.types) !== -1 && fields.postalcode.name) {
                        $(fields.postalcode.field_type + '[name="' + fields.postalcode.name + '"]').val(element.long_name);
                        if (my_self) {
                            my_self.model.set(fields.postalcode.name, element.long_name);
                        }
                    }
                    if (jQuery.inArray('country', element.types) !== -1 && fields.country.name) {
                        $(fields.country.field_type + '[name="' + fields.country.name + '"]').val(element.long_name);
                        if (my_self) {
                            my_self.model.set(fields.country.name, element.long_name);
                        }
                    }
                });
                $(fields.street.field_type + '[name="' + street_field + '"]').val(street_name);
                if (my_self) {
                    my_self.model.set(street_field, street_name);
                }
                $(fields.street.field_type + '[name="' + street_field + '"]').trigger('change');
            } else if (value.type == 'single') {
                $(fields.address.field_type + '[name="' + street_field + '"]').val(place.formatted_address);
                if (my_self) {
                    my_self.model.set(street_field, place.formatted_address);
                }
                $(fields.address.field_type + '[name="' + street_field + '"]').trigger('change');
            }

            if (fields.lattitude.name) {
                $(fields.lattitude.field_type + '[name="' + fields.lattitude.name + '"]').val(place.geometry.location.lat());
                if (my_self) {
                    my_self.model.set(fields.lattitude.name, place.geometry.location.lat());
                }
            }

            if (fields.longitude.name) {
                $(fields.longitude.field_type + '[name="' + fields.longitude.name + '"]').val(place.geometry.location.lng());
                if (my_self) {
                    my_self.model.set(fields.longitude.name, place.geometry.location.lng());
                }
            }
        });//addListener end
    }// if street end
}// addAddressListener func end