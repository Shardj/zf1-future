# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed

* PHP 8.1+ "Passing null to parameter" deprecations for a null value (e.g. an empty form field): Zend_Filter_LocalizedToNormalized::filter(), Zend_Locale_Format::getDate(), getTime(), getDateTime() and checkDateFormat() (a null date is parsed like an empty string), Zend_Locale_Format::convertNumerals() and a null parameter of Zend_Controller_Action_Helper_Url::simple(). The results do not change.

## [1.28.0] - 2026-11-29

### Added

* Zend_Http_UserAgent_Features_Adapter_DeviceDetector: a features adapter for Zend_Http_UserAgent on top of the optional matomo/device-detector package. It replaces the browser and system features of the built-in parser, adds the device type, brand and model, recognises bots, and reads the User-Agent Client Hints of the request (e.g. to tell Windows 11 from Windows 10). The package is not required: after `composer require matomo/device-detector`, Zend_Http_UserAgent uses the adapter for every browser type without a `features` configuration; `'features' => false` keeps the built-in parser (see BREAKING-CHANGES.md).
* Zend_Service_LastFm: a client for the read methods of the Last.fm API 2.0, the successor of the Audioscrobbler 1.0 web services. Any API method can be called by name (`call('user.getTopArtists', ['user' => 'rj'])`) or as a method of the client (`userGetTopArtists(['user' => 'rj'])`); the result is the XML response of the API as a SimpleXMLElement, and an error reported by the API is thrown as a Zend_Service_LastFm_Exception with the Last.fm error code. An API key is required.
* Zend_Mobile_Push_Fcm, Zend_Mobile_Push_Message_Fcm and Zend_Mobile_Push_Response_Fcm: push notifications through the Firebase Cloud Messaging HTTP v1 API (Android, Apple devices, web push). Requests are authorized with an OAuth 2.0 access token that the component obtains with the key of a Google service account (`setServiceAccount()`, needs the openssl extension), or that the application passes in (`setAccessToken()`). A message has one target: a registration token, a Firebase installation id, a topic or a condition.
* Zend_Service_Pinboard: a client for the Pinboard API (v1), the bookmarking service with the API that follows del.icio.us. Bookmarks (`getPosts()`, `getRecentPosts()`, `getAllPosts()`, `getDates()`, `addPost()`, `deletePost()`), tags (`getTags()`, `renameTag()`, `deleteTag()`, `suggestTags()`), notes and account data; any API method can also be called with `call()`, which returns the XML of the response. Authentication with the API token or with user name and password; the other methods return arrays.

### Fixed

* PHP 8.5 deprecations: Zend_Pdf_Filter_Compression passed negative byte differences to chr() when encoding with a PNG predictor (Sub, Up, Average, Paeth), Zend_Pdf_Element_String::unescape() did the same for an octal code above \\377, and Zend_Mail_Storage_Writable_Maildir called readdir() without the directory handle when it recalculated the quota (the handle is closed now as well). The results do not change.
* Zend_Mail_Storage_Maildir no longer passes null to ctype_digit() for a message file name without a size (deprecated since PHP 8.1, reported on every such message when a maildir is opened).
* Zend_Mail_Storage_Maildir numbers the messages of a folder by file name, which starts with the delivery time; they were numbered in the order the file system returned the files, which differs between file systems and can change when a file is added or removed.
* Zend_Mail_Storage_Writable_Maildir skips the empty line at the end of the maildirsize file when it sums up the quota; on PHP 8 every quota check of a maildir with entries in that file failed with a TypeError ("Unsupported operand types").
* Zend_Soap_Client works on PHP 8.5: Zend_Soap_Client_Common::__doRequest() takes the `$uriParserClass` parameter that PHP 8.5 added to SoapClient::__doRequest(), and doRequest() passes it on to SoapClient. The declaration was incompatible, a fatal error on loading the class. See BREAKING-CHANGES.md.
* PHP 8.5: the fetch flags `Zend_Db::FETCH_GROUP`, `FETCH_UNIQUE`, `FETCH_CLASSTYPE` and `FETCH_SERIALIZE` work with the PDO adapters again. Zend_Db mirrors the values the PDO constants had up to PHP 8.4; PHP 8.5 changed them, so e.g. `fetchAll(Zend_Db::FETCH_GROUP | Zend_Db::FETCH_COLUMN)` ended in a ValueError ("must be a bitmask of PDO::FETCH_* constants"). Zend_Db_Statement_Pdo translates the flags to the values of the running PDO in fetch(), fetchAll() and setFetchMode().
* Zend_Db_Statement_Pdo_Oci and Zend_Db_Statement_Pdo_Ibm keep the keys of a fetchAll() result; with `FETCH_GROUP`, `FETCH_UNIQUE` or `PDO::FETCH_KEY_PAIR` the result is indexed by the first column, and both statements renumbered it.
* Zend_Locale::getEnvironment() queries the locale with setlocale(LC_ALL, '0'), the documented string, instead of the integer 0.
* Zend_Tool_Framework_Registry::reset() sets its objects to null instead of unsetting the properties; after a reset every getter ended in __get() and threw "Property name: _loader was not located in this registry".
* Zend_Tool_Project_Provider_Module::createResources() returns to the right parent after a subtree more than one level deep; a directory following such a subtree was created inside the previous top-level directory instead of the module directory.
* Zend_Controller_Action_Helper_ViewRenderer ignores options with an integer key; on PHP 7.4 the key 0 matched the first option name and created a property `$_0`.
* Zend_Search_Lucene_MultiSearcher can be loaded and used: setDefaultSearchField(), getDefaultSearchField(), setResultSetLimit() and getResultSetLimit() are static, as Zend_Search_Lucene_Interface declares them (loading the class was a fatal error). termFreqs() and termPositions() return their data by document id (termPositions() returned an empty array, termFreqs() renumbered the keys), and terms() no longer fails on comparing term objects.
* Zend_Oauth_Token_Access::getHttpClient() with `$excludeCustomParamsFromHeader = false` puts the request parameters into the Authorization header: the argument was passed to Zend_Oauth_Client, whose constructor did not take it. Zend_Oauth_Client has the constructor parameter now and Zend_Oauth_Token_Access::toHeader() a fifth optional parameter `$excludeCustomParams`. See BREAKING-CHANGES.md.
* Zend_Locale_Data::clearCache() takes the tag that Zend_Currency::clearCache($tag) passes to it and clears the entries with that tag; the tag was ignored and the locale data was cleared instead. See BREAKING-CHANGES.md.
* Zend_View_Helper_HeadMeta triggers an E_USER_NOTICE for a meta element without content with an HTML5 doctype, unless it is `<meta charset>`; the element is still rendered.
* Zend_File_Transfer_Adapter_Abstract::getOptions() returns an empty array when there are no files, instead of null and an "Undefined variable $options" warning.
* Zend_Http_UserAgent_AbstractDevice::extractFromUserAgent() recognises the current browsers: Chrome and Edge from version 21 on were reported with a version between 0.8 and 2.0 (their version was taken for a WebKit build of Safari before 2.2), Edge, Opera and Samsung Internet were reported as Chrome, Chrome and Firefox on iOS and Chrome on Android as Safari, and Safari 26 got the version 0.8. The system is found wherever it stands in the User-Agent (it was missing or wrong for Windows 10/11, Android, macOS and Linux), `device_os_name` is set for Android, iOS, Mac OS X, Linux and Chrome OS as well, with `device_os_version` where the browser sends one, and Windows 8, 8.1 and 10 have their names.
* Zend_Db_Adapter_Sqlsrv, Zend_Db_Adapter_Pdo_Mssql and Zend_Db_Adapter_Pdo_Sqlsrv build `limit($count, $offset)` with `OFFSET ... ROWS FETCH NEXT ... ROWS ONLY` (SQL Server 2012 and later, see BREAKING-CHANGES.md). The last page no longer repeats rows of the page before it (Pdo_Mssql, Pdo_Sqlsrv), an ORDER BY with an expression or with several columns is used as written, the rows have no `ZEND_DB_ROWNUM` column, the selected columns need unique names only when the query has no ORDER BY, and `Zend_Db_Select::limit(null, $offset)` returns all rows from the offset on with Pdo_Mssql and Pdo_Sqlsrv too. Zend_Db_Adapter_Pdo_Sqlsrv keeps DISTINCT in front of TOP.
* Zend_Filter_Compress_Rar is no longer deprecated: the rar extension is available for PHP 8 again (4.2.0 and later), so the filter does not trigger the E_USER_DEPRECATED notice any more and its tests are back.
* Zend_Cache_Backend_Sqlite works again and is no longer deprecated: it stores the cache in an SQLite 3 database through pdo_sqlite instead of the SQLite 2 extension of PHP 5 (see BREAKING-CHANGES.md). Cache ids and tags are quoted, so a tag with an apostrophe no longer breaks the query, binary content is stored as it is, and getMetadatas() returns false for an unknown id.
* Zend_Http_UserAgent_Mobile::getMarkupLanguage() returns `wml`, `chtml` or `xhtml` for the preferred markup of the device; the cases of its switch had no `break`, so it always returned an empty string and the `markup` feature of a mobile device was empty.
* Zend_Service_WindowsAzure_CommandLine_PackageScaffolder_PackageScaffolderAbstract::createDirectory() creates and resets directories with the mode 0775; the mode was given as the string '0775', which PHP reads as decimal 775 (octal 1407).
* Zend_Tool_Framework_System_Provider_Manifest no longer passes null as the numeric prefix to http_build_query(), which is deprecated since PHP 8.1.
* Zend_Feed_Entry_Atom::delete() sets the X-HTTP-Method-Override header with Zend_Http_Client::setHeaders() (it called setHeader(), which does not exist, and failed with a fatal error when the method override was on), and save() puts the body of the response into the message of the "No root <feed> element found" exception (it read a property the client does not have).
* Zend_View_Helper_Navigation_Sitemap::setServerUrl() throws the Zend_Uri_Exception for an invalid URL; it called setView() on it first, which the exception does not have, and failed with a fatal error.
* Zend_CodeGenerator_Php_Docblock_Tag_License::fromReflection() reads the URL and the name of the license from the text of the tag; it called getUrl(), which the reflection tag does not have, and failed with a fatal error.
* Zend_Pdf_Outline_Created::setTarget() accepts the name of a destination again: a string is turned into a named destination with Zend_Pdf_Destination_Named::create() (the constructor was given the string and failed with a TypeError).
* Zend_Ldap_Collection_Iterator_Default throws the Zend_Ldap_Exception when sorting the result set fails; it passed itself to the exception in place of the connection and failed with a TypeError.
* Zend_Controller_Response_Cli::__toString() returns the body as a string; without a rendered exception it returned the array of body segments, which is a fatal error in a string conversion.
* Zend_XmlRpc_Request_Stdin stores a Zend_XmlRpc_Fault (code 630) when standard input cannot be opened, like the HTTP request does; it stored a Zend_XmlRpc_Server_Exception, which the server cannot send as a fault.
* Zend_Tool_Project_Provider_View::create() prints where the view script is (or would be) created; the text was passed to getResponse(), which takes no argument, and was lost.
* Zend_Filter_Compress_Bz2::setBlocksize() accepts 1 to 9, the range of bzip2. A block size of 0 was accepted and then failed in bzcompress(): with "Error during compression" before PHP 8.5 and with a ValueError since PHP 8.5.

