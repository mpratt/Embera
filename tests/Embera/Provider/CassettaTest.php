<?php
/**
 * CassettaTest.php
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
 * Test the Cassetta Provider
 */
final class CassettaTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.cassetta.fm/post/Wke7fkETj4hN5MVfDdik',
        ],
        'invalid_urls' => [
            'https://www.cassetta.fm/',
            'https://www.cassetta.fm/station/fictional',
        ],
        'normalize_urls' => [
            'http://www.cassetta.fm/post/Wke7fkETj4hN5MVfDdik' => 'https://www.cassetta.fm/post/Wke7fkETj4hN5MVfDdik',
            'https://www.cassetta.fm/post/Wke7fkETj4hN5MVfDdik?utm_source=a' => 'https://www.cassetta.fm/post/Wke7fkETj4hN5MVfDdik',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Cassetta', [ 'width' => 480, 'height' => 270]);
    }
}
