<?php
add_action('acf/input/admin_footer', function () use ($drag_fields, $fields_with_instruction) {
?>
  <style>
        .champ-colorise{
            color: #EB6D4D;
        }
        .champ-section{
        color: black;
        text-align: center;
        font-size: 22px;
        }
        .acf-drag-interface {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        .acf-drag-interface .column {
            width: 45%;
            min-height: 300px;
            border: 2px dashed #ccc;
            padding: 10px;
            background: #fff;
            display: flex;
            flex-direction: column;
        }
        .acf-drag-interface .item {
            position: relative;
            padding: 8px 30px 8px 8px;
            margin: 5px 0;
            background: #f7f7f7;
            border: 1px solid #ddd;
            cursor: move;
        }
        .acf-drag-interface .remove-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: red;
            font-weight: bold;
        }
        .acf-drag-interface .info {
            color: #888;
            font-style: italic;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 1;
            padding-bottom: 5px;
        }
        .drop-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .selected-items {
            flex: 1;
        }
  </style>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fields = <?php echo json_encode($drag_fields); ?>;
    const fieldsWithInstruction = <?php echo json_encode($fields_with_instruction); ?>;
    Object.keys(fields).forEach(fieldName => {
        const wrapper = document.querySelector(`#acf-${fieldName}`);
        if (!wrapper) return;
        const acfField = wrapper.querySelector('textarea');
        if (!acfField) return;
        const options = fields[fieldName];
        const interfaceDiv = document.createElement('div');
        interfaceDiv.className = 'acf-drag-interface';
        interfaceDiv.innerHTML = `
            <div class="column choices"></div>
            <div class="column selected">
                <div class="drop-area">
                    <p class="info">Glissez-déposez vos réponses ici, et ordonnez-les</p>
                    <div class="selected-items"></div>
                </div>
            </div>`;
        acfField.style.display = 'none';
        if (fieldsWithInstruction.includes(fieldName)) {
            const explanation = document.createElement('p');
            explanation.className = 'acf-drag-info';
            explanation.textContent = 'Vous pouvez en classer jusqu\'à cinq par ordre d\'importance.';
            wrapper.appendChild(explanation);
        }

        wrapper.appendChild(interfaceDiv);
        const choices = interfaceDiv.querySelector('.choices');
        const selected = interfaceDiv.querySelector('.selected-items');
        options.forEach(opt => {
            const div = document.createElement('div');
            if (opt.startsWith('---')) {
                div.textContent = opt.replace(/---/g, '').trim();
                div.style.pointerEvents = 'none';
            } else {
                div.className = 'item';
                div.textContent = opt;
            }
            choices.appendChild(div);
        });

        const saved = acfField.value.trim();
        if (saved) {
            const selectedItems = saved.split(',').map(s => s.trim());
            selectedItems.forEach(label => {
                const match = [...choices.querySelectorAll('.item')].find(e => e.textContent.trim() === label);
                const el = match ? match.cloneNode(true) : createItem(label);
                addRemoveBtn(el);
                selected.appendChild(el);
                if (match) match.remove();
            });
            updateField();
        }
        new Sortable(choices, {
            group: { name: fieldName, pull: 'clone', put: false },
            sort: false
        });
        new Sortable(selected, {
            group: fieldName,
            animation: 150,
            onAdd: evt => {
                const el = evt.item;
                const label = el.textContent.trim();
                addRemoveBtn(el);
                removeFromChoices(label);
                enforceLimit();
                updateField();
            },
            onSort: updateField,
            onRemove: updateField
        });

        function createItem(label) {
            const el = document.createElement('div');
            el.className = 'item';
            el.textContent = label;
            return el;
        }

        function addRemoveBtn(el) {
            if (el.querySelector('.remove-btn')) return;
            const btn = document.createElement('span');
            btn.className = 'remove-btn';
            btn.textContent = '✖';
            btn.onclick = () => {
                const label = el.textContent.replace('✖', '').trim();
                el.remove();
                const restored = createItem(label);
                choices.appendChild(restored);
                updateField();
            };
            el.appendChild(btn);
        }

        function removeFromChoices(label) {
            const match = [...choices.querySelectorAll('.item')].find(el => el.textContent.trim() === label);
            if (match) match.remove();
        }

        function enforceLimit() {
            const items = selected.querySelectorAll('.item');
            if (items.length > 5) {
                selected.lastChild.remove();
                alert("Maximum 5 éléments.");
            }
        }

        function updateField() {
            const items = [...selected.querySelectorAll('.item')].map(el =>
                el.textContent.replace('✖', '').trim()
            );
            acfField.value = items.join(', ');
        }
    });
});
</script>
<?php
});
?>
