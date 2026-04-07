<div class="action-btns">
     <form action="{{ route('admin.countdown_deals.edit', $row->id) }}" method="get" class="d-inline">
     @csrf
        <button type="submit" class="action-btn btn-edit" title="تعديل">
            <i class="fas fa-edit"></i>
        </button>
    </form>
    <button type="button" class="action-btn btn-delete delete-btn" data-id="{{ $row->id }}" title="حذف">
        <i class="fas fa-trash"></i>

    </button>
</div>
