<div class="action-btns">
    {{-- Show --}}
    <a href="{{ route('admin.users.show', $row->id) }}"
       class="action-btn btn-show"
       title="عرض">
        <i class="fas fa-eye"></i>
    </a>

    {{-- Edit --}}
    <form action="{{ route('admin.users.edit', $row->id) }}" method="" class="d-inline">
        <button type="submit" class="action-btn btn-edit" title="تعديل">
            <i class="fas fa-edit"></i>
        </button>
    </form>

    {{-- Delete --}}
    <button type="button"
            class="action-btn btn-delete delete-btn"
            data-id="{{ $row->id }}"
            title="حذف">
        <i class="fas fa-trash"></i>
    </button>
</div>
