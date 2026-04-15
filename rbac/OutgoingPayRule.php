<?php
namespace app\rbac;

use yii\rbac\Rule;
use app\models\User;
use app\models\Outgoing;

/**
 * Checks if file related record is managable by current user
 */
class OutgoingPayRule extends Rule
{
    public $name = 'isPayableOutgoing';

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
        if (!$outgoing = $params['outgoing']) {
            return false;
        }
        /*if ($outgoing->invoiceTarget == Outgoing::INVOICE_TARGET_STORE) {
            return false;
        }
        if (!$outgoing->customerInvoice) {
            return false;
        }*/
        return !in_array($outgoing->status, [Outgoing::STATUS_INVOICE_PAID, Outgoing::STATUS_SENT]);
    }
}