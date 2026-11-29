<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

require_once 'Zend/Mobile/Push/Response/Fcm.php';

/**
 * @group Zend_Mobile
 */
class Zend_Mobile_Push_Response_FcmTest extends TestCase
{
    public function testConstructorWithoutArguments()
    {
        $response = new Zend_Mobile_Push_Response_Fcm();
        $this->assertNull($response->getMessage());
        $this->assertSame([], $response->getResponse());
        $this->assertNull($response->getName());
        $this->assertNull($response->getMessageId());
    }

    public function testConstructorThrowsExceptionOnBadJson()
    {
        $this->expectException(Zend_Mobile_Push_Exception_ServerUnavailable::class);
        new Zend_Mobile_Push_Response_Fcm('{bad');
    }

    public function testNameAndMessageId()
    {
        $message  = new Zend_Mobile_Push_Message_Fcm();
        $response = new Zend_Mobile_Push_Response_Fcm('{"name":"projects/my-project/messages/0:1234%abcd"}', $message);

        $this->assertSame($message, $response->getMessage());
        $this->assertSame('projects/my-project/messages/0:1234%abcd', $response->getName());
        $this->assertSame('0:1234%abcd', $response->getMessageId());
        $this->assertSame(['name' => 'projects/my-project/messages/0:1234%abcd'], $response->getResponse());
    }

    public function testSetResponseAndSetMessage()
    {
        $message  = new Zend_Mobile_Push_Message_Fcm();
        $response = new Zend_Mobile_Push_Response_Fcm();

        $this->assertSame($response, $response->setMessage($message));
        $this->assertSame($response, $response->setResponse(['name' => 'plain-id']));
        $this->assertSame('plain-id', $response->getMessageId());
    }
}
