<?php
/**
 * StillhavenTest.php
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
 * Test the Stillhaven Provider
 */
final class StillhavenTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://play.stillhaven.io/s/stillhaven-videos/aeaefa8d799f8877',
            'https://play.stillhaven.io/e/stillhaven-videos/aeaefa8d799f8877',
        ],
        'invalid_urls' => [
            'https://play.stillhaven.io/',
            'https://play.stillhaven.io/s/stillhaven-videos',
        ],
        'normalize_urls' => [
            'http://play.stillhaven.io/s/stillhaven-videos/aeaefa8d799f8877' => 'https://play.stillhaven.io/s/stillhaven-videos/aeaefa8d799f8877',
            'https://play.stillhaven.io/s/stillhaven-videos/aeaefa8d799f8877?utm_source=a' => 'https://play.stillhaven.io/s/stillhaven-videos/aeaefa8d799f8877',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Stillhaven', [ 'width' => 480, 'height' => 270]);
    }
}
