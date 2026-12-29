<?php
/**
 * SongcardsTest.php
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
 * Test the Songcards Provider
 */
final class SongcardsTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://songcards.io/cards/5ff85b5f-53b0-4d49-8434-02a96cc2c440',
        ],
        'invalid_urls' => [
            'https://songcards.io/',
            'https://songcards.io/cards',
        ],
        'normalize_urls' => [
            'http://songcards.io/cards/5ff85b5f-53b0-4d49-8434-02a96cc2c440' => 'https://songcards.io/cards/5ff85b5f-53b0-4d49-8434-02a96cc2c440',
            'https://songcards.io/cards/5ff85b5f-53b0-4d49-8434-02a96cc2c440?utm_source=a' => 'https://songcards.io/cards/5ff85b5f-53b0-4d49-8434-02a96cc2c440',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Songcards', [ 'width' => 480, 'height' => 270]);
    }
}
