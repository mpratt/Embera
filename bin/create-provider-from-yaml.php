<?php
/**
 * create-provider.php
 *
 * Script that helps create providers and tests
 *
 * @package
 * @author Michael Pratt <pratt@hablarmierda.net>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace Embera\bin;

use Symfony\Component\Yaml\Yaml;

if (php_sapi_name() !== 'cli') {
    exit;
}

date_default_timezone_set('UTC');
require __DIR__.'/../vendor/autoload.php';


$options = getopt('u:', array('url:'));
if (empty($options['u']) && empty($options['url'])) {
    echo 'Usage: php create-provider-from-yaml.php --url=http://www.example.com' . PHP_EOL;
    exit;
}

$url = !empty($options['u']) ? $options['u'] : $options['url'];
$contents = file_get_contents($url);
if (empty($contents)) {
    echo 'Could not fetch the contents of the url' . PHP_EOL;
    exit;
}

$tmpfile = tempnam(sys_get_temp_dir(), 'embera-' . md5($url));
file_put_contents($tmpfile, $contents);

$yaml = Yaml::parse(file_get_contents($tmpfile));
$yaml = end($yaml);

$providerName = trim(str_replace(' ', '', ucwords($yaml['provider_name'])));
$host = null;
$endpoint = null;
foreach ($yaml['endpoints'] as $d) {
    if (isset($d['url'])) {
        $endpoint = trim($d['url']);
    }

    if (isset($d['schemes'])) {
        $hosts = [];
        foreach ($d['schemes'] as $scheme) {
            $hosts[] = parse_url($scheme, PHP_URL_HOST);
        }

        $host = trim(implode('|', $hosts));
    }
}

$output = shell_exec(implode(' ', [
    'php',
    escapeshellarg(__DIR__ . '/create-provider.php'),
    '--provider',
    escapeshellarg($providerName),
    '--host',
    escapeshellarg((string) $host),
    '--endpoint',
    escapeshellarg((string) $endpoint),
]));
echo $output;
