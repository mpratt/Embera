<?php
/**
 * MadoTest.php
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
 * Test the Mado Provider
 */
final class MadoTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://mado.show/d/2pbk6fzxpp3m',
        ],
        'invalid_urls' => [
            'https://mado.show/',
            'https://mado.show/d',
        ],
        'normalize_urls' => [
            'http://mado.show/d/2pbk6fzxpp3m' => 'https://mado.show/d/2pbk6fzxpp3m',
            'https://mado.show/d/2pbk6fzxpp3m?utm_source=a' => 'https://mado.show/d/2pbk6fzxpp3m',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Mado', [ 'width' => 480, 'height' => 270]);
    }
}
