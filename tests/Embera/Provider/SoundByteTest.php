<?php
/**
 * SoundByteTest.php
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
 * Test the SoundByte Provider
 */
final class SoundByteTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://soundbyte.ai/share/a05bc0e38a13',
        ],
        'invalid_urls' => [
            'https://soundbyte.ai/',
            'https://soundbyte.ai/share',
        ],
        'normalize_urls' => [
            'http://soundbyte.ai/share/a05bc0e38a13' => 'https://soundbyte.ai/share/a05bc0e38a13',
            'https://soundbyte.ai/share/a05bc0e38a13?utm_source=a' => 'https://soundbyte.ai/share/a05bc0e38a13',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('SoundByte', [ 'width' => 480, 'height' => 270]);
    }
}
