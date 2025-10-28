@if (checkPermission($indexUrl . '/*' . '/edit', 'GET'))
    <a href="{{ route($indexUrl . '.edit', $item->id) }}" class="btn btn-warning btn-sm"> <i class="fas fa-pen"></i>
    </a>
@endif
