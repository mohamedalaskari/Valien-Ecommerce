@extends('admin.layouts.app')

@include('admin.datatable.link')
@section('title', 'التقارير المالية')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-2" style="color: #495057; font-weight: 700;">
                        <i class="fas fa-file-invoice-dollar" style="color: #667eea; margin-left: 10px;"></i>
                        التقارير المالية
                    </h2>
                    <p class="text-muted mb-0">إدارة جميع المعاملات المالية والإحصائيات</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    {!! $dataTable->table(['class' => 'table table-hover align-middle', 'id' => 'transactions-table'], true) !!}
                </div>
            </div>
        </div>
    </div>

    {!! $dataTable->scripts() !!}
    @include('admin.datatable.script')
@endsection
