<?php
/**
 * MatcheTest.php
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
 * Test the Matche Provider
 */
final class MatcheTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.matche.co.uk/embed/films/cd1d7a8c-4d7b-4fce-97e6-157bd2b7f2b9',
        ],
        'invalid_urls' => [
            'https://www.matche.co.uk/',
            'https://www.matche.co.uk/embed/films',
        ],
        'normalize_urls' => [
            'http://www.matche.co.uk/embed/films/cd1d7a8c-4d7b-4fce-97e6-157bd2b7f2b9' => 'https://www.matche.co.uk/embed/films/cd1d7a8c-4d7b-4fce-97e6-157bd2b7f2b9',
            'https://www.matche.co.uk/embed/films/cd1d7a8c-4d7b-4fce-97e6-157bd2b7f2b9?utm_source=a' => 'https://www.matche.co.uk/embed/films/cd1d7a8c-4d7b-4fce-97e6-157bd2b7f2b9',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Matche', [ 'width' => 480, 'height' => 270]);
    }
}
