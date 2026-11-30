# plinct cms
### CMS for Plinct application

Admin panel to manage API Plinct

According to Schema.org standards

Enabled types:
- Action;
- CreativeWork
  - Article
  - Book
  - Certification
  - Collection
   - MediaObject
     - AudioObject
     - ImageObject
     - VideoObject
   - WebPage
   - WebPageElement
   - WebSite
- Event
- Intangible
  - ContactPoint
  - Invoice
  - Order
  - PostalAddress
- Organization
  - LocalBusiness
- Person
- Place
- Product
- Service
- Taxon
- Trip

>###Installation
>`composer install plinct/cms`

>###Dependencies
>- php: ^8.2
>- Slim/slim: 4.*
>- plinct/api 4.*
>- plinct/web 1.*
>- plinct/tool 1.*

>###Get starting
>On index.php
>````
><?php
>
>include __DIR__ . "/../../vendor/autoload.php";
>
>use Plinct\Cms\CmsFactory;
>
>$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../../");
>$dotenv->load();
>
>$baseUrl = $_ENV['SITE_URL'] ?? "https://[default domain]/";
>$settings = [
>  'debug' => true,
>  'logFolder'=> __DIR__ . '/logs/',
>  'urlToResetPassword' => $baseUrl.'admin/auth/change-password',
>  'timezone' => 'America/Sao_Paulo',
>  'additionalMenu' => [
>    '[uri]' => '[name]'
>  ]
>];
>
>try {
>  $cmsApp = CmsFactory::create($settings);
>  $cmsApp->run();
>} catch (Exception $e) {
>  print '<pre>';
>  var_dump($e);
>  print '</pre>';
>}
>````


