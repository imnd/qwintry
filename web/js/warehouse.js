$.extend({
    isSafariMobile: function() {
        return navigator.userAgent.match(/Safari/i) != null && navigator.userAgent.match(/Mobile/i) != null
        && navigator.userAgent.match(/Chrome/i) == null;
    },
    isAppleWebApp: function() {
        return navigator.userAgent.match(/(iPod|iPhone|iPad)/) && navigator.userAgent.match(/Safari/i) == null;
    }
});

$(function() {
    //$('[type="text"],textarea').clearSearch();
    if ($.isSafariMobile()) {
        $('form:has([type="text"],[type="email"])').append("<a class='test' style='z-index: 30000;position: absolute;left:0; top:0; display: block; width: 100%; height: 100%; background: #000; opacity: 0.5; color: #FFF; font-size: 4em'>Start</a>").find('a.test').click(function() {
            if ($('form [type="text"]').length) {
                $('form [type="text"]:first').focus();
            } else {
                $('form [type="email"]:first').focus();
            }
            $(this).hide();
        }); 
    }
    if ($.isAppleWebApp()) {
        $('a').on('click', function (event) {
            var href = $(this).attr("href");
            if (href != undefined && href != '#') {
                event.preventDefault();
                window.location = $(this).attr("href");
            }
        });
    }

    /*** RECEIVE FORM JS ***/

    function receiveForm($form, $checkboxes) {
        if (!$form.length)
            return;

        $checkInput = $("#check-input", $form);
        $('.checkbox:has(:not(:checked))', $checkboxes).hide();
        $('.checkbox:has(:checked)', $checkboxes).show();

        $('#check-button', $form).click(function() {      
            var e = jQuery.Event("keydown");
            e.keyCode = 13;
            e.which = 13;
            $checkInput.trigger(e);
        });

        $checkInput.keydown(function(e) {
            var keyCode = e.keyCode || e.which;

            if (keyCode == 13) {
                var tracking = $(this).val();
                $result = $("[value='"+ tracking +"']", $checkboxes);
                if ($result.length) {
                    $result.prop('checked', true);
                    var addedClass = 'success-flash';
                    $(this).val('');
                } else {
                    var addedClass = 'error-flash';        
                }
                $checkInput.addClass(addedClass);
                setTimeout(function() { $checkInput.removeClass(addedClass); }, 1000);

                $(this).trigger('change');
                $('.checkbox:has(:not(:checked))', $checkboxes).hide();
                $('.checkbox:has(:checked)', $checkboxes).show();
                $('.total-scanned', $form).text($('.checkbox:has(:checked)', $checkboxes).length);
                e.preventDefault();

                return false;
            }
        });      
    }

    /* 
        $('.checkbox:has(:not(:checked))', $checkboxes).each(function() {
        $(this).addClass('unchecked');
        $('input', this).hide();
      });

      $('.checkbox:has(:checked)', $checkboxes).each(function() {
        $(this).addClass('checked');
        $('input', this).show();
      });

    */

    function putawayForm($form) {    
        $('.field-putawayform-partnumbers', $form).hide();

        $('#putawayform-location', $form).keydown(function(e) {
            var keyCode = e.keyCode || e.which;
            if (keyCode == 13) {
                if ($('#putawayform-partnumbers:visible', $form).length) {
                    $('#putawayform-partnumbers:visible', $form).focus();
                } else {
                    $('#putawayform-partnumber', $form).focus();
                }
                return false;
            }
        });
        $('#putawayform-bulk', $form).change(function() {
            $('.field-putawayform-partnumbers', $form).slideToggle();
            $('.field-putawayform-partnumber', $form).slideToggle();
            return false;
        });
        if ($('#putawayform-bulk:checked', $form).length) {
            $('#putawayform-bulk:checked', $form).trigger('change');
        }
    }

    function validateLocationForm($form, $checkboxes) {
        if (!$form.length)
            return;

        $checkInput = $("#check-input", $form);
        function refresh() {
            $('.checkbox', $checkboxes).each(function() {        
                if ($('input', this).is(':checked')) {
                    $(this).addClass('bg-success');
                } else {
                    $(this).removeClass('bg-success');
                }
            });
            if ($('.checkbox input:not(:checked)', $checkboxes).length == 0) {
                $(':submit', $form).addClass('btn-success').removeClass('btn-danger').val('VALID!').prop('disabled', false);
            }

        }
        $('.checkbox', $checkboxes).click(function() {
            return false;
        });
        refresh();
        $('#check-button', $form).click(function() {      
            var e = jQuery.Event("keydown");
            e.keyCode = 13;
            e.which = 13;
            $checkInput.trigger(e);
        });
        $checkInput.keydown(function(e) {
            var keyCode = e.keyCode || e.which;
                if (keyCode == 13) {
                var tracking = $(this).val();
                $result = $("[value='"+ tracking +"']", $checkboxes);
                if ($result.length) {
                    $result.prop('checked', true);
                    var addedClass = 'success-flash';
                    $(this).val('');
                } else {
                    var addedClass = 'error-flash';        
                }
                $checkInput.addClass(addedClass);
                setTimeout(function() { $checkInput.removeClass(addedClass); }, 1000);
                $(this).trigger('change');
                refresh();

                $('.total-scanned', $form).text($('.checkbox:has(:checked)', $checkboxes).length);
                e.preventDefault();
                return false;
            }
        });
    }
    receiveForm($('.warehouse-receive'), $('#receiveform-shipmentids'));
    putawayForm($('.warehouse-putaway'));
    validateLocationForm($('.warehouse-validate-location-step2'), $('#validatelocationform-shipmentids'));
});

function errorSound() {
    var audio = new Audio("/sounds/error.mp3");
    audio.play();
}