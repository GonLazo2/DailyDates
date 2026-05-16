<form method="POST" action="{{ route('empresa.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Nombre de la Empresa</label>
        <input type="text" name="nombre" required placeholder="Ej. Taller Central">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>CIF</label>
            <input
                type="text"
                name="CIF"
                required
                placeholder="A12345678"
                pattern="^[A-Za-z][0-9]{8}$"
                title="Debe tener 1 letra y 8 dígitos, por ejemplo: A12345678."
            >
        </div>
        <div class="form-group">
            <label>Ciudad</label>
            <input type="text" name="ciudad" required placeholder="Valencia">
        </div>
    </div>

    <div class="form-group">
        <label>Dirección</label>
        <input type="text" name="direccion" required placeholder="Calle Mayor, 15">
    </div>

    <div class="form-group">
        <label>Horario</label>
        <input type="text" name="Horario" required placeholder="9:00 - 20:00">
    </div>

    <div class="form-group">
        <label>Categoría</label>
        <select name="id_categoria" required class="form-control">
            <option value="1">Extraescolares</option>
            <option value="2">Salud</option>
            <option value="3">Restaurantes</option>
            <option value="4">Talleres</option>
            <option value="5">Peluquerías</option>
            <option value="7">Comercio Local</option>
            <option value="6">Otros</option>
        </select>
    </div>

    <div class="form-group">
        <label>Fotos de la Empresa (máximo 5)</label>
        <input type="file" name="fotos_empresa[]" accept="image/*" multiple>
    </div>

    <button type="submit" class="btn-auth">Guardar Empresa</button>
</form>
