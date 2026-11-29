<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

require_once 'Zend/Mobile/Push/Fcm.php';
require_once 'Zend/Http/Client.php';
require_once 'Zend/Http/Client/Adapter/Test.php';

/**
 * @group Zend_Mobile
 */
class Zend_Mobile_Push_FcmTest extends TestCase
{
    /**
     * @var Zend_Http_Client_Adapter_Test
     */
    protected $adapter;

    /**
     * @var Zend_Http_Client
     */
    protected $client;

    /**
     * @var Zend_Mobile_Push_Fcm
     */
    protected $fcm;

    /**
     * @var Zend_Mobile_Push_Message_Fcm
     */
    protected $message;

    protected function set_up()
    {
        $this->adapter = new Zend_Http_Client_Adapter_Test();
        $this->client  = new Zend_Http_Client();
        $this->client->setAdapter($this->adapter);

        $this->fcm = new Zend_Mobile_Push_Fcm();
        $this->fcm->setProjectId('my-project');
        $this->fcm->setAccessToken('token-1');
        $this->fcm->setHttpClient($this->client);

        $this->message = new Zend_Mobile_Push_Message_Fcm();
        $this->message->setToken('device-token');
        $this->message->addData('testKey', 'testValue');
    }

    protected function _response($status, $reason, array $body)
    {
        return "HTTP/1.1 $status $reason\r\nContent-Type: application/json\r\n\r\n" . json_encode($body);
    }

    protected function _errorResponse($status, $reason, $errorStatus, $errorCode = null)
    {
        $error = ['code' => $status, 'message' => 'Message from the service', 'status' => $errorStatus];
        if ($errorCode !== null) {
            $error['details'] = [[
                '@type'     => 'type.googleapis.com/google.firebase.fcm.v1.FcmError',
                'errorCode' => $errorCode,
            ]];
        }
        return $this->_response($status, $reason, ['error' => $error]);
    }

    /**
     * @return array [private key PEM, public key PEM]
     */
    protected function _createKeyPair()
    {
        if (!function_exists('openssl_pkey_new')) {
            $this->markTestSkipped('The openssl extension is required');
        }
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        if ($key === false) {
            $this->markTestSkipped('An RSA key could not be generated');
        }
        openssl_pkey_export($key, $private);
        $details = openssl_pkey_get_details($key);

        return [$private, $details['key']];
    }

    protected function _base64UrlDecode($data)
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public function testSetProjectIdThrowsExceptionOnNonString()
    {
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->setProjectId([]);
    }

    public function testSetProjectIdThrowsExceptionOnEmptyString()
    {
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->setProjectId('');
    }

    public function testSetAccessTokenThrowsExceptionOnEmptyString()
    {
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->setAccessToken('');
    }

    public function testSetServiceAccountThrowsExceptionWithoutPrivateKey()
    {
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->setServiceAccount(['client_email' => 'sender@example.com']);
    }

    public function testSetServiceAccountThrowsExceptionOnMissingFile()
    {
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->setServiceAccount(__DIR__ . '/no-such-key.json');
    }

    public function testSetServiceAccountAcceptsJsonAndTakesProjectId()
    {
        $fcm = new Zend_Mobile_Push_Fcm();
        $fcm->setServiceAccount(json_encode([
            'project_id'   => 'project-from-key',
            'client_email' => 'sender@example.com',
            'private_key'  => 'key',
        ]));

        $this->assertEquals('project-from-key', $fcm->getProjectId());
        $account = $fcm->getServiceAccount();
        $this->assertEquals('sender@example.com', $account['client_email']);
    }

    public function testSetServiceAccountKeepsProjectIdSetBefore()
    {
        $this->fcm->setServiceAccount([
            'project_id'   => 'project-from-key',
            'client_email' => 'sender@example.com',
            'private_key'  => 'key',
        ]);
        $this->assertEquals('my-project', $this->fcm->getProjectId());
    }

    public function testGetAccessTokenThrowsExceptionWithoutCredentials()
    {
        $fcm = new Zend_Mobile_Push_Fcm();
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $fcm->getAccessToken();
    }

    public function testGetAccessTokenThrowsExceptionWhenGivenTokenExpired()
    {
        $this->fcm->setAccessToken('token-1', time() - 10);
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->getAccessToken();
    }

    public function testGetHttpClientReturnsDefault()
    {
        $fcm = new Zend_Mobile_Push_Fcm();
        $this->assertEquals('Zend_Http_Client', get_class($fcm->getHttpClient()));
        $this->assertTrue($fcm->getHttpClient() instanceof Zend_Http_Client);
    }

