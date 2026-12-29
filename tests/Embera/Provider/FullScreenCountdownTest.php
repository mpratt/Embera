<?php
/**
 * FullScreenCountdownTest.php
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
 * Test the FullScreenCountdown Provider
 */
final class FullScreenCountdownTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://fullscreencountdown.com/?days=1',
        ],
        'invalid_urls' => [
            'https://fullscreencountdown.com/',
            'https://fullscreencountdown.com',
        ],
        'normalize_urls' => [
            'http://fullscreencountdown.com/?days=1' => 'https://fullscreencountdown.com/?days=1',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('FullScreenCountdown', [ 'width' => 480, 'height' => 270]);
    }
}
