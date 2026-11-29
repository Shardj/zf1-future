<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

require_once 'Zend/Mobile/Push/Message/Fcm.php';

/**
 * @group Zend_Mobile
 */
class Zend_Mobile_Push_Message_FcmTest extends TestCase
{
    public function testMessageWithoutTargetIsNotValid()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->assertFalse($message->validate());
    }

    public function testMessageWithOneTargetIsValid()
    {
        foreach (['setToken' => 'abc', 'setFid' => 'fid', 'setTopic' => 'weather', 'setCondition' => "'a' in topics"] as $method => $value) {
            $message = new Zend_Mobile_Push_Message_Fcm();
            $message->$method($value);
            $this->assertTrue($message->validate(), $method);
        }
    }

    public function testMessageWithTwoTargetsIsNotValid()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $message->setToken('abc');
        $message->setTopic('weather');
        $this->assertFalse($message->validate());
    }

    public function testSetTokenThrowsExceptionOnNonString()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setToken(['abc']);
    }

    public function testSetTopicThrowsExceptionOnPrefix()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setTopic('/topics/weather');
    }

    public function testSetTopicThrowsExceptionOnEmptyString()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setTopic('');
    }

    public function testSetConditionThrowsExceptionOnNonString()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setCondition(1);
    }

    public function testSetFidThrowsExceptionOnNonString()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setFid(null);
    }

    public function testDataValuesAreStrings()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $message->setData(['count' => 3, 'ratio' => 1.5, 'on' => true, 'off' => false, 'name' => 'x']);
        $this->assertSame(
            ['count' => '3', 'ratio' => '1.5', 'on' => 'true', 'off' => 'false', 'name' => 'x'],
            $message->getData()
        );

        $message->addData('more', 'y');
        $this->assertCount(6, $message->getData());

        $message->clearData();
        $this->assertSame([], $message->getData());
    }

    public function testAddDataThrowsExceptionOnNonStringKey()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->addData(['key'], 'value');
    }

    public function testAddDataThrowsExceptionOnNonScalarValue()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->addData('key', ['value']);
    }

    public function testNotification()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->assertSame([], $message->getNotification());

        $message->setNotification('Title', 'Body');
        $this->assertSame(['title' => 'Title', 'body' => 'Body'], $message->getNotification());

        $message->setNotification('Title', null, 'https://example.com/image.png');
        $this->assertSame(['title' => 'Title', 'image' => 'https://example.com/image.png'], $message->getNotification());

        $message->clearNotification();
        $this->assertSame([], $message->getNotification());
    }

    public function testSetNotificationThrowsExceptionOnNonString()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setNotification('Title', ['body']);
    }

    public function testTtlIsAndroidDuration()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->assertNull($message->getTtl());

        $message->setTtl(3600);
        $this->assertSame(3600, $message->getTtl());
        $this->assertSame(['ttl' => '3600s'], $message->getAndroid());
    }

    public function testSetTtlThrowsExceptionOnNegative()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $this->expectException(Zend_Mobile_Push_Message_Exception::class);
        $message->setTtl(-1);
    }

    public function testToArrayHoldsOnlyWhatWasSet()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $message->setTopic('weather');
        $this->assertSame(['topic' => 'weather'], $message->toArray());
    }

    public function testToJson()
    {
        $message = new Zend_Mobile_Push_Message_Fcm();
        $message->setOptions([
            'token'        => 'device-token',
            'data'         => ['key' => 'value'],
            'android'      => ['priority' => 'HIGH'],
            'apns'         => ['headers' => ['apns-priority' => '10']],
            'webpush'      => ['headers' => ['TTL' => '60']],
            'fcmOptions'   => ['analytics_label' => 'campaign'],
        ]);
        $message->setNotification('Title', 'Body');

        $this->assertEquals(
            [
                'token'        => 'device-token',
                'notification' => ['title' => 'Title', 'body' => 'Body'],
                'data'         => ['key' => 'value'],
                'android'      => ['priority' => 'HIGH'],
                'apns'         => ['headers' => ['apns-priority' => '10']],
                'webpush'      => ['headers' => ['TTL' => '60']],
                'fcm_options'  => ['analytics_label' => 'campaign'],
            ],
            json_decode($message->toJson(), true)
        );
    }
}
