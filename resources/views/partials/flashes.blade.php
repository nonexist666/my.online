@if (session('status'))
    <div class="flash flash-status" role="status">
        <x-icon name="check" class="h-5 w-5" />
        <span>{{ session('status') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flash flash-error" role="alert">
        <x-icon name="alert" class="h-5 w-5" />
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="flash flash-errors" role="alert">
        <x-icon name="alert" class="h-5 w-5" />
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
