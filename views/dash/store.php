<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use app\models\Outgoing;
use app\models\ExpectedIncoming;
use app\models\Incoming;
use app\models\SpecRequest;
use app\models\admin\PickJob;
use app\models\Store;
use app\models\Transaction;

$storeId = Yii::$app->user->identity->store_id;
$store = Store::findOne($storeId);

$new = outgoingQuery($storeId)->andWhere(['outgoing.status' => Outgoing::STATUS_CREATED])->all();
$approved = outgoingQuery($storeId)->andWhere(['outgoing.status' => Outgoing::STATUS_APPROVED])->all();
$picking = outgoingQuery($storeId)->andWhere(['outgoing.status' => Outgoing::STATUS_PICKING])->all();
$picked = outgoingQuery($storeId)->andWhere(['outgoing.status' => Outgoing::STATUS_PICKED])->all();
$invoice_created = outgoingQuery($storeId)->andWhere(['outgoing.status' => Outgoing::STATUS_INVOICE_CREATED])->all();
$invoice_paid = outgoingQuery($storeId)->andWhere(['outgoing.status' => Outgoing::STATUS_INVOICE_PAID])->all();

$transactions = Transaction::find()->joinWith('user')->where(['transaction.store_id' => $storeId])->orderBy('id desc')->limit(10)->all();

$spec_reqs = SpecRequest::find()->joinWith('store')->joinWith('author')
  ->where(['spec_request.status' => SpecRequest::STATUS_ACTIVE, 'spec_request.store_id' => $storeId])->all();

$pick_jobs = PickJob::find()->where(['completed' => 0])->all();

$this->title = e($store->name . ' Dashboard');
$this->params['breadcrumbs'][] = $this->title;

function outgoingQuery($storeId) {
    return Outgoing::find()->joinWith('store')->joinWith('user')->where(['outgoing.store_id' =>  $storeId]);
}

function outgoing_tr($s) {
    return '<tr><td>' . Html::a('#' . $s->id, ['outgoing/view', 'id' => $s->id]) . ' by ' . $s->user->username . ' <sup>' . $s->store->name . '</sup>' .
    
    (empty($s->operator_notes) ?  '' : ' <br /><span class="bg-warning">'. nl2br(e($s->operator_notes)) .'</span>') .

     '</td><td>'. '['.$s->status.']<br />' . 'Created: <b>' . round((time() - $s->create_time) / (24 * 60 * 60), 1) . '</b> days ago<br />' .

     '</td></tr>';
}

function spec_req_tr($s) {

    return '<tr><td>' . Html::a('#'. $s->id, ['spec-request/view', 'id' => $s->id]) . ' by ' . $s->author->username . ' <sup>' . $s->store->name . '</sup>' .
    
    (empty($s->type) ?  '' : ' <br /><span class="bg-warning">'. nl2br(e($s->type)) .'</span>') .

     '</td><td>[' . $s->status . ']<br />Created: <b>' . round((time() - $s->createTime) / (24 * 60 * 60), 1) . '</b> days ago<br /></td></tr>';
}  

function outgoing_empty() {
    return '<tr><td colspan=2><span class="text-muted">Nothing here.</span></td></tr>';
}
?>

<div class="row">
  <div class="col-md-6">

<!-- FIRST COLUMN START -->
<h2>Outgoing:</h2>

<div class="row">
  <div class="col-md-12">
  <h4>New <span class="label label-default"><?= count($new) ?></span></h4>

  <table class="table table-bordered">
  <?php if (!empty($new)): ?>
    <?php foreach ($new as $s): ?>
      <?= outgoing_tr($s) ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>

  </div>
</div>

