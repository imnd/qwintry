<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use app\widgets\Alert;
use app\models\User;
use app\models\Outgoing;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);

if (empty(Yii::$app->currentStore->id)) {
    $headerName = '';
    $footerName = 'Qwintry Fulfillment';
    $storeClass = 'store-ff';
} else {
    $headerName = e(Yii::$app->currentStore->name);
    $footerName = $headerName;
    $storeClass = Yii::$app->currentStore->template_class;
    \app\assets\StoreAsset::register($this);
}

$admin = Yii::$app->user->can(Outgoing::PERM_UPDATE_ALL);
$storeOp = (Yii::$app->user->can(User::ROLE_STORE_OWNER) || Yii::$app->user->can(User::ROLE_STORE_OPERATOR));

if ($admin) {
    $indexPage = 'index-admin';
} else if (Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
    $indexPage = 'index-store';
} else {
    $indexPage = 'index';
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>

    <link rel="shortcut icon" href="/images/favicon-<?= $storeClass ?>.ico" type="image/x-icon">
    <link rel="icon" href="/images/favicon-<?= $storeClass ?>.ico" type="image/x-icon">
</head>
<body class="<?=$storeClass ?>">
    <?php $this->beginBody() ?>
    <div class="wrap">
        <?php
        NavBar::begin([
            'brandLabel' => $headerName,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => [
                'class' => 'navbar navbar-default navbar-fixed-top',
            ],
        ]);
        $menuItems = [
            ['label' => 'Home', 'url' => ['/site/index']],
            ['label' => 'About', 'url' => ['/site/about']],
            ['label' => 'Contact', 'url' => ['/site/contact']],
        ];
        if (Yii::$app->user->isGuest) {
            $menuItems[] = ['label' => 'Signup', 'url' => ['/site/signup']];
            $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
        } else {
            if (Yii::$app->user->can(User::PERM_ADMINISTER)) {
                $menuItems[] = [
                    'label' => 'Stores',
                    'url' => ['/admin/store/index'],
                ];
            } 
            $menuItems[] = [
                'label' => 'My profile',
                'url' => ['/user/view', 'id' => Yii::$app->user->id],
            ];
            if (Yii::$app->user->can(Outgoing::PERM_ADMINISTER)) {
                $menuItems[] = [
                    'label' => 'Outgoing',
                    'url' => ['/outgoing/index-admin'],
                ];
                $menuItems[] = [
                    'label' => 'Inventory',
                    'url' => ['/admin/inventory/index'],
                ];
            }
            $menuItems[] = [
                'label' => 'Logout (' . Yii::$app->user->identity->username . ')',
                'url' => ['/site/logout'],
                'linkOptions' => ['data-method' => 'post']
            ];
        }
        if (Yii::$app->user->can(User::PERM_BALANCE) && !$admin): ?>
            <ul class="nav navbar-nav"><li class="header-balance">
            <a href="<?= Url::to('/transaction/' . $indexPage) ?>">
                <?= Yii::t('app', 'Balance') ?>:  
                <span class="text-success balance-amount" >
                    <?= \app\helpers\UnitsHelper::getLabel('currency')?><?= Yii::$app->payment->getCurrentBalance(Yii::$app->user->identity) ?>
                </span>
            </a>
            </li></ul>
        <?php
        endif;

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav navbar-right'],
            'items' => $menuItems,
        ]);
        
        NavBar::end();
        ?>
        <div class="container">

        <?php
        if (Yii::$app->user->can(User::ROLE_CUSTOMER)):
            echo Nav::widget([
                'options' => ['class' => 'menu-additional nav-tabs'],
                'items' => [
                    ['label' => 'Expected incoming', 'url' => ['/expected-incoming/index']],
                    ['label' => 'Incoming', 'url' => ['/incoming/index']],
                    ['label' => 'Outgoing', 'url' => ['/outgoing/index']],
                    '<li><span class="label label-success"><span class="glyphicon glyphicon-arrow-left"></span> Customer menu</span></li>'
                ]
            ]);
        endif;
        
        if (Yii::$app->user->can(User::ROLE_STORE_OWNER) || Yii::$app->user->can(User::ROLE_STORE_OPERATOR)): ?>
            <div class="store-menu">
            <?= Nav::widget([
                    'options' => ['class' => 'menu-additional nav-tabs'],
                    'items' => [
                        ['label' => 'Dash', 'url' => ['/dash/index']],
                        ['label' => 'Expected incoming', 'url' => ['/expected-incoming/index-store']],
                        ['label' => 'Incoming', 'url' => ['/incoming/index-store']],
                        ['label' => 'Outgoing', 'url' => ['/outgoing/index-store']],
                        ['label' => 'Users', 'url' => ['/user/index-store']],
                        ['label' => 'Transactions', 'url' => ['/transaction/index-store']],
                        '<li><span class="label label-warning"><span class="glyphicon glyphicon-arrow-left"></span> Store operator menu</span></li>'
                    ]
                ]);?>
            </div>
        <?php endif; ?>

        <?php if (Yii::$app->user->can(User::ROLE_WH_OPERATOR) || Yii::$app->user->can(User::ROLE_ADMIN)): ?>
        <div class="store-menu">

        <?= Nav::widget([
                'options' => ['class' => 'menu-additional nav-tabs', 'html' => true],
                'items' => [
                    
                    ['label' => 'Dash', 'url' => ['/dash/index']],
                    ['label' => 'Expected incoming', 'url' => ['/expected-incoming/index-admin']],
                    ['label' => 'Incoming', 'url' => ['/incoming/index-admin']],
                    ['label' => 'Outgoing', 'url' => ['/outgoing/index-admin']],
                    ['label' => 'Requests', 'url' => ['/spec-request/index-admin']],
                    ['label' => 'Users', 'url' => ['/user/index-admin']],
                    ['label' => 'Warehouse', 'url' => ['/admin/warehouse/index']],
                    '<li><span class="label label-warning"><span class="glyphicon glyphicon-arrow-left"></span> Operator menu</span></li>',
                ]
            ]);?>
        </div>
        <?php
        endif;
        
        echo Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]);
        echo Alert::widget();
        echo $content;
        ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
        <p class="pull-left">&copy; <?= $footerName ?> <?= date('Y') ?></p>
        
        </div>
    </footer>

    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
