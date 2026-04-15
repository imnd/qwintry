<?php
return [
    'outgoingCreate' => [
        'type' => 2,
    ],
    'outgoingUpdateOwn' => [
        'type' => 2,
        'ruleName' => 'isAuthor',
    ],
    'outgoingUpdateAll' => [
        'type' => 2,
    ],
    'outgoingAdminister' => [
        'type' => 2,
    ],
    'outgoingPay' => [
        'type' => 2,
        'ruleName' => 'isPayableOutgoing',
    ],
    'expectedCreate' => [
        'type' => 2,
    ],
    'expectedUpdateOwn' => [
        'type' => 2,
        'ruleName' => 'isAuthor',
    ],
    'expectedUpdateAll' => [
        'type' => 2,
    ],
    'expectedAdminister' => [
        'type' => 2,
    ],
    'incomingView' => [
        'type' => 2,
        'ruleName' => 'isAuthor',
    ],
    'incomingUpdateAll' => [
        'type' => 2,
    ],
    'userView' => [
        'type' => 2,
        'ruleName' => 'isStoreOp',
    ],
    'userUpdate' => [
        'type' => 2,
        'ruleName' => 'isStoreOp',
    ],
    'userAdminister' => [
        'type' => 2,
    ],
    'userManage' => [
        'type' => 2,
    ],
    'topUpBalance' => [
        'type' => 2,
        'ruleName' => 'isAbleTopUpBalance',
    ],
    'fileView' => [
        'type' => 2,
        'ruleName' => 'isFileAccessible',
    ],
    'specRequestIndex' => [
        'type' => 2,
        'ruleName' => 'isAccessibleSpecRequests',
    ],
    'specRequestView' => [
        'type' => 2,
        'ruleName' => 'isAccessibleSpecRequest',
    ],
    'specRequestCreate' => [
        'type' => 2,
        'ruleName' => 'isAccessibleSpecRequests',
    ],
    'specRequestUpdate' => [
        'type' => 2,
        'ruleName' => 'isAccessibleSpecRequest',
    ],
    'specRequestDelete' => [
        'type' => 2,
        'ruleName' => 'isAccessibleSpecRequest',
    ],
    'customer' => [
        'type' => 1,
        'ruleName' => 'checkDbRole',
        'children' => [
            'outgoingCreate',
            'outgoingUpdateOwn',
            'expectedUpdateOwn',
            'incomingView',
            'fileView',
            'specRequestIndex',
            'specRequestCreate',
            'specRequestView',
            'topUpBalance',
            'outgoingPay',
        ],
    ],
    'store operator' => [
        'type' => 1,
        'ruleName' => 'checkDbRole',
        'children' => [
            'outgoingUpdateOwn',
            'expectedUpdateOwn',
            'incomingView',
            'userUpdate',
            'userView',
            'fileView',
            'specRequestIndex',
            'specRequestCreate',
            'specRequestView',
            'specRequestUpdate',
            'topUpBalance',
            'outgoingPay',
        ],
    ],
    'store owner' => [
        'type' => 1,
        'ruleName' => 'checkDbRole',
        'children' => [
            'store operator',
        ],
    ],
    'warehouse operator' => [
        'type' => 1,
        'ruleName' => 'checkDbRole',
        'children' => [
            'outgoingUpdateAll',
            'expectedUpdateAll',
            'userManage',
            'incomingView',
            'incomingUpdateAll',
            'fileView',
            'specRequestIndex',
            'specRequestCreate',
            'specRequestView',
            'specRequestUpdate',
            'topUpBalance',
            'outgoingPay',
            'outgoingAdminister',
        ],
    ],
    'admin' => [
        'type' => 1,
        'ruleName' => 'checkDbRole',
        'children' => [
            'warehouse operator',
            'userAdminister',
            'specRequestDelete',
        ],
    ],
];
