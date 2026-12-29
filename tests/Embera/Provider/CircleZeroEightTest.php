<?php
/**
 * CircleZeroEightTest.php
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
 * Test the CircleZeroEight Provider
 */
final class CircleZeroEightTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.circlezeroeight.com/features/jamal-musiala',
        ],
        'invalid_urls' => [
            'https://www.circlezeroeight.com/',
            'https://www.circlezeroeight.com/features',
        ],
        'normalize_urls' => [
            'http://www.circlezeroeight.com/features/jamal-musiala' => 'https://www.circlezeroeight.com/features/jamal-musiala',
            'https://www.circlezeroeight.com/features/jamal-musiala?utm_source=a' => 'https://www.circlezeroeight.com/features/jamal-musiala',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('CircleZeroEight', [ 'width' => 480, 'height' => 270]);
    }
}
