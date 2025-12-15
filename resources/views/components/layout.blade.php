<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>{{$title}}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        @livewireStyles
    </head>
    <body>
        <div class="container">
            <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                @foreach (['success', 'danger', 'warning', 'info'] as $msg)
                    @if(session($msg) || session()->has($msg))
                        <div class="alert alert-{{ $msg }} alert-dismissible fade show mb-2">
                            {{ session($msg) }}
                            <button type="button" class="btn-close" style="transform: scale(0.7)" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                @endforeach
                <div id="alerts" class="position-fixed top-0 end-0 p-3" style="z-index: 1080"></div>
            </div>

            {{$slot}}
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://unpkg.com/alpinejs" defer></script>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
        @livewireScripts
    </body>
</html>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('notify', ({ type, message }) => {
            const alerts = document.getElementById('alerts');
            const alertHtml = document.createElement('div');
            alertHtml.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show mb-2" role="alert">
                    ${message}
                    <button type="button" class="btn-close" style="transform: scale(0.7)" data-bs-dismiss="alert"></button>
                </div>
            `;

            alerts.append(alertHtml);

            setTimeout(() => {
                alertHtml.querySelector('.alert')?.remove();
            }, 4000);
        });
    });

    $('#saldo').mask('000.000.000,00', {reverse: true});
    $('#cpf').mask('000.000.000-00', {reverse: true});
</script>
