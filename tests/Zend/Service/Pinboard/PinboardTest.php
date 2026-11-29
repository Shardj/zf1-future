<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

require_once 'Zend/Service/Pinboard.php';
require_once 'Zend/Http/Client.php';
require_once 'Zend/Http/Client/Adapter/Test.php';

/**
 * @group Zend_Service
 * @group Zend_Service_Pinboard
 */
class Zend_Service_Pinboard_PinboardTest extends TestCase
{
    /**
     * @var Zend_Http_Client_Adapter_Test
     */
    protected $_adapter;

    /**
     * @var Zend_Http_Client
     */
    protected $_client;

    /**
     * @var Zend_Service_Pinboard
     */
    protected $_pinboard;

    protected function set_up()
    {
        $this->_adapter = new Zend_Http_Client_Adapter_Test();
        $this->_client  = new Zend_Http_Client(null, ['adapter' => $this->_adapter]);
        Zend_Service_Pinboard::setHttpClient($this->_client);

        $this->_pinboard = new Zend_Service_Pinboard('user:0123456789ABCDEF');
    }

    protected function tear_down()
    {
        Zend_Service_Pinboard::setHttpClient(new Zend_Http_Client());
    }

    protected function _respond($body, $status = '200 OK')
    {
        $this->_adapter->setResponse("HTTP/1.1 $status\r\nContent-Type: text/xml; charset=utf-8\r\n\r\n" . $body);
    }

    /**
     * @return array [path, query parameters] of the last request
     */
    protected function _lastRequest()
    {
        $line = strtok($this->_client->getLastRequest(), "\r\n");
        $this->assertStringStartsWith('GET ', $line);
        $target = substr($line, 4, -strlen(' HTTP/1.1'));
        $parts  = explode('?', $target, 2);
        parse_str(isset($parts[1]) ? $parts[1] : '', $query);

        return [$parts[0], $query];
    }

    public function testConstructorWithoutTokenAndCallThrowsException()
    {
        $pinboard = new Zend_Service_Pinboard();
        $this->assertNull($pinboard->getAuthToken());

        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $pinboard->getTags();
    }

    public function testSetAuthTokenThrowsExceptionOnTokenWithoutUser()
    {
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->_pinboard->setAuthToken('0123456789ABCDEF');
    }

    public function testCallSendsToken()
    {
        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?><update time="2011-03-24T19:02:07Z" />');

        $this->assertSame('2011-03-24T19:02:07Z', $this->_pinboard->getLastUpdate());

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/update', $path);
        $this->assertSame(['auth_token' => 'user:0123456789ABCDEF'], $query);
        $this->assertStringContainsString('Host: api.pinboard.in', $this->_client->getLastRequest());
        $this->assertStringNotContainsString('Authorization:', $this->_client->getLastRequest());
    }

    public function testHttpAuthentication()
    {
        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?><result>6493a84f72d86e7de130</result>');

        $this->_pinboard->setAuth('user', 'password');
        $this->assertNull($this->_pinboard->getAuthToken());
        $this->assertSame('6493a84f72d86e7de130', $this->_pinboard->getUserSecret());

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/user/secret', $path);
        $this->assertSame([], $query);
        $this->assertStringContainsString(
            'Authorization: Basic ' . base64_encode('user:password'),
            $this->_client->getLastRequest()
        );
    }

    public function testTokenAfterHttpAuthenticationSendsNoAuthorizationHeader()
    {
        $this->_respond('<result>6493a84f72d86e7de130</result>');
        $this->_pinboard->setAuth('user', 'password');
        $this->_pinboard->getUserSecret();

        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?><result>XOG86E7JIYMI</result>');
        $this->_pinboard->setAuthToken('user:XOG86E7JIYMI');
        $this->assertSame('XOG86E7JIYMI', $this->_pinboard->getApiToken());
        $this->assertStringNotContainsString('Authorization:', $this->_client->getLastRequest());
    }

    public function testSetAuthThrowsExceptionOnEmptyPassword()
    {
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->_pinboard->setAuth('user', '');
    }

