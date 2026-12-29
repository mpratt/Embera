<?php
/**
 * AmChartsTest.php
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
 * Test the AmCharts Provider
 */
final class AmChartsTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://amcharts.page/am/globe',
            'https://chart.amcharts.com/am/globe',
        ],
        'invalid_urls' => [
            'https://amcharts.page',
            'https://amcharts.page/am',
        ],
        'normalize_urls' => [
            'http://amcharts.page/am/globe/?a=b' => 'https://amcharts.page/am/globe',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('AmCharts', [ 'width' => 480, 'height' => 270]);
    }
}
