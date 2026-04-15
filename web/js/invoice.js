jQuery(function() {

    $('#outgoing-weight').on('keyup', function() {
        var weight = parseFloat($('#outgoing-weight').val());

        if (typeof window['store_settings'] != 'undefined' && typeof window['store_settings']['store_invoice_packing_sm'] != 'undefined') {
            packingFees = {
                'sm': parseFloat(window['store_settings']['store_invoice_packing_sm']),
                'md': parseFloat(window['store_settings']['store_invoice_packing_md']),
                'lg': parseFloat(window['store_settings']['store_invoice_packing_lg']),
            };

            materialsFees = {
                'sm': parseFloat(window['store_settings']['store_invoice_materials_sm']),
                'md': parseFloat(window['store_settings']['store_invoice_materials_md']),
                'lg': parseFloat(window['store_settings']['store_invoice_materials_lg']),
            }
        } else {
            packingFees = {
                'sm': 2,
                'md': 4,
                'lg': 6
            };

            materialsFees = {
                'sm': 1.5,
                'md': 3,
                'lg': 5
            };
        }

        if (weight < 3) {
            size = 'sm';
        } else if (weight >= 3 && weight <= 11) {
            size = 'md';
        } else {
            size = 'lg';
        }

        $('#outgoing-invoice_packing').val(packingFees[size]);
        $('#outgoing-invoice_materials').val(materialsFees[size]);
    });

    $('.outgoing-invoice-form input').on('keyup', function() {
        if ($('#outgoing-dimensions').val().length && $('#outgoing-weight').val().length) {
            doCalc();
        }
    });
  
    if ($('#outgoing-dimensions').val().length && $('#outgoing-weight').val().length) {
        doCalc();
    }
});

function doCalc() {
    delay(function() {
        var params = {
            'type': 'store',
            'dimensions': $('#outgoing-id').val(), 
            'dimensions': $('#outgoing-dimensions').val(), 
            'weight': $('#outgoing-weight').val(),
            'method': $('#outgoing-method').val(),
            'country_code': $('#outgoing-addr_country').val(),
            'zip': $('#outgoing-addr_zip').val(),
            'storage': $('#outgoing-invoice_storage').val(),
            'consolidation': $('#outgoing-invoice_consolidation').val(),
            'security_tape': $('#outgoing-security_tape').val(),
            'spec_requests': $('#outgoing-invoice_spec_requests').val(),
            'store_id': $('#outgoing-store_id').val(),
            'address_id': $('#outgoing-addressid').val(),
            'packing': $('#outgoing-invoice_packing').val(),
            'materials': $('#outgoing-invoice_materials').val(),
            'insurance': $('#outgoing-insurance').val(),
            'items_value': $('#outgoing-items_value').val(),
            'other': $('#outgoing-invoice_other').val(),
        };

        jQuery.getJSON('invoice-calculate', params).done(
            function(data) {
                $('#inv-weight').text(data.weight);
                $('#inv-shipping').text(data.shipping);
                $('#inv-packing').text(data.packing);
                $('#inv-consolidation').text(data.consolidation);
                $('#inv-insurance').text(data.insurance);
                $('#inv-materials').text(data.materials);
                $('#inv-security-tape').text(data.security_tape);
                $('#inv-spec-requests').text(data.spec_requests);
                $('#inv-storage').text(data.storage);
                $('#inv-other').text(data.other);
                $('#inv-total').text(data.total);
                // profit calculator
                $('#calc-shipping-retail').text(data.shipping_retail);
                $('#calc-shipping-invoiced').text(data.shipping);
                $('#calc-shipping-internal').text(data.shipping_internal);
            }).fail(
                function(jqxhr, textStatus, error) {
                    alert(jqxhr.responseText);
                }
            );
    }, 500);
}

// Create Delay Function
var delay = (function() {
    var timer = 0;
    return function(callback, ms) {
        clearTimeout(timer);
        timer = setTimeout(callback, ms);
    };
})();
 