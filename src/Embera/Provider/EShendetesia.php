<?php
/**
 * EShendetesia.php
 *
 * @package Embera
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Embera\Provider;

use Embera\Url;

/**
 * EShendetesia Provider
 * Healthcare directory from Kosovo. The response is of the link type, there is no html to embed.
 *
 * @link https://eshendetesia.com
 */
class EShendetesia extends ProviderAdapter implements ProviderInterface
{
    /** inline {@inheritdoc} */
    protected $endpoint = 'https://eshendetesia.com/api/v1/seo/oembed?format=json';

    /** inline {@inheritdoc} */
    protected static $hosts = [
        'eshendetesia.com',
        'e-shendetesia.com'
    ];

    /** inline {@inheritdoc} */
    protected $allowedParams = [ 'maxwidth', 'maxheight' ];

    /** inline {@inheritdoc} */
    protected $httpsSupport = true;

    /** inline {@inheritdoc} */
    protected $responsiveSupport = false;

    /** inline {@inheritdoc} */
    public function validateUrl(Url $url)
    {
        return (bool) (preg_match('~e-?shendetesia\.com/(businesses|posts|doctor|events|jobs|commerce/product|commerce/classified|services/modules|s)/([^/]+)$~i', (string) $url));
    }

    /** inline {@inheritdoc} */
    public function getEndpoint()
    {
        // Both domains have their own endpoint
        if (preg_match('~^https?://(?:www\.)?e-shendetesia\.com/~i', (string) $this->url)) {
            return 'https://e-shendetesia.com/api/v1/seo/oembed?format=json';
        }

        return (string) $this->endpoint;
    }

    /** inline {@inheritdoc} */
    public function normalizeUrl(Url $url)
    {
        $url->convertToHttps();
        $url->removeQueryString();
        $url->removeLastSlash();

        return $url;
    }
}