### Removed

* Deprecated components for technologies and services that no longer exist and have no successor are removed (see BREAKING-CHANGES.md): Zend_Amf with Zend_Serializer_Adapter_Amf0 and Zend_Serializer_Adapter_Amf3, Zend_Service_Yahoo, Zend_Cache_Backend_Xcache, Zend_Cache_Backend_ZendPlatform, Zend_Serializer_Adapter_Wddx, Zend_Queue_Adapter_Memcacheq, Zend_Queue_Adapter_PlatformJobQueue with Zend_Queue_Message_PlatformJob, and Zend_Http_UserAgent_Features_Adapter_TeraWurfl.
* Zend_Service_ReCaptcha (with Zend_Service_ReCaptcha_MailHide), Zend_Captcha_ReCaptcha and Zend_Form_Decorator_Captcha_ReCaptcha are removed: reCAPTCHA v1 was shut down in 2018, Zend_Captcha_SiteVerify and Zend_Service_SiteVerify replace them.
* Zend_Service_Audioscrobbler is removed: the Audioscrobbler 1.0 web services it called no longer exist. Zend_Service_LastFm replaces it (see BREAKING-CHANGES.md).
* Zend_Mobile_Push_Gcm, Zend_Mobile_Push_Message_Gcm and Zend_Mobile_Push_Response_Gcm: Google shut the Google Cloud Messaging service down. Replaced by Zend_Mobile_Push_Fcm (see BREAKING-CHANGES.md).
* Zend_Service_Delicious is removed: the del.icio.us API was shut down in 2017. Zend_Service_Pinboard replaces it (see BREAKING-CHANGES.md).

## [1.27.2] - 2026-11-28

### Security

* Zend_Db_Select::order() and group() no longer embed a string that looks like an SQL function call (`'RAND()'`, `'ABS(price) DESC'`, `'IF(a > 5,1,0)'`) in the query as an SQL expression. The conversion allowed SQL injection in applications that pass user input, e.g. a sort column, to these methods, also through the `$order` argument of Zend_Db_Table_Abstract::fetchAll() / fetchRow(). Such a string throws Zend_Db_Select_Exception; an expression has to be passed as Zend_Db_Expr. Zend_Db_Select::setStringExpressionsAllowed(true) restores the conversion for applications that pass no user input to these methods (see BREAKING-CHANGES.md). Reported and patched by Brian Morton.

### Changed

