<?php
/**
 * ThreadsTest.php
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
 * Test the Threads Provider
 */
final class ThreadsTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.threads.com/@zuck/post/CuP48CiS5sx',
            'https://www.threads.com/t/CuP48CiS5sx',
            'https://www.threads.net/@zuck/post/CuP48CiS5sx',
        ],
        'invalid_urls' => [
            'https://www.threads.com',
            'https://www.threads.com/@zuck',
            'https://www.threads.com/@zuck/post',
            'https://www.threads.com/t/',
        ],
        'normalize_urls' => [
            'http://www.threads.com/@zuck/post/CuP48CiS5sx/?a=b' => 'https://www.threads.com/@zuck/post/CuP48CiS5sx',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Threads', [ 'width' => 480, 'height' => 270]);
    }
}
