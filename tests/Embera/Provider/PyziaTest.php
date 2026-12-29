<?php
/**
 * PyziaTest.php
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
 * Test the Pyzia Provider
 */
final class PyziaTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.pyzia.app/dashboard?ind=MAC_ECON_GDP_PCAP&entities=united-states,china&start=2000&end=2024',
        ],
        'invalid_urls' => [
            'https://www.pyzia.app/',
            'https://www.pyzia.app/dashboard',
        ],
        'normalize_urls' => [
            'http://www.pyzia.app/dashboard?ind=MAC_ECON_GDP_PCAP&entities=united-states,china&start=2000&end=2024' => 'https://www.pyzia.app/dashboard?ind=MAC_ECON_GDP_PCAP&entities=united-states,china&start=2000&end=2024',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Pyzia', [ 'width' => 480, 'height' => 270]);
    }
}
