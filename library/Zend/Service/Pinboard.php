<?php

require_once 'Zend/Service/Abstract.php';

/**
 * Client for the Pinboard API (v1), the bookmarking service whose API
 * follows the one of Delicious.
 *
 * The service answers with XML. The methods of the client return the
 * data as arrays; call() returns the XML itself.
 *
 * @category   Zend
 * @package    Zend_Service
 * @subpackage Pinboard
 */
class Zend_Service_Pinboard extends Zend_Service_Abstract
{
    public const API_URI = 'https://api.pinboard.in/v1/';

    /**
     * API token in the form "user:TOKEN"
     *
     * @var string|null
     */
    protected $_authToken;

    /**
     * User name for HTTP authentication
     *
     * @var string|null
     */
    protected $_username;

    /**
     * Password for HTTP authentication
     *
     * @var string|null
     */
    protected $_password;

    /**
     * @var string
     */
    protected $_uri = self::API_URI;

    /**
     * @param  string|null $authToken API token in the form "user:TOKEN"
     * @throws Zend_Service_Pinboard_Exception
     */
    public function __construct($authToken = null)
    {
        if ($authToken !== null) {
            $this->setAuthToken($authToken);
        }
    }

    /**
     * Get the API token
     *
     * @return string|null
     */
    public function getAuthToken()
    {
        return $this->_authToken;
    }

    /**
     * Authenticate with the API token of the account
     *
     * @param  string $authToken Token in the form "user:TOKEN"
     * @return $this
     * @throws Zend_Service_Pinboard_Exception
     */
    public function setAuthToken($authToken)
    {
        if (!is_string($authToken) || !preg_match('/^[^:]+:[^:]+$/', $authToken)) {
            require_once 'Zend/Service/Pinboard/Exception.php';
            throw new Zend_Service_Pinboard_Exception('A Pinboard API token has the form "user:TOKEN"');
        }
        $this->_authToken = $authToken;
        $this->_username  = null;
        $this->_password  = null;

        return $this;
    }

    /**
     * Authenticate with the user name and the password of the account
     * (HTTP authentication). Prefer the API token: a client that acts
     * for other users must not keep their passwords.
     *
     * @param  string $username
     * @param  string $password
     * @return $this
     * @throws Zend_Service_Pinboard_Exception
     */
    public function setAuth($username, $password)
    {
        if (!is_string($username) || $username === '' || !is_string($password) || $password === '') {
            require_once 'Zend/Service/Pinboard/Exception.php';
            throw new Zend_Service_Pinboard_Exception('The user name and the password must be strings and not empty');
        }
        $this->_username  = $username;
        $this->_password  = $password;
        $this->_authToken = null;

        return $this;
    }

    /**
     * Get the URI of the API
     *
     * @return string
     */
    public function getUri()
    {
        return $this->_uri;
    }

    /**
     * Set the URI of the API, for a service with a compatible API
     *
     * @param  string $uri
     * @return $this
     */
    public function setUri($uri)
    {
        $this->_uri = rtrim((string) $uri, '/') . '/';

        return $this;
    }

    /**
     * Get the time of the last change of the bookmarks of the account
     *
     * @return string UTC time, e.g. "2011-03-24T19:02:07Z"
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getLastUpdate()
    {
        $xml = $this->call('posts/update');

        return (string) $xml['time'];
    }

    /**
     * Add a bookmark
     *
     * Options: "extended" (description), "tags" (array, or a string of
     * tags separated by spaces; at most 100), "dt" (creation time, UTC,
     * "2010-12-11T19:48:02Z"), "replace" (bool; false makes the call fail
     * when the URL is already bookmarked), "shared" (bool; false keeps
     * the bookmark private), "toread" (bool).
     *
     * @param  string $url
     * @param  string $title
     * @param  array  $options
     * @return void
     * @throws Zend_Service_Pinboard_Exception
     */
    public function addPost($url, $title, array $options = [])
    {
        $params = ['url' => (string) $url, 'description' => (string) $title];

        foreach (['extended', 'dt'] as $name) {
            if (isset($options[$name])) {
                $params[$name] = (string) $options[$name];
            }
        }
        if (isset($options['tags'])) {
            $params['tags'] = $this->_tags($options['tags']);
        }
        foreach (['replace', 'shared', 'toread'] as $name) {
            if (isset($options[$name])) {
                $params[$name] = $options[$name] ? 'yes' : 'no';
            }
        }

        $this->_checkResult($this->call('posts/add', $params));
    }

