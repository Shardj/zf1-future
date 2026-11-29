<?php

require_once 'Zend/Mobile/Push/Exception/ServerUnavailable.php';
require_once 'Zend/Mobile/Push/Message/Fcm.php';

/**
 * Response of the Firebase Cloud Messaging HTTP v1 API to a sent message.
 *
 * @category   Zend
 * @package    Zend_Mobile
 * @subpackage Zend_Mobile_Push
 */
class Zend_Mobile_Push_Response_Fcm
{
    /**
     * @var Zend_Mobile_Push_Message_Fcm|null
     */
    protected $_message;

    /**
     * @var array
     */
    protected $_response = [];

    /**
     * @param  string|null                       $responseString JSON body of the response
     * @param  Zend_Mobile_Push_Message_Fcm|null $message
     * @throws Zend_Mobile_Push_Exception_ServerUnavailable
     */
    public function __construct($responseString = null, ?Zend_Mobile_Push_Message_Fcm $message = null)
    {
        if ($responseString) {
            $response = json_decode($responseString, true);
            if (!is_array($response)) {
                throw new Zend_Mobile_Push_Exception_ServerUnavailable('The server gave us an invalid response, try again later');
            }
            $this->setResponse($response);
        }

        if ($message) {
            $this->setMessage($message);
        }
    }

    /**
     * Get the message that was sent
     *
     * @return Zend_Mobile_Push_Message_Fcm|null
     */
    public function getMessage()
    {
        return $this->_message;
    }

    /**
     * Set the message that was sent
     *
     * @param  Zend_Mobile_Push_Message_Fcm $message
     * @return $this
     */
    public function setMessage(Zend_Mobile_Push_Message_Fcm $message)
    {
        $this->_message = $message;
        return $this;
    }

    /**
     * Get the decoded response
     *
     * @return array
     */
    public function getResponse()
    {
        return $this->_response;
    }

    /**
     * Set the decoded response
     *
     * @param  array $response
     * @return $this
     */
    public function setResponse(array $response)
    {
        $this->_response = $response;
        return $this;
    }

    /**
     * Get the name of the sent message: projects/{project}/messages/{id}
     *
     * @return string|null
     */
    public function getName()
    {
        if (!isset($this->_response['name']) || !is_string($this->_response['name'])) {
            return null;
        }
        return $this->_response['name'];
    }

    /**
     * Get the id the service gave to the message
     *
     * @return string|null
     */
    public function getMessageId()
    {
        $name = $this->getName();
        if ($name === null) {
            return null;
        }
        $position = strrpos($name, '/');
        return ($position === false) ? $name : substr($name, $position + 1);
    }
}
