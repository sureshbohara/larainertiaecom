<div class="mb-3 {{ $cols }}">
    <label for="{{ $extraId }}" class="form-label">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    @if($type === 'textarea')
        <textarea
            name="{{ $name }}"
            id="{{ $extraId }}"
            rows="{{ $rows }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
        >{{ $value }}</textarea>

        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @elseif($type === 'select')
        <select
            name="{{ $name }}"
            id="{{ $extraId }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass }}"
            {{ $required ? 'required' : '' }}
        >
            @foreach($options as $optionValue => $labelOption)
                <option value="{{ $optionValue }}" {{ (string)$value === (string)$optionValue ? 'selected' : '' }}>
                    {{ $labelOption }}
                </option>
            @endforeach
        </select>

        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @elseif($type === 'file')
        <input
            type="file"
            name="{{ $name }}"
            id="{{ $extraId }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass }}"
            {{ $required ? 'required' : '' }}
            @if($preview)
                onchange="document.querySelector('.preview').src = window.URL.createObjectURL(this.files[0]);"
            @endif
            accept="{{ $accept ?? '' }}"
        >

        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @elseif($type === 'checkbox' || $type === 'radio')
        @foreach($options as $optionValue => $labelOption)
            <div class="form-check {{ $inline ? 'form-check-inline' : '' }}">
                <input
                    type="{{ $type }}"
                    name="{{ $type === 'checkbox' && count($options) > 1 ? $name . '[]' : $name }}"
                    id="{{ $extraId . '-' . $optionValue }}"
                    class="form-check-input {{ $error ? 'is-invalid' : '' }} {{ $extraClass }}"
                    value="{{ $optionValue }}"
                    @if($type === 'checkbox')
                        {{ in_array($optionValue, (array) $value) ? 'checked' : '' }}
                    @else
                        {{ $value == $optionValue ? 'checked' : '' }}
                    @endif
                    {{ $required ? 'required' : '' }}
                >
                <label class="form-check-label" for="{{ $extraId . '-' . $optionValue }}">{{ $labelOption }}</label>
            </div>
        @endforeach

        @if($error)
            <div class="invalid-feedback d-block">{{ $error }}</div>
        @endif

    @elseif($type === 'date' || $type === 'time')
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $extraId }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass }}"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            {{ $required ? 'required' : '' }}
        >

        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $extraId }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass }}"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            {{ $required ? 'required' : '' }}
        >

        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @endif
</div>
