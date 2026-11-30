<?php

namespace Webkul\Admin\DataGrids\Poll;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class PollDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        return DB::table('polls')
            ->select(
                'polls.id',
                'polls.question',
                'polls.slug',
                'polls.status',
                DB::raw('(SELECT COALESCE(SUM(weight), 0) FROM poll_votes WHERE poll_votes.poll_id = polls.id) as votes'),
            );
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('poll::app.admin.polls.datagrid.id'),
            'type' => 'integer',
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'question',
            'label' => trans('poll::app.admin.polls.datagrid.question'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'slug',
            'label' => trans('poll::app.admin.polls.datagrid.slug'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('poll::app.admin.polls.datagrid.status'),
            'type' => 'boolean',
            'filterable' => true,
            'sortable' => true,
            'closure' => fn ($row) => $row->status
                ? '<span class="text-green-600 font-medium">Active</span>'
                : '<span class="text-red-600 font-medium">Inactive</span>',
        ]);

        $this->addColumn([
            'index' => 'votes',
            'label' => trans('poll::app.admin.polls.datagrid.votes'),
            'type' => 'integer',
            'filterable' => true,
            'sortable' => true,
        ]);
    }

    /**
     * Prepare actions.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('polls.edit')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('admin::app.acl.edit'),
                'method' => 'GET',
                'url' => fn ($row) => route('admin.polls.edit', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('polls.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('admin::app.acl.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.polls.delete', $row->id),
            ]);
        }
    }

    /**
     * Prepare mass actions.
     */
    public function prepareMassActions(): void
    {
        if (bouncer()->hasPermission('polls.delete')) {
            $this->addMassAction([
                'title' => trans('admin::app.acl.delete'),
                'method' => 'POST',
                'url' => route('admin.polls.mass_delete'),
            ]);
        }
    }
}
