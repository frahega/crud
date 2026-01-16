<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Usuarios Pro</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background-color: #f0f2f5; }
        .form-section { max-width: 800px; margin: 0 auto 30px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .grid-inputs { display: grid; grid-template-columns: repeat(2, 300px); gap: 15px 40px; justify-content: center; }
        .input-group { display: flex; flex-direction: column; }
        label { font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #5f6368; }
        input, select { padding: 10px; border: 1px solid #dadce0; border-radius: 5px; background: white; }
        .full-width-btn { grid-column: span 2; text-align: center; margin-top: 20px; display: flex; justify-content: center; gap: 10px; }
        button { cursor: pointer; padding: 10px 20px; border-radius: 5px; border: none; font-weight: bold; }
        .btn-save { background: #1a73e8; color: white; }
        .btn-cancel { background: #dadce0; color: #3c4043; display: none; }
        .btn-edit { background: #ffc107; padding: 5px 10px; border-radius: 4px; }
        .btn-del { background: #ea4335; color: white; padding: 5px 10px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        
        /* Checkboxes */
        .checkbox-container { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 5px; border: 1px solid #dadce0; border-radius: 5px; }
        .checkbox-item { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: normal; }
        .checkbox-item input { width: auto; }
        .inspeccion-tag { background: #e6f4ea; color: #1e8e3e; padding: 2px 6px; border-radius: 4px; font-size: 11px; margin-right: 3px; border: 1px solid #ceead6; }
    </style>
</head>
<body>

<div class="form-section">
    <h2 id="formTitle" style="text-align:center; color:#1a73e8;">Registro de Usuario</h2>
    <form id="userForm">
        <input type="hidden" id="userId">
        <div class="grid-inputs">
            <div class="input-group"><label>Usuario</label><input type="text" id="usuario" required></div>
            <div class="input-group"><label>Código</label><input type="text" id="codigo"></div>
            
            <div class="input-group"><label>Nombre Completo</label><input type="text" id="nombre" required></div>
            <div class="input-group"><label>Cargo</label><input type="text" id="cargo"></div>
            
            <div class="input-group"><label>Documento</label><input type="text" id="cedula" required></div>
            
            <div class="input-group">
                <label>Tipo</label>
                <select id="tipo" required>
                    <option value="" disabled selected>Seleccione...</option>
                    <option value="U">U - Usuario</option>
                    <option value="G">G - Gerente</option>
                    <option value="D">D - Director</option>
                    <option value="S">S - Supervisor</option>
                    <option value="A">A - Administrador</option>
                </select>
            </div>

            <div class="input-group"><label>Correo</label><input type="email" id="correo" required></div>
            
            <div class="input-group">
                <label>Cliente</label>
                <select id="cliente">
                    <option value="">Seleccione Cliente (Opcional)</option>
                </select>
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" id="clave">
                <small id="passNote" style="display:none; color: #ea4335; font-size: 11px; font-weight: bold; margin-top:2px;">⚠️ Omitir para no cambiar</small>
            </div>

            <div class="input-group">
                <label>Inspecciones</label>
                <div class="checkbox-container">
                    <label class="checkbox-item"><input type="checkbox" class="inspeccion-check" value="1"> Contenedores</label>
                    <label class="checkbox-item"><input type="checkbox" class="inspeccion-check" value="2"> Instalaciones</label>
                    <label class="checkbox-item"><input type="checkbox" class="inspeccion-check" value="3"> Puestos</label>
                    <label class="checkbox-item"><input type="checkbox" class="inspeccion-check" value="4"> Vehicular</label>
                </div>
            </div>

            <div class="full-width-btn">
                <button type="submit" id="submitBtn" class="btn-save">Guardar Usuario</button>
                <button type="button" id="cancelBtn" class="btn-cancel" onclick="resetForm()">Cancelar</button>
            </div>
        </div>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Usuario</th><th>Nombre</th><th>Tipo</th><th>Cargo</th><th>Codigo</th><th>Inspecciones</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody id="listaUsuarios"></tbody>
</table>

<script>
    const form = document.getElementById('userForm');
    const mapaInspecciones = { "1": "Contenedores", "2": "Instalaciones", "3": "Puestos", "4": "Vehicular" };

    async function cargarClientes() {
        const resp = await fetch('api.php?accion=clientes');
        const clientes = await resp.json();
        const selectCliente = document.getElementById('cliente');
        
        // Se cambió a una opción con valor vacío que no está deshabilitada
        selectCliente.innerHTML = '<option value="">Sin Cliente (Opcional)</option>';
        clientes.forEach(c => {
            selectCliente.innerHTML += `<option value="${c.codcliente}">${c.nomcliente}</option>`;
        });
    }

    async function cargarUsuarios() {
        const resp = await fetch('api.php?accion=leer');
        const usuarios = await resp.json();
        const tbody = document.getElementById('listaUsuarios');
        tbody.innerHTML = '';
        
        usuarios.forEach(u => {
            const userJson = JSON.stringify(u).replace(/'/g, "&apos;");
            
            let nombresInspecciones = "-";
            if(u.inspecciones) {
                nombresInspecciones = u.inspecciones.split('/')
                    .map(val => `<span class="inspeccion-tag">${mapaInspecciones[val] || val}</span>`)
                    .join(' ');
            }

            tbody.innerHTML += `
                <tr>
                    <td><b>${u.usuario}</b></td>
                    <td>${u.nombre}</td>
                    <td><span style="background:#e8f0fe; padding:2px 8px; border-radius:10px; font-size:12px;">${u.tipo}</span></td>
                    <td>${u.cargo}</td>
                    <td>${u.codigo}</td>
                    <td>${nombresInspecciones}</td>
                    <td>
                        <button class="btn-edit" onclick='prepararEdicion(${userJson})'>Editar</button>
                        <button class="btn-del" onclick="borrarUsuario(${u.id})">Borrar</button>
                    </td>
                </tr>`;
        });
    }

    form.onsubmit = async (e) => {
        e.preventDefault();
        const checks = document.querySelectorAll('.inspeccion-check:checked');
        const valoresInspecciones = Array.from(checks).map(cb => cb.value).join('/');

        const datos = {
            id: document.getElementById('userId').value,
            usuario: document.getElementById('usuario').value,
            nombre: document.getElementById('nombre').value,
            cedula: document.getElementById('cedula').value,
            correo: document.getElementById('correo').value,
            clave: document.getElementById('clave').value,
            codigo: document.getElementById('codigo').value,
            cargo: document.getElementById('cargo').value,
            tipo: document.getElementById('tipo').value,
            cliente: document.getElementById('cliente').value, // Si se elige la primera opción, enviará ""
            inspecciones: valoresInspecciones 
        };

        await fetch('api.php?accion=guardar', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(datos)
        });
        
        resetForm();
        cargarUsuarios();
    };

    function prepararEdicion(u) {
        document.getElementById('userId').value = u.id;
        document.getElementById('usuario').value = u.usuario;
        document.getElementById('nombre').value = u.nombre;
        document.getElementById('cedula').value = u.cedula;
        document.getElementById('correo').value = u.correo;
        document.getElementById('codigo').value = u.codigo;
        document.getElementById('cargo').value = u.cargo;
        document.getElementById('tipo').value = u.tipo;
        
        document.getElementById('cliente').value = u.cliente || '';

        const checks = document.querySelectorAll('.inspeccion-check');
        checks.forEach(cb => cb.checked = false);
        if (u.inspecciones) {
            const valores = u.inspecciones.split('/');
            checks.forEach(cb => {
                if (valores.includes(cb.value)) cb.checked = true;
            });
        }

        document.getElementById('formTitle').innerText = "Editando Usuario";
        document.getElementById('submitBtn').innerText = "Actualizar";
        document.getElementById('cancelBtn').style.display = "inline-block";
        document.getElementById('passNote').style.display = "block";
        window.scrollTo({top: 0, behavior: 'smooth'});
    }

    function resetForm() {
        form.reset();
        document.querySelectorAll('.inspeccion-check').forEach(cb => cb.checked = false);
        document.getElementById('userId').value = '';
        document.getElementById('formTitle').innerText = "Registro de Usuario";
        document.getElementById('submitBtn').innerText = "Guardar Usuario";
        document.getElementById('cancelBtn').style.display = "none";
        document.getElementById('passNote').style.display = "none";
    }

    async function borrarUsuario(id) {
        if(confirm('¿Eliminar?')) {
            await fetch(`api.php?accion=borrar&id=${id}`);
            cargarUsuarios();
        }
    }

    cargarClientes();
    cargarUsuarios();
</script>
</body>
</html>