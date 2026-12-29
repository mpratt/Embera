<?php
/**
 * ArtnapTest.php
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
 * Test the Artnap Provider
 */
final class ArtnapTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://artnap.com/artwork/nga-46681',
        ],
        'invalid_urls' => [
            'https://artnap.com/',
            'https://artnap.com/artist/pierre-auguste-renoir',
        ],
        'normalize_urls' => [
            'http://artnap.com/artwork/nga-46681' => 'https://artnap.com/artwork/nga-46681',
            'https://artnap.com/artwork/nga-46681?utm_source=a' => 'https://artnap.com/artwork/nga-46681',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Artnap', [ 'width' => 480, 'height' => 270]);
    }
}
