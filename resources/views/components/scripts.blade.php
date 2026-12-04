@once
    @if ($chartJsUrl)
        <script
            src="{{ $chartJsUrl }}"
            @if ($chartJsIntegrity) integrity="{{ $chartJsIntegrity }}" crossorigin="anonymous" @endif
            defer
            data-charter3-chartjs
        ></script>
    @endif

    <script src="{{ $charter3ScriptUrl }}" defer data-charter3-bootstrap></script>
@endonce
