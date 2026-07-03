    <div class="field">
        <label>Tipo de movimiento</label>
        <div class="type-toggle">
            <input type="radio" id="type_income" name="type" value="income" {{ old('type', $transaction->type) === 'income' ? 'checked' : '' }}>
            <label for="type_income" class="income">↑ Ingreso</label>
            <input type="radio" id="type_expense" name="type" value="expense" {{ old('type', $transaction->type) === 'expense' ? 'checked' : '' }}>
            <label for="type_expense" class="expense">↓ Gasto</label>
        </div>
        @error('type') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-row">
        <div class="field">
            <label for="amount">Monto</label>
            <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount', $transaction->amount) }}" required placeholder="0.00">
            @error('amount') <span class="field-error">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="occurred_on">Fecha</label>
            <input type="date" id="occurred_on" name="occurred_on" value="{{ old('occurred_on', optional($transaction->occurred_on)->format('Y-m-d') ?: $transaction->occurred_on) }}" required>
            @error('occurred_on') <span class="field-error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="field">
        <label for="category_id">Categoría</label>
        <select id="category_id" name="category_id">
            <option value="">Sin categoría</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    data-type="{{ $category->type }}"
                    {{ (string) old('category_id', $transaction->category_id) === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }} ({{ $category->type === 'income' ? 'Ingreso' : 'Gasto' }})
                </option>
            @endforeach
        </select>
        @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="description">Descripción <span class="hint">(opcional)</span></label>
        <input type="text" id="description" name="description" value="{{ old('description', $transaction->description) }}" maxlength="255" placeholder="Ej. Compra del supermercado">
        @error('description') <span class="field-error">{{ $message }}</span> @enderror
    </div>
