# Omipay PHP SDK

## Intro
This is not an official SDK for Omipay. It is a side project to transfer Omipay SDK to a PSR compliance module.

## Install
run
```
composer require softbread/omipay-php-sdk  "@dev"
```
or add to composer.json
```
"softbread/omipay-php-sdk": "@dev"
```
## Usage
Please read Omipay API documents.

## Road Map
1. Fix Namespace
2. Use Guzzle to replace curl for better error handling
3. Simplify the classes
4. Add demos

## Security and testing

Enable PHP cURL and keep the system CA bundle current. Pass raw values to
query setters. The SDK now URL-encodes each parameter. Install with Composer
to load the secure random number polyfill on PHP 5.x. Prefer a supported PHP release.

Development requires PHP 7.2 or later for PHPUnit 8.5. Run `composer install`
and `composer test`. The tests intercept cURL and do not contact Omipay.
