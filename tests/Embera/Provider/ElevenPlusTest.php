<?php
/**
 * ElevenPlusTest.php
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
 * Test the ElevenPlus Provider
 */
final class ElevenPlusTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://11plus.co/fan-arena/T4QBUHG9W',
            'https://11plus.co/fan-arena/T4QBYKZWO',
        ],
        'invalid_urls' => [
            'https://11plus.co/',
            'https://11plus.co/fan-arena',
        ],
        'normalize_urls' => [
            'http://11plus.co/fan-arena/T4QBUHG9W' => 'https://11plus.co/fan-arena/T4QBUHG9W',
            'https://11plus.co/fan-arena/T4QBUHG9W?utm_source=a' => 'https://11plus.co/fan-arena/T4QBUHG9W',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('ElevenPlus', [ 'width' => 480, 'height' => 270]);
    }
}
