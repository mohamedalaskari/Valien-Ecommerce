<div class="action-btns d-flex gap-1 justify-content-center">
    {{-- عرض الطلب --}}
    <a href="{{ route('admin.orders.show', $row->id) }}"
       class="action-btn btn-view"
       title="عرض الطلب">
        <i class="fas fa-eye"></i>
    </a>
</div>

<style>
/* Action Buttons Styles */
.action-btns {
    display: flex;
    gap: 5px;
    justify-content: center;
    flex-wrap: wrap;
}

.action-btn {
    width: 36px;
    height: 36px;
    border: none;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
    font-size: 13px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.action-btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.action-btn:active {
    transform: translateY(-1px);
}

/* Button Colors */
.btn-view {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .action-btns { gap: 4px; }
    .action-btn {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
}
</style>
