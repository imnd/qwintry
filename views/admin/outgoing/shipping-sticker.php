<?php 
use yii\helpers\Url;
?>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <style type="text/css">
    @page { 
        margin: 20px; 
        
    }
    body {
           font-family: Arial, sans-serif;
    }

    .barcode-text {
        text-align:center;
        font-family: Courier, monospace;
        font-size: 24px;
        margin-top:5px;
    }

    .address-table td {
        padding: 0;
        font-size: 0.9em;
        vertical-align: top;
    }
  </style>
</head>

<body>


<table width="100%" border="0" class="address-table">
<tr><td width="50%" colspan=2  style="">
<h3><?= e($model->store->name) ?></h3>

    <h3>Ship to:</h3>    
    
    



<?=$model->address->lastName . ' ' . $model->address->firstName?><br />
<?= Yii::$app->formatter->asAddress($model->address) ?><br />
<?=$model->address->phone;?><br /><br />





</td>

<td width="50%">
<?= Yii::$app->formatter->asStickerShippingMethod($model->method) ?><br /><br />

Security tape: ___________ <br /><br />
Extra packing: ___________ <br /><br />
Packed by: _______________

</td>
</tr>
</table>

<br /><br /><br />
<div align="center">


<barcode style="margin-top:10px" type="C128B" size="0.8" height="1.2" code="<?= $model->id ?>" />
<div class="barcode-text"><?= $model->id ?></div>


</div>

<div style="visibility:screenonly; text-align:center">
<h3><a href="<?= Url::to(['/outgoing/view', 'id' => $model->id]) ?>">Go to outgoing</a></h3>
</div>

</body>
</html>
