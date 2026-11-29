<?php

require_once 'Zend/Http/Client.php';
require_once 'Zend/Mobile/Push/Abstract.php';
require_once 'Zend/Mobile/Push/Message/Fcm.php';
require_once 'Zend/Mobile/Push/Response/Fcm.php';

/**
 * Sends messages through the Firebase Cloud Messaging HTTP v1 API.
 *
 * Requests are authorized with an OAuth 2.0 access token. The token is
 * either obtained with the key of a Google service account, or given
 * with setAccessToken().
 *
 * @category   Zend
 * @package    Zend_Mobile
 * @subpackage Zend_Mobile_Push
 */
class Zend_Mobile_Push_Fcm extends Zend_Mobile_Push_Abstract
{
    /**
     * URI of the send method; the placeholder is the project id
     */
    public const SERVER_URI = 'https://fcm.googleapis.com/v1/projects/%s/messages:send';

    /**
     * Token endpoint used when the service account names none
     */
    public const TOKEN_URI = 'https://oauth2.googleapis.com/token';

    /**
     * OAuth 2.0 scope of the access token
     */
    public const SCOPE = 'https://www.googleapis.com/auth/firebase.messaging';

    /**
     * Lifetime requested for an access token, in seconds
     */
    public const TOKEN_LIFETIME = 3600;

    /**
     * Seconds before the expiration at which a token is no longer used
     */
    public const TOKEN_LEEWAY = 60;

    /**
     * @var Zend_Http_Client|null
     */
    protected $_httpClient;

    /**
     * @var string|null
     */
    protected $_projectId;

    /**
     * Key of the service account: client_email, private_key and
     * optionally project_id and token_uri
     *
     * @var array|null
     */
    protected $_serviceAccount;

    /**
     * @var string|null
     */
    protected $_accessToken;

    /**
     * Unix timestamp at which the access token expires; null when unknown
     *
     * @var int|null
     */
    protected $_accessTokenExpires;

    /**
     * @var bool
     */
    protected $_validateOnly = false;

    /**
     * Get the id of the Firebase project
     *
     * @return string|null
     */
    public function getProjectId()
    {
        return $this->_projectId;
    }

    /**
     * Set the id of the Firebase project
     *
     * @param  string $projectId
     * @return $this
     * @throws Zend_Mobile_Push_Exception
     */
    public function setProjectId($projectId)
    {
        if (!is_string($projectId) || $projectId === '') {
            throw new Zend_Mobile_Push_Exception('The project id must be a string and not empty');
        }
        $this->_projectId = $projectId;
        return $this;
    }

    /**
     * Get the key of the service account
     *
     * @return array|null
     */
    public function getServiceAccount()
    {
        return $this->_serviceAccount;
    }

    /**
     * Set the key of the service account
     *
     * Takes the decoded JSON key, the JSON text, or the path of the JSON
     * key file downloaded from the Firebase console. The project id of
     * the key is used unless one was set before.
     *
     * @param  array|string $serviceAccount
     * @return $this
     * @throws Zend_Mobile_Push_Exception
     */
    public function setServiceAccount($serviceAccount)
    {
        if (is_string($serviceAccount)) {
            $json = $serviceAccount;
            if (ltrim($json) === '' || ltrim($json)[0] !== '{') {
                if (!is_file($serviceAccount) || !is_readable($serviceAccount)) {
                    throw new Zend_Mobile_Push_Exception('The service account key file is not readable');
                }
                $json = file_get_contents($serviceAccount);
            }
            $serviceAccount = json_decode((string) $json, true);
        }

        if (!is_array($serviceAccount)
            || empty($serviceAccount['client_email']) || !is_string($serviceAccount['client_email'])
            || empty($serviceAccount['private_key']) || !is_string($serviceAccount['private_key'])
        ) {
            throw new Zend_Mobile_Push_Exception(
                'The service account key must contain client_email and private_key'
            );
        }

        $this->_serviceAccount = $serviceAccount;
        if ($this->_projectId === null && !empty($serviceAccount['project_id'])) {
            $this->setProjectId($serviceAccount['project_id']);
        }

        $this->_accessToken        = null;
        $this->_accessTokenExpires = null;

        return $this;
    }

    /**
     * Set an access token obtained elsewhere
     *
     * @param  string   $token
     * @param  int|null $expires Unix timestamp of the expiration; null when unknown
     * @return $this
     * @throws Zend_Mobile_Push_Exception
     */
    public function setAccessToken($token, $expires = null)
    {
        if (!is_string($token) || $token === '') {
            throw new Zend_Mobile_Push_Exception('The access token must be a string and not empty');
        }
        $this->_accessToken        = $token;
        $this->_accessTokenExpires = ($expires === null) ? null : (int) $expires;
        return $this;
    }

