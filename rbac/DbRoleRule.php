<?php
namespace app\rbac;

use yii\rbac\Rule;
use app\models\User;

/**
 * Checks if authorID matches user passed via params
 */
class DbRoleRule extends Rule
{
    public $name = 'checkDbRole';

    /**
     * @param string|integer $user the user ID.
     * @param Item $item the role or permission that this rule is associated with
     * @param array $params parameters passed to ManagerInterface::checkAccess().
     * @return boolean a value indicating whether the rule permits the role or permission it is associated with.
     */
    public function execute($userId, $item, $params)
    {
        static $userCache = [];

        if (!empty($userId)) {

            if (empty($userCache[$userId])) {
                $user = User::findOne($userId);
                $userCache[$userId] = $user;
            } else {
                $user = $userCache[$userId];
            }
            //\Yii::$app->session->setFlash('info', print_r($user, TRUE));
            //\Yii::$app->session->setFlash('info', $item);
            if ($item->name == User::ROLE_ADMIN) {
                return $user->role == User::ROLE_ADMIN_ID;
            }

            if ($item->name == User::ROLE_WH_OPERATOR) {
                return $user->role == User::ROLE_WH_OPERATOR_ID || $user->role == User::ROLE_ADMIN_ID;
            }

            if ($item->name == User::ROLE_STORE_OPERATOR) {
                return $user->role == User::ROLE_STORE_OPERATOR_ID || $user->role == User::ROLE_STORE_OWNER_ID;
            }

            if ($item->name == User::ROLE_CUSTOMER) {
                return $user->role == User::ROLE_CUSTOMER_ID;
            }
        }

        return false;
    }
}