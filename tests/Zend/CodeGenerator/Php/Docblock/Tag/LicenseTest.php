<?php

use PHPUnit\Framework\TestCase;

require_once 'Zend/CodeGenerator/Php/Docblock/Tag/License.php';
require_once 'Zend/Reflection/Docblock/Tag.php';

/**
 * @group Zend_CodeGenerator
 * @group Zend_CodeGenerator_Php
 */
class Zend_CodeGenerator_Php_Docblock_Tag_LicenseTest extends TestCase
{
    public function testUrlGetterAndSetterPersistValue()
    {
        $tag = new Zend_CodeGenerator_Php_Docblock_Tag_License();
        $tag->setUrl('http://example.com/license');
        $this->assertEquals('http://example.com/license', $tag->getUrl());
    }

    public function testFromReflectionSplitsUrlAndDescription()
    {
        $reflectionTag = new Zend_Reflection_Docblock_Tag(
            '@license    http://framework.zend.com/license/new-bsd     New BSD License'
        );
        $tag = Zend_CodeGenerator_Php_Docblock_Tag_License::fromReflection($reflectionTag);

        $this->assertEquals('license', $tag->getName());
        $this->assertEquals('http://framework.zend.com/license/new-bsd', $tag->getUrl());
        $this->assertEquals('New BSD License', $tag->getDescription());
        $this->assertEquals(
            '@license http://framework.zend.com/license/new-bsd New BSD License' . "\n",
            $tag->generate()
        );
    }

    public function testFromReflectionWithUrlOnly()
    {
        $reflectionTag = new Zend_Reflection_Docblock_Tag('@license https://example.com/license');
        $tag = Zend_CodeGenerator_Php_Docblock_Tag_License::fromReflection($reflectionTag);

        $this->assertEquals('https://example.com/license', $tag->getUrl());
        $this->assertSame('', $tag->getDescription());
    }

    public function testFromReflectionWithoutUrl()
    {
        $reflectionTag = new Zend_Reflection_Docblock_Tag('@license New BSD License');
        $tag = Zend_CodeGenerator_Php_Docblock_Tag_License::fromReflection($reflectionTag);

        $this->assertNull($tag->getUrl());
        $this->assertEquals('New BSD License', $tag->getDescription());
    }
}
