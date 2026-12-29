<?php
/**
 * SportScoreTest.php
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
 * Test the SportScore Provider
 */
final class SportScoreTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://sportscore.com/football/competition/england/english-premier-league/jednm9whz0ryox8/',
        ],
        'invalid_urls' => [
            'https://sportscore.com/',
            'https://sportscore.com/football/',
            'https://sportscore.com/football/competition/',
        ],
        'normalize_urls' => [
            'http://sportscore.com/football/competition/england/english-premier-league/jednm9whz0ryox8/' => 'https://sportscore.com/football/competition/england/english-premier-league/jednm9whz0ryox8/',
            'https://sportscore.com/football/competition/england/english-premier-league/jednm9whz0ryox8/?utm_source=a' => 'https://sportscore.com/football/competition/england/english-premier-league/jednm9whz0ryox8/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('SportScore', [ 'width' => 480, 'height' => 270]);
    }
}
