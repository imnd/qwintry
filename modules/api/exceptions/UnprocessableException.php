<?php

namespace app\modules\api\exceptions;

/**
 * UnprocessableException
 *
 * Use this exception to represent a client input error.
 *
 * @author imnd <imndsu@gmail.com>
 * @since 2.0
 */
class UnprocessableException extends \yii\web\HttpException
{
    /**
     * Constructor.
     * @param string $message error message
     * @param integer $code error code
     * @param \Exception $previous The previous exception used for the exception chaining.
     */
    public function __construct($message = null, $code = 0, \Exception $previous = null)
    {
        parent::__construct(422, $message, $code, $previous);
    }

    /**
     * @return string the user-friendly name of this exception
     */
    public function getName()
    {
        return 'UnprocessableException';
    }
}
