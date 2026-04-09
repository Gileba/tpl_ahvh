<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.[template name]
 *
 * @copyright   Copyright (C) 2025 Gileba. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var Joomla\CMS\Document\ErrorDocument $this */

$app   = Factory::getApplication();
$wa    = $this->getWebAssetManager();

// Get template parameters
$params   = $app->getTemplate(true)->params;
$logo     = $params->get('logoFile');
$logoAlt  = $params->get('logoAlt', '[Template Name]');
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

// Load template assets from joomla.asset.json
$wa->useStyle('template.[template_name].main.css')
   ->useStyle('template.[template_name].error.css')
   ->useScript('template.[template_name].mobile-menu.js');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8">
    <title><?php echo $this->title; ?> - <?php echo $sitename; ?></title>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site error-page">

    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <!-- Logo -->
                <div class="site-logo">
                    <a href="<?php echo Uri::root(); ?>" title="<?php echo $sitename; ?>">
                        <?php if ($logo) : ?>
                            <img src="<?php echo Uri::root() . htmlspecialchars($logo, ENT_QUOTES); ?>" alt="<?php echo $logoAlt; ?>" class="logo-img">
                        <?php else : ?>
                            <span class="site-title"><?php echo $sitename; ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Navigation -->
                <?php if ($this->countModules('navigation')) : ?>
                <nav class="site-navigation" role="navigation" aria-label="<?php echo Text::_('TPL_[TEMPLATE_NAME]_MAIN_MENU'); ?>">
                    <jdoc:include type="modules" name="navigation" style="none" />
                </nav>
                <?php endif; ?>

                <!-- Mobile menu toggle -->
                <button class="mobile-menu-toggle" aria-label="Toggle Menu" aria-expanded="false">
                    <span class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <!-- Error Content -->
    <main class="site-main error-main">
        <div class="container">
            <div class="error-content">
                <div class="error-code">
                    <?php echo $this->error->getCode(); ?>
                </div>
                
                <h1 class="error-title">
                    <?php if ($this->error->getCode() == 404) : ?>
                        <?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_PAGE_NOT_FOUND'); ?>
                    <?php elseif ($this->error->getCode() == 403) : ?>
                        <?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_ACCESS_FORBIDDEN'); ?>
                    <?php elseif ($this->error->getCode() == 500) : ?>
                        <?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_INTERNAL_SERVER'); ?>
                    <?php else : ?>
                        <?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_OCCURRED'); ?>
                    <?php endif; ?>
                </h1>

                <div class="error-message">
                    <?php echo $this->error->getMessage(); ?>
                </div>

                <div class="error-actions">
                    <a href="<?php echo Uri::root(); ?>" class="btn btn-primary">
                        <?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_GO_HOME'); ?>
                    </a>
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        <?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_GO_BACK'); ?>
                    </a>
                </div>

                <?php if ($app->get('debug')) : ?>
                <div class="error-debug">
                    <h2><?php echo Text::_('TPL_[TEMPLATE_NAME]_ERROR_DEBUG_INFO'); ?></h2>
                    <div class="error-backtrace">
                        <?php echo $this->renderBacktrace(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer error-footer">
        <div class="container">
            <?php if ($this->countModules('footer')) : ?>
            <jdoc:include type="modules" name="footer" style="none" />
            <?php endif; ?>
        </div>
    </footer>

</body>
</html>

