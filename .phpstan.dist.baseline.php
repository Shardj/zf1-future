<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $bootstrap is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Application/Resource/Frontcontroller.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @var above a method has no effect.',
	'identifier' => 'varTag.misplaced',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Application/Resource/Multidb.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset \'code\' of array assigned to variable $result is never read before being overwritten.',
	'identifier' => 'array.offsetOverwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Auth/Adapter/Digest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset $messages[1] is assigned value \'\' but it already has that value.',
	'identifier' => 'assign.redundant',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Auth/Adapter/Ldap.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $messages[0] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Auth/Adapter/Ldap.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation "<=" between *NEVER* and 5 results in an error.',
	'identifier' => 'smallerOrEqual.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Barcode/Object/ObjectAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation ">=" between *NEVER* and 1 results in an error.',
	'identifier' => 'greaterOrEqual.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Barcode/Object/ObjectAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Cache_Backend_TwoLevels::$_fastBackend (Zend_Cache_Backend_ExtendedInterface) does not accept Zend_Cache_Backend.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Backend/TwoLevels.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Cache_Backend_TwoLevels::$_slowBackend (Zend_Cache_Backend_ExtendedInterface) does not accept Zend_Cache_Backend.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Backend/TwoLevels.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Cache_Core::$_backend (Zend_Cache_Backend_Interface) does not accept Zend_Cache_Backend.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Core.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $flag of function ob_implicit_flush expects int, false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Frontend/Capture.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Cache_Frontend_Class::_makeId() is unused.',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Frontend/Class.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $flag of function ob_implicit_flush expects int, false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Frontend/Class.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $flag of function ob_implicit_flush expects int, false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Frontend/Function.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $flag of function ob_implicit_flush expects int, false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Frontend/Output.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $flag of function ob_implicit_flush expects int, false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Cache/Frontend/Page.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method generate() on string.',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/CodeGenerator/Php/Property.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method isValidConstantType() on string.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/CodeGenerator/Php/Property.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Controller_Action::render() with return type void returns mixed but should not return anything.',
	'identifier' => 'return.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Action.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Controller_Action::renderScript() with return type void returns mixed but should not return anything.',
	'identifier' => 'return.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Action.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Controller_Action_HelperBroker_PriorityStack::__unset() with return type void returns Zend_Controller_Action_HelperBroker_PriorityStack but should not return anything.',
	'identifier' => 'return.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Action/HelperBroker/PriorityStack.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $translateMessages might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route/Chain.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route/Hostname.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route/Module.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route/Regex.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Controller/Router/Route/Static.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $dh_key of function openssl_dh_compute_key expects resource, string given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Crypt/DiffieHellman.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_array() with mixed will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Currency.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $input of function str_pad expects string, (array|float|int<0, max>) given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Date.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $num of function abs expects float|int, string given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Date.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $string of function strlen expects string, (array|float|int<0, max>) given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Date.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $tmpdate is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Date.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value of variable $numday after ++ is never read.',
	'identifier' => 'preInc.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Date/DateObject.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $name of method PDO::lastInsertId() expects string, null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Db/Adapter/Pdo/Pgsql.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Db_Statement::setAttribute() should return bool but return statement is missing.',
	'identifier' => 'return.missing',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Db/Statement.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Db_Statement::setFetchMode() should return bool but return statement is missing.',
	'identifier' => 'return.missing',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Db/Statement.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $retval is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Db/Statement/Db2.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Db_Table_Row_Abstract::__unset() with return type void returns $this(Zend_Db_Table_Row_Abstract) but should not return anything.',
	'identifier' => 'return.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Db/Table/Row/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $javascript is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Dojo/BuildLayer.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $dijit is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Dojo/View/Helper/Slider.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Feed_Element::$_element (DOMElement) does not accept DOMDocument.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Feed_Element::$_element (DOMElement) does not accept DOMDocument|SimpleXMLElement|true.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Feed_Element::$_element (DOMElement) does not accept string.',
	'identifier' => 'assign.propertyType',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Feed/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Feed_Builder::$_data is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Builder.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Feed_Element::$_element (DOMElement) does not accept DOMNode.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Element.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Result of method DOMElement::setAttributeNS() (void) is used.',
	'identifier' => 'method.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Element.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Feed_Element::$_element (DOMElement) does not accept DOMNode.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Entry/Atom.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Assign to $value overwrites the last element from array.',
	'identifier' => 'assign.byRefForeachExpr',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Feed/Reader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Left side of || is always false.',
	'identifier' => 'booleanOr.leftAlwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Reader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Right side of || is always false.',
	'identifier' => 'booleanOr.rightAlwaysFalse',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Feed/Reader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $type is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Reader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "+" between string and 0 results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Reader/Extension/Slash/Entry.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot cast tidy to string.',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Feed/Writer/Renderer/Entry/Atom.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $saveNamespace might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/File/ClassFileLocator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $savedNamespace might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/File/ClassFileLocator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_int() with int will always evaluate to true.',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/File/Transfer/Adapter/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach key variable $key is never read before being overwritten.',
	'identifier' => 'foreach.keyOverwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/File/Transfer/Adapter/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_File_Transfer_Adapter_Http::setValidators() should return Zend_File_Transfer_Adapter_Http but returns Zend_File_Transfer_Adapter_Abstract.',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/File/Transfer/Adapter/Http.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #3 $locale of static method Zend_Locale::getTranslation() expects string|Zend_Locale|null, array given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Filter/Boolean.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $type is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Filter/Boolean.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $file might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Filter/Compress/Tar.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $type is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Filter/Null.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach key variable $key is never read before being overwritten.',
	'identifier' => 'foreach.keyOverwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Form.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach key variable $name is never read before being overwritten.',
	'identifier' => 'foreach.keyOverwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Form.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $enctype is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Form.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #3 $value of function curl_setopt expects array<int, string>, array given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/Client/Adapter/Curl.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $host is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/Client/Adapter/Test.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $name is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/Cookie.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $value is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/Cookie.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $server is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $path might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $prefix might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset \'AppleWebKit\'|\'Gecko\'|\'MSIE\'|\'Presto\' on array{AppleWebKit: \'Safari\', Gecko: \'Firefox\', MSIE: \'Internet Explorer\', Presto: \'Opera\'} in isset() always exists and is not nullable.',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent/AbstractDevice.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset \'others\' on array{others: array{full: non-falsy-string, detail?: non-empty-list<array{mixed, mixed, mixed}>}, user_agent: string, product_name: string, browser_name: mixed, product_version?: non-falsy-string, browser_version?: mixed, comment?: array{full: string, detail: non-empty-list<string>}, compatibility_flag?: string, ...} in isset() always exists and is not nullable.',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent/AbstractDevice.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $server[\'os\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent/AbstractDevice.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $server[\'os\'] is never read.',
	'identifier' => 'assign.unused',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent/AbstractDevice.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $last is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Http/UserAgent/AbstractDevice.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$value by-ref type of method Zend_Json::_recursiveJsonExprFinder() expects array|object, string given.',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Json.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method setLayoutActionHelper() on array|Zend_Controller_Plugin_Abstract|false.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Layout/Controller/Action/Helper/Layout.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$aname by-ref type of method Zend_Ldap::_splitName() expects string|null, (string|false) given.',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Ldap.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$dname by-ref type of method Zend_Ldap::_splitName() expects string|null, (string|false) given.',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Ldap.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $offset is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Ldap/Converter.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $str of function strtolower expects string, null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Ldap/Dn.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method getRdnString() on array.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Ldap/Node.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $array_arg of function sort contains unresolvable type.',
	'identifier' => 'argument.unresolvableType',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Ldap/Node/Schema/ObjectClass/OpenLdap.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $autoload_function of function spl_autoload_register expects callable(string): void, array{\'Zend_Loader_Autoloader\', \'autoload\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Loader/Autoloader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{$this(Zend_Loader_StandardAutoloader), \'handleError\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Loader/StandardAutoloader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset 0 of array assigned to variable $value is never read.',
	'identifier' => 'array.unusedOffset',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Locale/Data.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Static property Zend_Locale_Data::$_list is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Data.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $temp is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Data.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $base of function bcpow expects numeric-string, 10 given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $number of function number_format expects float, string given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Locale/Math.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "*" between string and string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "+" between string and string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "-" between string and string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "/" between string and string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $base of function pow expects float|int, string given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $number of function ceil expects float, string given.',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $number of function floor expects float, string given.',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $number of function sqrt expects float, string given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Locale/Math/PhpMath.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $headers of static method Zend_Mime_Decode::splitMessage() expects array, null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Mail/Part.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @var above a method has no effect.',
	'identifier' => 'varTag.misplaced',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Mail/Protocol/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Dead catch - Zend_Mail_Protocol_Exception is already caught above.',
	'identifier' => 'catch.alreadyCaught',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Mail/Protocol/Smtp.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "^" between (string|false) and non-empty-string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Mail/Protocol/Smtp/Auth/Crammd5.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset \'end\' of array assigned to variable $messagePos is never read before being overwritten.',
	'identifier' => 'array.offsetOverwritten',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Mail/Storage/Mbox.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Left side of || is always false.',
	'identifier' => 'booleanOr.leftAlwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Mail/Storage/Writable/Maildir.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{$this(Zend_Mail_Transport_Sendmail), \'_handleMailErrors\'} given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Mail/Transport/Sendmail.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Mail_Transport_Smtp::$_connection (Zend_Mail_Protocol_Smtp) does not accept Zend_Mail_Protocol_Abstract.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Mail/Transport/Smtp.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "&" between string and 16 results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Markup/Renderer/RendererAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "&" between string and 4 results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Markup/Renderer/RendererAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "^" between string and 16 results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Markup/Renderer/RendererAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Memory_Manager::$_backend (Zend_Cache_Backend_Interface) does not accept Zend_Cache_Backend.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Memory/Manager.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$headers by-ref type of method Zend_Mime_Decode::splitMessage() expects array, array|false given.',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Mime/Decode.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$headers by-ref type of method Zend_Mime_Decode::splitMessage() expects array, string given.',
	'identifier' => 'parameterByRef.type',
	'count' => 4,
	'path' => __DIR__ . '/library/Zend/Mime/Decode.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation "<" between *NEVER* and 0 results in an error.',
	'identifier' => 'smaller.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Navigation/Page.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation ">" between *NEVER* and 0 results in an error.',
	'identifier' => 'greater.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Navigation/Page.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method getTotalSize() on string.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Oauth/Client.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $query is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Oauth/Client.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_OpenId::createDhKey() has invalid return type OpenSSLAsymmetricKey.',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/OpenId.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$id by-ref type of method Zend_OpenId::normalize() expects string, (string|false) given.',
	'identifier' => 'parameterByRef.type',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/OpenId.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "+" between int<1, max> and string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/OpenId/Consumer.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "^" between string|false and string results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/OpenId/Provider.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Switch condition comparison between *NEVER* and \'null\' is always false.',
	'identifier' => 'switch.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Paginator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Expression "$root->Outlines->touch" on a separate line does not do anything.',
	'identifier' => 'expr.resultUnused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Pdf::$_pageReferences (SplObjectStorage) does not accept array.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Switch condition comparison between 0|0.0|\'\'|\'0\'|array{}|false|null and false is always true.',
	'identifier' => 'switch.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter $box of method Zend_Pdf_Canvas_Abstract::drawLayoutBox() has invalid type Zend_Pdf_Element_LayoutBox.',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Canvas/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter $box of method Zend_Pdf_Canvas_Interface::drawLayoutBox() has invalid type Zend_Pdf_Element_LayoutBox.',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Canvas/Interface.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $subtableIndex might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 12,
	'path' => __DIR__ . '/library/Zend/Pdf/Cmap/SegmentToDelta.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Pdf_Destination_Named::$_nameElement (Zend_Pdf_Element_Name|Zend_Pdf_Element_String) does not accept Zend_Pdf_Element.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Destination/Named.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Pdf_Element_Array::$items (array) does not accept ArrayObject<*NEVER*, Zend_Pdf_Element>.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Element/Array.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $streamDictionary is never read.',
	'identifier' => 'variable.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Element/Object/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $streamValue is never read.',
	'identifier' => 'variable.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Element/Object/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $lastSample[$count2 %% $bytesPerSample] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Pdf/Filter/Compression.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Static method Zend_Pdf_Filter_Compression_Lzw::_getEarlyChangeValue() is unused.',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Filter/Compression/Lzw.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Right side of || is always true.',
	'identifier' => 'booleanOr.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Outline/Loaded.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $refOffset might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Pdf/Resource/Image/Tiff.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $value might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 9,
	'path' => __DIR__ . '/library/Zend/Pdf/Resource/Image/Tiff.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Empty array passed to foreach.',
	'identifier' => 'foreach.emptyArray',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Pdf/StringParser.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $value on float.',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Style.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method toString() on float.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Style.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Pdf_Style::$_lineDashingPhase (float) does not accept Zend_Pdf_Element_Numeric.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Pdf/Style.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $timeout is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Queue/Adapter/Array.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Right side of && is always true.',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Reflection/Docblock/Tag.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $input of function array_splice is passed by reference, so it expects variables only.',
	'identifier' => 'argument.byRef',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Reflection/Function.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{$this(Zend_Rest_Client_Result), \'handleXmlErrors\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Rest/Client/Result.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Right side of && is always true.',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Rest/Route.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unsafe usage of new static().',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Rest/Route.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $controllerName is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Rest/Route.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $exception_handler of function set_exception_handler expects (callable(Throwable): void)|null, array{$this(Zend_Rest_Server), \'fault\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Rest/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $callback of function array_walk expects callable(int|string, int<0, max>): mixed, array{\'Zend_Rest_Server\', \'lowerCase\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Rest/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Search_Lucene::termDocsFilter() should return Zend_Search_Lucene_Index_DocsFilter but returns array.',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #6 $isTokenized of class Zend_Search_Lucene_Field constructor expects bool, int<0, 1> given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Search/Lucene.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $result is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $isCompound might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $node of method Zend_Search_Lucene_Document_Html::_highlightTextNode() expects DOMText, DOMNode given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Document/Html.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $callback of function array_filter expects (callable(string): bool)|null, \'strlen\' given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Document/OpenXml.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Index_SegmentInfo::$_usesSharedDocStore (bool) is never assigned false so the property type can be changed to true.',
	'identifier' => 'property.tooWideBool',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Index/SegmentInfo.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $delFileSize is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Index/SegmentInfo.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #6 $isTokenized of class Zend_Search_Lucene_Field constructor expects bool, int<0, 1> given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Index/SegmentMerger.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Index_SegmentMerger::$_fieldsMap is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Index/SegmentMerger.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $mergePool[] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Index/Writer.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $isCompound might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Index/Writer.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Search_Query::$_currentColorIndex is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Query.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Search_Query::$_weight (Zend_Search_Lucene_Search_Weight) does not accept null.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Query.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach value variable $prevSubquery is never read.',
	'identifier' => 'foreach.unusedValue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Query/Boolean.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach key variable $termId is never read before being overwritten.',
	'identifier' => 'foreach.keyOverwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Query/MultiTerm.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach value variable $prevTerm is never read.',
	'identifier' => 'foreach.unusedValue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Query/MultiTerm.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Search_Query_Phrase::$_weights is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Query/Phrase.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Search_Weight_Boolean::$_reader is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Weight/Boolean.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Search_Lucene_Search_Weight_MultiTerm::$_reader is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Search/Lucene/Search/Weight/MultiTerm.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $base of function bcpow expects numeric-string, 2 given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Serializer/Adapter/PythonPickle.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $base of function bcpow expects numeric-string, 256 given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Serializer/Adapter/PythonPickle.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $left_operand of function bcmul expects numeric-string, int<0, 255> given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Serializer/Adapter/PythonPickle.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $exponent of function bcpow expects numeric-string, int<0, max> given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Serializer/Adapter/PythonPickle.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $exponent of function bcpow expects numeric-string, int<64, max> given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Serializer/Adapter/PythonPickle.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Result of method Zend_Serializer_Adapter_PythonPickle::_write() (void) is used.',
	'identifier' => 'method.void',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Serializer/Adapter/PythonPickle.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $region in empty() always exists and is not falsy.',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/Ec2/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Service_Amazon_Ec2_Response::$_errorCode is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/Ec2/Response.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Service_Amazon_Ec2_Response::$_errorMessage is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/Ec2/Response.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Service_Amazon_Abstract::__construct() invoked with 3 parameters, 0-2 required.',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/S3.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Service_Amazon_SimpleDb_Response::$_errorCode is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/SimpleDb/Response.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Service_Amazon_SimpleDb_Response::$_errorMessage is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/SimpleDb/Response.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Service_Amazon_Abstract::__construct() invoked with 3 parameters, 0-2 required.',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/Sqs.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unreachable statement - code above always terminates.',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Amazon/Sqs.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with null will always evaluate to true.',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $commands on array.',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $description on array.',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $footers on array.',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $headers on array.',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $exception_handler of function set_exception_handler expects (callable(Throwable): void)|null, array{\'Zend_Service…\', \'phpstdex\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $parameters of function call_user_func_array expects array<int, mixed>, array<int|string, mixed> given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $argvValues[$parameter->aliases[0]] is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with array<string, string>|string|false will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Console/Command/ParameterSource/Env.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Foreach value variable $extra is never read.',
	'identifier' => 'foreach.unusedValue',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Service/Flickr.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $validExtras is never read.',
	'identifier' => 'assign.unused',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Service/Flickr.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "-" between string and 1 results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/Flickr/ResultSet.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $image of class Zend_Service_Flickr_Result constructor expects DOMElement, DOMNameSpaceNode|DOMNode|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Flickr/ResultSet.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $ArrayOfString on array.',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/LiveDocx/MailMerge.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Service_Rackspace_Abstract::$httpClient (Zend_Http_Client) in empty() is not falsy.',
	'identifier' => 'empty.property',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Rackspace/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_array() with non-empty-array will always evaluate to true.',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/Rackspace/Servers.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with mixed will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/SqlAzure/Management/Client.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 ...$args of function array_merge expects array, SimpleXMLElement given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/CommandLine/Package.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Negated boolean expression is always true.',
	'identifier' => 'booleanNot.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Credentials/SharedKey.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Unreachable statement - code above always terminates.',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Diagnostics/Manager.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Return type (Zend_Service_WindowsAzure_Storage_DynamicTableEntity) of method Zend_Service_WindowsAzure_Log_Formatter_WindowsAzure::format() should be compatible with return type (string) of method Zend_Log_Formatter_Interface::format()',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Log/Formatter/WindowsAzure.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with mixed will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 9,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Management/Client.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Path in require_once() "Zend/Service/Management/Exception.php" is not a file or it does not exist.',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Management/Client.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot unset property Zend_Service_WindowsAzure_Storage_Batch::$_operations because it might have hooks in a subclass.',
	'identifier' => 'unset.possiblyHookedProperty',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Batch.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with mixed will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with string will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $fileContents is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $xmlRanges is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot unset property Zend_Service_WindowsAzure_Storage_Blob_Stream::$_storageClient because it might have hooks in a subclass.',
	'identifier' => 'unset.possiblyHookedProperty',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $stat[\'ctime\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $stat[\'mode\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $stat[\'mtime\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $stat[\'size\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Blob/Stream.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_null() with string will always evaluate to false.',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Queue.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $headers[\'Content-Length\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Table.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $headers[\'Content-Type\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Table.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $headers[\'If-Match\'] is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Service/WindowsAzure/Storage/Table.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{\'Zend_Session…\', \'handleSessionStartE…\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Session.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{\'Zend_Session…\', \'handleSilentWriteCl…\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Session.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #3 $options of method SoapClient::__soapCall() expects array, null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Client.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method __toString() on stdClass.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{$this(Zend_Soap_Server), \'handlePhpErrors\'} given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $newvalue of function ini_set expects string, bool given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $newvalue of function ini_set expects string, false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Instanceof between mixed and DOMDocumentFragment will always evaluate to false.',
	'identifier' => 'instanceof.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Wsdl.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Instanceof between mixed and DOMElement will always evaluate to false.',
	'identifier' => 'instanceof.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Soap/Wsdl.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $callback of function set_error_handler expects (callable(int, string, string, int, array): bool)|null, array{$this(Zend_Stdlib_CallbackHandler), \'errorHandler\'} given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Stdlib/CallbackHandler.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Stdlib_CallbackHandler::$callback (array|string) does not accept WeakRef.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Stdlib/CallbackHandler.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Right side of || is always false.',
	'identifier' => 'booleanOr.rightAlwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Stdlib/CallbackHandler.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $lastSpace might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Text/Figlet.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $lastColumnWidths might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Text/Table.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Right side of && is always true.',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/TimeSync.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Tool_Framework_Client_Config::__set() with return type void returns mixed but should not return anything.',
	'identifier' => 'return.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Framework/Client/Config.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_Tool_Framework_Metadata_Dynamic::__set() with return type void returns $this(Zend_Tool_Framework_Metadata_Dynamic) but should not return anything.',
	'identifier' => 'return.void',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Tool/Framework/Metadata/Dynamic.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Instanceof between Zend_Tool_Framework_Provider_Signature and Zend_Tool_Framework_Registry_EnabledInterface will always evaluate to true.',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Framework/Provider/Repository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Tool_Framework_Registry::$_loader (Zend_Tool_Framework_Loader_Abstract|null) does not accept Zend_Tool_Framework_Loader_Interface.',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Framework/Registry.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation "==" between *NEVER* and int<1, max> results in an error.',
	'identifier' => 'equal.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Framework/System/Provider/Config.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Binary operation "." between non-falsy-string and Zend_Tool_Project_Context_Interface results in an error.',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Context/Content/Engine/Phtml.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to $stringValues[] is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Context/Zf/ApplicationConfigFile.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot cast $this(Zend_Tool_Project_Profile_Resource_Container) to string.',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Profile/Resource/Container.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $name might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Profile/Resource/SearchConstraints.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $params might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Profile/Resource/SearchConstraints.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'If condition is always false.',
	'identifier' => 'if.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Provider/Form.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'If condition is always false.',
	'identifier' => 'if.alwaysFalse',
	'count' => 3,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Provider/Model.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @var above a method has no effect.',
	'identifier' => 'varTag.misplaced',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Provider/ProjectProvider.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Path in include() "PHPUnit/Runner/Version.php" is not a file or it does not exist.',
	'identifier' => 'include.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Provider/Test.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $libraryFileResource might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Tool/Project/Provider/Test.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $prev is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $temp is assigned value array{} but it already has that value.',
	'identifier' => 'assign.redundant',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Translate_Adapter_Qt::$_cleared is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter/Qt.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Translate_Adapter_Qt::$_source is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter/Qt.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Translate_Adapter_Qt::$_transunit is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter/Qt.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Translate_Adapter_Tbx::$_cleared is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter/Tbx.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Translate_Adapter_Xliff::$_cleared is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter/Xliff.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Zend_Translate_Adapter_XmlTm::$_cleared is never read, only written.',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Translate/Adapter/XmlTm.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation "==" between *NEVER* and -1 results in an error.',
	'identifier' => 'equal.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Validate/Barcode/AdapterAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Comparison operation "==" between int<0, max> and *NEVER* results in an error.',
	'identifier' => 'equal.invalid',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Validate/Barcode/AdapterAbstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot assign new offset to string.',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Validate/File/Exists.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot assign new offset to string.',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Validate/File/NotExists.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $type is never read.',
	'identifier' => 'assign.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Validate/NotEmpty.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_View_Abstract::_setFilterClass() is unused.',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/View/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_View_Abstract::_setHelperClass() is unused.',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/View/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Zend_View_Abstract::_setPath() is unused.',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/View/Abstract.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Value assigned to variable $content is never read before being overwritten.',
	'identifier' => 'assign.overwritten',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/View/Helper/FormButton.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $checked is assigned value false but it already has that value.',
	'identifier' => 'assign.redundant',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/View/Helper/FormCheckbox.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Result of method Zend_View_Helper_HeadMeta::offsetSet() (void) is used.',
	'identifier' => 'method.void',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/View/Helper/HeadMeta.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot unset offset \'File\' on array{Type: \'DUMP\'|\'ERROR\'|\'EXCEPTION\'|\'GROUP_END\'|\'GROUP_START\'|\'INFO\'|\'LOG\'|\'TABLE\'|\'TRACE\'|\'WARN\', Label?: mixed}.',
	'identifier' => 'unset.offset',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Wildfire/Plugin/FirePhp.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot unset offset \'Line\' on array{Type: \'DUMP\'|\'ERROR\'|\'EXCEPTION\'|\'GROUP_END\'|\'GROUP_START\'|\'INFO\'|\'LOG\'|\'TABLE\'|\'TRACE\'|\'WARN\', Label?: mixed}.',
	'identifier' => 'unset.offset',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/Wildfire/Plugin/FirePhp.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Array has 2 duplicate keys with value \'time\' (\'time\', \'time\').',
	'identifier' => 'array.duplicateKey',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Left side of && is always true.',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Server.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Instanceof between Exception and (int|string) results in an error.',
	'identifier' => 'instanceof.invalidExprType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Server/Fault.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to function is_array() with non-empty-array<mixed, mixed> will always evaluate to true.',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Value.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot access property $member on string.',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Value.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Cannot call method children() on string.',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Value.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @param for parameter $type contains unresolvable type.',
	'identifier' => 'parameter.unresolvableType',
	'count' => 1,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Value.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter &$type by-ref type of method Zend_XmlRpc_Value::_extractTypeAndValue() expects string, int|string|null given.',
	'identifier' => 'parameterByRef.type',
	'count' => 2,
	'path' => __DIR__ . '/library/Zend/XmlRpc/Value.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
