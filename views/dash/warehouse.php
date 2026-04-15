<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

use app\models\Outgoing;
use app\models\ExpectedIncoming;
use app\models\Incoming;
use app\models\SpecRequest;
use app\models\admin\PickJob;
use app\models\User;

$new = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_CREATED])->all();
$approved = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_APPROVED])->all();
$picking = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_PICKING])->all();
$picked = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_PICKED])->all();
$containerized = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_CONTAINERIZED])->all();
$invoice_created = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_INVOICE_CREATED])->all();
$invoice_paid = outgoingQuery()->where(['outgoing.status' => Outgoing::STATUS_INVOICE_PAID])->all();

$spec_reqs = SpecRequest::find()->joinWith('store')->joinWith('author')->where(['spec_request.status' => SpecRequest::STATUS_ACTIVE])->all();

$pick_jobs = PickJob::find()->where(['completed' => 0])->all();

$this->title = 'Warehouse Dashboard';
$this->params['breadcrumbs'][] = $this->title;

function outgoingQuery() {
    return Outgoing::find()->joinWith('store')->joinWith('user');
}

function outgoing_tr($s) {
    return '<tr><td>' . Html::a($s->id, ['outgoing/view', 'id' => $s->id]) . ' by ' . $s->user->username . ' <sup>' . $s->store->name . '</sup>' .
    
    (empty($s->operator_notes) ?  '' : ' <br /><span class="bg-warning">'. nl2br(e($s->operator_notes)) .'</span>') .

    '</td><td>'. '['.$s->status.']<br />' . 'Created: <b>' . round((time() - $s->create_time) / (24 * 60 * 60), 1) . '</b> days ago<br>' .

    '</td></tr>';
}

function spec_req_tr($s) {
    return '<tr><td>' . Html::a($s->id, ['spec-request/view', 'id' => $s->id]) . ' by ' . $s->author->username . ' <sup>' . $s->store->name . '</sup>' .
    
    (empty($s->type) ?  '' : ' <br /><span class="bg-warning">'. nl2br(e($s->type)) .'</span>') .

    '</td><td>'. '['.$s->status.']<br />' . 'Created: <b>' . round((time() - $s->createTime) / (24 * 60 * 60), 1) . '</b> days ago<br>' .

    '</td></tr>';
}  

function outgoing_empty() {
    return '<tr><td colspan=2>Nothing here.</td></tr>';
}
?>

<div class="row">
  <div class="col-md-6">

<!-- FIRST COLUMN START -->


<div class="row">
  <div class="col-md-12">
  <h2>New <span class="label label-default"><?= count($new) ?></span></h2>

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
  <h2>Approved <span class="label label-default"><?= count($approved) ?></span></h2>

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
  <h2>Picking <span class="label label-default"><?= count($picking) ?></span></h2>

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
  <h2>Picked <span class="label label-default"><?= count($picked) ?></span></h2>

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
  <h2>Containerized <span class="label label-default"><?= count($containerized) ?></span></h2>

  <table class="table table-bordered">
  <?php if (!empty($containerized)): ?>
    <?php foreach ($containerized as $s): ?>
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
  <h2>Waits for payment <span class="label label-default"><?= count($invoice_created) ?></span></h2>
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
  <h2>Waits for shipping label <span class="label label-default"><?= count($invoice_paid) ?></span></h2>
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
  <h2>Spec. Requests <span class="label label-default"><?= count($spec_reqs) ?></span></h2>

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
  <h2>Pick jobs <span class="label label-default"><?= count($pick_jobs) ?></span></h2>

  <table class="table table-bordered">
  <?php if (!empty($pick_jobs)): ?>

    <?php foreach ($pick_jobs as $s): ?>
      <tr>
        <td><?= e($s->picker->username) ?></td>
        <td><?= \Yii::$app->formatter->asDatetime($s->createTime) ?><br /> <?= e($s->type) ?></td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <?= outgoing_empty() ?>
  <?php endif; ?>
  </table>
  </div>
</div>



<div class="row">
  <div class="col-md-12">
   <h2>Warehouse stats</h2>
    
    <h4>All time:</h4>
    <a href="<?= Url::to(['outgoing/index-admin']) ?>">Outgoing:
    <span class="label label-success"><?= Outgoing::find()->count() ?></span>
    </a> &nbsp; 
    <a href="<?= Url::to(['user/index-admin']) ?>">Customers:
    <span class="label label-success"><?= User::find()->where(['role' => User::ROLE_CUSTOMER_ID])->count() ?></span>
    </a> &nbsp; 
    <br />

    <a href="<?= Url::to(['incoming/index-admin']) ?>">Incoming:
    <span class="label label-success"><?= Incoming::find()->count() ?></span>
    </a> &nbsp; 

    <a href="<?= Url::to(['expected-incoming/index-admin']) ?>">Exp. Incoming:
    <span class="label label-success"><?= ExpectedIncoming::find()->count() ?></span>
    </a> &nbsp; 

    
    <?php $period = time() - 60*60*24*30; ?>

    <h4>Last 30 days:</h4>
    <a href="<?= Url::to(['outgoing/index-admin']) ?>">Outgoing:
    <span class="label label-success"><?= Outgoing::find()->andWhere('create_time > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    <a href="<?= Url::to(['user/index-admin']) ?>">Customers:
    <span class="label label-success"><?= User::find()->where(['role' => User::ROLE_CUSTOMER_ID])->andWhere('created_at > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    <br />

    <a href="<?= Url::to(['incoming/index-admin']) ?>">Incoming:
    <span class="label label-success"><?= Incoming::find()->andWhere('create_time > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

    <a href="<?= Url::to(['expected-incoming/index-admin']) ?>">Exp. Incoming:
    <span class="label label-success"><?= ExpectedIncoming::find()->andWhere('create_time > :t', [':t' => $period])->count() ?></span>
    </a> &nbsp; 

  </div>
</div>

<!-- SECOND COLUMN END -->

</div>
</div>
