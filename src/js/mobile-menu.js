/**
 * [Template Name] Template - Mobile Menu Toggle
 * 
 * @package     Joomla.Site
 * @subpackage  Templates.[template name]
 * @copyright   Copyright (C) 2025 Gileba. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const navigation = document.querySelector('.site-navigation');
        
        if (!menuToggle || !navigation) return;

        menuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Toggle aria-expanded
            this.setAttribute('aria-expanded', !isExpanded);
            
            // Toggle navigation visibility
            navigation.classList.toggle('is-open');
            
            // Toggle body class (useful for preventing scroll when menu is open)
            document.body.classList.toggle('menu-open');
            
            // Animate hamburger icon
            const hamburger = this.querySelector('.hamburger');
            if (hamburger) {
                hamburger.classList.toggle('is-active');
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInside = navigation.contains(event.target) || 
                                 menuToggle.contains(event.target);
            
            if (!isClickInside && navigation.classList.contains('is-open')) {
                menuToggle.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('is-open');
                document.body.classList.remove('menu-open');
                
                const hamburger = menuToggle.querySelector('.hamburger');
                if (hamburger) {
                    hamburger.classList.remove('is-active');
                }
            }
        });

        // Close menu on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
                menuToggle.click();
            }
        });
    });

})();

