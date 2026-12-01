@extends('sitio.layout')
@php use App\Support\Ajustes; use App\Support\Whatsapp; @endphp
@section('titulo', 'Contacto')
@section('descripcion', 'Escríbenos por WhatsApp o déjanos un mensaje para reservar tu experiencia en Yucatán.')
@section('seccion', 'contacto')
@section('clase_body', 'oscuro')
@if(session('enviado'))
@push('schema')<script>window.gdeEventos = [['envio_formulario', { formulario: 'contacto' }]];</script>@endpush
@endif

@section('contenido')
<section class="contacto-hero">
    <p class="etiqueta">Contacto</p>
    <div>
        <h1 class="t-gigante" style="font-size: clamp(56px, 9vw, 120px); line-height: .95">Hablemos de tu próxima experiencia</h1>
        <p class="entradilla" style="max-width: 560px; color: var(--arena)">La forma más rápida es WhatsApp: te respondemos con disponibilidad y precio. Si prefieres, déjanos un mensaje.</p>
        @if(Whatsapp::numero())
            <a class="boton boton--claro boton--grande" href="{{ Whatsapp::enlace() }}" data-evento="clic_whatsapp" data-etiqueta="contacto" rel="noopener">@include('sitio.partes.icono-wa') Abrir WhatsApp</a>
        @endif
    </div>
</section>

<section class="contacto">
    <div class="contacto__datos">
        @if(Whatsapp::numero())
            <div><h2>WhatsApp</h2><a class="contacto__grande" href="{{ Whatsapp::enlace() }}" data-evento="clic_whatsapp" data-etiqueta="contacto-numero" rel="noopener">+{{ Whatsapp::numero() }}</a></div>
        @endif
        @if(Ajustes::get('correo'))
            <div><h2>Correo</h2><a class="contacto__grande" href="mailto:{{ Ajustes::get('correo') }}">{{ Ajustes::get('correo') }}</a></div>
        @endif
        <div><h2>Dónde operamos</h2><p style="font-size: 17px; color: var(--arena)">{{ Ajustes::get('zona_servicio') }}</p></div>
        @if(Ajustes::get('horario_atencion'))
            <div><h2>Horario de atención</h2><p style="font-size: 17px; color: var(--arena)">{{ Ajustes::get('horario_atencion') }}</p></div>
        @endif
        @php $redes = array_filter(['Instagram' => Ajustes::get('instagram'), 'Facebook' => Ajustes::get('facebook'), 'TikTok' => Ajustes::get('tiktok')]); @endphp
        @if($redes)
            <div><h2>Síguenos</h2><div class="redes">@foreach($redes as $nombre => $url)<a href="{{ $url }}" target="_blank" rel="noopener">{{ $nombre }}</a>@endforeach</div></div>
        @endif
    </div>

    <div class="contacto__form">
        @if(session('enviado'))
            <div class="confirmacion" role="status" style="max-width: 720px">
                <span aria-hidden="true">✓</span>
                <div><p><strong>¡Gracias! Recibimos tu mensaje.</strong></p><p style="font-size: 14px; color: var(--olivo-texto)">Te respondemos en menos de 24 horas. Si es urgente, escríbenos por WhatsApp.</p></div>
            </div>
        @else
        <form class="formulario" method="post" action="{{ route('contacto.enviar') }}" novalidate>
            @csrf
            <h2 class="t-3 ancho" style="color: var(--selva)">Envíanos un mensaje</h2>
            @if($errors->any())<p class="alerta ancho" role="alert">Revisa los campos marcados.</p>@endif
            <label class="campo">Nombre
                <input type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="120" autocomplete="name" @error('nombre') aria-invalid="true" @enderror>
                @error('nombre')<span class="error">{{ $message }}</span>@enderror
            </label>
            <label class="campo">Correo o teléfono
                <input type="text" name="contacto" value="{{ old('contacto') }}" required maxlength="160" autocomplete="email" @error('contacto') aria-invalid="true" @enderror>
                @error('contacto')<span class="error">{{ $message }}</span>@enderror
            </label>
            <label class="campo ancho">Motivo
                <select name="motivo">
                    @foreach(config('gde.motivos_contacto') as $m)<option @selected(old('motivo') === $m)>{{ $m }}</option>@endforeach
                </select>
            </label>
            <label class="campo ancho">Mensaje
                <textarea name="mensaje" rows="5" required maxlength="3000" placeholder="Fechas, número de personas, lo que te gustaría vivir…" @error('mensaje') aria-invalid="true" @enderror>{{ old('mensaje') }}</textarea>
                @error('mensaje')<span class="error">{{ $message }}</span>@enderror
            </label>
            <div class="trampa" aria-hidden="true"><label>Sitio web <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label></div>
            <input type="hidden" name="t" value="{{ $inicio }}">
            <label class="ancho" style="display: flex; gap: 10px; align-items: flex-start; font-size: 14px">
                <input type="checkbox" name="privacidad" value="1" @checked(old('privacidad')) style="width: 18px; height: 18px; accent-color: var(--selva); margin-top: 3px">
                <span>Acepto el <a class="enlace" href="{{ route('legal.aviso-de-privacidad') }}">aviso de privacidad</a>.</span>
            </label>
            @error('privacidad')<span class="error ancho">{{ $message }}</span>@enderror
            <div class="ancho"><button type="submit" class="boton boton--selva boton--grande">Enviar mensaje</button></div>
        </form>
        @endif
    </div>
</section>
@endsection
