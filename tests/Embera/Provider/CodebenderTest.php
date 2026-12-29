<?php
/**
 * CodebenderTest.php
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
 * Test the Codebender Provider
 */
final class CodebenderTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://codebender.cc/project?id=1000001',
        ],
        'invalid_urls' => [
            'https://codebender.cc/',
            'https://codebender.cc/project',
            'https://codebender.cc/user?id=2',
        ],
        'normalize_urls' => [
            'http://codebender.cc/project?id=1000001' => 'https://codebender.cc/project?id=1000001',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Codebender', [ 'width' => 480, 'height' => 270]);
    }
}