    /**
     * Get the access token
     *
     * Returns the current token while it is valid. Otherwise a new one
     * is requested with the key of the service account.
     *
     * @return string
     * @throws Zend_Mobile_Push_Exception
     */
    public function getAccessToken()
    {
        $expired = $this->_accessTokenExpires !== null
            && $this->_accessTokenExpires - self::TOKEN_LEEWAY <= time();

        if ($this->_accessToken !== null && !$expired) {
            return $this->_accessToken;
        }

        if ($this->_serviceAccount === null) {
            if ($this->_accessToken === null) {
                throw new Zend_Mobile_Push_Exception('A service account key or an access token is required');
            }
            throw new Zend_Mobile_Push_Exception('The access token has expired');
        }

        $this->_requestAccessToken();

        return $this->_accessToken;
    }

    /**
     * Whether messages are only validated by the service, not delivered
     *
     * @return bool
     */
    public function getValidateOnly()
    {
        return $this->_validateOnly;
    }

    /**
     * Ask the service to validate messages without delivering them
     *
     * @param  bool $flag
     * @return $this
     */
    public function setValidateOnly($flag)
    {
        $this->_validateOnly = (bool) $flag;
        return $this;
    }

    /**
     * Get the HTTP client
     *
     * @return Zend_Http_Client
     */
    public function getHttpClient()
    {
        if (!$this->_httpClient) {
            $this->_httpClient = new Zend_Http_Client();
            $this->_httpClient->setConfig([
                'strictredirects' => true,
            ]);
        }
        return $this->_httpClient;
    }

    /**
     * Set the HTTP client
     *
     * @param  Zend_Http_Client $client
     * @return $this
     */
    public function setHttpClient(Zend_Http_Client $client)
    {
        $this->_httpClient = $client;
        return $this;
    }

    /**
     * Send a message
     *
     * @param  Zend_Mobile_Push_Message_Abstract $message
     * @return Zend_Mobile_Push_Response_Fcm
     * @throws Zend_Mobile_Push_Exception
     * @throws Zend_Mobile_Push_Exception_InvalidAuthToken
     * @throws Zend_Mobile_Push_Exception_InvalidPayload
     * @throws Zend_Mobile_Push_Exception_InvalidRegistration
     * @throws Zend_Mobile_Push_Exception_InvalidToken
     * @throws Zend_Mobile_Push_Exception_QuotaExceeded
     * @throws Zend_Mobile_Push_Exception_ServerUnavailable
     */
    // @phpstan-ignore method.childReturnType, method.childReturnType (returns the response of the service)
    public function send(Zend_Mobile_Push_Message_Abstract $message)
    {
        if (!$message instanceof Zend_Mobile_Push_Message_Fcm) {
            throw new Zend_Mobile_Push_Exception('The message must be a Zend_Mobile_Push_Message_Fcm');
        }
        if (!$message->validate()) {
            throw new Zend_Mobile_Push_Exception('The message is not valid.');
        }
        if ($this->_projectId === null) {
            throw new Zend_Mobile_Push_Exception('The project id is required');
        }

        $accessToken = $this->getAccessToken();

        $body = ['message' => $message->toArray()];
        if ($this->_validateOnly) {
            $body = ['validate_only' => true] + $body;
        }

        $this->connect();

        $client = $this->getHttpClient();
        $client->resetParameters(true);
        $client->setUri(sprintf(self::SERVER_URI, rawurlencode($this->_projectId)));
        $client->setHeaders('Authorization', 'Bearer ' . $accessToken);

        $response = $client->setRawData(json_encode($body), 'application/json')
                           ->request('POST');
        $this->close();

        if (!$response->isSuccessful()) {
            $this->_throwError($response);
        }

        return new Zend_Mobile_Push_Response_Fcm($response->getBody(), $message);
    }

    /**
     * Request an access token with the key of the service account
     *
     * @return void
     * @throws Zend_Mobile_Push_Exception
     * @throws Zend_Mobile_Push_Exception_InvalidAuthToken
     */
    protected function _requestAccessToken()
    {
        $tokenUri = !empty($this->_serviceAccount['token_uri'])
            ? $this->_serviceAccount['token_uri']
            : self::TOKEN_URI;

        $now = time();

        $client = $this->getHttpClient();
        $client->resetParameters(true);
        $client->setUri($tokenUri);
        $client->setParameterPost([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $this->_createAssertion($tokenUri, $now),
        ]);
        $response = $client->request('POST');

        $data = json_decode($response->getBody(), true);

        if (!$response->isSuccessful() || !is_array($data) || empty($data['access_token'])) {
            $reason = '';
            if (is_array($data) && isset($data['error_description']) && is_string($data['error_description'])) {
                $reason = ': ' . $data['error_description'];
            } elseif (is_array($data) && isset($data['error']) && is_string($data['error'])) {
                $reason = ': ' . $data['error'];
            }
            require_once 'Zend/Mobile/Push/Exception/InvalidAuthToken.php';
            throw new Zend_Mobile_Push_Exception_InvalidAuthToken(
                'The access token could not be obtained' . $reason,
                $response->getStatus()
            );
        }

        $lifetime = isset($data['expires_in']) ? (int) $data['expires_in'] : self::TOKEN_LIFETIME;

        $this->_accessToken        = $data['access_token'];
        $this->_accessTokenExpires = $now + $lifetime;
    }

