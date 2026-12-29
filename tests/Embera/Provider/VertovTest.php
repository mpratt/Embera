<?php
/**
 * VertovTest.php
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
 * Test the Vertov Provider
 */
final class VertovTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://vertov.app/24ceaacc',
            'https://vertov.app/f390375d',
        ],
        'invalid_urls' => [
            'https://vertov.app/',
            'https://vertov.app/embed',
        ],
        'normalize_urls' => [
            'http://vertov.app/24ceaacc' => 'https://vertov.app/24ceaacc',
            'https://vertov.app/24ceaacc?utm_source=a' => 'https://vertov.app/24ceaacc',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Vertov', [ 'width' => 480, 'height' => 270]);
    }
}