    public function testSetUri()
    {
        $this->_respond('<update time="2011-03-24T19:02:07Z" />');

        $this->assertSame('https://api.pinboard.in/v1/', $this->_pinboard->getUri());
        $this->_pinboard->setUri('https://bookmarks.example.com/api/v1');
        $this->assertSame('https://bookmarks.example.com/api/v1/', $this->_pinboard->getUri());

        $this->_pinboard->getLastUpdate();
        [$path] = $this->_lastRequest();
        $this->assertSame('/api/v1/posts/update', $path);
        $this->assertStringContainsString('Host: bookmarks.example.com', $this->_client->getLastRequest());
    }

    public function testAddPost()
    {
        $this->_respond('<result code="done" />');

        $this->_pinboard->addPost('https://example.com/', 'Example', [
            'extended' => 'A longer description',
            'tags'     => ['php', 'zend-framework'],
            'dt'       => '2010-12-11T19:48:02Z',
            'replace'  => false,
            'shared'   => false,
            'toread'   => true,
        ]);

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/add', $path);
        $this->assertSame(
            [
                'url'         => 'https://example.com/',
                'description' => 'Example',
                'extended'    => 'A longer description',
                'dt'          => '2010-12-11T19:48:02Z',
                'tags'        => 'php zend-framework',
                'replace'     => 'no',
                'shared'      => 'no',
                'toread'      => 'yes',
                'auth_token'  => 'user:0123456789ABCDEF',
            ],
            $query
        );
    }

    public function testAddPostThrowsExceptionWithResultOfTheService()
    {
        $this->_respond('<result code="item already exists" />');

        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->expectExceptionMessage('item already exists');
        $this->_pinboard->addPost('https://example.com/', 'Example', ['replace' => false]);
    }

    public function testDeletePost()
    {
        $this->_respond('<result code="done" />');
        $this->_pinboard->deletePost('https://example.com/');

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/delete', $path);
        $this->assertSame('https://example.com/', $query['url']);
    }

    public function testDeletePostThrowsExceptionWhenNotFound()
    {
        $this->_respond('<result code="item not found" />');

        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->expectExceptionMessage('item not found');
        $this->_pinboard->deletePost('https://example.com/missing');
    }

    public function testAddPostThrowsExceptionOnTagWithWhitespace()
    {
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->_pinboard->addPost('https://example.com/', 'Example', ['tags' => ['zend framework']]);
    }