    /**
     * Create the signed JWT that is exchanged for an access token
     *
     * @param  string $audience URI of the token endpoint
     * @param  int    $issuedAt Unix timestamp
     * @return string
     * @throws Zend_Mobile_Push_Exception
     */
    protected function _createAssertion($audience, $issuedAt)
    {
        if (!function_exists('openssl_sign')) {
            throw new Zend_Mobile_Push_Exception('The openssl extension is required to sign the token request');
        }

        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        if (!empty($this->_serviceAccount['private_key_id'])) {
            $header['kid'] = $this->_serviceAccount['private_key_id'];
        }

        $claims = [
            'iss'   => $this->_serviceAccount['client_email'],
            'scope' => self::SCOPE,
            'aud'   => $audience,
            'iat'   => $issuedAt,
            'exp'   => $issuedAt + self::TOKEN_LIFETIME,
        ];

        $input = $this->_base64UrlEncode(json_encode($header))
               . '.'
               . $this->_base64UrlEncode(json_encode($claims));

        $signature = '';
        if (!@openssl_sign($input, $signature, $this->_serviceAccount['private_key'], OPENSSL_ALGO_SHA256)) {
            throw new Zend_Mobile_Push_Exception('The token request could not be signed with the private key');
        }

        return $input . '.' . $this->_base64UrlEncode($signature);
    }

    /**
     * @param  string $data
     * @return string
     */
    protected function _base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Throw the exception that matches an error response
     *
     * @param  Zend_Http_Response $response
     * @return void
     * @throws Zend_Mobile_Push_Exception
     */
    protected function _throwError(Zend_Http_Response $response)
    {
        $status = $response->getStatus();
        $data   = json_decode($response->getBody(), true);
        $error  = (is_array($data) && isset($data['error']) && is_array($data['error'])) ? $data['error'] : [];

        $message = (isset($error['message']) && is_string($error['message']))
            ? $error['message']
            : 'The service answered with HTTP status ' . $status;

        // the FCM error code is in the details; the status of the error is the fallback
        $code = (isset($error['status']) && is_string($error['status'])) ? $error['status'] : '';
        if (isset($error['details']) && is_array($error['details'])) {
            foreach ($error['details'] as $detail) {
                if (is_array($detail) && isset($detail['errorCode']) && is_string($detail['errorCode'])) {
                    $code = $detail['errorCode'];
                    break;
                }
            }
        }

        switch ($code) {
            case 'UNREGISTERED':
                require_once 'Zend/Mobile/Push/Exception/InvalidToken.php';
                throw new Zend_Mobile_Push_Exception_InvalidToken($message, $status);
            case 'SENDER_ID_MISMATCH':
                require_once 'Zend/Mobile/Push/Exception/InvalidRegistration.php';
                throw new Zend_Mobile_Push_Exception_InvalidRegistration($message, $status);
            case 'INVALID_ARGUMENT':
                require_once 'Zend/Mobile/Push/Exception/InvalidPayload.php';
                throw new Zend_Mobile_Push_Exception_InvalidPayload($message, $status);
            case 'QUOTA_EXCEEDED':
                require_once 'Zend/Mobile/Push/Exception/QuotaExceeded.php';
                throw new Zend_Mobile_Push_Exception_QuotaExceeded($message, $status);
            case 'UNAVAILABLE':
            case 'INTERNAL':
                require_once 'Zend/Mobile/Push/Exception/ServerUnavailable.php';
                throw new Zend_Mobile_Push_Exception_ServerUnavailable($message, $status);
            case 'THIRD_PARTY_AUTH_ERROR':
            case 'UNAUTHENTICATED':
            case 'PERMISSION_DENIED':
                require_once 'Zend/Mobile/Push/Exception/InvalidAuthToken.php';
                throw new Zend_Mobile_Push_Exception_InvalidAuthToken($message, $status);
        }

        switch ($status) {
            case 400:
                require_once 'Zend/Mobile/Push/Exception/InvalidPayload.php';
                throw new Zend_Mobile_Push_Exception_InvalidPayload($message, $status);
            case 401:
            case 403:
                require_once 'Zend/Mobile/Push/Exception/InvalidAuthToken.php';
                throw new Zend_Mobile_Push_Exception_InvalidAuthToken($message, $status);
            case 404:
                require_once 'Zend/Mobile/Push/Exception/InvalidToken.php';
                throw new Zend_Mobile_Push_Exception_InvalidToken($message, $status);
            case 429:
                require_once 'Zend/Mobile/Push/Exception/QuotaExceeded.php';
                throw new Zend_Mobile_Push_Exception_QuotaExceeded($message, $status);
            case 500:
            case 503:
                require_once 'Zend/Mobile/Push/Exception/ServerUnavailable.php';
                throw new Zend_Mobile_Push_Exception_ServerUnavailable($message, $status);
        }

        throw new Zend_Mobile_Push_Exception($message, $status);
    }
}
