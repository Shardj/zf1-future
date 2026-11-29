<?php

require_once 'Zend/Mobile/Push/Message/Abstract.php';
require_once 'Zend/Mobile/Push/Message/Exception.php';

/**
 * Message for the Firebase Cloud Messaging HTTP v1 API.
 *
 * A message has exactly one target: a registration token, a Firebase
 * installation id, a topic or a condition.
 *
 * @category   Zend
 * @package    Zend_Mobile
 * @subpackage Zend_Mobile_Push
 */
class Zend_Mobile_Push_Message_Fcm extends Zend_Mobile_Push_Message_Abstract
{
    /**
     * @var string|null
     */
    protected $_fid;

    /**
     * @var string|null
     */
    protected $_topic;

    /**
     * @var string|null
     */
    protected $_condition;

    /**
     * Notification shown on every platform: title, body, image
     *
     * @var array
     */
    protected $_notification = [];

    /**
     * Key/value payload; the values are strings
     *
     * @var array
     */
    protected $_data = [];

    /**
     * @var array
     */
    protected $_android = [];

    /**
     * @var array
     */
    protected $_apns = [];

    /**
     * @var array
     */
    protected $_webpush = [];

    /**
     * @var array
     */
    protected $_fcmOptions = [];

    /**
     * Get the Firebase installation id the message is sent to
     *
     * @return string|null
     */
    public function getFid()
    {
        return $this->_fid;
    }

    /**
     * Send the message to a Firebase installation id
     *
     * @param  string $fid
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function setFid($fid)
    {
        if (!is_string($fid) || $fid === '') {
            throw new Zend_Mobile_Push_Message_Exception('$fid must be a string and not empty');
        }
        $this->_fid = $fid;
        return $this;
    }

    /**
     * Get the topic the message is sent to
     *
     * @return string|null
     */
    public function getTopic()
    {
        return $this->_topic;
    }

    /**
     * Send the message to a topic
     *
     * @param  string $topic Name of the topic, without the "/topics/" prefix
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function setTopic($topic)
    {
        if (!is_string($topic) || $topic === '') {
            throw new Zend_Mobile_Push_Message_Exception('$topic must be a string and not empty');
        }
        if (strpos($topic, '/topics/') === 0) {
            throw new Zend_Mobile_Push_Message_Exception('$topic must not start with "/topics/"');
        }
        $this->_topic = $topic;
        return $this;
    }

    /**
     * Get the condition the message is sent to
     *
     * @return string|null
     */
    public function getCondition()
    {
        return $this->_condition;
    }

    /**
     * Send the message to the devices that match a condition
     *
     * @param  string $condition For example "'foo' in topics && 'bar' in topics"
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function setCondition($condition)
    {
        if (!is_string($condition) || $condition === '') {
            throw new Zend_Mobile_Push_Message_Exception('$condition must be a string and not empty');
        }
        $this->_condition = $condition;
        return $this;
    }

    /**
     * Get the notification
     *
     * @return array
     */
    public function getNotification()
    {
        return $this->_notification;
    }

    /**
     * Set the notification shown on every platform
     *
     * @param  string|null $title
     * @param  string|null $body
     * @param  string|null $image URL of an image
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function setNotification($title, $body = null, $image = null)
    {
        $notification = [];
        foreach (['title' => $title, 'body' => $body, 'image' => $image] as $key => $value) {
            if ($value === null) {
                continue;
            }
            if (!is_string($value)) {
                throw new Zend_Mobile_Push_Message_Exception('$' . $key . ' must be a string');
            }
            $notification[$key] = $value;
        }
        $this->_notification = $notification;
        return $this;
    }

    /**
     * Remove the notification
     *
     * @return $this
     */
    public function clearNotification()
    {
        $this->_notification = [];
        return $this;
    }

    /**
     * Add a value to the data payload
     *
     * @param  string $key
     * @param  scalar $value Sent as a string
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function addData($key, $value)
    {
        if (!is_string($key) || $key === '') {
            throw new Zend_Mobile_Push_Message_Exception('$key must be a string and not empty');
        }
        if (!is_scalar($value)) {
            throw new Zend_Mobile_Push_Message_Exception('$value must be a scalar');
        }
        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }
        $this->_data[$key] = (string) $value;
        return $this;
    }

    /**
     * Set the data payload
     *
     * @param  array $data
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function setData(array $data)
    {
        $this->clearData();
        foreach ($data as $key => $value) {
            $this->addData((string) $key, $value);
        }
        return $this;
    }

    /**
     * Remove the data payload
     *
     * @return $this
     */
    public function clearData()
    {
        $this->_data = [];
        return $this;
    }

