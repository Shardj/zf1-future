<?php
/**
 * Zend Framework
 *
 * LICENSE
 *
 * This source file is subject to the new BSD license that is bundled
 * with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://framework.zend.com/license/new-bsd
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@zend.com so we can send you a copy immediately.
 *
 * @category   Zend
 * @package    Zend_Soap
 * @subpackage Client
 * @copyright  Copyright (c) 2005-2015 Zend Technologies USA Inc. (http://www.zend.com)
 * @license    http://framework.zend.com/license/new-bsd     New BSD License
 * @version    $Id$
 */


if (extension_loaded('soap')) {

/**
 * @category   Zend
 * @package    Zend_Soap
 * @subpackage Client
 */
class Zend_Soap_Client_Common extends SoapClient
{
    /**
     * doRequest() pre-processing method
     *
     * @var callable
     */
    protected $_doRequestCallback;

    /**
     * URI parser class of the request in progress (PHP 8.5+)
     *
     * @var string|null
     */
    protected $_uriParserClass;

    /**
     * Common Soap Client constructor
     *
     * @param callable $doRequestCallback
     * @param string $wsdl
     * @param array $options
     */
    public function __construct($doRequestCallback, $wsdl, $options)
    {
        $this->_doRequestCallback = $doRequestCallback;

        parent::__construct($wsdl, $options);
    }

    /**
     * Performs SOAP request over HTTP.
     * Overridden to implement different transport layers, perform additional XML processing or other purpose.
     *
     * @param string      $request
     * @param string      $location
     * @param string      $action
     * @param int         $version
     * @param int         $one_way
     * @param string|null $uriParserClass URI parser class of PHP 8.5+; doRequest() passes it on to SoapClient
     * @return mixed
     */
    #[\ReturnTypeWillChange]
    public function __doRequest($request, $location, $action, $version, $one_way = null, $uriParserClass = null)
    {
        $this->_uriParserClass = $uriParserClass;

        if ($one_way === null) {
            return call_user_func($this->_doRequestCallback, $this, $request, $location, $action, $version);
        } else {
            return call_user_func($this->_doRequestCallback, $this, $request, $location, $action, $version, $one_way);
        }
    }

    /**
     * Performs the native SOAP request without invoking the transport callback.
     *
     * @param string $request
     * @param string $location
     * @param string $action
     * @param int    $version
     * @param int    $one_way
     * @return mixed
     */
    public function doRequest($request, $location, $action, $version, $one_way = null)
    {
        if ($this->_uriParserClass !== null) {
            // @phpstan-ignore arguments.count, argument.type (SoapClient has the sixth parameter since PHP 8.5, where $oneWay is a bool)
            return parent::__doRequest($request, $location, $action, $version, (bool) $one_way, $this->_uriParserClass);
        }

        if ($one_way === null) {
            return parent::__doRequest($request, $location, $action, $version);
        } else {
            return parent::__doRequest($request, $location, $action, $version, $one_way);
        }
    }
}

} // end if (extension_loaded('soap')
