<?php
/**
 * StrawPollTest.php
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
 * Test the StrawPoll Provider
 */
final class StrawPollTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://strawpoll.com/r/ELbMhcSE',
            'https://strawpoll.com/eNg6RNDvjgA',
            'https://strawpoll.com/polls/eNg6RNDvjgA',
            'https://strawpoll.com/embed/eNg6RNDvjgA',
        ],
        'invalid_urls' => [
            'https://strawpoll.com',
            'https://strawpoll.com/r',
            'https://strawpoll.com/polls/',
            'https://strawpoll.com/other/eNg6RNDvjgA',
        ],
        'normalize_urls' => [
            'http://strawpoll.com/r/ELbMhcSE/?a=b' => 'https://strawpoll.com/r/ELbMhcSE',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('StrawPoll', [ 'width' => 480, 'height' => 270]);
    }
}