    public function testSetHttpClient()
    {
        $client = new Zend_Http_Client();
        $this->fcm->setHttpClient($client);
        $this->assertSame($client, $this->fcm->getHttpClient());
    }

    public function testSendThrowsExceptionWithNonValidMessage()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->send($message);
    }

    public function testSendThrowsExceptionWithMessageOfAnotherService()
    {
        require_once 'Zend/Mobile/Push/Message/Apns.php';
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->send(new Zend_Mobile_Push_Message_Apns());
    }

    public function testSendThrowsExceptionWithoutProjectId()
    {
        $fcm = new Zend_Mobile_Push_Fcm();
        $fcm->setAccessToken('token-1');
        $this->expectException(Zend_Mobile_Push_Exception::class);
        $fcm->send($this->message);
    }

    public function testSendPostsMessageAndReturnsResponse()
    {
        $this->adapter->setResponse($this->_response(200, 'OK', [
            'name' => 'projects/my-project/messages/0:1500415314455276%31bd1c9631bd1c96',
        ]));

        $response = $this->fcm->send($this->message);

        $this->assertTrue($response instanceof Zend_Mobile_Push_Response_Fcm);
        $this->assertEquals('0:1500415314455276%31bd1c9631bd1c96', $response->getMessageId());
        $this->assertSame($this->message, $response->getMessage());

        $request = $this->client->getLastRequest();
        $this->assertStringContainsString('POST /v1/projects/my-project/messages:send HTTP/1.1', $request);
        $this->assertStringContainsString('Host: fcm.googleapis.com', $request);
        $this->assertStringContainsString('Authorization: Bearer token-1', $request);
        $this->assertStringContainsString('Content-Type: application/json', $request);

        $body = json_decode(substr($request, strpos($request, "\r\n\r\n") + 4), true);
        $this->assertEquals(
            ['message' => ['token' => 'device-token', 'data' => ['testKey' => 'testValue']]],
            $body
        );
    }

    public function testSendWithValidateOnly()
    {
        $this->adapter->setResponse($this->_response(200, 'OK', ['name' => 'projects/my-project/messages/fake_message_id']));

        $this->assertFalse($this->fcm->getValidateOnly());
        $this->fcm->setValidateOnly(true);
        $this->fcm->send($this->message);

        $request = $this->client->getLastRequest();
        $body    = json_decode(substr($request, strpos($request, "\r\n\r\n") + 4), true);
        $this->assertTrue($body['validate_only']);
    }

    public function testSendObtainsAccessTokenWithServiceAccount()
    {
        [$privateKey, $publicKey] = $this->_createKeyPair();

        $fcm = new Zend_Mobile_Push_Fcm();
        $fcm->setHttpClient($this->client);
        $fcm->setServiceAccount([
            'project_id'     => 'project-from-key',
            'private_key_id' => 'key-id',
            'private_key'    => $privateKey,
            'client_email'   => 'sender@project-from-key.iam.gserviceaccount.com',
            'token_uri'      => 'https://oauth2.googleapis.com/token',
        ]);

        $this->adapter->setResponse($this->_response(200, 'OK', [
            'access_token' => 'token-from-google',
            'expires_in'   => 3599,
            'token_type'   => 'Bearer',
        ]));
        $before = time();
        $this->assertEquals('token-from-google', $fcm->getAccessToken());

        $request = $this->client->getLastRequest();
        $this->assertStringContainsString('POST /token HTTP/1.1', $request);
        $this->assertStringContainsString('Host: oauth2.googleapis.com', $request);

        parse_str(substr($request, strpos($request, "\r\n\r\n") + 4), $post);
        $this->assertEquals('urn:ietf:params:oauth:grant-type:jwt-bearer', $post['grant_type']);

        $parts = explode('.', $post['assertion']);
        $this->assertCount(3, $parts);

        $header = json_decode($this->_base64UrlDecode($parts[0]), true);
        $this->assertEquals(['alg' => 'RS256', 'typ' => 'JWT', 'kid' => 'key-id'], $header);

        $claims = json_decode($this->_base64UrlDecode($parts[1]), true);
        $this->assertEquals('sender@project-from-key.iam.gserviceaccount.com', $claims['iss']);
        $this->assertEquals('https://www.googleapis.com/auth/firebase.messaging', $claims['scope']);
        $this->assertEquals('https://oauth2.googleapis.com/token', $claims['aud']);
        $this->assertGreaterThanOrEqual($before, $claims['iat']);
        $this->assertEquals($claims['iat'] + 3600, $claims['exp']);

        $this->assertSame(1, openssl_verify(
            $parts[0] . '.' . $parts[1],
            $this->_base64UrlDecode($parts[2]),
            $publicKey,
            OPENSSL_ALGO_SHA256
        ));

        // the token is reused, the next request is the message
        $this->adapter->setResponse($this->_response(200, 'OK', ['name' => 'projects/project-from-key/messages/1']));
        $fcm->send($this->message);

        $request = $this->client->getLastRequest();
        $this->assertStringContainsString('POST /v1/projects/project-from-key/messages:send HTTP/1.1', $request);
        $this->assertStringContainsString('Authorization: Bearer token-from-google', $request);
        $this->assertStringNotContainsString('assertion', $request);
    }

    public function testAccessTokenRequestFailureThrowsInvalidAuthToken()
    {
        [$privateKey] = $this->_createKeyPair();

        $this->fcm->setServiceAccount(['client_email' => 'sender@example.com', 'private_key' => $privateKey]);
        $this->adapter->setResponse($this->_response(400, 'Bad Request', [
            'error'             => 'invalid_grant',
            'error_description' => 'Invalid JWT Signature.',
        ]));

        $this->expectException(Zend_Mobile_Push_Exception_InvalidAuthToken::class);
        $this->expectExceptionMessage('Invalid JWT Signature.');
        $this->fcm->getAccessToken();
    }

    public function testUnusablePrivateKeyThrowsException()
    {
        if (!function_exists('openssl_sign')) {
            $this->markTestSkipped('The openssl extension is required');
        }
        $this->fcm->setServiceAccount(['client_email' => 'sender@example.com', 'private_key' => 'not a key']);

        $this->expectException(Zend_Mobile_Push_Exception::class);
        $this->fcm->getAccessToken();
    }

    /**
     * @dataProvider errorResponses
     */
    public function testSendThrowsExceptionForError($status, $reason, $errorStatus, $errorCode, $exception)
    {
        $this->adapter->setResponse($this->_errorResponse($status, $reason, $errorStatus, $errorCode));

        try {
            $this->fcm->send($this->message);
            $this->fail('No exception was thrown');
        } catch (Zend_Mobile_Push_Exception $e) {
            $this->assertSame($exception, get_class($e));
            $this->assertEquals('Message from the service', $e->getMessage());
            $this->assertEquals($status, $e->getCode());
        }
    }

    public static function errorResponses()
    {
        return [
            'unregistered token'    => [404, 'Not Found', 'NOT_FOUND', 'UNREGISTERED', 'Zend_Mobile_Push_Exception_InvalidToken'],
            'sender mismatch'       => [403, 'Forbidden', 'PERMISSION_DENIED', 'SENDER_ID_MISMATCH', 'Zend_Mobile_Push_Exception_InvalidRegistration'],
            'invalid argument'      => [400, 'Bad Request', 'INVALID_ARGUMENT', 'INVALID_ARGUMENT', 'Zend_Mobile_Push_Exception_InvalidPayload'],
            'quota'                 => [429, 'Too Many Requests', 'RESOURCE_EXHAUSTED', 'QUOTA_EXCEEDED', 'Zend_Mobile_Push_Exception_QuotaExceeded'],
            'unavailable'           => [503, 'Service Unavailable', 'UNAVAILABLE', 'UNAVAILABLE', 'Zend_Mobile_Push_Exception_ServerUnavailable'],
            'internal'              => [500, 'Internal Server Error', 'INTERNAL', 'INTERNAL', 'Zend_Mobile_Push_Exception_ServerUnavailable'],
            'third party auth'      => [401, 'Unauthorized', 'UNAUTHENTICATED', 'THIRD_PARTY_AUTH_ERROR', 'Zend_Mobile_Push_Exception_InvalidAuthToken'],
            'status without detail' => [401, 'Unauthorized', 'UNAUTHENTICATED', null, 'Zend_Mobile_Push_Exception_InvalidAuthToken'],
            'unknown code, 400'     => [400, 'Bad Request', 'FAILED_PRECONDITION', null, 'Zend_Mobile_Push_Exception_InvalidPayload'],
            'unknown code, 409'     => [409, 'Conflict', 'ABORTED', null, 'Zend_Mobile_Push_Exception'],
        ];
    }

    public function testSendThrowsExceptionForErrorWithoutJsonBody()
    {
        $this->adapter->setResponse("HTTP/1.1 503 Service Unavailable\r\n\r\nplease retry");

        $this->expectException(Zend_Mobile_Push_Exception_ServerUnavailable::class);
        $this->fcm->send($this->message);
    }
}
