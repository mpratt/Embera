<?php
/**
 * NoticiasCapitalTorreonTest.php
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
 * Test the NoticiasCapitalTorreon Provider
 */
final class NoticiasCapitalTorreonTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://noticias.capitaltorreon.com/papers/xmm-newton-resuelve-chorros-de-rayos-x-de-escala-parsec-en-el-ebf6e',
        ],
        'invalid_urls' => [
            'https://noticias.capitaltorreon.com/',
            'https://noticias.capitaltorreon.com/papers',
        ],
        'normalize_urls' => [
            'http://noticias.capitaltorreon.com/papers/xmm-newton-resuelve-chorros-de-rayos-x-de-escala-parsec-en-el-ebf6e' => 'https://noticias.capitaltorreon.com/papers/xmm-newton-resuelve-chorros-de-rayos-x-de-escala-parsec-en-el-ebf6e',
            'https://noticias.capitaltorreon.com/papers/xmm-newton-resuelve-chorros-de-rayos-x-de-escala-parsec-en-el-ebf6e?utm_source=a' => 'https://noticias.capitaltorreon.com/papers/xmm-newton-resuelve-chorros-de-rayos-x-de-escala-parsec-en-el-ebf6e',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('NoticiasCapitalTorreon', [ 'width' => 480, 'height' => 270]);
    }
}
