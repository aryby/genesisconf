<div class="row" style="margin-left: 5px;">
    <ul>
        @foreach ($home->highlights as $highlight)
            <li>{{ $highlight }}</li>
        @endforeach
    </ul>
</div>
