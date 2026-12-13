
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $row ? 'Edit' : 'Tambah' }} {{ $title }}</title>

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px;
            background: #f3f6fb;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }
        .card {
            max-width: 700px;
            margin: auto;
            padding: 28px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000010;
        }
        h1 { margin-top: 0; }
        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }
        .btn {
            display: inline-block;
            padding: 11px 16px;
            margin-top: 22px;
            border: 0;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }
        .back { background: #4b5563; }
        .errors { color: #b91c1c; }
    </style>
</head>

<body>
<main class="card">
    <h1>{{ $row ? 'Edit' : 'Tambah' }} {{ $title }}</h1>

    @if($errors->any())
        <div class="errors">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $row
              ? route("admin.$type.update", $row->id)
              : route("admin.$type.store") }}">

        @csrf

        @if($row)
            @method('PUT')
        @endif

        @foreach($config['fields'] as $name => $field)
            <label for="{{ $name }}">
                {{ $config['columns'][$name] ?? ucfirst(str_replace('_', ' ', $name)) }}
            </label>

            @if(($field['type'] ?? '') === 'select')
                <select name="{{ $name }}" id="{{ $name }}">
                    <option value="">-- Pilih --</option>

                    @foreach(($options[$name] ?? []) as $option)
                        <option value="{{ $option->id }}"
                            @selected(old($name, $row->$name ?? '') == $option->id)>
                            {{ $option->name }}
                            @if(isset($option->code))
                                ({{ $option->code }})
                            @endif
                        </option>
                    @endforeach
                </select>
            @else
                <input
                    type="{{ $field['type'] }}"
                    name="{{ $name }}"
                    id="{{ $name }}"
                    value="{{ old($name, $row->$name ?? '') }}"
                    @if(str_starts_with($field['rules'], 'required'))
                        required
                    @endif
                    @if($field['type'] === 'number')
                        min="0"
                    @endif
                >
            @endif
        @endforeach

        <button type="submit" class="btn">Simpan Data</button>

        <a href="{{ route("admin.$type.index") }}" class="btn back">
            Kembali
        </a>
    </form>
</main>
</body>
</html>
