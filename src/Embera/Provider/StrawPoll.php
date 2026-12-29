<?php
/**
 * StrawPoll.php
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
 * StrawPoll Provider
 * Online poll tool. Polls live under /r/{id}, /polls/{id}, /embed/{id} or a link of their own (/{name}).
 *
 * @link https://strawpoll.com
 */
class StrawPoll extends ProviderAdapter implements ProviderInterface
{
    /** inline {@inheritdoc} */
    protected $endpoint = 'https://strawpoll.com/api/oembed';

    /** inline {@inheritdoc} */
    protected static $hosts = [
        'strawpoll.com'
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
        return (bool) (preg_match('~strawpoll\.com/(?:(?:r|polls|embed)/[^/]+|(?!(?:r|polls|embed)$)[^/]+)$~i', (string) $url));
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
