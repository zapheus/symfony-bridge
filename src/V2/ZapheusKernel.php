<?php

namespace Zapheus\Bridge\Symfony\V2;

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
     * @var string
     */
    protected $root;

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

        $this->root = $params['root_dir'];

        parent::__construct($params['environment'], $params['debug']);

        $this->items = $items;
    }

    /**
     * Returns an array of bundles to register.
     *
     * @return \Symfony\Component\HttpKernel\Bundle\BundleInterface[]
     */
    public function registerBundles(): iterable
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
    public function registerContainerConfiguration(LoaderInterface $loader): void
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
     * Returns the cache directory of the kernel.
     *
     * @return string
     */
    public function getCacheDir(): string
    {
        return $this->root . '/cache/' . $this->environment;
    }

    /**
     * Returns the logs directory of the kernel.
     *
     * @return string
     */
    public function getLogDir(): string
    {
        return $this->root . '/logs';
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

        $items['root_dir'] = $this->getProjectDir();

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
