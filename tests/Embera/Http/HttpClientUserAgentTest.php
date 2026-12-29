<?php
/**
 * HttpClientUserAgentTest.php
 *
 * @package Tests
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace Embera\Http;

use PHPUnit\Framework\TestCase;

/**
 * Runs a local http server that responds with the user agent of the request
 */
final class HttpClientUserAgentTest extends TestCase
{
    /** @var resource|null */
    protected $server;

    /** @var string */
    protected $url = '';

    protected function setUp(): void
    {
        if (!function_exists('proc_open')) {
            $this->markTestSkipped('proc_open is required');
        }

        $code = '$server = stream_socket_server("tcp://127.0.0.1:0");'
            . 'echo "HOST=" . stream_socket_get_name($server, false) . "\n";'
            . 'while (true) {'
            . '    if (!$client = @stream_socket_accept($server, 30)) { continue; }'
            . '    preg_match("~^User-Agent: (.*?)\r?$~mi", fread($client, 8192), $m);'
            . '    fwrite($client, "HTTP/1.1 200 OK\r\nContent-Length: " . strlen($m[1]) . "\r\nConnection: close\r\n\r\n" . $m[1]);'
            . '    fclose($client);'
            . '}';

        $this->server = proc_open(
            [PHP_BINARY, '-r', $code],
            [1 => ['pipe', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes
        );

        stream_set_timeout($pipes['1'], 10);
        while (($line = fgets($pipes['1'])) !== false) {
            if (preg_match('~^HOST=(\S+)~', $line, $m)) {
                $this->url = 'http://' . $m['1'] . '/';
                break;
            }
        }

        $this->assertNotEmpty($this->url, 'The local http server did not start');
    }

    protected function tearDown(): void
    {
        if ($this->server) {
            proc_terminate($this->server);
            proc_close($this->server);
        }
    }

    /** @return array<string, array<int, bool>> */
    public static function transports(): array
    {
        return ['curl' => [true], 'file_get_contents' => [false]];
    }

    /** @dataProvider transports */
    public function testRequestUserAgentReplacesTheConfiguredOne(bool $useCurl): void
    {
        if ($useCurl && !function_exists('curl_init')) {
            $this->markTestSkipped('The curl extension is required');
        }

        $http = new HttpClient([
            'use_curl' => $useCurl,
            'user_agent' => 'Configured',
            'curl_params' => $useCurl ? [CURLOPT_TIMEOUT => 10, CURLOPT_PROXY => ''] : [],
        ]);

        $this->assertEquals('Configured', $http->fetch($this->url));
        $this->assertEquals('Request', $http->fetch($this->url, ['user_agent' => 'Request']));
        $this->assertEquals('Configured', $http->fetch($this->url));
    }

    /** @dataProvider transports */
    public function testTransportParamsHavePriority(bool $useCurl): void
    {
        if ($useCurl && !function_exists('curl_init')) {
            $this->markTestSkipped('The curl extension is required');
        }

        $http = new HttpClient([
            'use_curl' => $useCurl,
            'curl_params' => $useCurl ? [CURLOPT_TIMEOUT => 10, CURLOPT_PROXY => '', CURLOPT_USERAGENT => 'Custom'] : [],
            'file_get_contents_params' => ['user_agent' => 'Custom'],
        ]);

        $this->assertEquals('Custom', $http->fetch($this->url, ['user_agent' => 'Request']));
    }
}
