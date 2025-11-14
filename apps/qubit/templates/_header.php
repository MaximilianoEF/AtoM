<?php echo get_component('default', 'updateCheck'); ?>

<?php echo get_component('default', 'privacyMessage'); ?>

<?php if ($sf_user->isAdministrator() && '' === (string) QubitSetting::getByName('siteBaseUrl')) { ?>
  <div class="site-warning">
    <?php echo link_to(__('Please configure your site base URL'), 'settings/siteInformation', ['rel' => 'home', 'title' => __('Home')]); ?>
  </div>
<?php } ?>

<header id="top-bar">

  <?php if (sfConfig::get('app_toggleLogo')) { ?>
    <?php echo link_to(image_tag('logo', ['alt' => 'AtoM']), '@homepage', ['id' => 'logo', 'rel' => 'home']); ?>
  <?php } ?>

  <?php if (sfConfig::get('app_toggleTitle')) { ?>
    <h1 id="site-name">
      <?php echo link_to('<span>'.esc_specialchars(sfConfig::get('app_siteTitle')).'</span>', '@homepage', ['rel' => 'home', 'title' => __('Home')]); ?>
    </h1>
  <?php } ?>

  <div id="search-bar">

    <?php echo get_component('menu', 'browseMenu', ['sf_cache_key' => $sf_user->getCulture().$sf_user->getUserID()]); ?>

    <?php echo get_component('search', 'box'); ?>

  </div>

  <nav>

    <?php echo get_component('menu', 'userMenu'); ?>

    <?php echo get_component('menu', 'quickLinksMenu'); ?>

    <?php if (sfConfig::get('app_toggleLanguageMenu')) { ?>
      <?php echo get_component('menu', 'changeLanguageMenu'); ?>
    <?php } ?>

    <?php echo get_component('menu', 'clipboardMenu'); ?>

    <?php echo get_component('menu', 'mainMenu', ['sf_cache_key' => $sf_user->getCulture().$sf_user->getUserID()]); ?>

  </nav>

  <?php echo get_component_slot('header'); ?>

</header>

<?php if (sfConfig::get('app_toggleDescription')) { ?>
  <div id="site-slogan">
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Verificar la URL actual
        var currentUrl = window.location.href;

        // Verificar si la URL no es la página principal
        if (currentUrl === "http://agmlp.laplata.gob.ar/index.php/" || currentUrl === "http://agmlp.laplata.gob.ar/" || currentUrl === "http://agmlp.laplata.gob.ar/index.php/?sf_culture=en" || currentUrl === "http://agmlp.laplata.gob.ar/index.php/?sf_culture=es" || currentUrl === "http://agmlp.laplata.gob.ar/index.php/?sf_culture=fr" || currentUrl === "http://agmlp.laplata.gob.ar/index.php/?sf_culture=nl" || currentUrl === "http://agmlp.laplata.gob.ar/index.php/?sf_culture=pt" || currentUrl === "https://agmlp.laplata.gob.ar/index.php/" || currentUrl === "https://agmlp.laplata.gob.ar/" || currentUrl === "https://agmlp.laplata.gob.ar/index.php/?sf_culture=en" || currentUrl === "https://agmlp.laplata.gob.ar/index.php/?sf_culture=es" || currentUrl === "https://agmlp.laplata.gob.ar/index.php/?sf_culture=fr" || currentUrl === "https://agmlp.laplata.gob.ar/index.php/?sf_culture=nl" || currentUrl === "https://agmlp.laplata.gob.ar/index.php/?sf_culture=pt") {
            // Agregar clase CSS para ocultar el banner
        } else {
          document.querySelector("#site-slogan").classList.add("hidden");
        }

        document.querySelector("#site-slogan").addEventListener("click", function() {
            // Redireccionar al usuario a la URL deseada
            window.location.href = "https://archivo.laplata.gob.ar/";
        });
    });
    </script>

<?php } ?>

