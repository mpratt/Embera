<?php
/**
 * WikitolicaTest.php
 *
 * @package Embera
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Embera\Provider;

use Embera\ProviderTester;

/**
 * Test the Wikitolica Provider
 */
final class WikitolicaTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.wikitolica.com/a/amor/',
        ],
        'invalid_urls' => [
            'https://www.wikitolica.com/',
            'https://www.wikitolica.com/a/',
        ],
        'normalize_urls' => [
            'http://www.wikitolica.com/a/amor/' => 'https://www.wikitolica.com/a/amor/',
            'https://www.wikitolica.com/a/amor/?utm_source=a' => 'https://www.wikitolica.com/a/amor/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Wikitolica', [ 'width' => 480, 'height' => 270]);
    }
}
