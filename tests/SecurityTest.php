<?php

namespace Softbread\OmiPay;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../softbread/OmiPay/OmiData.php';
require_once __DIR__ . '/../softbread/OmiPay/QueryOrderQueryData.php';
require_once __DIR__ . '/../softbread/OmiPay/OmiPayApi.php';
require_once __DIR__ . '/../softbread/OmiPay/OmiPayConfig.php';
require_once __DIR__ . '/../softbread/OmiPay/OmiPayResults.php';

// Intercept SDK requests inside this test process. No payment traffic leaves it.
function curl_init()
{
    return new \ArrayObject();
}

function curl_setopt($handle, $option, $value)
{
    $handle[$option] = $value;
    return true;
}

function curl_exec($handle)
{
    SecurityTest::$request = $handle;
    return '{"captured":true}';
}

function curl_close($handle)
{
}

final class SecurityTest extends TestCase
{
    public static $request;

    public function testOrderQueryUsesVerifiedHttps()
    {
        foreach (['AU' => OmiPayConfig::DOMAIN, 'CN' => OmiPayConfig::DOMAINCN] as $region => $base) {
            $order = new QueryOrderQueryData();
            $order->setMerchantNo('test');
            $order->setSercretKey('fixture-only');
            $order->setOrderNo('order 1&currency=USD#中文+%');
            self::assertSame(['captured' => true], OmiPayApi::orderQuery($order, $region));
            $url = self::$request[CURLOPT_URL];
            self::assertStringStartsWith('https://', $url);
            self::assertStringStartsWith($base . '/QueryOrder?', $url);
            self::assertTrue(self::$request[CURLOPT_SSL_VERIFYPEER]);
            self::assertSame(2, self::$request[CURLOPT_SSL_VERIFYHOST]);
            parse_str(parse_url($url, PHP_URL_QUERY), $params);
            self::assertSame($order->getOrderNo(), $params['order_no']);
            self::assertArrayNotHasKey('currency', $params);
            self::assertSame($order->getSign(), $params['sign']);
            self::assertStringNotContainsString('fixture-only', $url);
        }
    }

    public function testNonceFormat()
    {
        self::assertSame(1, preg_match('/^[a-z0-9]{30}$/D', OmiPayApi::getNonceStr()));
        self::assertSame(1, preg_match('/^[a-z0-9]{16}$/D', OmiData::getNonceStrPublic(16)));
    }
}
