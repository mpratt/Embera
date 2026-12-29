<?php
/**
 * CanvasteraTest.php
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
 * Test the Canvastera Provider
 */
final class CanvasteraTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://canvastera.com/s/hEafDEZFB',
        ],
        'invalid_urls' => [
            'https://canvastera.com/',
            'https://canvastera.com/s',
        ],
        'normalize_urls' => [
            'http://canvastera.com/s/hEafDEZFB' => 'https://canvastera.com/s/hEafDEZFB',
            'https://canvastera.com/s/hEafDEZFB?utm_source=a' => 'https://canvastera.com/s/hEafDEZFB',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Canvastera', [ 'width' => 480, 'height' => 270]);
    }
}
