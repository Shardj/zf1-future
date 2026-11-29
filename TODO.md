# TODO

Work that is known and not done yet. It is a list, not a schedule: the items are not tied to versions and their order within a section is not a commitment.

## Static analysis

The PHPStan baseline (`.phpstan.dist.baseline.php`) holds the findings that are not resolved. What is left needs reading case by case:

- Argument types: error and exception handlers, numeric strings in `Zend_Locale_Math`, flags in `Zend_Search_Lucene`.
- Variables that may be undefined. A fix must not let a variable be overwritten or bypassed through a shared scope or a magic method.
- Assignments that are never read. Some of them look like defects where the value was meant to be used:
  - `Zend_Service_Flickr` builds the list of valid `extras` and does not validate against it.
  - `Zend_Http_UserAgent_AbstractDevice` writes the operating system into a local array.
  - `Zend_Http_Client_Adapter_Test::connect()` computes a host name that it does not use.
  - `Zend_Ldap_Converter` builds a time zone offset that it does not use.
  - `Zend_Pdf_Element_Object_Stream::makeClone()` discards the cloned dictionary.
- Conditions that can never be true, for example the RSS 1.0 (RDF) branch of `Zend_Feed_Reader::detectType()`, branches for test files in the `Zend_Tool_Project` form and model providers, and the quota check in `Zend_Mail_Storage_Writable_Maildir`.
- Properties that are only written and methods that are never called. Removing a protected member breaks backward compatibility, so each one needs a decision.

## Known defects

- `Zend_Crypt_DiffieHellman`: the OpenSSL branch passes a string where a key is expected.
- `Zend_Search_Lucene::termDocsFilter()` returns an array for an empty result where a filter object is documented.
- `Zend_Pdf_Image`: reading PNG, JPEG and TIFF images through the file parsers is not implemented; the methods throw.
- `Zend_Service_Amazon_S3` and `Zend_Service_Amazon_Sqs` accept a region in the constructor and ignore it.
- To verify: the upper bound of the parameter position in `Zend_Db_Statement::bindParam()`, the class returned by `Zend_XmlRpc_Client::getIntrospector()`, and `Zend_Http_Response_Stream` reading the whole stream.

## Clients not verified against the live service

These clients were written from the documentation of the services and are covered by tests with recorded responses only:

- `Zend_Mobile_Push_Fcm` (Firebase Cloud Messaging HTTP v1).
- `Zend_Service_Pinboard`: the responses of `tags/delete`, `tags/rename` and `notes/ID` are not shown in the API documentation.
- `Zend_Service_LastFm`.

## Services to migrate

A migration is a replacement: a new class under a new name, the old one removed in the same change, with tests and the manual.

- Amazon Web Services: `Zend_Service_Amazon_S3`, `Sqs` and `Ec2` sign requests with Signature Version 2; they need Signature Version 4.
- `Zend_Mobile_Push_Apns` uses the binary protocol that Apple replaced with the HTTP/2 API. `Zend_Mobile_Push_Mpns` has no successor service.
- Windows Azure: `Zend_Service_WindowsAzure`, `Zend_Service_SqlAzure` and the Azure adapters of `Zend_Cloud` talk to an old version of the REST API. `Zend_Service_WindowsAzure_Log_Writer_WindowsAzure` refers to an interface that does not exist, and the command line package tool fails with several roles on PHP 8.
- `Zend_Service_Twitter` (API v1.1) to the X API v2.
- `Zend_Service_Ebay` (Finding API, shut down) to the Browse API.
- `Zend_Service_Amazon` (Product Advertising API 4.0, shut down) to the Creators API. `Zend_Service_Amazon_SimpleDb` has no successor for new customers.
- `Zend_Gdata`: the Google Data APIs are shut down; the successors are the REST APIs of the individual products.
- `Zend_Cloud`: no direct successor; replace or remove.
- State of the service to verify: `Zend_Service_ShortUrl` (BitLy, MetamarkNet, IsGd, JdemCz, TinyUrlCom), `Zend_Service_Rackspace`, `Zend_Service_SlideShare`, `Zend_Service_StrikeIron`, `Zend_Service_LiveDocx`, `Zend_Service_Akismet`, `Zend_Service_Flickr`.

## Deprecated components to remove

- `Zend_Filter_Encrypt_Mcrypt` (`Zend_Filter_Encrypt_Openssl` replaces it).
- `Zend_Cache_Backend_WinCache`.
- `Zend_Cache_Backend_ZendServer_Disk` and `Zend_Cache_Backend_ZendServer_ShMem`.
- `Zend_Http_UserAgent_Features_Adapter_DeviceAtlas` (remove, or rewrite for the current DeviceAtlas API).

## Manual

- The chapters of `Zend_Http_UserAgent` are up to date in English only.

## Infrastructure

- `phpcompatibility/php-compatibility` is required from its development branch, which can break `composer update --lock` at a release; pin a version once a suitable one is tagged.
- The Oracle job patches the sources of pdo_oci before building them (`db-drivers.yml`); drop the patch when the extension builds unchanged.
- The rar extension does not build on PHP 8.6.
- PHP 8.6 is tested as experimental; follow its changes until it is released.
- `Zend_Test_PHPUnit_Db` is not supported, see the README.
- `CONTRIBUTING.md` and `README-GIT.md` still describe the process of the original Zend Framework project.
