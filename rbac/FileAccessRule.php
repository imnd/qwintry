<?php
namespace app\rbac;

use yii\rbac\Rule;
use app\models\User;
use app\helpers\NameHelper;

/**
 * Checks if file related record is managable by current user
 */
class FileAccessRule extends Rule
{
    public $name = 'isFileAccessible';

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
        if (!$user = User::findOne($userId)) {
            return false;
        }
        if (!$file = $params['item']) {
            return false;
        }
        if (!$relatedObject = $file->getRelatedObject()) {
            return \Yii::$app->user->can(User::ROLE_ADMIN);
        }

        switch ($file->getRelatedClassName()) {
            case 'ExpectedIncoming':
            case 'Incoming':
            case 'Outgoing':
                return $user->id == $relatedObject->user_id ||
                    $user->store_id == $relatedObject->store_id &&
                    \Yii::$app->user->can(User::ROLE_STORE_OPERATOR) ||
                    \Yii::$app->user->can(User::ROLE_WH_OPERATOR);
                break;
            case 'SpecRequest':
                return $user->id == $relatedObject->authorId ||
                    $user->store_id == $relatedObject->store_id &&
                    \Yii::$app->user->can(User::ROLE_STORE_OPERATOR) ||
                    \Yii::$app->user->can(User::ROLE_WH_OPERATOR);
        }

        return false;
    }
}