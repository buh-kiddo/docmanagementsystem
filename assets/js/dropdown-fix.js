/**
 * Dropdown Fix for Bootstrap 5
 * This script ensures all dropdowns work properly
 */
document.addEventListener('DOMContentLoaded', function() {
    // Fix for dropdowns
    const dropdownToggleElements = document.querySelectorAll('.dropdown-toggle');
    
    dropdownToggleElements.forEach(function(element) {
        element.addEventListener('click', function(event) {
            // Prevent the default behavior
            event.preventDefault();
            event.stopPropagation();
            
            // Get the dropdown menu
            const dropdownMenu = element.nextElementSibling;
            
            // Toggle the show class
            if (dropdownMenu.classList.contains('show')) {
                dropdownMenu.classList.remove('show');
                element.setAttribute('aria-expanded', 'false');
            } else {
                // Close all other dropdowns first
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                    menu.previousElementSibling.setAttribute('aria-expanded', 'false');
                });
                
                // Show this dropdown
                dropdownMenu.classList.add('show');
                element.setAttribute('aria-expanded', 'true');
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                menu.classList.remove('show');
                menu.previousElementSibling.setAttribute('aria-expanded', 'false');
            });
        }
    });
});
