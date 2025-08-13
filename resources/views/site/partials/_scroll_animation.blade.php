<lottie-player src="{{ asset('json/arrows.json') }}"  background="transparent" speed="1" style="height:{{ $height ?? '90px' }}; width: {{ $width ?? '92px' }};" loop autoplay></lottie-player>

@push('js')
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
@endpush