    /**
     * Get the data payload
     *
     * @return array
     */
    public function getData()
    {
        return $this->_data;
    }

    /**
     * Get the Android options
     *
     * @return array
     */
    public function getAndroid()
    {
        return $this->_android;
    }

    /**
     * Set the Android options (AndroidConfig of the API)
     *
     * @param  array $config
     * @return $this
     */
    public function setAndroid(array $config)
    {
        $this->_android = $config;
        return $this;
    }

    /**
     * Get the APNs options
     *
     * @return array
     */
    public function getApns()
    {
        return $this->_apns;
    }

    /**
     * Set the options for Apple devices (ApnsConfig of the API)
     *
     * @param  array $config
     * @return $this
     */
    public function setApns(array $config)
    {
        $this->_apns = $config;
        return $this;
    }

    /**
     * Get the Web Push options
     *
     * @return array
     */
    public function getWebpush()
    {
        return $this->_webpush;
    }

    /**
     * Set the Web Push options (WebpushConfig of the API)
     *
     * @param  array $config
     * @return $this
     */
    public function setWebpush(array $config)
    {
        $this->_webpush = $config;
        return $this;
    }

    /**
     * Get the options of the FCM SDK features
     *
     * @return array
     */
    public function getFcmOptions()
    {
        return $this->_fcmOptions;
    }

    /**
     * Set the options of the FCM SDK features (FcmOptions of the API)
     *
     * @param  array $options
     * @return $this
     */
    public function setFcmOptions(array $options)
    {
        $this->_fcmOptions = $options;
        return $this;
    }

    /**
     * Set how long the service keeps the message for an Android device
     * that is offline
     *
     * @param  int $secs
     * @return $this
     * @throws Zend_Mobile_Push_Message_Exception
     */
    public function setTtl($secs)
    {
        if (!is_numeric($secs) || $secs < 0) {
            throw new Zend_Mobile_Push_Message_Exception('$secs must be numeric and not negative');
        }
        $this->_android['ttl'] = (int) $secs . 's';
        return $this;
    }

    /**
     * Get the time to live of the message on Android, in seconds
     *
     * @return int|null
     */
    public function getTtl()
    {
        if (!isset($this->_android['ttl'])) {
            return null;
        }
        return (int) $this->_android['ttl'];
    }

    /**
     * The message is valid when it has exactly one target
     *
     * @return bool
     */
    public function validate()
    {
        $targets = 0;
        foreach ([$this->_token, $this->_fid, $this->_topic, $this->_condition] as $target) {
            if (is_string($target) && $target !== '') {
                $targets++;
            }
        }
        return $targets === 1;
    }

    /**
     * Get the message as the Message resource of the API
     *
     * @return array
     */
    public function toArray()
    {
        $message = [];

        if (is_string($this->_token) && $this->_token !== '') {
            $message['token'] = $this->_token;
        }
        if ($this->_fid !== null) {
            $message['fid'] = $this->_fid;
        }
        if ($this->_topic !== null) {
            $message['topic'] = $this->_topic;
        }
        if ($this->_condition !== null) {
            $message['condition'] = $this->_condition;
        }
        if ($this->_notification) {
            $message['notification'] = $this->_notification;
        }
        if ($this->_data) {
            $message['data'] = $this->_data;
        }
        if ($this->_android) {
            $message['android'] = $this->_android;
        }
        if ($this->_apns) {
            $message['apns'] = $this->_apns;
        }
        if ($this->_webpush) {
            $message['webpush'] = $this->_webpush;
        }
        if ($this->_fcmOptions) {
            $message['fcm_options'] = $this->_fcmOptions;
        }

        return $message;
    }

    /**
     * Get the message as JSON
     *
     * @return string
     */
    public function toJson()
    {
        return json_encode($this->toArray());
    }
}
