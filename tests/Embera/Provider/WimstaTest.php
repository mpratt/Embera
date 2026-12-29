<?php
/**
 * WimstaTest.php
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
 * Test the Wimsta Provider
 */
final class WimstaTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://wimsta.com/bmi-calculator/',
            'https://wimsta.com/embed/tdee/',
        ],
        'invalid_urls' => [
            'https://wimsta.com/',
            'https://wimsta.com/embed/',
        ],
        'normalize_urls' => [
            'http://wimsta.com/bmi-calculator/' => 'https://wimsta.com/bmi-calculator/',
            'https://wimsta.com/bmi-calculator/?utm_source=a' => 'https://wimsta.com/bmi-calculator/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Wimsta', [ 'width' => 480, 'height' => 270]);
    }
}
