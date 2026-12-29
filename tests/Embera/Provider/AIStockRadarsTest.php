<?php
/**
 * AIStockRadarsTest.php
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
 * Test the AIStockRadars Provider
 */
final class AIStockRadarsTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.aistockradars.com/company/usar',
        ],
        'invalid_urls' => [
            'https://www.aistockradars.com/',
            'https://www.aistockradars.com/company',
        ],
        'normalize_urls' => [
            'http://www.aistockradars.com/company/usar' => 'https://www.aistockradars.com/company/usar',
            'https://www.aistockradars.com/company/usar?utm_source=a' => 'https://www.aistockradars.com/company/usar',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('AIStockRadars', [ 'width' => 480, 'height' => 270]);
    }
}
