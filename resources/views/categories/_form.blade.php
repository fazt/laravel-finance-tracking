    <div class="field">
        <label for="name">Nombre</label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required placeholder="Ej. Comida, Salario...">
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label>Tipo</label>
        <div class="type-toggle">
            <input type="radio" id="type_income" name="type" value="income" {{ old('type', $category->type) === 'income' ? 'checked' : '' }}>
            <label for="type_income" class="income">↑ Ingreso</label>
            <input type="radio" id="type_expense" name="type" value="expense" {{ old('type', $category->type ?: 'expense') === 'expense' ? 'checked' : '' }}>
            <label for="type_expense" class="expense">↓ Gasto</label>
        </div>
        @error('type') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="color">Color</label>
        <input type="color" id="color" name="color" value="{{ old('color', $category->color ?: '#6366f1') }}">
        <span class="hint">Se usa para identificar la categoría en las gráficas.</span>
        @error('color') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <input type="hidden" name="icon" value="{{ old('icon', $category->icon ?: 'tag') }}">