* Zend_Cache_Core::$_lastId is protected, as the other properties of the class, so a frontend extending Zend_Cache_Core can set the id that save() without an id uses (#684). It holds the id with the cache_id_prefix, as returned by _id().

### Fixed

* Zend_Session_SaveHandler_SessionHandlerInterfaceAdapter implements create_sid() and validateId(). On PHP 8.6, declaring the adapter raised a warning ("Class Zend_Session_SaveHandler_SessionHandlerInterfaceAdapter implementing SessionHandlerInterface is missing the create_sid() method which will be required in PHP 9.0", and the same for validateId()), and session_set_save_handler() two deprecation notices, on every request that set a save handler. With display_errors on, the warning was sent before the session started and Zend_Session::setSaveHandler() threw "Unable to set session handler". With session.use_strict_mode on (the default of PHP 8.6), an unknown session id is now replaced instead of adopted, and session_regenerate_id() and session_create_id() check their new ids against the save handler; before, strict mode had no effect with a Zend_Session save handler on any PHP version. A save handler that has validateId() or create_sid() itself is asked; for any other save handler a session counts as known when read() returns data for it.
* Zend_Session_SaveHandler_DbTable has validateId(): a session is known when its row is stored and has not expired, also when it holds no data yet.

## [1.27.1] - 2026-11-12

### Deprecated

* Components for services and formats that no longer exist are deprecated and will be removed in a future version. They trigger an E_USER_DEPRECATED notice when instantiated, their tests are removed and they are no longer covered by the static analysis:
  * Zend_Amf (notice in Zend_Amf_Server) with Zend_Serializer_Adapter_Amf0 and Zend_Serializer_Adapter_Amf3: AMF is the data format of Adobe Flash Player, which reached its end of life on 2020-12-31.
  * Zend_Gdata (notice in Zend_Gdata_App and the classes extending it): Google shut down the Google Data APIs it implements and the ClientLogin and AuthSub authentication.
  * Zend_Cloud (notice in the service adapters): the Simple Cloud API is not developed any further; use the SDK of the cloud provider.
  * Zend_Service_ReCaptcha, Zend_Service_ReCaptcha_MailHide, Zend_Captcha_ReCaptcha and Zend_Form_Decorator_Captcha_ReCaptcha: reCAPTCHA v1 was shut down on 2018-03-31; Zend_Captcha_SiteVerify and Zend_Service_SiteVerify replace them.
  * Zend_Service_Amazon and Zend_Service_Amazon_Query with their result classes: the Product Advertising API 4.0 was shut down in 2020. Zend_Service_Amazon_Ec2, Zend_Service_Amazon_S3, Zend_Service_Amazon_Sqs and Zend_Service_Amazon_SimpleDb are not affected.
  * Zend_Service_Delicious (the API was shut down on 2017-06-15), Zend_Service_Yahoo (the Yahoo! Search web services were shut down) and Zend_Service_Audioscrobbler (the Audioscrobbler 1.0 web services were shut down in favour of the Last.fm API 2.0).

### Fixed

* Zend_OpenId_Consumer_Storage_File and Zend_OpenId_Provider_Storage_File throw Zend_OpenId_Exception ("Cannot create a lock file in the directory") when a lock file cannot be created in an existing storage directory; the result of fopen() was compared with null, so the constructor emitted a warning and failed with a TypeError of fclose() (PHP 8) instead.
* Zend_Http_Cookie::matchCookieDomain() and the validator and filter lookup of Zend_File_Transfer_Adapter_Abstract (hasValidator(), getValidator(), removeValidator(), hasFilter(), getFilter(), removeFilter()) escape a slash in the cookie domain or name; a value with a slash ended in a preg_match() warning ("Unknown modifier") instead of no match.
* Zend_Text_MultiByte::wordWrap() throws Zend_Text_Exception ("Break string cannot be empty") for an empty break string; the check never matched and the method did not return.
* Zend_Soap_Client_Local works with a server that returns its response (Zend_Soap_Server::setReturnResponse(true)); the request failed with "Call to a member function getResponse() on null".
* Zend_Search_Lucene_Proxy::getSegmentFileName() returns the segments file name; it returned null.
* Zend_Validate_EmailAddress: the reserved address check of the deep MX validation compares the address with the reserved networks; every address with the first octet 0, 10, 100, 127, 169, 172, 192 or 198 counted as reserved, so hosts on public addresses such as 172.217.0.1 or 192.30.252.1 were rejected.
* Zend_Pdf_StringParser::skipComment() stops at the end of the line; it skipped the rest of the data.
* Zend_Search_Lucene_Search_QueryParserContext throws Zend_Search_Lucene_Exception for an unknown boolean operator; it tried to throw a Zend_Search_Lucene index object.
* Zend_Tool_DatabaseSchemaProvider throws Zend_Db_Schema_Exception ("Database was not initialized") when no database is configured; the check referred to an interface that does not exist and never matched.
* Zend_Filter_Compress_Zip throws Zend_Filter_Exception when a file of a compressed directory cannot be added to the archive; the result of ZipArchive::addFile() was not checked, so the archive was written without the file.
* Zend_Feed_Builder_Header::setCloud() loads Zend_Uri_Http before it uses it; without an autoloader it failed with "Class Zend_Uri_Http not found".
* Zend_Pdf_Outline_Loaded::getColor() returns the colour of an outline loaded from a document; it threw Zend_Pdf_Exception ("Argument must be numeric"). Zend_Pdf_Outline_Loaded::setColor() and Zend_Pdf_Outline_Created::setColor() accept null to reset the colour to the default, as documented; null ended in a TypeError.
* Zend_Form::addSubForms() keeps the array key as the name of a sub form given alone in an array (`['page1' => [$subForm]]` or `['page1' => [$options]]`); the sub form was registered under an empty name.
* Zend_Search_Lucene::termDocsFilter() returns an empty array for an index without segments; it ended in a TypeError (count() of an undefined variable) on PHP 8. Zend_Reflection_File::findRealpathInIncludePath() returns false for an empty include path instead of raising an "Undefined variable" warning.
* Zend_Date::setMonth(), addMonth(), subMonth() and compareMonth() accept the month as an array (`['month' => 3]`), as documented; it ended in "parameter $date must be set, null is not allowed".
* Zend_TimeSync::getDate() throws Zend_TimeSync_Exception when no time server is configured; it ended in the PHP error "Can only throw objects".
* Library files load without an autoloader in any order: 31 files that could not be loaded on their own (a missing require of the parent class or interface, or a circular require in Zend_Feed_Reader, Zend_Feed_Writer and Zend_EventManager) load now, and about 260 uses of classes that the file did not require got a require_once (in front of the statement, or at the top of the file where the class is used throughout and the require cannot close a cycle).

## [1.27.0] - 2026-11-09

PHP 8.4 is officially supported with this release (PHP 7.4 – 8.4). PHP 8.5 is part of the regular test matrix but may still show deprecation notices; PHP 8.6 is tested as experimental.

### Changed

* Supported PHP versions: 7.4 – 8.4 (PHP 8.4 officially supported, the test suite runs with deprecations converted to exceptions on every PHP version); PHP 8.5 tested in CI, PHP 8.6 experimental (#446). Known issues on PHP 8.4 and 8.5 are listed in README.md.
* Methods that returned null on some paths return what their docblock and their parent method declare (Zend_Console_Getopt::parse(), ContextSwitch::addActionContext()/setActionContext(), Zend_Tool_Project contexts, Zend_Dojo_Form::loadDefaultDecorators(), Zend_Measure_Number::setType(), Zend_Db_Profiler_Firebug::queryEnd(), Zend_Search_Lucene_Storage_File_Memory::seek()). See BREAKING-CHANGES.md.

### Deprecated

* Zend_Service_Ebay is deprecated and will be removed in a future version: the eBay Finding API, the only API it supports, was decommissioned on 2025-02-05 (the Browse API replaces it). Zend_Service_Ebay_Finding triggers an E_USER_DEPRECATED notice when instantiated; its tests are removed.

### Fixed

* Zend_Serializer_Adapter_Igbinary throws Zend_Serializer_Exception with the warning of igbinary as its message instead of emitting the warning first; the message came from error_get_last(), which is empty when an error handler of the application takes the warning, or holds an earlier, unrelated error.
* Components that set their own error handler restore the previous one also when an exception or an Error is thrown in between; the handler stayed active and silently took every later PHP error of the application: Zend_Config_Xml (missing or invalid file, XML with an ENTITY declaration), Zend_Config_Ini, Zend_Config_Json and Zend_Config_Yaml (e.g. a ValueError for an invalid file name), Zend_Xml_Security::scan() (ValueError of DOMDocument::loadXML() for an empty string), Zend_Rest_Client_Result and Zend_Service_Audioscrobbler (response rejected by Zend_Xml_Security), Zend_Session::start() (an exception of the save handler), Zend_Stdlib_CallbackHandler (an exception of an autoloader), Zend_Mail_Transport_Sendmail, Zend_Validate_File_MimeType and Zend_Soap_Server::handle(), which also restores display_errors and closes its output buffer when the SoapServer cannot be created.
* Zend_Xml_Security::scan(), Zend_Dom_Query::queryXpath() and Zend_Feed_Reader::findFeedLinks() restore the libxml settings (internal errors, entity loader) also when they throw, e.g. Zend_Xml_Exception for an ENTITY declaration; Zend_Dom_Query restores the previous libxml_use_internal_errors() setting instead of switching it off.
* No more deprecations of PHP 8.1 and 8.4 that the test suite triggered: Zend_Db_Adapter quote(null) returns '' as before without passing null to addcslashes(), str_replace() or the escape functions of the extensions (Abstract, Mysqli, Db2, Oracle, Sqlsrv, Pdo_Sqlite, Pdo_Mssql, Pdo_Oci); Zend_Service_Amazon_SimpleDb_Page without a token, Zend_Service_Twitter::statusesUpdate() without a reply id and Zend_Wildfire_Channel_HttpHeaders::isReady() without a User-Agent header (e.g. Zend_Controller_Request_HttpTestCase) no longer pass null to string functions; Zend_Soap_Server with SOAP_FUNCTIONS_ALL registers the defined functions by name instead of passing the int to SoapServer::addFunction(), which PHP 8.4 deprecates; Zend_Locale_Math_PhpMath::Pow() throws its "power overflow" exception for zero to a negative power before calling pow(), which PHP 8.4 deprecates for this case.
* Zend_Service_Twitter::searchTweets() accepts the geocode option again; the format check rejected every value.
* Code paths that used an undefined variable:
  * Zend_Pdf_Annotation_Link::setDestination() sets the destination; it failed for every target (an exception for a named destination given as string, an Error for a Zend_Pdf_Target).
  * Zend_Pdf_Resource_GraphicsState wraps the graphics state object passed to the constructor instead of creating an empty stream object.
  * Zend_Search_Lucene_Index_SegmentInfo::openCompoundFile('.fdt') returns the stored fields of a segment whose documents are in a shared compound doc store (.cfx) instead of null.
  * Zend_Crypt_Math_BigInteger_Bcmath::hexToDecimal() and Zend_Crypt_Math_BigInteger_Gmp::hexToDecimal() convert the hexadecimal number; they returned '0' for every value.
  * Zend_Mail_Protocol_Imap::fetch() returns null for a message without the requested item instead of the value of the previous message.
  * Zend_Queue::setAdapter() throws Zend_Queue_Exception for an adapter that does not implement Zend_Queue_Adapter_AdapterInterface instead of a TypeError of get_class().
  * Zend_Tool_Framework_Client_Console_HelpSystem shows the help when no action matches instead of a TypeError of array_search().
  * Zend_Cloud_QueueService_Adapter_WindowsAzure passes the http_adapter option to the storage client; it passed null.
  * Zend_Service_WindowsAzure_CommandLine_Deployment::createFromStorageCommand() creates the management client; it failed with an Error.
  * Zend_Service_LiveDocx_MailMerge::setFieldValues() accepts an empty array.
  * No more "Undefined variable" warnings in Zend_Acl, Zend_Cloud_Infrastructure_Adapter_Rackspace::monitorInstance(), Zend_Cloud_StorageService_Adapter_Rackspace, Zend_Cloud_StorageService_Adapter_WindowsAzure::deleteMetadata(), Zend_Db_Adapter_Db2::getQuoteIdentifierSymbol(), Zend_Db_Adapter_Mysqli::describeTable(), Zend_Dojo_View_Helper_Dijit, Zend_File_Transfer_Adapter_Http::getProgress(), Zend_Mail_Storage_Writable_Maildir, Zend_Pdf_Canvas_Abstract::clipPolygon() and drawPolygon() with no points, Zend_Service_SqlAzure_Management_Client::createServer(), Zend_Service_WindowsAzure_Storage_DynamicTableEntity::getAzurePropertyType() and the Zend_Tool_Project form and project providers; the variables have the value they had before (null or an empty array where it is iterated).
  * Zend_Http_Response_Stream::readStream() reads the remainder of the stream without the check for a content-length header that was never set; the behaviour does not change.

## [1.26.1] - 2026-11-07

PHP support is unchanged: PHP 7.4 – 8.3 officially, PHP 8.4 and 8.5 in the regular test matrix, PHP 8.6 experimental.

### Added

* Zend_Db_Statement_Mysqli::getColumnMeta() returns the metadata of a result set column in the format of pdo_mysql (native_type, flags, table, name, len, precision, pdo_type), or false when there is no such column; Zend_Db_Statement_Pdo had the method already, the Mysqli statement had none.
* Zend_Db_Statement_Oracle::getColumnMeta() and Zend_Db_Statement_Db2::getColumnMeta() return the metadata of a result set column in the format of pdo_oci and pdo_ibm as far as oci8 and ibm_db2 report it (native_type, name, len, precision, scale, pdo_type), or false when there is no such column; neither extension reports the table and the flags of a column, and the native_type of ibm_db2 is the kind of values it fetches (int, real, string, ...) instead of the SQL type.

### Deprecated

* Adapters and backends for technologies that are no longer available on supported PHP versions are deprecated and will be removed in a future version; they trigger an E_USER_DEPRECATED notice when instantiated: Zend_Queue_Adapter_Memcacheq (MemcacheQ, unmaintained since 2009), Zend_Filter_Encrypt_Mcrypt (ext/mcrypt removed in PHP 7.2, use Zend_Filter_Encrypt_Openssl), Zend_Filter_Compress_Rar (no rar extension for current PHP), Zend_Cache_Backend_Sqlite (needs the SQLite 2 extension of PHP 5), Zend_Cache_Backend_Xcache, Zend_Cache_Backend_ZendPlatform, Zend_Cache_Backend_ZendServer_Disk / _ShMem, Zend_Cache_Backend_WinCache, Zend_Serializer_Adapter_Wddx (ext/wddx removed in PHP 7.4), Zend_Http_UserAgent_Features_Adapter_TeraWurfl and _DeviceAtlas, Zend_Queue_Adapter_PlatformJobQueue with Zend_Queue_Message_PlatformJob (Zend Platform is discontinued). Their tests, which could not run on any supported PHP, are removed.

### Fixed

* Zend_Filter_Encrypt_Openssl works with OpenSSL 3: the content is sealed with the cipher of the new `cipher` option (default `aes-256-cbc`, IV in front of the sealed content) instead of RC4, which OpenSSL 3 no longer provides; `'cipher' => 'rc4'` reads content of earlier versions where RC4 is available. The `compression` option no longer ends up in the key list. Zend_Filter_Encrypt / Zend_Filter_Decrypt default to the Openssl adapter instead of the deprecated Mcrypt one. See BREAKING-CHANGES.md.
* Zend_OpenId_Consumer_Storage_File::purgeNonces() with a date string purges the nonces older than that date; it used the current time instead (the `time($date)` of PHP 5 ignored the argument, PHP 8 rejects it), so every nonce was purged. A string that is not a date purges nothing.
* Zend_Crypt_Math::rand() returns a random number of the given range from random_bytes(); on systems with /dev/urandom it returned raw bytes instead of a number, which bcmath took as 0 (PHP 7) or rejected with a ValueError (PHP 8). Zend_Crypt_DiffieHellman generates its private key through it when ext/openssl is not used.
* Zend_TimeSync_Ntp sends the fraction of the second in the originate timestamp of its request; it applied bitwise operators to the string microtime() returns, which is "A non-numeric value encountered" since PHP 7.1 and always sent 0.
* Zend_Validate_EmailAddress looks up the MX records of an IDN domain by its IDNA 2008 (UTS #46, nontransitional) ASCII form, like Zend_Validate_Hostname and Zend_Mail_Protocol_Smtp; the ASCII form depended on the ICU version, so faß.de was checked as fass.de before ICU 76 and as xn--fa-hia.de since. A domain that cannot be converted is looked up as given instead of as false.
* Zend_Db_Adapter_Db2 connects with current ibm_db2 versions: the autocommit option is passed as a value instead of a reference, which ibm_db2 rejected ("AUTOCOMMIT connection attribute value must be one of DB2_AUTOCOMMIT_ON or DB2_AUTOCOMMIT_OFF"), and an empty user name and password instead of null with a connection string. describeTable() of Zend_Db_Adapter_Db2 and Zend_Db_Adapter_Pdo_Ibm works on Db2 11.5, where the DEFAULT column of SYSCAT.COLUMNS is a CLOB that SELECT DISTINCT does not accept. Zend_Db_Adapter_Pdo_Ibm loads a custom statement class like the other PDO adapters, and listTables() returns only the tables of the configured schema on Db2, like Zend_Db_Adapter_Db2. Zend_Db_Adapter_Db2::listTables() passes an empty qualifier to db2_tables() instead of null, which ibm_db2 reports as deprecated.
* Zend_Db_Adapter_Oracle with the lob_as_string option returns LOB columns as strings on PHP 8 again; the statement checked for the class OCI-Lob, which oci8 3 for PHP 8 names OCILob, so fetchOne() and fetchColumn() returned the LOB object. Zend_Db_Statement_Pdo::fetch() passes the default cursor orientation and offset to PDO when they are null, as Zend_Db_Statement_Pdo_Oci and callers of Zend_Db_Statement_Interface pass them; PHP 8.1+ reported "Passing null to parameter" deprecations.
* SQL Server: Zend_Db_Statement_Sqlsrv::execute() returns true on success (it returned false; a failure throws an exception), errorCode() and errorInfo() report the error of a failed execution instead of false, and fetch() / fetchRow() and fetchColumn() / fetchOne() of a query with limit() and an offset no longer return the row number column ZEND_DB_ROWNUM, as fetchAll() did already. Zend_Db_Adapter_Pdo_Mssql::limit() with an offset but without ORDER BY skips the offset rows; it returned the first rows. See README.md for the remaining known issue.
* Zend_Measure_Number converts a Roman number (setType(), convertTo()) on PHP 8; the sum started as an empty string, which PHP 8 rejects with "Unsupported operand types: string + int" (PHP 7 warned "A non-numeric value encountered").
* Zend_Oauth_Token reads a response without a body as no parameters on PHP 8, where the null it got threw a TypeError in count(); a parameter value with "=" is kept whole, and a parameter without "=" no longer warns about an undefined array key.
* Zend_Ldap_Converter::hex32ToAsc() converts the hex digits of an escaped character without its backslash, which PHP 7.4+ reported as "Invalid characters passed for attempted conversion".
* Zend_TimeSync_Ntp throws Zend_TimeSync_Exception when the server does not answer, so the next server is tried; on PHP 7.4+ it read the missing answer as an array and failed with "Trying to access array offset on false".
* Zend_Wildfire_Plugin_FirePhp logs the value of non-public static properties on PHP 8.1+ instead of "** Need PHP 5.3 to get value **", applies the object filter of setObjectFilter() to undeclared members (it read an unset public property), and encodes an object with integer member keys (e.g. ArrayObject) without "Trying to access array offset on int".
* Zend_XmlRpc_Value reads the Apache extension `<ex:nil/>` as nil again; since the PHP 8.1 change of its type detection, a value without unnamespaced children was read as a string.
* Zend_OpenId_Extension_Sreg::getTrustData() and checkTrustData() name their data by the class without calling get_class() without an argument, which PHP 8.3 reports as deprecated.
* No more deprecations of PHP 8.3 and 8.4 in Zend_Ldap, Zend_Soap_Server, Zend_Service_WindowsAzure_SessionHandler, Zend_Text_Table and Zend_View_Helper_Navigation: Zend_Ldap::connect() passes an LDAP URI to ldap_connect() instead of a host and a port; Zend_Soap_Server compares with the value of SOAP_FUNCTIONS_ALL instead of the constant; the Azure session handler registers itself as a SessionHandlerInterface instead of six callbacks; Zend_Text_Table::__toString() and the __toString() of the navigation helpers throw the exception of the rendering instead of triggering E_USER_ERROR with its message. See BREAKING-CHANGES.md.
* Zend_Date::getSunrise(), getSunset() and getSunInfo() return the civil, nautical and astronomical twilight for the horizons `civil`, `nautic` and `astronomic`; on PHP 8.1+ they returned the sunrise and sunset for every horizon, before PHP 8.1 date_sunrise()/date_sunset() got the sine of the horizon as the zenith in degrees. The times come from date_sun_info() on every PHP version, without the date_sunrise()/date_sunset() that PHP 8.1 deprecated. See BREAKING-CHANGES.md.
* Zend_Db_Statement_Sqlsrv and Zend_Db_Statement_Db2 execute a statement with the values of bindParam() and bindValue() when execute() gets no parameters; Sqlsrv ignored them and Db2 bound a variable named `variable` that did not exist where the statement was executed, so both executed the statement without its values. Db2 output parameters return their values to the bound variables.
* Zend_Db_Adapter_Oracle folds the column names of query results by the CASE_FOLDING option (Zend_Db::CASE_LOWER, Zend_Db::CASE_UPPER) like the other adapters; the oci8 statement returned the names as Oracle reports them, mostly in upper case, whatever the option.
* Zend_Db_Statement_Oracle::fetchAll() returns the rows with numeric and named keys in the Zend_Db::FETCH_BOTH mode, also when it is the fetch mode of the statement or adapter; it threw an exception, as oci_fetch_all() has no such mode.
* describeTable() of Zend_Db_Adapter_Sqlsrv, Zend_Db_Adapter_Pdo_Mssql and Zend_Db_Adapter_Pdo_Sqlsrv reports the schema of the table in SCHEMA_NAME instead of null, and Zend_Db_Adapter_Sqlsrv describes the table of the given schema, like the PDO adapters; it ignored the schema and described the table of the same name visible to the user.
* Zend_Queue_Stomp_Client_Connection::read() no longer passes an empty read of the non-blocking socket to ord(), which PHP 8.5 reports as deprecated.
* Zend_Validate_Date: validating by locale without a format no longer triggers "Passing null to parameter" deprecations (PHP 8.1+) for an invalid date; the format check handled the null format with strpos()/strtoupper().
* Zend_Test_PHPUnit_ControllerTestCase: assertNotQueryContentContains() / assertNotXpathContentContains() compare a numeric needle as text; before PHP 8 strstr() took an int as a character code, so assertNotQueryContentContains('.price', 42) passed whatever the content was (the sister assertQueryContentContains() already cast the needle).
* Zend_Reflection_Parameter: getType() returns the declared type (ReflectionType) as its signature promises; it returned the @param type of the docblock as a string, which has been a TypeError since the PHP 8 signature. The docblock type is available through the new getDocblockType(). getClass() on PHP 8 reflected the ReflectionNamedType class instead of the parameter's class, returns null for scalar types and resolves self/parent. Zend_CodeGenerator_Php_Parameter::fromReflection() sets the type only when one is declared.
* Zend_Form_Decorator_Description no longer translates the description of a Zend_Form_Element a second time; Zend_Form_Element::getDescription() translates since 1.21 and the decorator translated the result again, so a translation whose target is itself a message key was rendered one step too far (ZF-8694). Form and display group descriptions are still translated by the decorator.
* Zend_XmlRpc_Value_DateTime throws Zend_XmlRpc_Value_Exception ("Cannot convert given value … to a timestamp") for a string DateTime cannot parse, with the DateTime exception as previous; the plain DateTime exception (DateMalformedStringException on PHP 8.3+) escaped before, because the `=== false` check dates from PHP 5.2.
* PHP 8.6: the constructors of Zend_Db_Adapter_Pdo_Sqlite and Zend_Server_Reflection_Node no longer return a value ("Returning a value from a constructor is deprecated"); the deprecation printed at load time made the experimental PHP 8.6 test job abort.
* PHP 8.6: Zend_Filter_Compress adapters (Bz2, Gz, Rar, Tar, Zip) no longer pass binary content to file_exists(), which throws a ValueError for a null byte since PHP 8.6; the previous null-byte check in Bz2 and Gz looked for the literal text `/\0/` and never matched.
* PHP 8.6 deprecations removed: `is_integer()` → `is_int()`, `spl_object_hash()` → `spl_object_id()` for internal object maps (Zend_Pdf, Zend_Amf), `SORT_LOCALE_STRING` → `SORT_STRING` for LDAP attribute names, `Zend_Service_LiveDocx::__destruct()` no longer returns a value. `Zend_Navigation_Page::hashCode()` still returns a string (now the object id); the value is only unique while the object exists, as before.
* Zend_Oauth_Http_Utility::urlEncode() encodes null as an empty string without passing it to rawurlencode(), which PHP 8.1+ reports as deprecated; signing without a token secret, e.g. for a request token, called it with null. parseQueryString() keeps a parameter value with "=" whole and reads a parameter without "=" as an empty value instead of warning about an undefined array key, like Zend_Oauth_Token.

## [1.26.0] - 2026-11-04

PHP 8.3 is officially supported with this release (PHP 7.4 – 8.3). PHP 8.4 and 8.5 are part of the regular test matrix but may still show deprecation notices; PHP 8.6 is tested as experimental.

### Changed

* Supported PHP versions: 7.4 – 8.3 (PHP 8.3 officially supported, the `str_decrement()` polyfill of #512 is gone since 1.25.3); PHP 8.4 and 8.5 tested in CI, PHP 8.6 experimental (#450).

* Zend_Db_Select renders a union part that has its own ORDER BY or LIMIT in parentheses, so the clauses apply to that part and not to the whole union (#505).
  BC note: code that relied on the ORDER BY or LIMIT of the last part sorting or limiting the whole union has to call order() / limit() on the union select itself.

* Locale data updated from CLDR 25 (2014) to CLDR 48.2, Zend_Locale_Data reads the current LDML structure (inherited aliases, alternative variants, numbering systems, default number formats) (#554).
  BC note: localized output follows current CLDR data and can differ from previous versions, see BREAKING-CHANGES.md.

### Added

* Zend_Mail: XOAUTH2 (OAuth 2.0 access token) authentication for Gmail and Microsoft 365 – `Zend_Mail_Protocol_Smtp_Auth_Xoauth2` (`'auth' => 'xoauth2'` with `username` and `accessToken` in Zend_Mail_Transport_Smtp), `Zend_Mail_Protocol_Imap::authenticateXoauth2()`, `Zend_Mail_Protocol_Pop3::authenticateXoauth2()` and the `accessToken` parameter of Zend_Mail_Storage_Imap / Zend_Mail_Storage_Pop3 (#234).
* Zend_Captcha_SiteVerify and Zend_Service_SiteVerify: captcha adapter and verification client for Google reCAPTCHA v2/v3, Cloudflare Turnstile and hCaptcha (the "siteverify" API), with provider presets, optional score / action / hostname checks and overridable endpoints for compatible services. Zend_Captcha_ReCaptcha and Zend_Service_ReCaptcha (reCAPTCHA v1, shut down in 2018) are deprecated (#343).
* Zend_Serializer_Adapter_PhpSerialize: `unserialize_class_whitelist` option (`false` = no restriction, the default; an array of class names, or `[]` / `true` for no classes at all), passed to `unserialize()` as `allowed_classes`; can also be given per call and through `Zend_Serializer::unserialize()` (#341).
* Zend_Pdf_Font: `EMBED_AS_SIMPLE_FONT` embedding option, which embeds a TrueType font as a simple single-byte (WinAnsiEncoding) `/TrueType` font instead of a composite Type 0 font; meant for Latin fonts, gives smaller files (#494).
* Zend_Validate_EmailAddress: `utf8` option (`setUtf8()`), off by default, which accepts a non-ASCII local part (SMTPUTF8, RFC 6531); invisible characters (bidi marks, zero width joiners, BOM) stay rejected (#477).

### Fixed

* `unserialize()` of data the library wrote itself is restricted to scalars and arrays with `allowed_classes => false` where no object is ever stored: Zend_Cache_Backend_File and Zend_Cache_Backend_Static metadata, the Zend_Locale_Data and Zend_Date caches, the OpenID file storages; the Zend_Search_Lucene `.sti` index files allow only `Zend_Search_Lucene_Index_Term` / `Zend_Search_Lucene_Index_TermInfo`. Cache content, Zend_Serializer, sessions and the priority queues are unchanged (#341).
* Zend_Locale_Format::getDate() / Zend_Date: dates with month names that contain the month number and end without a separator, as in Chinese (`2020年1月13日`), are parsed; the month name was replaced in a way that merged the month and day numbers, and `11月` was matched by `1月` (#441).
* Zend_Locale_Data: the flexible day period `B` of CLDR time patterns (zh_TW: `Bh:mm:ss`) is read as the AM/PM marker `a`, so Zend_Date renders and parses 上午/下午 instead of treating `B` as the Swatch beat (#441).
* Zend_Pdf_FileParser_Font_OpenType: a font is recognized as a Latin (Nonsymbolic) font when its OS/2 Unicode ranges cover only Latin blocks, punctuation and symbols, instead of only when it covers nothing but Basic Latin; a Latin TrueType font is described as Nonsymbolic in the font descriptor now. TrueType fonts are always embedded as Type 0 fonts unless `EMBED_AS_SIMPLE_FONT` is given; the automatic choice of the simple font for Basic-Latin-only fonts is gone (#494).
* Zend_Pdf_Resource_Font_Simple_Parsed: the `/Widths` array of a simple TrueType font is indexed by WinAnsi character code, as the PDF specification requires; it held the glyph widths in glyph order, so text drawn with such a font had wrong character spacing (#494).
* Zend_Pdf_Font::fontWithPath() caches font objects per file *and* embedding options; the options of the first call were silently used for all later calls with the same file (#494).
* Zend_Mail_Protocol_Smtp: the host part of an internationalized address (`hällo@händler.com`) is sent as punycode in `MAIL FROM` and `RCPT TO` when the intl extension is loaded, instead of in UTF-8, which servers without SMTPUTF8 reject with "5.1.8 UTF-8 addresses not supported" (#507).
* Zend_Validate_Hostname: with the intl extension, a non-ASCII label under an internationalized TLD that has no character table of its own (131 of the 151 IDN TLDs, e.g. `.ایران`, `.موقع`, `.укр`) is accepted when it is a valid IDNA 2008 (UTS #46) label; before, only ASCII labels passed under these TLDs. Invisible characters such as bidi marks remain invalid. The per-label length limit of the IDN tables is applied again (#477).
  BC note: hostnames and e-mail addresses that were rejected before can be valid now, see BREAKING-CHANGES.md.
* `@return` annotations on the ArrayAccess, Iterator, IteratorAggregate and Countable implementations that still rely on `#[\ReturnTypeWillChange]`, so Symfony's DebugClassLoader no longer reports "might add … as a native return type declaration" on PHP 7.4 (#360).
  BC note: Zend_Db_Table_Row_Abstract::offsetUnset() and the next() / rewind() of the Zend_Pdf iterators return nothing, see BREAKING-CHANGES.md.
* Zend_Session::start() validates the session id against `session.sid_bits_per_character` only before the session is started; a second call (e.g. from `new Zend_Session_Namespace()`) with a cookie id issued under a different setting no longer throws "The session has already been started" (#429).
* Zend_Application_Resource_Useragent: the `useragent` bootstrap resource is found by the resource plugin loader again on case-sensitive file systems; the file is `Zend/Application/Resource/Useragent.php` like the other resources (#407).
  BC note: code that requires `Zend/Application/Resource/UserAgent.php` by path has to use the new file name, see BREAKING-CHANGES.md.

## [1.25.3] - 2026-11-03

### Added

* Zend_Session: `use_strict_mode` session option, so `session.use_strict_mode` can be set through Zend_Session::setOptions() (#553).

### Changed

* Zend_Date and Zend_Debug no longer depend on the str_decrement() / str_contains() polyfills, so the library works without Composer, e.g. from a release archive (#564, #512).
* README: supported PHP versions and installation without Composer (#564).

* Zend_Validate_Hostname: the list of known TLDs is updated to the IANA root zone of 2026-11-02; a TLD missing from the list is looked up in DNS (NS record of the TLD), which the new `tldDns` option (`setValidateTldDns(false)`) turns off (#314).
  BC note: TLDs retired by IANA are no longer accepted, see BREAKING-CHANGES.md.

* Zend_Db DB2 adapters (ibm_db2 and PDO_IBM) use `OFFSET … ROWS FETCH FIRST … ROWS ONLY` for limit() with an offset instead of the `ROW_NUMBER()` subquery (#393).
  BC note: requires Db2 for i 7.1 TR11 / 7.2 TR3 or Db2 LUW 11.1 and newer.

* Zend_Db mysqli adapter and statement now convert mysqli_sql_exception (thrown by default since PHP 8.1) into Zend_Db_Adapter_Mysqli_Exception / Zend_Db_Statement_Mysqli_Exception, so catching Zend_Db_Exception works again (#561).
  BC note: code that catches mysqli_sql_exception directly must catch the Zend_Db exception instead; the original exception is available via getPrevious().

### Fixed

* Zend_Validate_StringLength: a string with an invalid byte sequence fails with the `stringLengthInvalid` error instead of passing the maximum length check, because iconv_strlen() returned false (#548).
* Zend_Service_Amazon_S3::removeObject() throws an exception for an object name without a key instead of sending a DeleteBucket request for the bucket (#547).
* Zend_Form_Element::clearDecorators() no longer resets the break-chain-on-failure flags of the validators (#550).
* Zend_Form_Element: fluent methods are documented with `@return $this`, so chained calls keep the subclass type in IDEs and static analysis (#552).
* Zend_Soap_Client: the default transport calls the parent __doRequest() directly instead of through a callable of the form `[$client, 'SoapClient::__doRequest']`, which PHP 8.2 deprecates (#556).
* Zend_Cache_Frontend_Page: repeated headers (`Link`, `Vary`, `Set-Cookie`, …) are all sent when a page is served from the cache; only the last one survived before (#557).
* PHP 8.5 deprecations: no null array keys in Zend_Translate_Adapter, Zend_Validate_File_Upload and Zend_Rest_Server, no xml_parser_free() in the Zend_Translate XML adapters on PHP 8.0 and newer (#565).
* Zend_Test_PHPUnit constraint classes (DomQuery, Redirect, ResponseHeader) work with PHPUnit 6 to 9, so assertQuery(), assertRedirect() and the response header assertions of Zend_Test_PHPUnit_ControllerTestCase can be used again (#569).
* Zend_Mail_Protocol_Smtp ends an open session with QUIT in its destructor and ignores protocol errors there, so a connection closed by the server cannot end in a fatal error during shutdown (#530).
* Zend_Cache_Backend_File writes cache files atomically (temporary file and rename), so concurrent writers can no longer produce a file with the content twice (`unserialize(): Extra data`) and readers never see a truncated file (#420).
* Zend_Db_Adapter_Abstract::fetchPairs() gives null values for a single column result instead of an undefined key warning (#408); fetchAll() is documented as returning array (#384).
* Zend_Filter::filterStatic() passes an array with string keys as the options array instead of named constructor arguments (#394).
* Zend_File_Transfer_Adapter_Abstract uses a unique probe file in _isPathWriteable(), so parallel transfers no longer report a writable destination as not writable (#399).
* Zend_Db_Select: whitespace before AS in a column no longer turns an expression into a quoted identifier (#400).
* Zend_Cache_Backend_TwoLevels gives the fast backend a finite lifetime on save(); the fast entries never expired before (#423).
* Zend_View: a view variable assigned with null is no longer reported as missing when strictVars is on (#426).
* Zend_Navigation_Page_Mvc::isActive() accepts array values in the request params without an "Array to string conversion" warning (#474).
* Zend_File_ClassFileLocator (and so the classmap generator) finds enums (#551).
* Zend_Session_SaveHandler_DbTable::read() returns a string for a NULL data column, Zend_Db_Adapter_Oracle passes no null encoding to oci_connect() (#563).

## [1.25.2] - 2026-08-21

### Fixed

* Fix misnamed file which was not being autoloaded and was breaking custom session handlers by @JonathanFinch-awin in https://github.com/Shardj/zf1-future/pull/545

## [1.25.1] - 2026-08-14

### Added

* Test php8.5 by @sreichel in https://github.com/Shardj/zf1-future/pull/486

### Fixed

* Update MultiSearcher.php and loaded.php by @Stevehans in https://github.com/Shardj/zf1-future/pull/526
* Updated dependencies and added composer.lock by @sreichel in https://github.com/Shardj/zf1-future/pull/528
* Code tidy - cosmetic - use braces on interpolated variables by @Stevehans in https://github.com/Shardj/zf1-future/pull/527
* Fix: str_decrement on 0 by @sreichel in https://github.com/Shardj/zf1-future/pull/529
* PHP8.4: Replace xml_set_object() with callable arrays in Translate ad… by @geoalexidis in https://github.com/Shardj/zf1-future/pull/534
* Fix Zend_Debug::dump() xdebug quirk. by @GNfsys in https://github.com/Shardj/zf1-future/pull/536
* PHPUnit Compatibility by @arnoschaefer in https://github.com/Shardj/zf1-future/pull/537
* php 8.5: Replace deprecated methods for `SplObjectStorage()` by @sreichel in https://github.com/Shardj/zf1-future/pull/533
* Fix Zend_Session::start() false-positive on PHP 8.x (SID constant persists after session_write_close) by @kevoriordan in https://github.com/Shardj/zf1-future/pull/538
* Fix/session set save handler deprecation by @sanosuke-s74 in https://github.com/Shardj/zf1-future/pull/539
* PHP 8.5 compatibility fixes by @oakimov in https://github.com/Shardj/zf1-future/pull/540
* Fix implicit float to int deprecation in S3/Sqs retry backoff by @thenguyenit in https://github.com/Shardj/zf1-future/pull/541

## [1.25.0] - 2026-02-24

* dropped PHP 7.1-7.3 support, added 8.2 support (without explicitly aiming to remove all deprecation notices)


## [1.24.5] - 2026-02-24

### Added

* Customizable regex in Zend_Db_Select by @mauriziosmt in https://github.com/Shardj/zf1-future/pull/513
* Add missing polyfill for 8.2 by @gnovaro in https://github.com/Shardj/zf1-future/pull/500
* feat: add extra TLD support to hostname validator by @lukebsh in https://github.com/Shardj/zf1-future/pull/522

### Fixed

* Zend_File_Transfer_Adapter_Abstract::addValidator(): fix $validator parameter type in PHPDoc by @holtkamp in https://github.com/Shardj/zf1-future/pull/503
* Fix object caching in Zend_Translate_Adapter by @BorislavSabev in https://github.com/Shardj/zf1-future/pull/504
* PHP8.5: Fixes non-canonical cast by @sreichel in https://github.com/Shardj/zf1-future/pull/509
* Fixes some DocsBlocks by @sreichel in https://github.com/Shardj/zf1-future/pull/514
* PHP8.4: Fixes missing escape parameter by @sreichel in https://github.com/Shardj/zf1-future/pull/510
* Update Imap.php by @kamildabrowski in https://github.com/Shardj/zf1-future/pull/499
* Fix broken PhpUnit tests by @sreichel in https://github.com/Shardj/zf1-future/pull/515
* PHP8.5: Fix missing non-canonical cast by @sukhwinder33445 in https://github.com/Shardj/zf1-future/pull/517
* Silence deprecation warning for SOAP_FUNCTIONS_ALL on 8.4+ by @NattyNarwhal in https://github.com/Shardj/zf1-future/pull/519


## [1.24.4] - 2025-06-26

### Added

* feat: Support for OS/2 table v4 by @wex in https://github.com/Shardj/zf1-future/pull/493
* Adds Straight Join to Zend_Db_Select by @kazsaj in https://github.com/Shardj/zf1-future/pull/497

### Fixed

* Declare dynamic property to avoid error in PHP8.4 when Session is started by @vuvanly in https://github.com/Shardj/zf1-future/pull/496
* Fix Zend_Pdf_Element regression by added $value prop by @onlime in https://github.com/Shardj/zf1-future/pull/490
* Update fgetcsv call to specify $escape parameter due to deprecation by @DrRago in https://github.com/Shardj/zf1-future/pull/498

## [1.24.3] - 2025-04-11

### Added

* Quality: add phpstan to checks by @sreichel in https://github.com/Shardj/zf1-future/pull/431
* Made all E_STRICT uses conditional. by @boenrobot in https://github.com/Shardj/zf1-future/pull/485

### Fixed

* Fix placement of distinct in sqlsrv limit by @muuvmuuv in https://github.com/Shardj/zf1-future/pull/458
* Fixed null deprecation in Zend/Pdf/Resource/Font/Simple by @kiatng in https://github.com/Shardj/zf1-future/pull/459
* Fix str_replace null in Zend_Form_Element::_getErrorMessages() by @t-gebauer in https://github.com/Shardj/zf1-future/pull/460
* Update HeaderValue.php by @icyz in https://github.com/Shardj/zf1-future/pull/463
* fix Dojo ComboBox autocomplete param in declarative mode by @timum-viw in https://github.com/Shardj/zf1-future/pull/464
* Updated Seiden PHP+ branding by @alanseiden in https://github.com/Shardj/zf1-future/pull/466
* PHP-8.3.: fix decrement on bool by @sreichel in https://github.com/Shardj/zf1-future/pull/465

* Fix deprecation notice when using AjaxContext by @robskr in https://github.com/Shardj/zf1-future/pull/469
* Fixed bug #467: Added trait check in Zend_Loader to prevent Zend_Exce… by @sanhe in https://github.com/Shardj/zf1-future/pull/471
* Update INSTALL.md fix requirements url by @gnovaro in https://github.com/Shardj/zf1-future/pull/472
* Handle edge case for failed splitText in lucene Html.php by @GuillaumeCible in https://github.com/Shardj/zf1-future/pull/473
* Fix phpstan errors by @sreichel in https://github.com/Shardj/zf1-future/pull/475
* Fix #437 empty null parameter in Statement.php by @gnovaro in https://github.com/Shardj/zf1-future/pull/482
* Fix Passing null to parameter 4 ($exptime) of type int is deprecated by @simonschaufi in https://github.com/Shardj/zf1-future/pull/476
* Workaround for return type deprecation notice at PHP 8.4 by @alexgit2k in https://github.com/Shardj/zf1-future/pull/487
* Fix: Passing null is deprecated in `Zend_Mail::_filterEmail()` by @sreichel in https://github.com/Shardj/zf1-future/pull/488


## [1.24.2] - 2024-10-25

### Fixed
 Revert undefined property declarations #453 

## [1.24.1] - 2024-10-15

### Added

* Added TLS v1.3 protocol by @ADDISON74 in https://github.com/Shardj/zf1-future/pull/447
* Updated github workflow by @sreichel in https://github.com/Shardj/zf1-future/pull/445

### Fixed

* Fix for very slow chunk processing for larger content in the http res… by @aleksandar-mitrev in https://github.com/Shardj/zf1-future/pull/354
* Add check in DbTable Authentication Adapter for empty results when AmbiguityIdentity is TRUE by @rruchte in https://github.com/Shardj/zf1-future/pull/419
* Fix deprecation message in php8 with null param with realpath() by @tsmgeek in https://github.com/Shardj/zf1-future/pull/413
* Fix deprecated usage of string functions in `BaseUrl` helper. by @muli in https://github.com/Shardj/zf1-future/pull/410
* Support for PHP 8.2 by @Fredthelead in https://github.com/Shardj/zf1-future/pull/438
* PHP8.4: Implicitly nullable by @sreichel in https://github.com/Shardj/zf1-future/pull/442
* Skip broken PhpUnit tests by @sreichel in https://github.com/Shardj/zf1-future/pull/443
* Update composer.json homepage property by @B3none in https://github.com/Shardj/zf1-future/pull/432
* PHPStan fixes by @thomaslauria in https://github.com/Shardj/zf1-future/pull/434
* Fix "Undefined variable $c" in Zend_XmlRpc_Server::setResponseClass() by @lapiudevgit in https://github.com/Shardj/zf1-future/pull/451
* Fix PHP Deprecated: Creation of dynamic property $zfBreakChainOnFailure from Zend_Form_Element by @hung202028 in https://github.com/Shardj/zf1-future/pull/440

## [1.24.0] - 2024-02-05
- introduced BREAKING CHANGES doc.

### Added
- support "samesite" cookie attribute in Zend_Http_Header_SetCookie in https://github.com/Shardj/zf1-future/issues/315
- Support X-Forwarded-Proto header in https://github.com/Shardj/zf1-future/pull/386
- added setting to disable automatic strigify of pdo mysql in https://github.com/Shardj/zf1-future/pull/378

### Fixed
- reverted Deprecated : Return type on Zend_Session_SaveHandler_DbTable in https://github.com/Shardj/zf1-future/issues/377
- Zend_Db_Adapter_Db2 limit does not work in https://github.com/Shardj/zf1-future/issues/391
- Zend_Http_Client-Adapter_Socket - check transfer-encoding header is a string (and not an array) in https://github.com/Shardj/zf1-future/pull/396
- Fixes A non-numeric value encountered in PhpMath.php in https://github.com/Shardj/zf1-future/pull/402
- Updated DocBlocks to return $this for fluent interface in https://github.com/Shardj/zf1-future/pull/390
- add "array" as allowed type of $value in https://github.com/Shardj/zf1-future/pull/387
- Avoid undefined array key access inside url assembly in https://github.com/Shardj/zf1-future/pull/383
- Fixed #357 return type backward-compatible issue reported in https://github.com/Shardj/zf1-future/pull/379
- Fixed missing property in https://github.com/Shardj/zf1-future/pull/376


## [1.23.5] - 2023-08-24
### Fixed
- further Zend Mail sendmail transport validation tweak

## [1.23.4] - 2023-08-24
### Fixed
- corrected Zend Mail sendmail transport comparison

## [1.23.3] - 2023-08-23
### Added
- Enabled testing of APCU for all PHP versions when running with all extensions enabled by @boenrobot in https://github.com/Shardj/zf1-future/pull/363
    
### Fixed
- Finnish date translations by @Lodewyk in https://github.com/Shardj/zf1-future/pull/368
- addressed 5th sendmail param validation using -f (#326) by @develart-projects in https://github.com/Shardj/zf1-future/pull/371

## [1.23.2] - 2023-08-15
### Fixed
- corrected versioning and changelog

## [1.23.1] - 2023-08-15
### Fixed
- Pdo transaction bring back like php7 by @hungtrinh in #365
- sendmail header sanitization quick-fix, as described in #326 by @develart-projects in #366

## [1.23.0] - 2023-08-10
### Added
- Made tests be able to run on all supported PHP versions, and run successfully by @boenrobot in #353
- Extend native SessionHandlerInterface by @holtkamp in #357
    
### Fixed
- Added typecast to stop depreciation messages by @krytenuk in #325
- Version and minor fixes by @develart-projects in #364

## [1.22.1] - 2023-08-07
### Fixed
- getTranslator() docblocks for the Zend_Form family by @boenrobot in #311
- Fixed the version test since the latest release. by @boenrobot in #312
- Fix: pin phpunit to 9 instead of latest (10) in github actions by @hungtrinh in #321
- Pdo sqlite keep bc since php81 by @hungtrinh in #320
- Keep pdo mysql adapter fetch digit field type BC with php <= 8.0 by @hungtrinh in #324
- PDO: Fix partial error return when using a encrypted connection by @TAINCER in #327
- Partial helper pull vars from view model by @hungtrinh in #329
- [Zend_Ldap] php 8.1 & 8.2 compatibility fixes by @hungtrinh in #333
- SUPEE-10752 from Magento 1.9.3.9 by @fballiano in #313
- Set stream context before opening socket by @tsmgeek in #330
- Fixed PHPDoc in Zend_Validate_Regex by @PHPGangsta in #332
- [Github action] - On test zend ldap by @hungtrinh in #335
- zend-validate fix issue: File "Intelligentmail.php" does not exist by @hungtrinh in #336
- Fixing typo in README.txt generation part by @me-ve in #338
- isNumber() bugfix by @develart-projects in #262
- PHP8.2 - Fix null beeing passed to urlencode by @griesi007 in #358
- Basic Sendgrid Transport Class by @tsmgeek in #331
- Fix/cache apcu update by @emelyanov-s in #342
- Fix PHPDoc for @methods to ensure static analysers understand it by @holtkamp in #349
- Added more precise return types on Zend_Controller_Request_Http by @staabm in #347
- Fix docblock in Zend_Json_Server by @kiatng in #361

## [1.22.0] - 2023-01-16
### Added
- Github actions and test improvements #298, #292, #287, #285, #284, #280, #275, #273, #272, #269
- Add AllowDynamicProperties Attribute to classes
- Rector added for easier version upgrades #290
- Mysqli support for connection flags #300

### Fixed
- Limit mktime() YEAR input to prevent 504 error #299
- Generic fixes #310, #303, #297, #296, #295, #279 
- Parameter type corrections #306, #294, #266
- Removed code supporting PHP 5.3.3 #265
- stream_set_option is not implemented error fixed #263
- Further PHP 8.2 fixes #291, #289, #281, #261, #268, #277
- Depreciation message fixed for strtoupper #260
- Further PHP 8.1 fixes #301, #258, #269

## [1.21.4] - 2022-09-22
### Added
- CHANGELOG.md
- Now accepting HTTP 2 in Zend_Http_Response #247
### Fixed
- preg_match deprication fixed #256
- Annotation correction #255
- utf8_encode() and utf8_decode() which PHP 8.2 will depricate, have been replaced #252
- Fix for deprecation of ${var} string interpolation for PHP 8.2 #253
- Fixes array keys in filter constructor call #249
- Fixes re-encoding in PDF properties #245
