<x-admin::form.control-group>
    <x-admin::form.control-group.label>
        {{ $label }}
    </x-admin::form.control-group.label>

    <x-admin::form.control-group.control
        type="textarea"
        :rows="1"
        name="{{ $column }}"
        :value="old('{{ $column }}', $poll?->{$column})"
        :label="$label"
        :placeholder="$copyDefault($column, $key)"
    />

    <x-admin::form.control-group.error control-name="{{ $column }}" />
</x-admin::form.control-group>
