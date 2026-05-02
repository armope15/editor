<html lang="es"><head>
    <meta charset="UTF-8">
    <title>Tablero de Notas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Mi Tablero</h1>
        <button id="save-btn" class="btn-red">Guardar</button>
    </header>

    <main class="canvas">
        <div class="column" data-id="1">
            <div class="col-header">
                <h2>Columna 1</h2>
                <button class="add-card">+</button>
            </div>
            <div class="cards-container">
            
            
            <div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div><div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div></div>
        </div>
        <div class="column" data-id="2">
            <div class="col-header">
                <h2>Columna 2</h2>
                <button class="add-card">+</button>
            </div>
            <div class="cards-container">
            
            
            
            <div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div><div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div><div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div></div>
        </div>
        <div class="column" data-id="3">
            <div class="col-header">
                <h2>Columna 3</h2>
                <button class="add-card">+</button>
            </div>
            <div class="cards-container">
            
            <div class="card">
                <div class="card-header">
                    <input type="number" class="card-order" value="0">
                    <div contenteditable="true" class="card-title">Título</div>
                </div>
                <div contenteditable="true" class="card-body">Contenido...</div>
                <div contenteditable="true" class="card-footer">Notas...</div>
            </div></div>
        </div>
        <div class="column" data-id="4">
            <div class="col-header">
                <h2>Columna 4</h2>
                <button class="add-card">+</button>
            </div>
            <div class="cards-container">
            </div>
        </div>
        <div class="column" data-id="5">
            <div class="col-header">
                <h2>Columna 5</h2>
                <button class="add-card">+</button>
            </div>
            <div class="cards-container">
            </div>
        </div>
    </main>

    <script src="script.js"></script>

</body></html>