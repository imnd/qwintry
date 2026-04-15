<?php
namespace app\rbac;

use yii\rbac\Rule;
use app\models\User;

/**
 * Checks if authorID matches user passed via params
 */
class AuthorRule extends Rule
{
    public $name = 'isAuthor';

    /**
     * @param string|integer $user the user ID.
     * @param Item $item the role or permission that this rule is associated with
     * @param array $params parameters passed to ManagerInterface::checkAccess().
     * @return boolean a value indicating whether the rule permits the role or permission it is associated with.
     */
    public function execute($userId, $item, $params)
    {
        if (empty($params['item'])) return false;

        $isAuthor = $params['item']->user_id == $userId;

        if (!$isAuthor) {
            //  return false;
        } else {
            return true;
        }

        // if the user is not author - check if he is the store operator of the item
        $user = User::findOne($userId);
        $storeOp = \Yii::$app->authManager->checkAccess($userId, User::ROLE_STORE_OPERATOR) ||
            \Yii::$app->authManager->checkAccess($userId, User::ROLE_STORE_OWNER);

        $thisStoreOp = $storeOp && ($params['item']->store_id == $user->store_id);

        return $isAuthor || $thisStoreOp;
    }
}