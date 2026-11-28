<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

require_once 'Zend/Http/UserAgent/Mobile.php';

/**
 * @category   Zend
 * @package    Zend_Http
 * @subpackage UnitTests
 * @group      Zend_Http
 * @group      Zend_Http_UserAgent
 */
class Zend_Http_UserAgent_MobileTest extends TestCase
{
    /**
     * @dataProvider markupProvider
     */
    public function testMarkupLanguageOfThePreferredMarkup($preferredMarkup, $expected)
    {
        // the method reads nothing of the device
        $class  = new ReflectionClass('Zend_Http_UserAgent_Mobile');
        $device = $class->newInstanceWithoutConstructor();

        $this->assertSame($expected, $device->getMarkupLanguage($preferredMarkup));
    }

    /**
     * @return array
     */
    public static function markupProvider()
    {
        return [
            ['wml_1_1', 'wml'],
            ['wml_1_2', 'wml'],
            ['wml_1_3', 'wml'],
            ['html_wi_imode_compact_generic', 'chtml'],
            ['html_wi_imode_html_1', 'chtml'],
            ['html_wi_imode_html_5', 'chtml'],
            ['html_wi_oma_xhtmlmp_1_0', 'xhtml'],
            ['html_wi_w3_xhtmlbasic', 'xhtml'],
            ['html_web_3_2', ''],
            ['html_web_4_0', ''],
            ['something else', ''],
            [null, ''],
        ];
    }
}
