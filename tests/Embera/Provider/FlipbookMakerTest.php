<?php
/**
 * FlipbookMakerTest.php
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
 * Test the FlipbookMaker Provider
 */
final class FlipbookMakerTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://flipbookmaker.co/v/sample-magazine',
            'https://flipbookmaker.co/v/sample-catalog',
        ],
        'invalid_urls' => [
            'https://flipbookmaker.co/',
            'https://flipbookmaker.co/v',
        ],
        'normalize_urls' => [
            'http://flipbookmaker.co/v/sample-magazine' => 'https://flipbookmaker.co/v/sample-magazine',
            'https://flipbookmaker.co/v/sample-magazine?utm_source=a' => 'https://flipbookmaker.co/v/sample-magazine',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('FlipbookMaker', [ 'width' => 480, 'height' => 270]);
    }
}
