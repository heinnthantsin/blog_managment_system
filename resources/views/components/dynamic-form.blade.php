<form action="{{ $action }}" method="{{ $method === 'GET' ? 'GET' : 'POST' }}" 
      @foreach($formAttrs as $k=>$v) 
        {{ $k }} ="{{ $v }}"
      @endforeach
     enctype="{{ collect($fields)->contains(fn($f)=>($f['type'] ?? '') === 'file') ? 'multipart/form-data' : 'application/x-www-form-urlencoded' }}">

     
    @if($method !== 'GET' && $method !== 'POST')
        @method($method)
    @endif
    @if($method !== 'GET')
        @csrf
    @endif

    @foreach($fields as $field)
        @php
            $name = $field['name'] ?? '';
            $type = $field['type'] ?? 'text';
            $label = $field['label'] ?? ucfirst($name);
            $value = old($name, $field['value'] ?? '');;
            $placeholder = $field['placeholder'] ?? '';
            $attrs = $field['attrs'] ?? [];
            $options = $field['options'] ?? [];
        @endphp

        <div class="mb-4">
            <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>

            @if(in_array($type, ['text','email','password','number','date','file']))
                <input
                    id="{{ $name }}"
                    name="{{ $name }}"
                    type="{{ $type }}"
                    value="{{ $type === 'password' || $type === 'file' ? '' : $value }}"
                    placeholder="{{ $placeholder }}"
                    @foreach($attrs as $k=>$v) 
                    {{ $k }}="{{ $v }}" 
                    @endforeach
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
                />
            @elseif($type === 'textarea')
                <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" placeholder="{{ $placeholder }}" @foreach($attrs as $k=>$v) {{ $k }}="{{ $v }}" @endforeach class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">{{ $value }}</textarea>
            @elseif($type === 'select')
                <select id="{{ $name }}" name="{{ $name }}" @foreach($attrs as $k=>$v) {{ $k }}="{{ $v }}" @endforeach class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    @foreach($options as $optValue => $optLabel)
                        <option value="{{ $optValue }}" {{ (string)$optValue === (string)$value ? 'selected' : '' }}>{{ $optLabel }}</option>
                    @endforeach
                </select>
            @elseif($type === 'checkbox' || $type === 'radio')
                @foreach($options as $optValue => $optLabel)
                    <label class="inline-flex items-center mr-4">
                        <input type="{{ $type }}" name="{{ $name }}{{ $type === 'checkbox' && isset($field['multiple']) && $field['multiple'] ? '[]' : '' }}" value="{{ $optValue }}" {{ is_array($value) ? (in_array($optValue, $value) ? 'checked' : '') : ($value == $optValue ? 'checked' : '') }} @foreach($attrs as $k=>$v) {{ $k }}="{{ $v }}" @endforeach class="mr-2" />
                        <span>{{ $optLabel }}</span>
                    </label>
                @endforeach
            @endif

            @if($errors->has($name))
                <p class="text-sm text-red-600">{{ $errors->first($name) }}</p>
            @endif
        </div>
    @endforeach

    <div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">{{ $submitLabel }}</button>
    </div>
</form>