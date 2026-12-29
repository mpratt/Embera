<?php
/**
 * HttpClientCertificateTest.php
 *
 * @package Tests
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace Embera\Http;

use Embera\Embera;
use Exception;
use PHPUnit\Framework\TestCase;

/**
 * Runs a local https server with a self-signed certificate for localhost
 */
final class HttpClientCertificateTest extends TestCase
{
    /** @var resource|null */
    protected $server;

    /** @var string */
    protected $certificate = '';

    /** @var int */
    protected $port = 0;

    protected function setUp(): void
    {
        if (!function_exists('curl_init') || !function_exists('openssl_pkey_new') || !function_exists('proc_open')) {
            $this->markTestSkipped('The curl and openssl extensions and proc_open are required');
        }

        $this->certificate = tempnam(sys_get_temp_dir(), 'embera-cert-');
        file_put_contents($this->certificate, implode("\n", [
            '[req]',
            'distinguished_name = dn',
            '[dn]',
            '[ext]',
            'basicConstraints = critical,CA:TRUE',
            'subjectAltName = DNS:localhost',
        ]));

        $options = [
            'config' => $this->certificate,
            'digest_alg' => 'sha256',
            'x509_extensions' => 'ext',
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $key = openssl_pkey_new($options);
        $csr = openssl_csr_new(['commonName' => 'localhost'], $key, $options);
        openssl_x509_export(openssl_csr_sign($csr, null, $key, 1, $options), $certificatePem);
        openssl_pkey_export($key, $keyPem, null, $options);
        file_put_contents($this->certificate, $certificatePem . $keyPem);

        $code = '$context = stream_context_create(["ssl" => ["local_cert" => $argv[1]]]);'
            . '$server = stream_socket_server("tls://127.0.0.1:0", $code, $error, STREAM_SERVER_BIND | STREAM_SERVER_LISTEN, $context);'
            . 'echo "PORT=" . substr(strrchr(stream_socket_get_name($server, false), ":"), 1) . "\n";'
            . 'while (true) {'
            . '    if (!$client = @stream_socket_accept($server, 30)) { continue; }'
            . '    fread($client, 8192);'
            . '    fwrite($client, "HTTP/1.1 200 OK\r\nContent-Length: 2\r\nConnection: close\r\n\r\nok");'
            . '    fclose($client);'
            . '}';

        $this->server = proc_open(
            [PHP_BINARY, '-r', $code, $this->certificate],
            [1 => ['pipe', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes
        );

        stream_set_timeout($pipes['1'], 10);
        while (($line = fgets($pipes['1'])) !== false) {
            if (preg_match('~^PORT=(\d+)~', $line, $m)) {
                $this->port = (int) $m['1'];
                break;
            }
        }

        $this->assertGreaterThan(0, $this->port, 'The local https server did not start');
    }

    protected function tearDown(): void
    {
        if ($this->server) {
            proc_terminate($this->server);
            proc_close($this->server);
        }

        if ($this->certificate) {
            unlink($this->certificate);
        }
    }

    protected function fetch(string $host, array $config = [], array $curlParams = []): string
    {
        $http = new HttpClient($config + [
            'curl_params' => $curlParams + [CURLOPT_TIMEOUT => 10, CURLOPT_PROXY => ''],
        ]);

        return $http->fetch('https://' . $host . ':' . $this->port . '/');
    }

    public function testCertificatesAreNotVerifiedByDefault(): void
    {
        $this->assertEquals('ok', $this->fetch('localhost'));
        $this->assertEquals('ok', $this->fetch('127.0.0.1'));
    }

    public function testVerifySslRejectsUntrustedCertificates(): void
    {
        $this->expectException(Exception::class);
        $this->fetch('localhost', ['verify_ssl' => true]);
    }

    public function testVerifySslRejectsTrustedCertificatesFromAnotherHost(): void
    {
        $this->expectException(Exception::class);
        $this->fetch('127.0.0.1', ['verify_ssl' => true], [CURLOPT_CAINFO => $this->certificate]);
    }

    public function testVerifySslAcceptsTrustedCertificates(): void
    {
        $this->assertEquals('ok', $this->fetch('localhost', ['verify_ssl' => true], [CURLOPT_CAINFO => $this->certificate]));
    }

    public function testCurlParamsOverrideVerifySsl(): void
    {
        $this->assertEquals('ok', $this->fetch('localhost', ['verify_ssl' => true], [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
        ]));
    }

    public function testEmberaPassesVerifySslToTheHttpClient(): void
    {
        $http = new HttpClient();
        new Embera([
            'verify_ssl' => true,
            'curl_params' => [CURLOPT_TIMEOUT => 10, CURLOPT_PROXY => ''],
        ], null, $http);

        $this->expectException(Exception::class);
        $http->fetch('https://localhost:' . $this->port . '/');
    }
}