    /**
     * Delete a bookmark
     *
     * @param  string $url
     * @return void
     * @throws Zend_Service_Pinboard_Exception
     */
    public function deletePost($url)
    {
        $this->_checkResult($this->call('posts/delete', ['url' => (string) $url]));
    }

    /**
     * Get the bookmarks of one day, or the bookmark of a URL
     *
     * Options: "tag" (array or string, at most 3 tags), "dt" (UTC date,
     * "2010-12-11"; the default is the day of the most recent bookmark),
     * "url", "meta" (bool: add the change detection signature).
     *
     * @param  array $options
     * @return array List of bookmarks
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getPosts(array $options = [])
    {
        $params = [];
        if (isset($options['tag'])) {
            $params['tag'] = $this->_tags($options['tag']);
        }
        foreach (['dt', 'url'] as $name) {
            if (isset($options[$name])) {
                $params[$name] = (string) $options[$name];
            }
        }
        if (isset($options['meta'])) {
            $params['meta'] = $options['meta'] ? 'yes' : 'no';
        }

        return $this->_posts($this->call('posts/get', $params));
    }

    /**
     * Get the most recent bookmarks
     *
     * @param  array|string|null $tag   At most 3 tags
     * @param  int               $count 1 to 100
     * @return array List of bookmarks
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getRecentPosts($tag = null, $count = 15)
    {
        $params = ['count' => (int) $count];
        if ($tag !== null) {
            $params['tag'] = $this->_tags($tag);
        }

        return $this->_posts($this->call('posts/recent', $params));
    }

    /**
     * Get all bookmarks of the account
     *
     * Options: "tag" (array or string, at most 3 tags), "start" (offset),
     * "results" (number of bookmarks), "fromdt" and "todt" (UTC times,
     * "2010-12-11T19:48:02Z"), "meta" (bool).
     *
     * @param  array $options
     * @return array List of bookmarks
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getAllPosts(array $options = [])
    {
        $params = [];
        if (isset($options['tag'])) {
            $params['tag'] = $this->_tags($options['tag']);
        }
        foreach (['start', 'results'] as $name) {
            if (isset($options[$name])) {
                $params[$name] = (int) $options[$name];
            }
        }
        foreach (['fromdt', 'todt'] as $name) {
            if (isset($options[$name])) {
                $params[$name] = (string) $options[$name];
            }
        }
        if (isset($options['meta'])) {
            $params['meta'] = $options['meta'] ? 1 : 0;
        }

        return $this->_posts($this->call('posts/all', $params));
    }

    /**
     * Get the number of bookmarks per day
     *
     * @param  array|string|null $tag At most 3 tags
     * @return array Date ("2010-12-11") => number of bookmarks
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getDates($tag = null)
    {
        $params = [];
        if ($tag !== null) {
            $params['tag'] = $this->_tags($tag);
        }
        $xml = $this->call('posts/dates', $params);

        $dates = [];
        foreach ($xml->date as $date) {
            $dates[(string) $date['date']] = (int) $date['count'];
        }

        return $dates;
    }

    /**
     * Get the tags the service suggests for a URL
     *
     * @param  string $url
     * @return array "popular" => tags used by others, "recommended" => tags from the account
     * @throws Zend_Service_Pinboard_Exception
     */
    public function suggestTags($url)
    {
        $xml = $this->call('posts/suggest', ['url' => (string) $url]);

        $suggested = ['popular' => [], 'recommended' => []];
        foreach ($xml->popular as $tag) {
            $suggested['popular'][] = (string) $tag;
        }
        foreach ($xml->recommended as $tag) {
            $suggested['recommended'][] = (string) $tag;
        }

        return $suggested;
    }

