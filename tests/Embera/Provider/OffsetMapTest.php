<?php
/**
 * OffsetMapTest.php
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
 * Test the OffsetMap Provider
 */
final class OffsetMapTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://offsetmap.com/embed/chart',
            'https://offsetmap.com/embed/map',
        ],
        'invalid_urls' => [
            'https://offsetmap.com/',
            'https://offsetmap.com/embed',
        ],
        'normalize_urls' => [
            'http://offsetmap.com/embed/chart' => 'https://offsetmap.com/embed/chart',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('OffsetMap', [ 'width' => 480, 'height' => 270]);
    }
}