<div class="row">
  <div class="col-md-12">
  <h4>Approved <span class="label label-default"><?= count($approved) ?></span></h4>

  <table class="table table-bordered">
  <?php if (!empty($approved)): ?>
    <?php foreach ($approved as $s): ?>
      <?= outgoing_tr($s) ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
  <h4>Picking <span class="label label-default"><?= count($picking) ?></span></h4>

  <table class="table table-bordered">
  <?php if (!empty($picking)): ?>
    <?php foreach ($picking as $s): ?>
      <?= outgoing_tr($s) ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
  <h4>Picked <span class="label label-default"><?= count($picked) ?></span></h4>

  <table class="table table-bordered">
  <?php if (!empty($picked)): ?>
    <?php foreach ($picked as $s): ?>
      <?= outgoing_tr($s) ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
  <h4>Waits for payment <span class="label label-default"><?= count($invoice_created) ?></span></h4>
  <table class="table table-bordered">
  <?php if (!empty($invoice_created)): ?>
    <?php foreach ($invoice_created as $s): ?>
      <?= outgoing_tr($s) ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
  <h4>Waits for shipping label <span class="label label-default"><?= count($invoice_paid) ?></span></h4>
  <table class="table table-bordered">
  <?php if (!empty($invoice_paid)): ?>
    <?php foreach ($invoice_paid as $s): ?>
      <?= outgoing_tr($s) ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>


<!-- FIRST COLUMN END -->

</div><div class="col-md-6">

<!-- SECOND COLUMN START -->
<div class="row">
  <div class="col-md-12">
    <h2>Store Stats</h2>
    
    <h4>All time:</h4>
    <a href="<?= Url::to(['outgoing/index-store']) ?>">Outgoing:
    <span class="label label-success"><?= $store->getOutgoing()->count() ?></span>
    </a> &nbsp; 
    <a href="<?= Url::to(['user/index-store']) ?>">Customers:
    <span class="label label-success"><?= $store->getUser()->count() ?></span>
    </a> &nbsp; 
    <br />

    <a href="<?= Url::to(['incoming/index-store']) ?>">Incoming:
    <span class="label label-success"><?= $store->getIncoming()->count() ?></span>
    </a> &nbsp; 

    <a href="<?= Url::to(['expected-incoming/index-store']) ?>">Exp. Incoming:
    <span class="label label-success"><?= $store->getExpectedIncoming()->count() ?></span>
    </a> &nbsp; 

    <?php $period = time() - 60*60*24*30; ?>

    <h4>Last 30 days:</h4>
    <a href="<?= Url::to(['outgoing/index-store']) ?>">Outgoing:
    <span class="label label-success"><?= $store->getOutgoing()->andWhere('create_time > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    <a href="<?= Url::to(['user/index-store']) ?>">Customers:
    <span class="label label-success"><?= $store->getUser()->andWhere('created_at > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    <br />

    <a href="<?= Url::to(['incoming/index-store']) ?>">Incoming:
    <span class="label label-success"><?= $store->getIncoming()->andWhere('create_time > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    <a href="<?= Url::to(['expected-incoming/index-store']) ?>">Exp. Incoming:
    <span class="label label-success"><?= $store->getExpectedIncoming()->andWhere('create_time > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    </div>
</div>

<div class="row" style="margin-top:22px">
    <div class="col-md-12">
        <h2>Active Spec. Requests <span class="label label-default"><?= count($spec_reqs) ?></span></h2>
        <table class="table table-bordered">
        <?php if (!empty($spec_reqs)): ?>
            <?php foreach ($spec_reqs as $s): ?>
                <?= spec_req_tr($s) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <?= outgoing_empty() ?>
        <?php endif; ?>
        </table>
    </div>
</div>




<div class="row">
  <div class="col-md-12">
  <h2>Store balance: <?= Html::a( \Yii::$app->formatter->asTransactionAmount($store->balance), ['transaction/index-store']) ?></h2>
  <h2>Latest Transactions</h2>

  <table class="table table-bordered">
  <?php if (!empty($transactions)): ?>
      <tr><th>ID</th><th></th><th>Amount</th></tr>
    <?php foreach ($transactions as $s): ?>
      <tr><td><?= $s->id ?></td><td><?= e($s->note) ?><br /> 
      <span style="color:#999"><?= 'from store balance' ?>, 
      <?= \Yii::$app->formatter->asRelativeTime(time(), $s->create_time) ?></span></td>
      <td><?= \Yii::$app->formatter->asTransactionAmount($s->amount) ?></td></tr>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>



<!-- SECOND COLUMN END -->





</div>
</div>
