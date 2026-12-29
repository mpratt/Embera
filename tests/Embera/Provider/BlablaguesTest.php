<?php
/**
 * BlablaguesTest.php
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
 * Test the Blablagues Provider
 */
final class BlablaguesTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://api.blablagues.net/widget',
            'https://api.blablagues.net/widget?rub=blagues',
        ],
        'invalid_urls' => [
            'https://api.blablagues.net/',
            'https://api.blablagues.net/other',
        ],
        'normalize_urls' => [
            'http://api.blablagues.net/widget' => 'https://api.blablagues.net/widget',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Blablagues', [ 'width' => 480, 'height' => 270]);
    }
}
