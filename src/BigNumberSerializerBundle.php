<?php

declare(strict_types=1);

namespace prgTW\BigNumberSerializerBundle;

use prgTW\BigNumberSerializerBundle\DependencyInjection\BigNumberSerializerExtension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class BigNumberSerializerBundle extends Bundle
{
	protected string $alias;

	public function __construct(string $alias = 'big_number_serializer')
	{
		$this->alias = $alias;
	}

	/** {@inheritdoc} */
	public function getContainerExtension(): ?ExtensionInterface
	{
		return new BigNumberSerializerExtension($this->alias);
	}
}
