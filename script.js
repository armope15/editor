const saveBtn = document.getElementById('save-btn');
const canvas = document.querySelector('.canvas');

// 1. Detectar cambios para poner el botón en rojo
canvas.addEventListener('input', () => {
    saveBtn.className = 'btn-red';
});

// 2. Crear nueva tarjeta
document.querySelectorAll('.add-card').forEach(btn => {
    btn.addEventListener('click', (e) => {
        const container = e.target.closest('.column').querySelector('.cards-container');
        const cardHtml = `
            <div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div>`;
        container.insertAdjacentHTML('beforeend', cardHtml);
        saveBtn.className = 'btn-red';
    });
});

// Función para ordenar las tarjetas en un contenedor
function sortCardsInContainer(container) {
    const cards = Array.from(container.querySelectorAll('.card'));
    cards.sort((a, b) => {
        return a.querySelector('.card-order').value - b.querySelector('.card-order').value;
    });
    cards.forEach(card => container.appendChild(card));
}

// 3. Ordenar tarjetas por número al cambiar el input
canvas.addEventListener('change', (e) => {
    if (e.target.classList.contains('card-order')) {
        sortCardsInContainer(e.target.closest('.cards-container'));
    }
});

// Ordenar todas las columnas al iniciar la página
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cards-container').forEach(container => {
        sortCardsInContainer(container);
    });
});

// 4. Guardar mediante PHP
saveBtn.addEventListener('click', () => {
    if (saveBtn.className === 'btn-red') {
        // Asegurar que los valores actuales de los campos se reflejen en el HTML
        document.querySelectorAll('input').forEach(input => {
            if (input.type === 'checkbox' || input.type === 'radio') {
                if (input.checked) input.setAttribute('checked', 'checked');
                else input.removeAttribute('checked');
            } else {
                input.setAttribute('value', input.value);
            }
        });
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.textContent = textarea.value;
        });

        // Recuperar el HTML incluyendo el DOCTYPE original
        const fullHTML = '<!DOCTYPE html>\n' + document.documentElement.outerHTML;

        fetch('save.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'html=' + encodeURIComponent(fullHTML)
        })
            .then(response => {
                if (response.ok) saveBtn.className = 'btn-green';
            });
    }
});