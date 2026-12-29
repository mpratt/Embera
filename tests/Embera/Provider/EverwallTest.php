<?php
/**
 * EverwallTest.php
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
 * Test the Everwall Provider
 */
final class EverwallTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://cdn.everwall.com/hubs/iframe/bkvlmdck/tcruu1cpb9/',
        ],
        'invalid_urls' => [
            'https://cdn.everwall.com/',
            'https://cdn.everwall.com/hubs/iframe/',
        ],
        'normalize_urls' => [
            'http://cdn.everwall.com/hubs/iframe/bkvlmdck/tcruu1cpb9/' => 'https://cdn.everwall.com/hubs/iframe/bkvlmdck/tcruu1cpb9/',
            'https://cdn.everwall.com/hubs/iframe/bkvlmdck/tcruu1cpb9/?utm_source=a' => 'https://cdn.everwall.com/hubs/iframe/bkvlmdck/tcruu1cpb9/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Everwall', [ 'width' => 480, 'height' => 270]);
    }
}
