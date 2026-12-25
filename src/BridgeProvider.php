<?php

namespace Zapheus\Bridge\Symfony;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProvider implements Provider
{
    const CONTAINER = 'Symfony\Component\DependencyInjection\Container';

    /**
     * @var \Symfony\Component\HttpKernel\Bundle\BundleInterface[]
     */
    protected $items;

    /**
     * Initializes the provider instance.
     *
     * @param \Symfony\Component\HttpKernel\Bundle\BundleInterface[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        /** @var \Zapheus\Contract\Provider\Config */
        $config = $container->get(self::CONFIG);

        /** @var \Symfony\Component\HttpKernel\Kernel */
        $kernel = new ZapheusKernel($this->items, $config);

        $kernel->boot();

        $result = $kernel->getContainer();

        $container->set(self::CONTAINER, $result);

        return $container;
    }
}
