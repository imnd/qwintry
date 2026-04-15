<?php
namespace app\rbac;

use yii\rbac\Rule;
use app\models\User;
use app\models\SpecRequest;

/**
 * Checks if spec request related record is managable by current user
 */
class SpecRequestsAccessibleRule extends Rule
{
    public $name = 'isAccessibleSpecRequests';

    /**
     * @param string|integer $user the user ID.
     * @param Item $item the role or permission that this rule is associated with
     * @param array $params parameters passed to ManagerInterface::checkAccess().
     * @return boolean a value indicating whether the rule permits the role or permission it is associated with.
     */
    public function execute($userId, $item, $params)
    {
        if (empty($userId) || empty($params['relatedType']) || empty($params['relatedId'])) {
            return false;
        }
        if (\Yii::$app->user->can(User::ROLE_ADMIN)) {
            return true;
        }
        if (!$user = User::findOne($userId)) {
            return false;
        }

        $user = \Yii::$app->user->identity;
        $specRequest = new SpecRequest;
        $specRequest->relatedType = $params['relatedType'];
        $specRequest->relatedId = $params['relatedId'];
        $relatedObject = $specRequest->getRelatedObject();

        return 
               $relatedObject->user_id == $user->id
            || $user->store_id == $relatedObject->store_id && \Yii::$app->user->can(User::ROLE_STORE_OPERATOR)
            || \Yii::$app->user->can(User::ROLE_WH_OPERATOR)
        ;
    }
}