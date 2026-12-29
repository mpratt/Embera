<?php
/**
 * GraflyTest.php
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
 * Test the Grafly Provider
 */
final class GraflyTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://grafly.com/indicators/gdp-per-capita',
            'https://grafly.com/embed?output=chart&indicator=accessToElectricity&entities=GRC%2CBGR%2CKOR&viz=columns&from=2024&to=2024',
        ],
        'invalid_urls' => [
            'https://grafly.com/',
            'https://grafly.com/embed',
            'https://grafly.com/indicators/',
        ],
        'normalize_urls' => [
            'http://grafly.com/indicators/gdp-per-capita' => 'https://grafly.com/indicators/gdp-per-capita',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Grafly', [ 'width' => 480, 'height' => 270]);
    }
}
