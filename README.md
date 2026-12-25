# Symfony Bundle Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts [Symfony Bundles](https://symfony.com/doc/current/bundles.html) to [Zapheus](https://github.com/zapheus/zapheus) providers.

## Installation

Install `Symfony Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/symfony-bridge
```

## Basic usage

``` php
use Acme\Bundles\AcmeAuthBundle;
use Acme\Bundles\AcmeRoleBundle;
use Zapheus\Bridge\Symfony\BridgeProvider;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

// Add the bundles to the bridge -------
$items = array(new AcmeRoleBundle);

$items[] = new AcmeAuthBundle;

$provider = new BridgeProvider($items);
// -------------------------------------

// Initialize the config and container ----
$config = new Config;

$app = new Container;

$app->set(BridgeProvider::CONFIG, $config);

$app = $provider->register($app);
// ----------------------------------------

$symfony = $app->get(BridgeProvider::CONTAINER);
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/symfony-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/symfony-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/symfony-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/symfony-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/symfony-bridge/actions
[link-changelog]: https://github.com/zapheus/symfony-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/symfony-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/symfony-bridge
[link-downloads]: https://packagist.org/packages/zapheus/symfony-bridge
[link-license]: https://github.com/zapheus/symfony-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/symfony-bridge
