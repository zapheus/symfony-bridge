<?php

namespace Zapheus\Bridge\Symfony;

use Zapheus\Bridge\Symfony\Fixture\Bundles\SlytherinAuthBundle;
use Zapheus\Bridge\Symfony\Fixture\Bundles\SlytherinRoleBundle;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProviderTest extends Testcase
{
    const AUTH_CONTROLLER = 'Zapheus\Bridge\Symfony\Fixture\Controllers\AuthController';

    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $container;

    /**
     * @var \Zapheus\Contract\Provider\Provider
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_controller_is_resolved()
    {
        $container = $this->self->register($this->container);

        /** @var \Symfony\Component\DependencyInjection\ContainerInterface */
        $container = $container->get(BridgeProvider::CONTAINER);

        $expect = self::AUTH_CONTROLLER;

        $actual = $container->get('auth');

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_default_parameters_are_used()
    {
        $config = new Config;

        $config->set('symfony.kernel.root_dir', __DIR__ . '/Fixture/Symfony');

        $container = new Container;

        $container->set(BridgeProvider::CONFIG, $config);

        $container = $this->self->register($container);

        /** @var \Symfony\Component\DependencyInjection\ContainerInterface */
        $container = $container->get(BridgeProvider::CONTAINER);

        $expect = self::AUTH_CONTROLLER;

        $actual = $container->get('auth');

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * Deletes the directory recursively.
     *
     * @param string $target
     *
     * @return void
     */
    protected function clear($target)
    {
        if (is_dir($target) === true)
        {
            // GLOB_MARK adds a slash to directories returned
            $files = glob($target . '*', GLOB_MARK);

            $files = $files === false ? array() : $files;

            foreach ($files as $file)
            {
                $this->clear($file);
            }

            file_exists($target) && rmdir($target);

            return;
        }

        file_exists($target) && unlink($target);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $root = __DIR__ . '/Fixture';

        $config = new Config;

        $this->clear($root . '/Symfony/cache');

        $this->clear($root . '/Symfony/logs');

        $config->set('symfony.kernel.secret', 'secret');

        $config->set('symfony.kernel.debug', true);

        $config->set('symfony.kernel.root_dir', $root . '/Symfony');

        $config->set('symfony.kernel.environment', 'dev');

        $config->set('symfony.kernel.project_dir', $root);

        $this->container = new Container;

        $this->container->set(BridgeProvider::CONFIG, $config);

        $items = array(new SlytherinRoleBundle, new SlytherinAuthBundle);

        $this->self = new BridgeProvider((array) $items);
    }
}
