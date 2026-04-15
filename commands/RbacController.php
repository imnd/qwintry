<?php
namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Outgoing;
use app\models\ExpectedIncoming;
use app\models\User;
use app\models\Incoming;
use app\models\File;
use app\models\SpecRequest;


/**
 * This command generates RBAC access rules for the project.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class RbacController extends Controller
{
    /**
     * This command generates RBAC access rules for the project.
     */
    public function actionIndex()
    {
        $auth = Yii::$app->authManager;

        /*** RULES ***/
        $authorRule = new \app\rbac\AuthorRule;
        $auth->add($authorRule);

        $storeOpRule = new \app\rbac\StoreOpRule;
        $auth->add($storeOpRule);

        $dbRoleRule = new \app\rbac\DbRoleRule;
        $auth->add($dbRoleRule);

        $fileAccessRule = new \app\rbac\FileAccessRule();
        $auth->add($fileAccessRule);

        $specRequestsAccessibleRule = new \app\rbac\SpecRequestsAccessibleRule();
        $auth->add($specRequestsAccessibleRule);

        $specRequestAccessibleRule = new \app\rbac\SpecRequestAccessibleRule();
        $auth->add($specRequestAccessibleRule);

        $balanceTopUpRule = new \app\rbac\BalanceTopUpRule();
        $auth->add($balanceTopUpRule);

        $outgoingPayableRule = new \app\rbac\OutgoingPayRule();
        $auth->add($outgoingPayableRule);

        /*** PERMISSIONS ***/
        // outgoings
        $outgoingCreate = $auth->createPermission(Outgoing::PERM_CREATE);
        $auth->add($outgoingCreate);

        $outgoingUpdateOwn = $auth->createPermission(Outgoing::PERM_UPDATE_OWN);
        $outgoingUpdateOwn->ruleName = $authorRule->name;
        $auth->add($outgoingUpdateOwn);

        $outgoingUpdateAll = $auth->createPermission(Outgoing::PERM_UPDATE_ALL);
        $auth->add($outgoingUpdateAll);

        $outgoingAdminister = $auth->createPermission(Outgoing::PERM_ADMINISTER);
        $auth->add($outgoingAdminister);

        $outgoingPay = $auth->createPermission(Outgoing::PERM_PAY);
        $outgoingPay->ruleName = $outgoingPayableRule->name;
        $auth->add($outgoingPay);


        // expected incomings
        $expectedIncomingCreate = $auth->createPermission(ExpectedIncoming::PERM_CREATE);
        $auth->add($expectedIncomingCreate);

        $expectedIncomingUpdateOwn = $auth->createPermission(ExpectedIncoming::PERM_UPDATE_OWN);
        $expectedIncomingUpdateOwn->ruleName = $authorRule->name;
        $auth->add($expectedIncomingUpdateOwn);

        $expectedIncomingUpdateAll = $auth->createPermission(ExpectedIncoming::PERM_UPDATE_ALL);
        $auth->add($expectedIncomingUpdateAll);

        $expectedIncomingAdminister = $auth->createPermission(ExpectedIncoming::PERM_ADMINISTER);
        $auth->add($expectedIncomingAdminister);


        // incoming
        $incomingView = $auth->createPermission(Incoming::PERM_VIEW);
        $incomingView->ruleName = $authorRule->name;
        $auth->add($incomingView);

        $incomingUpdateAll = $auth->createPermission(Incoming::PERM_UPDATE_ALL);
        $auth->add($incomingUpdateAll);

        // users
        $userView = $auth->createPermission(User::PERM_VIEW);
        $userView->ruleName = $storeOpRule->name;
        $auth->add($userView);

        $userUpdate = $auth->createPermission(User::PERM_UPDATE);
        $userUpdate->ruleName = $storeOpRule->name;
        $auth->add($userUpdate);

        $userAdminister = $auth->createPermission(User::PERM_ADMINISTER);
        $auth->add($userAdminister);

        $userManage = $auth->createPermission(User::PERM_MANAGE);
        $auth->add($userManage);

        $userTopUp = $auth->createPermission(User::PERM_BALANCE);
        $userTopUp->ruleName = $balanceTopUpRule->name;
        $auth->add($userTopUp);

        // files

        $fileView = $auth->createPermission(File::PERM_VIEW);
        $fileView->ruleName = $fileAccessRule->name;
        $auth->add($fileView);

        // spec requests

        $specRequestsIndex = $auth->createPermission(SpecRequest::PERM_INDEX);
        $specRequestsIndex->ruleName = $specRequestsAccessibleRule->name;
        $auth->add($specRequestsIndex);

        $specRequestView = $auth->createPermission(SpecRequest::PERM_VIEW);
        $specRequestView->ruleName = $specRequestAccessibleRule->name;
        $auth->add($specRequestView);

        $specRequestCreate = $auth->createPermission(SpecRequest::PERM_CREATE);
        $specRequestCreate->ruleName = $specRequestsAccessibleRule->name;
        $auth->add($specRequestCreate);

        $specRequestUpdate = $auth->createPermission(SpecRequest::PERM_UPDATE);
        $specRequestUpdate->ruleName = $specRequestAccessibleRule->name;
        $auth->add($specRequestUpdate);

        $specRequestDelete = $auth->createPermission(SpecRequest::PERM_DELETE);
        $specRequestDelete->ruleName = $specRequestAccessibleRule->name;
        $auth->add($specRequestDelete);


        /**** ROLES ****/
        $roleNames = User::availableRoles();


        // Customers
        $customer = $auth->createRole(User::ROLE_CUSTOMER);
        $customer->ruleName = $dbRoleRule->name;
        $auth->add($customer);
        $auth->addChild($customer, $outgoingCreate);
        $auth->addChild($customer, $outgoingUpdateOwn);
        $auth->addChild($customer, $expectedIncomingUpdateOwn);
        $auth->addChild($customer, $incomingView);
        $auth->addChild($customer, $fileView);
        $auth->addChild($customer, $specRequestsIndex);
        $auth->addChild($customer, $specRequestCreate);
        $auth->addChild($customer, $specRequestView);
        $auth->addChild($customer, $userTopUp);
        $auth->addChild($customer, $outgoingPay);

        // Store operators
        $store_operator = $auth->createRole(User::ROLE_STORE_OPERATOR);
        $store_operator->ruleName = $dbRoleRule->name;

        $auth->add($store_operator);
        // we do not do hierarchy operator > customer so access checks against ROLE_CUSTOMER work properly,
        // instead of that we duplicate operations for update (and AuthorRule respects store_id field, not only user_id)
        $auth->addChild($store_operator, $outgoingUpdateOwn);
        $auth->addChild($store_operator, $expectedIncomingUpdateOwn);
        $auth->addChild($store_operator, $incomingView);
        $auth->addChild($store_operator, $userUpdate);
        $auth->addChild($store_operator, $userView);
        $auth->addChild($store_operator, $fileView);
        $auth->addChild($store_operator, $specRequestsIndex);
        $auth->addChild($store_operator, $specRequestCreate);
        $auth->addChild($store_operator, $specRequestView);
        $auth->addChild($store_operator, $specRequestUpdate);
        $auth->addChild($store_operator, $userTopUp);
        $auth->addChild($store_operator, $outgoingPay);

        // Store owner
        $store_owner = $auth->createRole(User::ROLE_STORE_OWNER);
        $store_owner->ruleName = $dbRoleRule->name;
        $auth->add($store_owner);
        $auth->addChild($store_owner, $store_operator);


        // Qwintry Operators
        $wh_operator = $auth->createRole(User::ROLE_WH_OPERATOR);
        $wh_operator->ruleName = $dbRoleRule->name;
        $auth->add($wh_operator);
        $auth->addChild($wh_operator, $outgoingUpdateAll);
        $auth->addChild($wh_operator, $expectedIncomingUpdateAll);
        $auth->addChild($wh_operator, $userManage);
        $auth->addChild($wh_operator, $incomingView);
        $auth->addChild($wh_operator, $incomingUpdateAll);
        $auth->addChild($wh_operator, $fileView);
        $auth->addChild($wh_operator, $specRequestsIndex);
        $auth->addChild($wh_operator, $specRequestCreate);
        $auth->addChild($wh_operator, $specRequestView);
        $auth->addChild($wh_operator, $specRequestUpdate);
        $auth->addChild($wh_operator, $userTopUp);
        $auth->addChild($wh_operator, $outgoingPay);

        // Admins
        $admin = $auth->createRole(User::ROLE_ADMIN);
        $admin->ruleName = $dbRoleRule->name;
        $auth->add($admin);
        $auth->addChild($admin, $wh_operator);
        $auth->addChild($wh_operator, $outgoingAdminister);
        $auth->addChild($admin, $userAdminister);
        $auth->addChild($admin, $specRequestDelete);
    }
}