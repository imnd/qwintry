<?php
  use \yii\helpers\Html;
  use \yii\helpers\Url;
  $this->title = 'Warehouse Links';
?>

<div  class="list-group col-sm-4">
<?php foreach ($items as $item): ?>
  <a class="list-group-item" href="<?= Url::toRoute($item['url']) ?>"><?= $item['label'] ?></a>
<?php endforeach; ?>
</div>