    public function testGetPosts()
    {
        $this->_respond('<?xml version="1.0" encoding="UTF-8"?>
<posts dt="2005-11-28" tag="webdev" user="user">
    <post href="http://www.howtocreate.co.uk/tutorials/texterise.php?dom=1"
    description="JavaScript DOM reference"
    extended="dom reference"
    hash="c0238dc0c44f07daedd9a1fd9bbdeebd"
    meta="92959a96fd69146c5fe7cbde6e5720f2"
    others="55" tag="dom javascript webdev" time="2005-11-28T05:26:09Z" />
</posts>');

        $posts = $this->_pinboard->getPosts(['tag' => ['webdev', 'dom'], 'dt' => '2005-11-28', 'meta' => true]);

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/get', $path);
        $this->assertSame('webdev dom', $query['tag']);
        $this->assertSame('2005-11-28', $query['dt']);
        $this->assertSame('yes', $query['meta']);

        $this->assertSame(
            [[
                'href'        => 'http://www.howtocreate.co.uk/tutorials/texterise.php?dom=1',
                'description' => 'JavaScript DOM reference',
                'extended'    => 'dom reference',
                'hash'        => 'c0238dc0c44f07daedd9a1fd9bbdeebd',
                'meta'        => '92959a96fd69146c5fe7cbde6e5720f2',
                'others'      => '55',
                'time'        => '2005-11-28T05:26:09Z',
                'tags'        => ['dom', 'javascript', 'webdev'],
            ]],
            $posts
        );
    }

    public function testGetRecentPosts()
    {
        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?>
<posts dt="2011-03-25T14:49:56Z" user="user">
    <post href="http://www.slate.com/" description="Slate"
    extended="online news and comment" hash="3c56b6c6cfedbe75f41e79e6fa102aba"
    tag="news opinion" time="2011-03-24T20:30:47Z" shared="no" toread="yes" />
    <post href="http://www.example.com/" description="No tags" hash="0" tag="" time="2011-03-24T20:30:47Z" shared="yes" toread="no" />
</posts>');

        $posts = $this->_pinboard->getRecentPosts('news', 5);

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/recent', $path);
        $this->assertSame('5', $query['count']);
        $this->assertSame('news', $query['tag']);

        $this->assertCount(2, $posts);
        $this->assertSame('Slate', $posts[0]['description']);
        $this->assertSame(['news', 'opinion'], $posts[0]['tags']);
        $this->assertFalse($posts[0]['shared']);
        $this->assertTrue($posts[0]['toread']);
        $this->assertSame([], $posts[1]['tags']);
        $this->assertTrue($posts[1]['shared']);
        $this->assertFalse($posts[1]['toread']);
    }

    public function testGetRecentPostsWithoutPosts()
    {
        $this->_respond('<posts dt="2011-03-25T14:49:56Z" user="user"></posts>');
        $this->assertSame([], $this->_pinboard->getRecentPosts());
    }

    public function testGetAllPosts()
    {
        $this->_respond('<posts tag="" user="user">
    <post href="http://www.weather.com/" description="weather.com"
    hash="6cfedbe75f413c56b6ce79e6fa102aba" tag="weather reference"
    time="2005-11-29T20:30:47Z" />
    <post href="http://www.nytimes.com/"
    description="The New York Times - Breaking News, World News &amp; Multimedia"
    extended="requires login" hash="ca1e6357399774951eed4628d69eb84b"
    tag="news media" time="2005-11-29T20:30:05Z" />
</posts>');

        $posts = $this->_pinboard->getAllPosts([
            'start' => 10, 'results' => 2, 'fromdt' => '2005-01-01T00:00:00Z', 'todt' => '2006-01-01T00:00:00Z', 'meta' => true,
        ]);

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/all', $path);
        $this->assertSame('10', $query['start']);
        $this->assertSame('2', $query['results']);
        $this->assertSame('2005-01-01T00:00:00Z', $query['fromdt']);
        $this->assertSame('2006-01-01T00:00:00Z', $query['todt']);
        $this->assertSame('1', $query['meta']);

        $this->assertCount(2, $posts);
        $this->assertSame(['weather', 'reference'], $posts[0]['tags']);
        $this->assertArrayNotHasKey('shared', $posts[0]);
        $this->assertSame('The New York Times - Breaking News, World News & Multimedia', $posts[1]['description']);
    }

    public function testGetDates()
    {
        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?>
<dates user="user" tag="argentina">
    <date count="5" date="2010-11-29" />
    <date count="15" date="2010-11-28" />
</dates>');

        $this->assertSame(['2010-11-29' => 5, '2010-11-28' => 15], $this->_pinboard->getDates('argentina'));

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/dates', $path);
        $this->assertSame('argentina', $query['tag']);
    }

    public function testSuggestTags()
    {
        $this->_respond('<suggested>
    <popular>blog</popular>
    <popular>blogs</popular>
    <recommended>blog</recommended>
    <recommended>writing</recommended>
    <recommended>People</recommended>
</suggested>');

        $this->assertSame(
            ['popular' => ['blog', 'blogs'], 'recommended' => ['blog', 'writing', 'People']],
            $this->_pinboard->suggestTags('http://blog.com/')
        );

        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/posts/suggest', $path);
        $this->assertSame('http://blog.com/', $query['url']);
    }

    public function testGetTags()
    {
        $this->_respond('<tags>
    <tag count="1" tag="activedesktop" />
    <tag count="3" tag="radio" />
    <tag count="5" tag="xml" />
</tags>');

        $this->assertSame(['activedesktop' => 1, 'radio' => 3, 'xml' => 5], $this->_pinboard->getTags());
        [$path] = $this->_lastRequest();
        $this->assertSame('/v1/tags/get', $path);
    }

    public function testRenameAndDeleteTag()
    {
        $this->_respond('<result>done</result>');
        $this->_pinboard->renameTag('zend', 'zf1');
        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/tags/rename', $path);
        $this->assertSame('zend', $query['old']);
        $this->assertSame('zf1', $query['new']);

        $this->_respond('<result code="done" />');
        $this->_pinboard->deleteTag('zf1');
        [$path, $query] = $this->_lastRequest();
        $this->assertSame('/v1/tags/delete', $path);
        $this->assertSame('zf1', $query['tag']);
    }

    public function testRenameTagThrowsExceptionOnOtherResult()
    {
        $this->_respond('<result code="something went wrong" />');

        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->expectExceptionMessage('something went wrong');
        $this->_pinboard->renameTag('zend', '');
    }

    public function testNotes()
    {
        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?>
<notes>
    <note id="cf73bfc02e00edaa1e2b">
        <title>Paul Graham on Hirin\' The Ladies</title>
        <hash>0bbca3cba9246bbbda2c</hash>
        <created_at>2011-10-28 13:37:23</created_at>
        <updated_at>2011-10-28 13:37:23</updated_at>
        <length>890</length>
    </note>
    <note id="8e5d6964bb810e0050b0">
        <title>StarCraft beta coming this week!</title>
        <hash>0c9c30f60cadabd31415</hash>
        <created_at>2010-02-11 03:46:56</created_at>
        <updated_at>2010-02-11 03:47:47</updated_at>
        <length>153</length>
    </note>
</notes>');
        $notes = $this->_pinboard->getNotes();
        [$path] = $this->_lastRequest();
        $this->assertSame('/v1/notes/list', $path);
        $this->assertCount(2, $notes);
        $this->assertSame(
            [
                'id'         => '8e5d6964bb810e0050b0',
                'title'      => 'StarCraft beta coming this week!',
                'hash'       => '0c9c30f60cadabd31415',
                'created_at' => '2010-02-11 03:46:56',
                'updated_at' => '2010-02-11 03:47:47',
                'length'     => 153,
            ],
            $notes[1]
        );

        $this->_respond('<?xml version="1.0" encoding="UTF-8" ?>
<note id="8e5d6964bb810e0050b0">
    <title>StarCraft beta coming this week!</title>
    <hash>0c9c30f60cadabd31415</hash>
    <length>153</length>
    <text><![CDATA[It was clear that readers were interested in one thing.
]]></text>
</note>');
        $note = $this->_pinboard->getNote('8e5d6964bb810e0050b0');
        [$path] = $this->_lastRequest();
        $this->assertSame('/v1/notes/8e5d6964bb810e0050b0', $path);
        $this->assertSame('8e5d6964bb810e0050b0', $note['id']);
        $this->assertSame('StarCraft beta coming this week!', $note['title']);
        $this->assertSame(153, $note['length']);
        $this->assertSame("It was clear that readers were interested in one thing.\n", $note['text']);
    }

    public function testGetNoteThrowsExceptionOnBadId()
    {
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->_pinboard->getNote('../posts/all');
    }

    public function testCallReturnsXml()
    {
        $this->_respond('<posts dt="2011-03-25T14:49:56Z" user="user"></posts>');

        $xml = $this->_pinboard->call('posts/recent', ['count' => 5]);
        $this->assertInstanceOf(SimpleXMLElement::class, $xml);
        $this->assertSame('posts', $xml->getName());
        $this->assertSame('user', (string) $xml['user']);
    }

    public function testCallThrowsExceptionOnBadMethod()
    {
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->_pinboard->call('posts');
    }

    public function testCallThrowsExceptionOnReservedParameter()
    {
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->_pinboard->call('posts/recent', ['format' => 'json']);
    }

    public function testTooManyRequests()
    {
        $this->_respond('429 Too Many Requests.  Wait 60 seconds before fetching posts/recent again.', '429 Too Many Requests');

        try {
            $this->_pinboard->getRecentPosts();
            $this->fail('No exception was thrown');
        } catch (Zend_Service_Pinboard_Exception $e) {
            $this->assertSame(429, $e->getCode());
        }
    }

    public function testRejectedCredentials()
    {
        $this->_respond('', '401 Unauthorized');

        try {
            $this->_pinboard->getTags();
            $this->fail('No exception was thrown');
        } catch (Zend_Service_Pinboard_Exception $e) {
            $this->assertSame(401, $e->getCode());
        }
    }

    public function testServerErrorAndNonJsonResponse()
    {
        $this->_respond('oops', '500 Internal Server Error');
        try {
            $this->_pinboard->getTags();
            $this->fail('No exception was thrown');
        } catch (Zend_Service_Pinboard_Exception $e) {
            $this->assertSame(500, $e->getCode());
        }

        $this->_respond('{"result_code":"done"}');
        $this->expectException(Zend_Service_Pinboard_Exception::class);
        $this->expectExceptionMessage('no XML response');
        $this->_pinboard->getTags();
    }
}
