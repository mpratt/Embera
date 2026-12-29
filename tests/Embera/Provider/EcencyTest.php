<?php
/**
 * EcencyTest.php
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
 * Test the Ecency Provider
 */
final class EcencyTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://ecency.com/@ecency/search-on-ecency-just-got',
        ],
        'invalid_urls' => [
            'https://ecency.com/',
            'https://ecency.com/@ecency',
        ],
        'normalize_urls' => [
            'http://ecency.com/@ecency/search-on-ecency-just-got' => 'https://ecency.com/@ecency/search-on-ecency-just-got',
            'https://ecency.com/@ecency/search-on-ecency-just-got?utm_source=a' => 'https://ecency.com/@ecency/search-on-ecency-just-got',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Ecency', [ 'width' => 480, 'height' => 270]);
    }
}
