<?php
/**
 * PulsifyTest.php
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
 * Test the Pulsify Provider
 */
final class PulsifyTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://pulsify.world/tracks/972',
            'https://pulsify.world/artists/aiden/tracks/where-d-that-smart-mouth-go',
        ],
        'invalid_urls' => [
            'https://pulsify.world/',
            'https://pulsify.world/artists/aiden',
        ],
        'normalize_urls' => [
            'http://pulsify.world/tracks/972' => 'https://pulsify.world/tracks/972',
            'https://pulsify.world/tracks/972?utm_source=a' => 'https://pulsify.world/tracks/972',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Pulsify', [ 'width' => 480, 'height' => 270]);
    }
}
