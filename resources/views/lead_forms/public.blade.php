<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $form->name }}</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f8fafc; color: #0f172a; }
    .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; max-width: 560px; margin: 0 auto; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.04); }
    h1 { font-size: 20px; margin: 0 0 16px; }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    *, *:before, *:after { box-sizing: border-box; }
    input, textarea { width: 100%; max-width: 100%; border: 1px solid #cbd5f5; border-radius: 8px; padding: 10px 12px; font-size: 14px; display: block; }
    textarea { min-height: 120px; resize: vertical; }
    .field { margin-bottom: 14px; }
    .btn { background: #0ea5e9; color: #fff; border: 0; border-radius: 8px; padding: 10px 14px; font-size: 14px; cursor: pointer; }
    .error { color: #b91c1c; font-size: 12px; margin-top: 6px; }
    .captcha { display: grid; grid-template-columns: 1fr 120px; gap: 10px; align-items: center; }
  </style>
</head>
<body>
  <div class="card">
    <h1>{{ $form->name }}</h1>

    @if ($errors->any())
      <div class="error">Verifique os campos e tente novamente.</div>
    @endif

    <form method="POST" action="{{ $action }}">
      @csrf
      @foreach ($form->fields as $field)
        <div class="field">
          <label for="{{ $field['key'] }}">{{ $field['label'] }}</label>
          @if (($field['type'] ?? 'text') === 'textarea')
            <textarea id="{{ $field['key'] }}" name="{{ $field['key'] }}">{{ old($field['key']) }}</textarea>
          @else
            <input id="{{ $field['key'] }}" name="{{ $field['key'] }}" type="{{ $field['type'] ?? 'text' }}" value="{{ old($field['key']) }}" />
          @endif
          @error($field['key'])
            <div class="error">{{ $message }}</div>
          @enderror
        </div>
      @endforeach

      @if ($captcha_question)
        <input type="hidden" name="captcha_token" value="{{ $captcha_token }}" />
        <div class="field">
          <label>Captcha: quanto e {{ $captcha_question }}?</label>
          <div class="captcha">
            <input name="captcha_answer" type="number" />
            <span class="error">@error('captcha_answer'){{ $message }}@enderror</span>
          </div>
        </div>
      @endif

      <button class="btn" type="submit">Enviar</button>
    </form>
  </div>
</body>
</html>
