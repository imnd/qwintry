<?php
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 */
$this->title = 'API docs and examples';
$this->params['breadcrumbs'][] = $this->title;

$methods = [
    'api-user-index' => [
        'path' => 'user/index',
        'method' => 'GET',
        'description' => 'Get customers list of your store',
        'doc_file' => 'user_index',
    ],
    'api-user-create' => [
        'path' => 'user/create',
        'method' => 'POST',
        'description' => 'Create a customer inside your store',
        'doc_file' => 'user_create',
    ],
    'api-user-update' => [
        'path' => 'user/update',
        'method' => 'PATCH',
        'description' => 'Update an existing customer of your store',
        'doc_file' => 'user_update',
    ],
    'api-expected-incoming-index' => [
        'path' => 'expected-incoming/index',
        'method' => 'GET',
        'description' => 'Get list of expected incomings',
        'doc_file' => 'expected_incoming_index',
    ],
    'api-expected-incoming-view' => [
        'path' => 'expected-incoming/view',
        'method' => 'GET',
        'description' => 'View expected incoming',
        'doc_file' => 'expected_incoming_view',
    ],
    'api-expected-incoming-create' => [
        'path' => 'expected-incoming/create',
        'method' => 'POST',
        'description' => 'Create an expected incoming for a selected store\'s user. Only store operators are able to create expected incomings.',
        'doc_file' => 'expected_incoming_create',
    ],
    'api-expected-incoming-update' => [
        'path' => 'expected-incoming/update',
        'method' => 'PATCH',
        'description' => 'Updates selected expected incoming.',
        'doc_file' => 'expected_incoming_update',
    ],
    'api-incoming-index' => [
        'path' => 'incoming/index',
        'method' => 'GET',
        'description' => 'Get list of incomings',
        'doc_file' => 'incoming_index',
    ],
    'api-incoming-view' => [
        'path' => 'incoming/view',
        'method' => 'GET',
        'description' => 'View incoming',
        'doc_file' => 'incoming_view',
    ],
    'api-incoming-update' => [
        'path' => 'incoming/update',
        'method' => 'PATCH',
        'description' => 'Updates selected incoming.',
        'doc_file' => 'incoming_update',
    ],
    'api-outgoing-index' => [
        'path' => 'outgoing/index',
        'method' => 'GET',
        'description' => 'Get list of outgoings',
        'doc_file' => 'outgoing_index',
    ],
    'api-outgoing-create' => [
        'path' => 'outgoing/create',
        'method' => 'POST',
        'description' => 'Create a new outgoing',
        'doc_file' => 'outgoing_create',
    ],
    'api-outgoing-view' => [
        'path' => 'outgoing/view',
        'method' => 'GET',
        'description' => 'View outgoing',
        'doc_file' => 'outgoing_view',
    ],
    'api-outgoing-pay' => [
        'path' => 'outgoing/pay',
        'method' => 'POST',
        'description' => 'Handle payment for selected outgoing',
        'doc_file' => 'outgoing_pay',
    ],
    'api-spec-request-index' => [
        'path' => 'spec-request/index',
        'method' => 'GET',
        'description' => 'Get list of special requests',
        'doc_file' => 'spec_request_index',
    ],
    'api-spec-request-create' => [
        'path' => 'spec-request/create',
        'method' => 'POST',
        'description' => 'Create a new special request',
        'doc_file' => 'spec_request_create',
    ],
    'api-getunits' => [
        'path' => 'reference/getunits',
        'method' => 'GET',
        'description' => 'Get system measure system and currency',
        'doc_file' => 'get_units',
    ],
    'api-getunits' => [
        'path' => 'reference/getunits',
        'method' => 'GET',
        'description' => 'Get system measure system and currency',
        'doc_file' => 'get_units',
    ],
];
$events = [
    'incoming-create' => [
        'model' => 'Incoming',
        'description' => 'Fires when new incoming was created.',
    ],
    'incoming-update' => [
        'model' => 'Incoming',
        'description' => 'Fires when some incoming was updated.',
    ],
    'outgoing-update' => [
        'model' => 'Outgoing',
        'description' => 'Fires when some outgoing was updated.',
    ],
    'specrequest-update' => [
        'model' => 'SpecRequest',
        'description' => 'Fires when some special request was updated.',
    ],
];
?>
<style>
    .api-methods a  {
        text-decoration: none;
        color: #000;
    }
    a.goto-top {
        text-decoration: none;
        color: #999;
        padding-top:10px;
        display:block;
    }
</style>
<div class="site-about">

    <h1><?= Html::encode($this->title) ?></h1>

    <ul>
        <li><a href="#methods">List of methods</a></li>
        <li><a href="#events">Description of webhooks</a></li>
        <li><a href="#changes">Changes of API</a></li>
    </ul>
    
    <ul class="api-methods">
        <?php foreach ($methods as $link => $method) : ?>
            <li><a href="#<?= $link ?>">/api/<?= $method['path'] ?> <span class="label <?= $method['method'] != 'GET' ? 'label-danger' : 'label-default' ?>"><?= $method['method']?></span> &mdash; <?= $method['description'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <?php foreach ($methods as $link => $method) : ?>
        <h3 id="<?= $link ?>"><?= $method['description'] ?></h3>
        <?php highlight_file(Yii::getAlias('@webroot') . "/api_example/{$method['doc_file']}.php");?>
        <a class="goto-top" href="#">&uarr; go top</a>
        <a class="goto-methods" href="#methods">&uarr; go to methods list</a>
    <?php endforeach; ?>

    <h2 id="events">List of webhook events</h2>
    <ul class="api-events">
        <?php foreach ($events as $key => $event) : ?>
            <li><?= $key?> &mdash; <?= $event['description']?></li>
        <?php endforeach; ?>
    </ul>
    <div>
        All event handlers export event data to webhook url specified in store settings.
        Data format:
        {
            eventType : strtolower([model name]) + [event type ('create' or 'update')]
            model : [model attributes values]
            changedFields : [changed model attributes values]
        }
        If authorization needed it occurs using header -H "Authorization: Bearer [store api key specified in store settings]"
    </div>
    <?php highlight_file(Yii::getAlias('@webroot') . '/api_example/event_handler.php');?>
    <a class="goto-top" href="#">&uarr; go top</a>

    <h2 id="changes">Changes of API</h2>
    <ol>
        <li>
            <div class="bold">Since 01.03.2016</div>
            <span>in methods "incoming/update" and "expected-incoming/update":</span>
            <ul>
                <li>Key "qty" changed to "quantity";</li>
                <li>Key "descr_ru" changed to "descrLocal";</li>
                <li>Key "line_weight" changed to "totalWeight";</li>
                <li>Key "line_value" changed to "totalValue";</li>
                <li>New key "country" appeared. Available values: <?= \app\models\Logistics::getCountriesList();?>;</li>
                <li>New key "declCarrier" appeared. Available values: <?= \app\models\Logistics::getCarriersList();?>.</li>
            </ul>
        </li>
    </ol>
</div>