    /**
     * Get the tags of the account
     *
     * @return array Tag => number of bookmarks
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getTags()
    {
        $xml = $this->call('tags/get');

        $tags = [];
        foreach ($xml->tag as $tag) {
            $tags[(string) $tag['tag']] = (int) $tag['count'];
        }

        return $tags;
    }

    /**
     * Delete a tag
     *
     * @param  string $tag
     * @return void
     * @throws Zend_Service_Pinboard_Exception
     */
    public function deleteTag($tag)
    {
        $this->_checkResult($this->call('tags/delete', ['tag' => (string) $tag]));
    }

    /**
     * Rename a tag, or merge it into another one
     *
     * @param  string $old
     * @param  string $new
     * @return void
     * @throws Zend_Service_Pinboard_Exception
     */
    public function renameTag($old, $new)
    {
        $this->_checkResult($this->call('tags/rename', ['old' => (string) $old, 'new' => (string) $new]));
    }

    /**
     * Get the secret key that gives access to the private RSS feeds
     *
     * @return string
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getUserSecret()
    {
        return trim((string) $this->call('user/secret'));
    }

    /**
     * Get the API token of the account, without the user name
     *
     * @return string
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getApiToken()
    {
        return trim((string) $this->call('user/api_token'));
    }

    /**
     * Get the list of the notes of the account, without their text
     *
     * @return array List of notes
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getNotes()
    {
        $xml = $this->call('notes/list');

        $notes = [];
        foreach ($xml->note as $note) {
            $notes[] = $this->_note($note);
        }

        return $notes;
    }

    /**
     * Get a note with its text
     *
     * @param  string $id
     * @return array
     * @throws Zend_Service_Pinboard_Exception
     */
    public function getNote($id)
    {
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9]+$/', $id)) {
            require_once 'Zend/Service/Pinboard/Exception.php';
            throw new Zend_Service_Pinboard_Exception('The id of a note consists of letters and digits');
        }

        return $this->_note($this->call('notes/' . $id));
    }

    /**
     * Call a method of the API
     *
     * @param  string $method Path of the method, e.g. "posts/recent"
     * @param  array  $params Parameters of the method
     * @return SimpleXMLElement Root element of the response
     * @throws Zend_Service_Pinboard_Exception
     */
    public function call($method, array $params = [])
    {
        require_once 'Zend/Service/Pinboard/Exception.php';

        if (!is_string($method) || !preg_match('#^[a-z]+/[A-Za-z0-9_]+$#', $method)) {
            throw new Zend_Service_Pinboard_Exception(
                'A Pinboard API method has the form "group/method", e.g. "posts/recent"'
            );
        }
        if (isset($params['format']) || isset($params['auth_token'])) {
            throw new Zend_Service_Pinboard_Exception(
                'The parameters "format" and "auth_token" cannot be used: the response is read as XML and the client adds the token'
            );
        }
        if ($this->_authToken === null && $this->_username === null) {
            throw new Zend_Service_Pinboard_Exception('The Pinboard API needs an API token or a user name and a password');
        }

        $client = self::getHttpClient();
        $client->resetParameters();
        $client->setUri($this->_uri . $method);
        if ($this->_authToken !== null) {
            $params['auth_token'] = $this->_authToken;
            $client->setAuth(false);
        } else {
            $client->setAuth($this->_username, $this->_password);
        }
        $client->setParameterGet($params);

        try {
            $response = $client->request(Zend_Http_Client::GET);
        } catch (Zend_Http_Client_Exception $e) {
            throw new Zend_Service_Pinboard_Exception('The Pinboard API could not be reached: ' . $e->getMessage(), 0, $e);
        }

        return $this->_parseResponse($response);
    }

    /**
     * @param  Zend_Http_Response $response
     * @return SimpleXMLElement
     * @throws Zend_Service_Pinboard_Exception
     */
    protected function _parseResponse(Zend_Http_Response $response)
    {
        $status = $response->getStatus();

        if ($status == 429) {
            throw new Zend_Service_Pinboard_Exception(
                'The Pinboard API refused the request: too many requests. Wait before the next call.',
                $status
            );
        }
        if ($status == 401 || $status == 403) {
            throw new Zend_Service_Pinboard_Exception('The Pinboard API did not accept the credentials', $status);
        }
        if (!$response->isSuccessful()) {
            throw new Zend_Service_Pinboard_Exception('The Pinboard API answered with HTTP status ' . $status, $status);
        }

        require_once 'Zend/Xml/Security.php';

        $xml  = false;
        $body = trim($response->getBody());
        if ($body !== '') {
            try {
                $xml = Zend_Xml_Security::scan($body);
            } catch (Zend_Xml_Exception $e) {
                // not XML: reported below
            }
        }
        if (!$xml instanceof SimpleXMLElement) {
            throw new Zend_Service_Pinboard_Exception('The Pinboard API returned no XML response', $status);
        }

        return $xml;
    }

    /**
     * The methods that change something answer with the result "done",
     * or with a text that says what went wrong
     *
     * @param  SimpleXMLElement $xml
     * @return void
     * @throws Zend_Service_Pinboard_Exception
     */
    protected function _checkResult(SimpleXMLElement $xml)
    {
        $result = isset($xml['code']) ? (string) $xml['code'] : trim((string) $xml);
        if ($xml->getName() !== 'result' || $result !== 'done') {
            require_once 'Zend/Service/Pinboard/Exception.php';
            throw new Zend_Service_Pinboard_Exception(
                'The Pinboard API reported: ' . ($result !== '' ? $result : 'no result')
            );
        }
    }

    /**
     * Get the list of bookmarks from a response. A bookmark has the
     * attributes of the post element as keys; the tags are an array under
     * "tags", "shared" and "toread" are booleans when the service sent them.
     *
     * @param  SimpleXMLElement $xml
     * @return array
     */
    protected function _posts(SimpleXMLElement $xml)
    {
        $posts = [];
        foreach ($xml->post as $element) {
            $post = [];
            foreach ($element->attributes() as $name => $value) {
                $post[(string) $name] = (string) $value;
            }
            if (!isset($post['href'])) {
                continue;
            }

            $tags = isset($post['tag']) ? $post['tag'] : '';
            unset($post['tag']);
            $post['tags'] = preg_split('/\s+/', $tags, -1, PREG_SPLIT_NO_EMPTY);

            foreach (['shared', 'toread'] as $flag) {
                if (isset($post[$flag])) {
                    $post[$flag] = ($post[$flag] === 'yes');
                }
            }
            $posts[] = $post;
        }

        return $posts;
    }

    /**
     * @param  SimpleXMLElement $element note element
     * @return array id, title, hash, created_at, updated_at, length and, for a single note, text
     */
    protected function _note(SimpleXMLElement $element)
    {
        $note = ['id' => (string) $element['id']];
        foreach ($element->children() as $child) {
            $name        = $child->getName();
            $note[$name] = ($name === 'length') ? (int) $child : (string) $child;
        }

        return $note;
    }

    /**
     * @param  array|string $tags
     * @return string Tags separated by spaces
     * @throws Zend_Service_Pinboard_Exception
     */
    protected function _tags($tags)
    {
        if (is_array($tags)) {
            foreach ($tags as $tag) {
                if (preg_match('/[\s,]/', (string) $tag)) {
                    require_once 'Zend/Service/Pinboard/Exception.php';
                    throw new Zend_Service_Pinboard_Exception('A tag must not contain whitespace or commas');
                }
            }
            $tags = implode(' ', array_map('strval', $tags));
        }

        return trim((string) $tags);
    }
}
