<?php
add_action('admin_footer', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const groups = [
            {
                name: 'repartition_charges',
                fields: [
                    'achat',
                    'locaux',
                    'autres_charges',
                    'personnel',
                    'charges_financieres',
                    'amortissements',
                    'autres'
                ]
            },
            {
                name: 'repartition_financement',
                fields: [
                    'chiffre_affaires',
                    'dons',
                    'mecenat',
                    'financements_prives',
                    'subventions_publiques',
                    'cotisations_membres',
                    'apport_personnel',
                    'autres'
                ]
            }
        ];

        groups.forEach(group => {
            const container = document.querySelector(`[data-name="${group.name}"]`);
            if (!container) return;

            const inputs = group.fields.map(name => {
                const field = container.querySelector(`[data-name="${name}"]`);
                return field ? field.querySelector('input[type="number"]') : null;
            }).filter(Boolean);

            const counter = document.createElement('p');
            counter.id = `total-${group.name}`;
            counter.style.fontWeight = 'bold';
            counter.style.marginTop = '20px';
            counter.style.padding = '8px';
            counter.style.backgroundColor = '#f9f9f9';
            container.appendChild(counter);

            function parseFloatSafe(val) {
                const f = parseFloat(val.replace(',', '.'));
                return isNaN(f) ? 0 : f;
            }

            function updateTotal() {
                const total = inputs.reduce((sum, input) => sum + parseFloatSafe(input.value), 0);
                counter.textContent = `Total : ${total.toFixed(1)}%`;

                if (total < 100) {
                    counter.style.color = 'orange';
                    counter.textContent += ' ⚠️ La somme doit être exactement 100%.';
                } else if (total > 100) {
                    counter.style.color = 'red';
                    counter.textContent += ' ⚠️ La somme dépasse 100%.';
                } else {
                    counter.style.color = 'green';
                    counter.textContent += ' ✅ La somme est correcte.';
                }
            }

            inputs.forEach(input => input.addEventListener('input', updateTotal));
            updateTotal();
        });
    });
    </script>
    <?php
});

