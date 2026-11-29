<?php

use PHPUnit\Framework\TestCase;

require_once 'Zend/Controller/Response/Cli.php';

/**
 * @group Zend_Controller
 * @group Zend_Controller_Response
 */
class Zend_Controller_Response_CliTest extends TestCase
{
    public function testToStringReturnsBodyAsString()
    {
        $response = new Zend_Controller_Response_Cli();
        $response->appendBody('first ');
        $response->appendBody('second', 'other');

        $this->assertSame('first second', $response->__toString());
        $this->assertSame('first second', (string) $response);
    }

    public function testToStringRendersExceptions()
    {
        $response = new Zend_Controller_Response_Cli();
        $response->appendBody('body');
        $response->setException(new Exception('failure'));
        $response->renderExceptions(true);

        $output = $response->__toString();
        $this->assertStringContainsString('failure', $output);
        $this->assertStringNotContainsString('body', $output);
    }
}
