<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inscripciones · Unidades Tecnológicas</title>
    <style>
        :root{
            --bg:#f4f7fb;
            --card:#ffffff;
            --primary:#0b5ed7;
            --accent:#20c997;
            --muted:#6b7280;
            --glass: rgba(11,94,215,0.08);
            --radius:12px;
            font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        body{
            margin:0;
            background: linear-gradient(180deg,var(--bg),#eef6ff 60%);
            color:#0f1724;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            padding:36px 18px;
        }
        .wrap{
            max-width:1100px;
            margin:0 auto;
            display:grid;
            grid-template-columns: 1fr 420px;
            gap:28px;
            align-items:start;
        }

        /* Left: Facultades y carreras */
        .panel{
            background:var(--card);
            border-radius:var(--radius);
            padding:22px;
            box-shadow:0 6px 24px rgba(12,24,52,0.06);
        }
        .panel h2{
            margin:0 0 12px 0;
            color:var(--primary);
            font-size:1.25rem;
        }
        .facultad{
            border-radius:10px;
            padding:14px;
            margin-bottom:12px;
            background: linear-gradient(180deg,var(--glass),transparent);
            display:flex;
            gap:14px;
            align-items:flex-start;
        }
        .facultad .meta{
            min-width:8px;
            height:8px;
            margin-top:6px;
            border-radius:50%;
            background:var(--primary);
            flex: 0 0 8px;
        }
        .facultad h3{
            margin:0 0 6px 0;
            font-size:1rem;
        }
        .carreras{
            display:flex;
            flex-wrap:wrap;
            gap:8px;
        }
        .carrera{
            background:#ffffff;
            border:1px solid #e6eefc;
            color:#073763;
            padding:8px 10px;
            border-radius:8px;
            font-size:0.9rem;
            box-shadow:0 2px 6px rgba(11,94,215,0.03);
        }

        /* Right: Formulario */
        aside.card{
            background:var(--card);
            border-radius:var(--radius);
            padding:18px;
            box-shadow:0 10px 30px rgba(12,24,52,0.06);
        }
        aside.card h2{
            margin:0 0 10px 0;
            color:var(--primary);
            font-size:1.15rem;
        }
        form .field{
            margin-bottom:12px;
        }
        label{
            display:block;
            font-size:0.9rem;
            margin-bottom:6px;
            color:var(--muted);
        }
        input[type="text"],
        input[type="email"],
        select{
            width:100%;
            padding:10px 12px;
            border-radius:8px;
            border:1px solid #dbe7ff;
            background:#fbfdff;
            font-size:0.95rem;
        }
        select optgroup{ font-weight:600; color:#334155; }
        .btn{
            display:inline-block;
            width:100%;
            padding:12px 14px;
            border-radius:10px;
            border:none;
            color:white;
            font-weight:600;
            background:linear-gradient(90deg,var(--primary),#2b8cff);
            cursor:pointer;
            box-shadow:0 8px 22px rgba(11,94,215,0.12);
        }
        .note{
            font-size:0.85rem;
            color:var(--muted);
            margin-top:10px;
            text-align:center;
        }

        /* Mensajes y errores */
        .msg{
            padding:10px 12px;
            border-radius:8px;
            font-size:0.95rem;
            margin-bottom:12px;
        }
        .msg.success{ background:#ecfdf5; color:#065f46; border:1px solid #bbf7d0; }
        .msg.error{ background:#fff1f2; color:#b91c1c; border:1px solid #fecaca; }
        .errors{ background:#fff7ed; color:#92400e; border:1px solid #ffd8a8; padding:10px; border-radius:8px; margin-bottom:12px; }

        /* Responsive */
        @media (max-width:980px){
            .wrap{ grid-template-columns: 1fr; padding:0 8px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <section class="panel" aria-labelledby="facultades-title">
            <h2 id="facultades-title">Carreras y Facultades</h2>

            <div class="facultad" aria-labelledby="f1">
                <div class="meta" aria-hidden="true"></div>
                <div>
                    <h3 id="f1">Facultad de Ciencias Naturales e Ingeniería</h3>
                    <div class="carreras" role="list">
                        <div class="carrera" role="listitem">Ingeniería Electrónica</div>
                        <div class="carrera" role="listitem">Ingeniería de Telecomunicaciones</div>
                        <div class="carrera" role="listitem">Ingeniería Electromecánica</div>
                        <div class="carrera" role="listitem">Ingeniería de Sistemas</div>
                        <div class="carrera" role="listitem">Ingeniería Industrial</div>
                        <div class="carrera" role="listitem">Ingeniería en Topografía</div>
                        <div class="carrera" role="listitem">Ingeniería en Sistemas de Transporte</div>
                        <div class="carrera" role="listitem">Ingeniería Ambiental</div>
                        <div class="carrera" role="listitem">Ingeniería Eléctrica</div>
                    </div>
                </div>
            </div>

            <div class="facultad" aria-labelledby="f2">
                <div class="meta" aria-hidden="true"></div>
                <div>
                    <h3 id="f2">Facultad de Ciencias Socioeconómicas y Empresariales</h3>
                    <div class="carreras">
                        <div class="carrera">Profesional en Cultura Física y Deporte</div>
                        <div class="carrera">Contaduría Pública</div>
                        <div class="carrera">Profesional en Diseño de Modas</div>
                        <div class="carrera">Administración Financiera</div>
                        <div class="carrera">Mercadeo</div>
                        <div class="carrera">Administración de Empresas</div>
                    </div>
                </div>
            </div>

        </section>

        <aside class="card" aria-labelledby="form-title">
            <h2 id="form-title">Formulario de aspirante</h2>

            @if(session('success'))
                <div class="msg success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="msg error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="errors">
                    <strong>Corrige los siguientes campos:</strong>
                    <ul style="margin:8px 0 0 16px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('aspirantes.store') }}">
                @csrf

                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" required placeholder="Ej. Juan">
                </div>

                <div class="field">
                    <label for="apellido">Apellido</label>
                    <input id="apellido" name="apellido" type="text" value="{{ old('apellido') }}" required placeholder="Ej. Pérez">
                </div>

                <div class="field">
                    <label for="correo">Correo electrónico</label>
                    <input id="correo" name="correo" type="email" value="{{ old('correo') }}" required placeholder="usuario@ejemplo.com">
                </div>

                <div class="field">
                    <label for="carrera">Carrera de interés</label>
                    <select id="carrera" name="carrera" required>
                        <option value="">-- Selecciona una carrera --</option>
                        <optgroup label="Facultad de Ciencias Naturales e Ingeniería">
                            <option value="Ingeniería Electrónica" {{ old('carrera')=='Ingeniería Electrónica'?'selected':'' }}>Ingeniería Electrónica</option>
                            <option value="Ingeniería de Telecomunicaciones" {{ old('carrera')=='Ingeniería de Telecomunicaciones'?'selected':'' }}>Ingeniería de Telecomunicaciones</option>
                            <option value="Ingeniería Electromecánica" {{ old('carrera')=='Ingeniería Electromecánica'?'selected':'' }}>Ingeniería Electromecánica</option>
                            <option value="Ingeniería de Sistemas" {{ old('carrera')=='Ingeniería de Sistemas'?'selected':'' }}>Ingeniería de Sistemas</option>
                            <option value="Ingeniería Industrial" {{ old('carrera')=='Ingeniería Industrial'?'selected':'' }}>Ingeniería Industrial</option>
                            <option value="Ingeniería en Topografía" {{ old('carrera')=='Ingeniería en Topografía'?'selected':'' }}>Ingeniería en Topografía</option>
                            <option value="Ingeniería en Sistemas de Transporte" {{ old('carrera')=='Ingeniería en Sistemas de Transporte'?'selected':'' }}>Ingeniería en Sistemas de Transporte</option>
                            <option value="Ingeniería Ambiental" {{ old('carrera')=='Ingeniería Ambiental'?'selected':'' }}>Ingeniería Ambiental</option>
                            <option value="Ingeniería Eléctrica" {{ old('carrera')=='Ingeniería Eléctrica'?'selected':'' }}>Ingeniería Eléctrica</option>
                        </optgroup>
                        <optgroup label="Facultad de Ciencias Socioeconómicas y Empresariales">
                            <option value="Profesional en Cultura Física y Deporte" {{ old('carrera')=='Profesional en Cultura Física y Deporte'?'selected':'' }}>Profesional en Cultura Física y Deporte</option>
                            <option value="Contaduría Pública" {{ old('carrera')=='Contaduría Pública'?'selected':'' }}>Contaduría Pública</option>
                            <option value="Profesional en Diseño de Modas" {{ old('carrera')=='Profesional en Diseño de Modas'?'selected':'' }}>Profesional en Diseño de Modas</option>
                            <option value="Administración Financiera" {{ old('carrera')=='Administración Financiera'?'selected':'' }}>Administración Financiera</option>
                            <option value="Mercadeo" {{ old('carrera')=='Mercadeo'?'selected':'' }}>Mercadeo</option>
                            <option value="Administración de Empresas" {{ old('carrera')=='Administración de Empresas'?'selected':'' }}>Administración de Empresas</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn">Enviar solicitud</button>
                </div>

                <p class="note">Recibirás una confirmación al correo proporcionado. Los campos con * son obligatorios.</p>
            </form>
        </aside>
    </div>
</body>
</html>
```// filepath: c:\laragon\www\CRMInstitucional\resources\views\aindex.blace.php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inscripciones · Unidades Tecnológicas</title>
    <style>
        :root{
            --bg:#f4f7fb;
            --card:#ffffff;
            --primary:#0b5ed7;
            --accent:#20c997;
            --muted:#6b7280;
            --glass: rgba(11,94,215,0.08);
            --radius:12px;
            font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        body{
            margin:0;
            background: linear-gradient(180deg,var(--bg),#eef6ff 60%);
            color:#0f1724;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            padding:36px 18px;
        }
        .wrap{
            max-width:1100px;
            margin:0 auto;
            display:grid;
            grid-template-columns: 1fr 420px;
            gap:28px;
            align-items:start;
        }

        /* Left: Facultades y carreras */
        .panel{
            background:var(--card);
            border-radius:var(--radius);
            padding:22px;
            box-shadow:0 6px 24px rgba(12,24,52,0.06);
        }
        .panel h2{
            margin:0 0 12px 0;
            color:var(--primary);
            font-size:1.25rem;
        }
        .facultad{
            border-radius:10px;
            padding:14px;
            margin-bottom:12px;
            background: linear-gradient(180deg,var(--glass),transparent);
            display:flex;
            gap:14px;
            align-items:flex-start;
        }
        .facultad .meta{
            min-width:8px;
            height:8px;
            margin-top:6px;
            border-radius:50%;
            background:var(--primary);
            flex: 0 0 8px;
        }
        .facultad h3{
            margin:0 0 6px 0;
            font-size:1rem;
        }
        .carreras{
            display:flex;
            flex-wrap:wrap;
            gap:8px;
        }
        .carrera{
            background:#ffffff;
            border:1px solid #e6eefc;
            color:#073763;
            padding:8px 10px;
            border-radius:8px;
            font-size:0.9rem;
            box-shadow:0 2px 6px rgba(11,94,215,0.03);
        }

        /* Right: Formulario */
        aside.card{
            background:var(--card);
            border-radius:var(--radius);
            padding:18px;
            box-shadow:0 10px 30px rgba(12,24,52,0.06);
        }
        aside.card h2{
            margin:0 0 10px 0;
            color:var(--primary);
            font-size:1.15rem;
        }
        form .field{
            margin-bottom:12px;
        }
        label{
            display:block;
            font-size:0.9rem;
            margin-bottom:6px;
            color:var(--muted);
        }
        input[type="text"],
        input[type="email"],
        select{
            width:100%;
            padding:10px 12px;
            border-radius:8px;
            border:1px solid #dbe7ff;
            background:#fbfdff;
            font-size:0.95rem;
        }
        select optgroup{ font-weight:600; color:#334155; }
        .btn{
            display:inline-block;
            width:100%;
            padding:12px 14px;
            border-radius:10px;
            border:none;
            color:white;
            font-weight:600;
            background:linear-gradient(90deg,var(--primary),#2b8cff);
            cursor:pointer;
            box-shadow:0 8px 22px rgba(11,94,215,0.12);
        }
        .note{
            font-size:0.85rem;
            color:var(--muted);
            margin-top:10px;
            text-align:center;
        }

        /* Mensajes y errores */
        .msg{
            padding:10px 12px;
            border-radius:8px;
            font-size:0.95rem;
            margin-bottom:12px;
        }
        .msg.success{ background:#ecfdf5; color:#065f46; border:1px solid #bbf7d0; }
        .msg.error{ background:#fff1f2; color:#b91c1c; border:1px solid #fecaca; }
        .errors{ background:#fff7ed; color:#92400e; border:1px solid #ffd8a8; padding:10px; border-radius:8px; margin-bottom:12px; }

        /* Responsive */
        @media (max-width:980px){
            .wrap{ grid-template-columns: 1fr; padding:0 8px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <section class="panel" aria-labelledby="facultades-title">
            <h2 id="facultades-title">Carreras y Facultades</h2>

            <div class="facultad" aria-labelledby="f1">
                <div class="meta" aria-hidden="true"></div>
                <div>
                    <h3 id="f1">Facultad de Ciencias Naturales e Ingeniería</h3>
                    <div class="carreras" role="list">
                        <div class="carrera" role="listitem">Ingeniería Electrónica</div>
                        <div class="carrera" role="listitem">Ingeniería de Telecomunicaciones</div>
                        <div class="carrera" role="listitem">Ingeniería Electromecánica</div>
                        <div class="carrera" role="listitem">Ingeniería de Sistemas</div>
                        <div class="carrera" role="listitem">Ingeniería Industrial</div>
                        <div class="carrera" role="listitem">Ingeniería en Topografía</div>
                        <div class="carrera" role="listitem">Ingeniería en Sistemas de Transporte</div>
                        <div class="carrera" role="listitem">Ingeniería Ambiental</div>
                        <div class="carrera" role="listitem">Ingeniería Eléctrica</div>
                    </div>
                </div>
            </div>

            <div class="facultad" aria-labelledby="f2">
                <div class="meta" aria-hidden="true"></div>
                <div>
                    <h3 id="f2">Facultad de Ciencias Socioeconómicas y Empresariales</h3>
                    <div class="carreras">
                        <div class="carrera">Profesional en Cultura Física y Deporte</div>
                        <div class="carrera">Contaduría Pública</div>
                        <div class="carrera">Profesional en Diseño de Modas</div>
                        <div class="carrera">Administración Financiera</div>
                        <div class="carrera">Mercadeo</div>
                        <div class="carrera">Administración de Empresas</div>
                    </div>
                </div>
            </div>

        </section>

        <aside class="card" aria-labelledby="form-title">
            <h2 id="form-title">Formulario de aspirante</h2>

            @if(session('success'))
                <div class="msg success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="msg error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="errors">
                    <strong>Corrige los siguientes campos:</strong>
                    <ul style="margin:8px 0 0 16px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('aspirantes.store') }}">
                @csrf

                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" required placeholder="Ej. Juan">
                </div>

                <div class="field">
                    <label for="apellido">Apellido</label>
                    <input id="apellido" name="apellido" type="text" value="{{ old('apellido') }}" required placeholder="Ej. Pérez">
                </div>

                <div class="field">
                    <label for="correo">Correo electrónico</label>
                    <input id="correo" name="correo" type="email" value="{{ old('correo') }}" required placeholder="usuario@ejemplo.com">
                </div>

                <div class="field">
                    <label for="carrera">Carrera de interés</label>
                    <select id="carrera" name="carrera" required>
                        <option value="">-- Selecciona una carrera --</option>
                        <optgroup label="Facultad de Ciencias Naturales e Ingeniería">
                            <option value="Ingeniería Electrónica" {{ old('carrera')=='Ingeniería Electrónica'?'selected':'' }}>Ingeniería Electrónica</option>
                            <option value="Ingeniería de Telecomunicaciones" {{ old('carrera')=='Ingeniería de Telecomunicaciones'?'selected':'' }}>Ingeniería de Telecomunicaciones</option>
                            <option value="Ingeniería Electromecánica" {{ old('carrera')=='Ingeniería Electromecánica'?'selected':'' }}>Ingeniería Electromecánica</option>
                            <option value="Ingeniería de Sistemas" {{ old('carrera')=='Ingeniería de Sistemas'?'selected':'' }}>Ingeniería de Sistemas</option>
                            <option value="Ingeniería Industrial" {{ old('carrera')=='Ingeniería Industrial'?'selected':'' }}>Ingeniería Industrial</option>
                            <option value="Ingeniería en Topografía" {{ old('carrera')=='Ingeniería en Topografía'?'selected':'' }}>Ingeniería en Topografía</option>
                            <option value="Ingeniería en Sistemas de Transporte" {{ old('carrera')=='Ingeniería en Sistemas de Transporte'?'selected':'' }}>Ingeniería en Sistemas de Transporte</option>
                            <option value="Ingeniería Ambiental" {{ old('carrera')=='Ingeniería Ambiental'?'selected':'' }}>Ingeniería Ambiental</option>
                            <option value="Ingeniería Eléctrica" {{ old('carrera')=='Ingeniería Eléctrica'?'selected':'' }}>Ingeniería Eléctrica</option>
                        </optgroup>
                        <optgroup label="Facultad de Ciencias Socioeconómicas y Empresariales">
                            <option value="Profesional en Cultura Física y Deporte" {{ old('carrera')=='Profesional en Cultura Física y Deporte'?'selected':'' }}>Profesional en Cultura Física y Deporte</option>
                            <option value="Contaduría Pública" {{ old('carrera')=='Contaduría Pública'?'selected':'' }}>Contaduría Pública</option>
                            <option value="Profesional en Diseño de Modas" {{ old('carrera')=='Profesional en Diseño de Modas'?'selected':'' }}>Profesional en Diseño de Modas</option>
                            <option value="Administración Financiera" {{ old('carrera')=='Administración Financiera'?'selected':'' }}>Administración Financiera</option>
                            <option value="Mercadeo" {{ old('carrera')=='Mercadeo'?'selected':'' }}>Mercadeo</option>
                            <option value="Administración de Empresas" {{ old('carrera')=='Administración de Empresas'?'selected':'' }}>Administración de Empresas</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn">Enviar solicitud</button>
                </div>

                <p class="note">Recibirás una confirmación al correo proporcionado. Los campos con * son obligatorios.</p>
            </form>
        </aside>
    </div>
</body>
</html>