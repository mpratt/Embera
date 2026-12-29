<?php
/**
 * TheMapsDailyTest.php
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
 * Test the TheMapsDaily Provider
 */
final class TheMapsDailyTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://themapsdaily.com/posts/in-infant-mortality-rate',
            'https://themapsdaily.com/posts/in-gross-state-domestic-product',
        ],
        'invalid_urls' => [
            'https://themapsdaily.com/',
            'https://themapsdaily.com/posts',
        ],
        'normalize_urls' => [
            'http://themapsdaily.com/posts/in-infant-mortality-rate' => 'https://themapsdaily.com/posts/in-infant-mortality-rate',
            'https://themapsdaily.com/posts/in-infant-mortality-rate?utm_source=a' => 'https://themapsdaily.com/posts/in-infant-mortality-rate',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('TheMapsDaily', [ 'width' => 480, 'height' => 270]);
    }
}
