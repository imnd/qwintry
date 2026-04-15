<?php

use yii\widgets\ActiveForm;
use app\assets\WarehouseAsset;
use app\widgets\UserAutocomplete;

/**
 * @var yii\web\View $this
 * @var app\models\admin\Incoming $model
 * @var yii\widgets\ActiveForm $form
 */

$this->title = 'Receive';

WarehouseAsset::register($this);

$form = ActiveForm::begin([
    'enableClientValidation' => false,
    'options' => [
        'class' => 'warehouse-receive',
        'enctype' => 'multipart/form-data'
    ]
]);?>

    <div class="row">
        <div class="col-sm-4">
            <?php
            echo $form->field($model, 'tracking')->textInput(['maxlength' => 255]);
            echo $form->field($model, 'part_number')->textInput();


            echo $form->field($model, 'cam_picture')->fileInput([
                'accept' => 'image/*',
                'capture' => 'camera',
                'id' => 'edit-photo',
                'size' => '60',
                'class' => 'form-file ui-input-text ui-body-b',
            ]);


            
            echo $form->field($model, 'weight', ['template' => '
                {label}
                <div class="input-group">
                    {input}
                    <span class="input-group-addon">
                        ' . \app\helpers\UnitsHelper::getLabel('weight') . '
                    </span>
                </div>
                {error}{hint}
            '])->textInput(['maxlength' => 5]);

            echo UserAutocomplete::widget(compact('model'));
            echo $form->field($model, 'shop')->textInput(['maxlength' => 255]);
            
            echo $form->field($model, 'op_notes')->textInput(['maxlength' => 255]);
            
            
            ?>
            <input type="submit" value="Save" class="btn btn-primary" />
            <div id="post-result"></div>
        </div>
    </div>

<?php ActiveForm::end(); ?>

<canvas style="display:none" id="resize-canvas"></canvas>
<style>
    .btn {
        margin: 12px 0;
        padding: 10px 16px;
    }
</style>
<script>
(function ($) {

    var attachment, exifData;

    $('#edit-photo').change(function() {
        var file = $(this).prop("files")[0];
        if (file===undefined)
            return;

        var fileReader = new FileReader();
        fileReader.onloadend = function(e) {
            var tempImg = new Image();
            tempImg.src = this.result;
            tempImg.onload = function() {
                var tempW = tempImg.width;
                var tempH = tempImg.height;
                while (tempW+tempH > 2900) {
                    tempW = tempW / 2;
                    tempH = tempH / 2;
                }
                var canvas = document.getElementById('resize-canvas');
                canvas.width = tempW;
                canvas.height = tempH;
                var ctx = canvas.getContext("2d");
                EXIF.getData(this, function () {
                    transformCoordinates(canvas, ctx, tempW, tempH, this.exifdata.Orientation);
                    exifData = JSON.stringify(this.exifdata);
                    drawImageIOSFix(ctx, this, 0, 0, tempW, tempH);
                    attachment = canvas.toDataURL("image/jpeg");     
                    attachment = attachment.slice(23);
                });
                drawImageIOSFix(ctx, this, 0, 0, tempW, tempH);
            }              
        } 
        fileReader.readAsDataURL(file); 
    });
    // move cursor to next input on enter press
    $('.warehouse-receive [type="text"]').keydown(function(e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode == 13) {
            var inputs = $('[type="text"]');
            currentIndex = inputs.index(this);
            if (inputs[currentIndex + 1] != null) {
                next = inputs[currentIndex + 1];
                next.focus();
            }
            return false;
        }
    });

    $('.warehouse-receive').submit(function(event) {
        event.preventDefault();

        $("#edit-submit")
            .val("Submitting...")
            .button('refresh')
            .button('disable');

        $.post("/admin/warehouse/receive", {
            'Incoming' : {
                'user_id' : $('[name="Incoming[user_id]"]').val(),
                'shop' : $('#incoming-shop').val(),
                'tracking' : $('#incoming-tracking').val(),
                'weight' : $('#incoming-weight').val(),
                'op_notes' : $('#incoming-op_notes').val(),
                'part_number' : $('#incoming-part_number').val(),
                'cam_picture_base64' : attachment,
                'cam_picture_base64_ext' : 'jpeg',
            },
        }, function(data, status, r) {
            if (data.result) {
                $('#post-result').html("<span style='color:green'>Received successfully, tracking: " + data.tracking + '</span>');
                setTimeout(function() {
                    history.go(0);
                }, 2000);
            } else {
                errorSound(); // defined in warehouse.js
                $('#post-result').html("<span style='color:red;font-size:18px'>Failed receiving: " + data.errorMessage + "</span>");
                $("#edit-submit").val("Submit again").button('refresh').button('enable');
            }
        }, 'json');
        return false;
    });
    
    /**
     * Detecting vertical squash in loaded image.
     * Fixes a bug which squash image vertically while drawing into canvas for some images.
     * This is a bug in iOS6 devices. This function from https://github.com/stomita/ios-imagefile-megapixel
     * 
     */
    function detectVerticalSquash(img) {
        var iw = img.naturalWidth, ih = img.naturalHeight;
        var canvas = document.createElement('canvas');
        canvas.width = 1;
        canvas.height = ih;
        var ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0);
        var data = ctx.getImageData(0, 0, 1, ih).data;
        // search image edge pixel position in case it is squashed vertically.
        var sy = 0;
        var ey = ih;
        var py = ih;
        while (py > sy) {
            var alpha = data[(py - 1) * 4 + 3];
            if (alpha === 0) {
                ey = py;
            } else {
                sy = py;
            }
            py = (ey + sy) >> 1;
        }
        var ratio = (py / ih);
        return (ratio===0)?1:ratio;
    }

    /**
     * A replacement for context.drawImage
     * (args are for source and destination).
     */
    function drawImageIOSFix(ctx, img, sx, sy, sw, sh) {
        var vertSquashRatio = detectVerticalSquash(img);
        // Works only if whole image is displayed:
        // ctx.drawImage(img, sx, sy, sw, sh, dx, dy, dw, dh / vertSquashRatio);
        // The following works correct also when only a part of the image is displayed:
        ctx.drawImage(img, sx * vertSquashRatio, sy * vertSquashRatio, 
                           sw * vertSquashRatio, sh * vertSquashRatio);
    }

})(jQuery);

</script>