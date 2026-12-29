<?php
/**
 * AssistLoopTest.php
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
 * Test the AssistLoop Provider
 */
final class AssistLoopTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://assistloop.ai/embed/canva/2d6e6a62-51f1-4e27-b7bc-1c4fa964cad1',
        ],
        'invalid_urls' => [
            'https://assistloop.ai/',
            'https://assistloop.ai/embed/canva',
        ],
        'normalize_urls' => [
            'http://assistloop.ai/embed/canva/2d6e6a62-51f1-4e27-b7bc-1c4fa964cad1' => 'https://assistloop.ai/embed/canva/2d6e6a62-51f1-4e27-b7bc-1c4fa964cad1',
            'https://assistloop.ai/embed/canva/2d6e6a62-51f1-4e27-b7bc-1c4fa964cad1?utm_source=a' => 'https://assistloop.ai/embed/canva/2d6e6a62-51f1-4e27-b7bc-1c4fa964cad1',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('AssistLoop', [ 'width' => 480, 'height' => 270]);
    }
}
