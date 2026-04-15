$(function(){
    $('.expected-input-validator').keydown(function(e) {

        var keyCode = e.keyCode || e.which;
        $input = $(this);

        if (keyCode == 13) {
            var result = validate($input);

            if (/*$input.data('expected-input-success-next') && */result) {
                nextInput($input);
            }

        
            return false;
        }
    });

});

function nextInput($input) {
    var inputs = $('[type="text"]');

    currentIndex = inputs.index($input[0]);
    console.log(currentIndex);

    if (inputs[currentIndex + 1] != null) {
      next = inputs[currentIndex + 1];
      next.focus();
      return true;
    }

    return false;
}

function validate($input) {
    if ($input.val() == $input.data('expected-input')) {
        var addedClass = 'success-flash';
    } else {
        var addedClass = 'error-flash';       
    }

    $input.addClass(addedClass);
        setTimeout(function() { $input.removeClass(addedClass); }, 1000);

    return    $input.val() == $input.data('expected-input'); 

}