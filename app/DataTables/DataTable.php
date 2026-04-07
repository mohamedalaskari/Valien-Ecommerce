<?php
namespace App\DataTables;

use Illuminate\Support\Collection;
use Yajra\DataTables\Services\DataTable as BaseDataTable;
use Illuminate\Database\Eloquent\Builder;

abstract class DataTable extends BaseDataTable
{
    abstract protected function getTableId(): string;
    abstract protected function resource();
    abstract protected function getColumns(): array;

    public function html()
    {
        return $this->builder()
            ->setTableId($this->getTableId())
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->processing(true)
            ->serverSide(true)
            ->dom($this->dom())
            ->buttons($this->buttons())
            ->parameters($this->parameters());
    }

    public function query()
    {
        $baseQuery = $this->resource();
        return $this->applyCustomFilters($baseQuery);
    }

    protected function applyCustomFilters($query)
    {
        return $query;
    }

    public function dataTable($query)
    {
        if ($query instanceof Builder) {
            return $this->buildEloquentDataTable($query);
        }
        return $this->buildCollectionDataTable($query);
    }

    protected function buildEloquentDataTable($query)
    {
        $datatable = datatables()
            ->eloquent($query)
            ->addIndexColumn();

        $this->addCustomColumns($datatable);

        return $datatable
            ->rawColumns($this->rawColumns())
            ->filter(function ($instance) {
                $this->applyGlobalSearch($instance);
            });
    }

    protected function buildCollectionDataTable($query)
    {
        $rows = $this->formatRows($query);
        return datatables()
            ->collection($rows)
            ->addIndexColumn()
            ->rawColumns($this->rawColumns());
    }

    protected function applyGlobalSearch($instance)
    {
        if (request()->has('search') && !empty(request('search.value'))) {
            $searchValue = request('search.value');
            $searchableColumns = $this->getSearchableColumns();

            if (!empty($searchableColumns)) {
                $instance->where(function ($query) use ($searchableColumns, $searchValue) {
                    foreach ($searchableColumns as $column) {
                        $this->addSearchCondition($query, $column, $searchValue, 'or');
                    }
                });
            }
        }
    }

    protected function addSearchCondition($query, $column, $searchValue, $operator = 'or')
    {
        if (strpos($column, '.') !== false) {
            [$relation, $field] = explode('.', $column, 2);
            $method = $operator === 'or' ? 'orWhereHas' : 'whereHas';

            $query->$method($relation, function ($relationQuery) use ($field, $searchValue) {
                if (strpos($field, '.') !== false) {
                    $this->addSearchCondition($relationQuery, $field, $searchValue, 'and');
                } else {
                    $relationQuery->where($field, 'LIKE', "%{$searchValue}%");
                }
            });
        } else {
            $method = $operator === 'or' ? 'orWhere' : 'where';
            $query->$method($column, 'LIKE', "%{$searchValue}%");
        }
    }

    protected function addCustomColumns($datatable) {}
    protected function formatRows(Collection $rows): Collection { return $rows; }
    protected function rawColumns(): array { return []; }
    protected function getSearchableColumns(): array { return $this->filterableColumns(); }
    protected function filterableColumns(): array { return []; }
    protected function getCustomOrder(): array { return []; }

    protected function dom(): string
    {
        return '<"row align-items-center"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-end"fB>>' .
               '<"table-responsive"t>' .
               '<"row align-items-center"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>';
    }


    protected function parameters(): array
    {
        $params = [
            'processing' => true,
            'serverSide' => true,
            'language' => ['url' => asset('assets/json/ar.json')],
            'pageLength' => 10,
            'lengthMenu' => [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'الكل']],
            'responsive' => [
                'details' => [
                    'type' => 'modal',
                    'target' => 0,
                    'renderer' => 'tableAll'
                ]
            ],
            'autoWidth' => false,
            'stateSave' => false,
            'scrollX' => false,
            'columnDefs' => [
                [
                    'className' => 'dtr-control',
                    'orderable' => false,
                    'targets' => 0
                ]
            ]
        ];

        $customOrder = $this->getCustomOrder();
        if (!empty($customOrder)) {
            $params['order'] = [$customOrder];
        }

        return $params;
    }

    protected function checkbox($row): string
    {
        return '<input type="checkbox" class="form-check-input row-checkbox" value="' . $row->id . '">';
    }

    protected function badge($text, $type = 'primary'): string
    {
        return '<span class="badge bg-' . $type . '">' . $text . '</span>';
    }

    protected function emptyDataMessage($message = null): string
    {
        return '<span class="text-muted fst-italic">' . ($message ?? 'غير متوفر') . '</span>';
    }
}
