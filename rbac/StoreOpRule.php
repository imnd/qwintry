<?php
namespace app\rbac;

use yii\rbac\Rule;
use app\models\User;

/**
 * Checks if authorID matches user passed via params
 */
class StoreOpRule extends Rule
{
    public $name = 'isStoreOp';

    /**
     * @param string|integer $user the user ID.
     * @param Item $item the role or permission that this rule is associated with
     * @param array $params parameters passed to ManagerInterface::checkAccess().
     * @return boolean a value indicating whether the rule permits the role or permission it is associated with.
     */
    public function execute($userId, $item, $params)
    {
        if (empty($userId)) {
            return false;
        }

        $storeOp = \Yii::$app->authManager->checkAccess($userId, User::ROLE_STORE_OPERATOR) ||
            \Yii::$app->authManager->checkAccess($userId, User::ROLE_STORE_OWNER);

        if (!$storeOp) {
            return false;
        }

        $user = User::findOne($userId);

        return isset($params['item']) ? $params['item']->store_id == $user->store_id : false;
    }
}