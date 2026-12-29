<?php
/**
 * NetforgeTest.php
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
 * Test the Netforge Provider
 */
final class NetforgeTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://netforge.ai/b/example-arista-spine-leaf-data-center-mwzbbk',
        ],
        'invalid_urls' => [
            'https://netforge.ai/',
            'https://netforge.ai/b',
        ],
        'normalize_urls' => [
            'http://netforge.ai/b/example-arista-spine-leaf-data-center-mwzbbk' => 'https://netforge.ai/b/example-arista-spine-leaf-data-center-mwzbbk',
            'https://netforge.ai/b/example-arista-spine-leaf-data-center-mwzbbk?utm_source=a' => 'https://netforge.ai/b/example-arista-spine-leaf-data-center-mwzbbk',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Netforge', [ 'width' => 480, 'height' => 270]);
    }
}
