<?php
/**
 * OutsetTest.php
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
 * Test the Outset Provider
 */
final class OutsetTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://outset-vtt.gg/compendium/srd-5.2/spells/fireball',
            'https://outset-vtt.gg/compendium/srd-5.2/monsters/owlbear',
        ],
        'invalid_urls' => [
            'https://outset-vtt.gg/',
            'https://outset-vtt.gg/compendium/srd-5.2',
        ],
        'normalize_urls' => [
            'http://outset-vtt.gg/compendium/srd-5.2/spells/fireball' => 'https://outset-vtt.gg/compendium/srd-5.2/spells/fireball',
            'https://outset-vtt.gg/compendium/srd-5.2/spells/fireball?utm_source=a' => 'https://outset-vtt.gg/compendium/srd-5.2/spells/fireball',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Outset', [ 'width' => 480, 'height' => 270]);
    }
}
