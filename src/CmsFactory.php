<?php
declare(strict_types=1);
namespace Plinct\Cms;

use DI\Bridge\Slim\Bridge;
use DI\ContainerBuilder;
use Exception;
use Plinct\Cms\Domain\Config\ConfigDomain;
use Slim\App;

class CmsFactory
{
	/**
	 * @throws Exception
	 */
  public static function create(array $settings = []): App
  {
		if (isset($settings['timezone'])) {
			date_default_timezone_set($settings['timezone']);
		}

		$debug = $settings['debug'] ?? false;
		$apiHost = $settings['apiHost'] ?? 'localhost/api';
		ConfigDomain::setApiHost($apiHost);
		if (isset($settings['additionalMenu'])) {
			ConfigDomain::setAdditionalMenu($settings['additionalMenu']);
		}
		// CONTAINER
		$builder = new ContainerBuilder();
		$builder->addDefinitions(__DIR__.'/Container/container.php');
		// BASEDIR
	  $settings['basedir'] = realpath(__DIR__.'/../');
		// ADD SETTINGS
		$builder->addDefinitions(['settings' => $settings]);
		// BUILD CONTAINER
		$container = $builder->build();
		// SLIM APP (middlewares and routes)
		$slimApp = Bridge::create($container);
		// MIDDLEWARES
	  (require __DIR__ . '/Http/Middleware/middlewares.php')($slimApp, $debug);
		// ROUTES
	  (require __DIR__ . '/../routes/routes.php')($slimApp);
		// RETURN
		return $slimApp;
  }
}
