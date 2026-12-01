<div style="font-family: Arial, sans-serif; font-size: 15px; color: #1F2A1F; line-height: 1.6">
    <p style="margin: 0 0 16px; font-size: 18px; font-weight: bold; color: #344936">Nuevo mensaje desde el sitio</p>
    <p style="margin: 0"><strong>Nombre:</strong> {{ $mensaje->nombre }}</p>
    <p style="margin: 0"><strong>Correo o teléfono:</strong> {{ $mensaje->contacto }}</p>
    <p style="margin: 0 0 16px"><strong>Motivo:</strong> {{ $mensaje->motivo ?: 'Sin motivo' }}</p>
    <p style="margin: 0; white-space: pre-line; background: #F1EBDD; padding: 16px; border-radius: 8px">{{ $mensaje->mensaje }}</p>
    <p style="margin: 16px 0 0"><a href="{{ route('panel.mensajes.show', $mensaje) }}" style="color: #344936">Ver en el panel</a></p>
</div>
