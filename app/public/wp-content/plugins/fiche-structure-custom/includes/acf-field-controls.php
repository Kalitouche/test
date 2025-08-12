<?php
add_action('admin_footer', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const fieldWrapper = document.querySelector('[data-name="obstacle_actuel"]'); 
        if (!fieldWrapper) return;

        const checkboxes = fieldWrapper.querySelectorAll('input[type="checkbox"]');
        const maxSelections = 3;

        function updateState() {
            const checkedCount = [...checkboxes].filter(cb => cb.checked).length;
            checkboxes.forEach(cb => {
                cb.disabled = !cb.checked && checkedCount >= maxSelections;
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateState);
        });

        updateState(); 
    });
    </script>
    <?php
});
