<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Formulario de contacto</title>
  <style>
    :root {
      --bg: #f8fafc;
      --card: #ffffff;
      --accent: #4f46e5; /* índigo */
      --text: #111827;
      --muted: #6b7280;
      --border: #e5e7eb;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
      background: linear-gradient(180deg, var(--bg), #eef2ff);
    }
    .container {
      min-height: 100svh;
      display: grid;
      place-items: center;
      padding: 24px;
    }
    .card {
      background: var(--card);
      width: 100%;
      max-width: 520px;
      padding: 28px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,.08);
      border: 1px solid var(--border);
    }
    h1 {
      margin: 0 0 8px;
      font-size: clamp(1.25rem, 2vw + 1rem, 1.75rem);
      color: var(--text);
    }
    p.desc {
      margin: 0 0 20px;
      color: var(--muted);
    }
    label {
      display: block;
      font-weight: 600;
      margin: 12px 0 6px;
      color: var(--text);
      font-size: .95rem;
    }
    .required::after { content: " *"; color: #ef4444; }
    input.input, textarea {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid var(--border);
      border-radius: 10px;
      outline: none;
      font-size: 1rem;
      background: #fff;
      transition: border-color .2s, box-shadow .2s;
    }
    input.input:focus, textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 4px rgba(79,70,229,.12);
    }
    textarea { min-height: 120px; resize: vertical; }
    .hint { color: var(--muted); display: block; margin-top: 6px; font-size: .9rem; }
    .btn {
      margin-top: 16px;
      width: 100%;
      padding: 12px 16px;
      border: 0;
      border-radius: 12px;
      background: var(--accent);
      color: #fff;
      font-weight: 700;
      cursor: pointer;
      font-size: 1rem;
      letter-spacing: .2px;
      transition: transform .06s ease, filter .2s ease;
    }
    .btn:hover { filter: brightness(1.05); }
    .btn:active { transform: translateY(1px); }
    footer.note { margin-top: 12px; text-align: center; font-size: .82rem; color: var(--muted); }
  </style>
</head>
<body>
  <main class="container">
    <form action="{{route("contacto.store")}}" method="GET" >
      <h1>Contáctame</h1>
      <p class="desc">Completa el formulario y te responderé lo antes posible.</p>

      <label for="nombre" class="required">Nombre</label>
      <input class="input" id="nombre" name="nombre" type="text" placeholder="Tu nombre" required minlength="2" autocomplete="name" />

      <label for="email" class="required">Correo electrónico</label>
      <input class="input" id="email" name="email" type="email" placeholder="tucorreo@unab.edu.co" required autocomplete="email" />

      <label for="mensaje" class="required">Mensaje</label>
      <textarea id="mensaje" name="mensaje" placeholder="Escribe tu mensaje aquí..." required minlength="10"></textarea>
      <small class="hint">Los campos marcados con * son obligatorios.</small>

      <button class="btn" type="submit">Enviar</button>
      <footer class="note">Ejemplo de formulario HTML + CSS</footer>
    </form>
  </main>
</body>
</html>