<?php
declare(strict_types=1);

namespace prgTW\BigNumberSerializerBundle\Tests;

use PHPUnit\Framework\TestCase;
use prgTW\BigNumberSerializerBundle\BigNumberSerializerBundle;
use prgTW\BigNumberSerializerBundle\DependencyInjection\BigNumberSerializerExtension;
use prgTW\BigNumberSerializerBundle\Serializer\BigNumberHandler;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class BigNumberSerializerBundleTest extends TestCase
{
	public function testContainerExtensionUsesDefaultAlias(): void
	{
		$extension = (new BigNumberSerializerBundle())->getContainerExtension();

		self::assertInstanceOf(BigNumberSerializerExtension::class, $extension);
		self::assertSame('big_number_serializer', $extension->getAlias());
	}

	public function testContainerExtensionUsesCustomAlias(): void
	{
		$extension = (new BigNumberSerializerBundle('custom_alias'))->getContainerExtension();

		self::assertInstanceOf(BigNumberSerializerExtension::class, $extension);
		self::assertSame('custom_alias', $extension->getAlias());
	}

	public function testBundleExtensionLoadsServices(): void
	{
		$container = new ContainerBuilder();
		$container->registerExtension((new BigNumberSerializerBundle())->getContainerExtension());
		$container->loadFromExtension('big_number_serializer', []);
		$container->compile();

		self::assertTrue($container->hasDefinition(BigNumberHandler::class));
	}
}
