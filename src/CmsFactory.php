<?php
declare(strict_types=1);
namespace Plinct\Cms;

use DI\Bridge\Slim\Bridge;
use DI\ContainerBuilder;
use Exception;
use Plinct\Cms\Domain\Config\ConfigDomain;
use Slim\App;
use Dotenv\Dotenv;

class CmsFactory
{
	/**
	 * @throws Exception
	 */
  public static function create(array $settings = []): App
  {

		$envfile = __DIR__.'/../../.env';
		if (file_exists($envfile)) {
			$dotenv = Dotenv::createImmutable(__DIR__ . "/../../");
			$dotenv->load();
		}

	  $debug = $settings['debug'] ?? false;
	  $settings['basedir'] = realpath(__DIR__.'/../');
		$settings['apiHost'] = $_ENV['SITE_API'] ?? $settings['apiHost'];
	  $apiHost = $settings['apiHost'] ?? 'localhost/api';
		ConfigDomain::setApiHost($apiHost);
		if (isset($settings['timezone'])) {
			date_default_timezone_set($settings['timezone']);
		}
		if (isset($settings['additionalMenu'])) {
			ConfigDomain::setAdditionalMenu($settings['additionalMenu']);
		}

	  // CONTAINER
	  $builder = new ContainerBuilder();
	  $builder->addDefinitions(__DIR__.'/Container/container.php');
		$builder->addDefinitions(['settings' => $settings]);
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
