<?php
namespace Plinct\Cms\Http\View\Template;

use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Tool\Locale;
use Plinct\Web\Render;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

class Template extends TemplateAbstract
{
	/**
	 */
	public function __construct(ContainerInterface $container)
	{
		$settings = '';
		try {
			$settings = $container->get('settings');
		} catch (NotFoundExceptionInterface|ContainerExceptionInterface $e) {
			error_log($e->getMessage());
		}

		$basedirectory = $settings['basedirectory'] ?? __DIR__ . "/../../../../";
		// LANGUAGE
		$locale = Locale::getServerLanguage();
		$this->HTML['attributes'] = ["lang" => $locale];
		// TRANSLATE BY GETTEXT
		Locale::translateByGettext($locale, "plinctCms", $basedirectory."/Locale");
	}

	/**
	 * @param RequestContext $context
	 */
	public function setContext(RequestContext $context): void
	{
		$context1 = $context;
		// HEAD
		$head = new Head($context1);
		$this->addHead($head->get());
		// HEADER
		$header = new Header($context1);
		$this->addHeader([
			$header->userBar(),
			$header->header(),
			$header->mainMenu()
		], 'start');
	}

	/**
	 */
	public function render(): string
	{
		// BODY
		$this->addHTML([
			$this->getHEAD(),
			$this->getBODY()
		]);
		// WRITE
		return "<!DOCTYPE html>" . Render::arrayToString(parent::getHTML());
	}
}
