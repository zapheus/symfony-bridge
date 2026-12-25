<?php

namespace Zapheus\Bridge\Symfony\V1;

use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpKernel\Kernel;
use Zapheus\Contract\Provider\Config;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ZapheusKernel extends Kernel
{
    /**
     * @var \Zapheus\Contract\Provider\Config
     */
    protected $config;

    /**
     * @var \Symfony\Component\HttpKernel\Bundle\BundleInterface[]
     */
    protected $items = array();

    /**
     * Initializes the kernel instance.
     *
     * @param \Symfony\Component\HttpKernel\Bundle\BundleInterface[] $items
     * @param \Zapheus\Contract\Provider\Config                      $config
     */
    public function __construct(array $items, Config $config)
    {
        $this->config = $config;

        $params = $config->get('symfony.kernel', array());

        $params = $this->defaults($params);

        $this->debug = (bool) $params['debug'];

        $this->environment = $params['environment'];

        $this->debug && $this->startTime = microtime(true);

        $this->items = $items;
    }

    /**
     * Returns an array of bundles to register.
     *
     * @return \Symfony\Component\HttpKernel\Bundle\BundleInterface[]
     */
    public function registerBundles()
    {
        return $this->items;
    }

    /**
     * Loads the container configuration.
     *
     * @param \Symfony\Component\Config\Loader\LoaderInterface $loader
     *
     * @return void
     */
    public function registerContainerConfiguration(LoaderInterface $loader)
    {
        $config = $this->config;

        $fn = function ($app) use ($config)
        {
            /** @var array<string, mixed> */
            $items = $config->get('symfony.kernel', array());

            foreach ($items as $key => $value)
            {
                $name = 'kernel.' . $key;

                if (! $app->hasParameter($name))
                {
                    $app->setParameter($name, $value);
                }
            }
        };

        $loader->load($fn);
    }

    /**
     * Returns an array of default kernel parameters.
     *
     * @param array<string, mixed> $config
     *
     * @return array<string, mixed>
     */
    protected function defaults(array $config)
    {
        $items = array('debug' => true);

        $items['environment'] = 'dev';

        $items['root_dir'] = $this->getRootDir();

        $items['name'] = $this->getName();

        foreach ($items as $key => $value)
        {
            if (! isset($config[$key]))
            {
                $config[$key] = $value;
            }
        }

        return $config;
    }
}
