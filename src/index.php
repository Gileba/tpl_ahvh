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
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var Joomla\CMS\Document\HtmlDocument $this */

$app   = Factory::getApplication();
$wa    = $this->getWebAssetManager();
$input = $app->input;

// Get template parameters
$params        = $app->getTemplate(true)->params;
$logo          = $params->get('logoFile');
$logoAlt       = $params->get('logoAlt', '[Template Name]');
$sitename      = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

// Detecting Active Variables
$option   = $input->getCmd('option', '');
$view     = $input->getCmd('view', '');
$layout   = $input->getCmd('layout', '');
$task     = $input->getCmd('task', '');
$itemid   = $input->getCmd('Itemid', '');
$menu     = $app->getMenu()->getActive();
$pageclass = $menu !== null ? $menu->getParams()->get('pageclass_sfx', '') : '';

// Load template assets from joomla.asset.json
$wa->useStyle('template.[template_name].main.css')
   ->useStyle('template.[template_name].custom.css')
   ->useScript('template.[template_name].mobile-menu.js');

// Body classes
$bodyClasses = [
    'site',
    $option,
    'view-' . $view,
    $layout ? 'layout-' . $layout : 'no-layout',
    $task ? 'task-' . $task : 'no-task',
    $itemid ? 'itemid-' . $itemid : '',
    $pageclass
];
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="<?php echo implode(' ', array_filter($bodyClasses)); ?>">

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

    <!-- Main Content -->
    <main id="main-content" class="site-main">
        <div class="container">
            <!-- Main Top -->
            <?php if ($this->countModules('main-top')) : ?>
            <div class="main-top">
                <jdoc:include type="modules" name="main-top" style="none" />
            </div>
            <?php endif; ?>

            <div class="content-wrapper">
                <!-- Sidebar Left -->
                <?php if ($this->countModules('sidebar-left')) : ?>
                <aside class="sidebar sidebar-left">
                    <jdoc:include type="modules" name="sidebar-left" style="card" />
                </aside>
                <?php endif; ?>

                <!-- Component Content -->
                <div class="content-main">
                    <!-- System Messages -->
                    <jdoc:include type="message" />
                    
                    <!-- Component Output -->
                    <jdoc:include type="component" />
                </div>

                <!-- Sidebar Right -->
                <?php if ($this->countModules('sidebar-right')) : ?>
                <aside class="sidebar sidebar-right">
                    <jdoc:include type="modules" name="sidebar-right" style="card" />
                </aside>
                <?php endif; ?>
            </div>

            <!-- Main Bottom -->
            <?php if ($this->countModules('main-bottom')) : ?>
            <div class="main-bottom">
                <jdoc:include type="modules" name="main-bottom" style="none" />
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <?php if ($this->countModules('footer')) : ?>
            <jdoc:include type="modules" name="footer" style="none" />
            <?php endif; ?>
        </div>
    </footer>

    <!-- Debug -->
    <jdoc:include type="modules" name="debug" style="none" />

</body>
</html>

