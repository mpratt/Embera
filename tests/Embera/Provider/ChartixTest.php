<?php
/**
 * ChartixTest.php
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
 * Test the Chartix Provider
 */
final class ChartixTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://chartix.com/s/RpwlM3JQpvnSElnitfcFjw',
        ],
        'invalid_urls' => [
            'https://chartix.com/',
            'https://chartix.com/s',
        ],
        'normalize_urls' => [
            'http://chartix.com/s/RpwlM3JQpvnSElnitfcFjw' => 'https://chartix.com/s/RpwlM3JQpvnSElnitfcFjw',
            'https://chartix.com/s/RpwlM3JQpvnSElnitfcFjw?utm_source=a' => 'https://chartix.com/s/RpwlM3JQpvnSElnitfcFjw',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Chartix', [ 'width' => 480, 'height' => 270]);
    }
}
