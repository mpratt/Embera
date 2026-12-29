<?php
/**
 * FaxoTest.php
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
 * Test the Faxo Provider
 */
final class FaxoTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://faxo.com/some-post-4415946',
        ],
        'invalid_urls' => [
            'https://faxo.com/',
            'https://faxo.com/cookingwith2',
        ],
        'normalize_urls' => [
            'http://faxo.com/some-post-4415946' => 'https://faxo.com/some-post-4415946',
            'https://faxo.com/some-post-4415946?utm_source=a' => 'https://faxo.com/some-post-4415946',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Faxo', [ 'width' => 480, 'height' => 270]);
    }
}
