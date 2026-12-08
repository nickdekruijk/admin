<?php

namespace NickDeKruijk\Admin\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use DateTime;
use DB;

class ModelController extends BaseController
{
    // Save the model with only the columns allowed and return the id and listviewRow html
    private function save($model, Request $request)
    {
        if (isset($request['__cloneFromId'])) {
            $clone = $this->model()->findOrFail($request['__cloneFromId']);
            if ($this->module('treeview')) {
                $model[$this->module('treeview')] = $clone[$this->module('treeview')];
            }
        }
        if (isset($request['__modelRoot']) && is_numeric($request['__modelRoot']) && $this->module('treeview')) {
            $model[$this->module('treeview')] = $request['__modelRoot'];
        }

        $sync = [];
        $morph = [];
        $row = [];
        $using = [];
        $relationship = [];
        foreach ($this->columns() as $columnId => $column) {
            // Readonly columns are shown but never saved from the form
            if (!empty($column['readonly'])) {
                continue;
            }
            if (isset($column['type']) && $column['type'] == 'pivot') {
                $sync[$column['model']] = $request[$columnId];
                $using[$column['model']] = $column['using'] ?? null;
                $relationship[$column['model']] = $column['relationship'] ?? null;
                if (!empty($column['morph'])) {
                    $morph[$column['model']] = $column['morph'];
                }
            } elseif (isset($column['type']) && $column['type'] == 'rows') {
                $row[$column['model']]['self'] = $column['self'];
                foreach ($column['columns'] as $columnId2 => $opt) {
                    $r = $request[$columnId . '_' . $columnId2];
                    array_shift($r);
                    foreach ($r as $key => $value) {
                        $row[$column['model']][$key][$columnId2] = $value;
                    }
                }
            } elseif (isset($column['type']) && $column['type'] == 'array' && $request[$columnId]) {
                // If column is of type array json decode it
                $model[$columnId] = json_decode($request[$columnId], true);
                // If the JSON input is invalid return a 422 validation error
                if (json_last_error()) {
                    return new JsonResponse([
                        'message' => 'The given data was invalid.',
                        'errors' => [
                            $columnId => 'JSON: ' . json_last_error_msg(),
                        ],
                    ], 422);
                }
            } elseif (isset($column['type']) && $column['type'] == 'password') {
                // If column is a password and user changed it then hash it
                if ($request[$columnId] && $request[$columnId] != '********') {
                    $model[$columnId] = bcrypt($request[$columnId]);
                }
            } else {
                $model[$columnId] = $request[$columnId];
            }
        }

        if ($this->module('sortable') && empty($model['sort'])) {
            $model['sort'] = $this->model()->max('sort') + 1;
        }

        $model->save();

        foreach ($row as $foreign => $data) {
            $fm = new $foreign;
            $self = $data['self'];
            unset($data['self']);
            $fm::where($self, $model->id)->delete();
            foreach ($data as $row) {
                $fm = new $foreign;
                $fm->$self = $model->id;
                foreach ($row as $column => $value) {
                    $fm->$column = $value;
                }
                $fm->save();
            }
        }

        foreach ($sync as $foreign => $values) {
            if (isset($morph[$foreign])) {
                $model->morphToMany($foreign, $morph[$foreign], $using[$foreign] ?? null)->sync($values);
            } elseif (isset($relationship[$foreign])) {
                $model->{$relationship[$foreign]}()->sync($values);
            } else {
                $model->belongsToMany($foreign)->using($using[$foreign])->sync($values);
            }
        }

        return [
            'active' => $this->module('active') ? $model[$this->module('active')] == true : true,
            'id' => $model->id,
            'listview' => $this->listviewData(request()->__modelRoot),
            'li' => $this->listviewRow($model),
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($slug, Request $request)
    {
        $this->checkSlug($slug, 'create');
        $this->normalizeDates($request);
        $request->validate($this->validationRules());
        return $this->save($this->model(), $request);
    }

    // Convert date columns entered in the configured date format back to Y-m-d,
    // anything that doesn't match is left as is so validation can reject it
    private function normalizeDates(Request $request)
    {
        foreach ($this->columns() as $columnId => $column) {
            if ($column['type'] == 'date' && is_string($request[$columnId])) {
                $date = DateTime::createFromFormat('!' . $this->dateFormat(), $request[$columnId]);
                if ($date && $date->format($this->dateFormat()) === $request[$columnId]) {
                    $request->merge([$columnId => $date->format('Y-m-d')]);
                }
            }
        }
    }

    // Filter out pivot type fields to prevent unknown column database errors
    public function filter_pivot($columns)
    {
        $filtered = $columns;
        foreach ($filtered as $columnId => $column) {
            if ($column['type'] == 'pivot' || $column['type'] == 'rows') {
                unset($filtered[$columnId]);
            }
        }
        return array_keys($filtered);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($slug, $id)
    {
        $this->checkSlug($slug, 'read');
        // Get the original values and not the altered values from model accessors
        if (method_exists(@$this->model(), 'getRawOriginal')) {
            $row = @$this->model()::findOrFail($id, $this->filter_pivot($this->columns()))->getRawOriginal();
        } else {
            $row = @$this->model()::findOrFail($id, $this->filter_pivot($this->columns()))->getOriginal();
        }
        foreach ($this->columns() as $columnId => $column) {
            // Output array columns with JSON_PRETTY_PRINT
            if ($column['type'] == 'array') {
                $row[$columnId] = json_encode(json_decode($row[$columnId]), JSON_PRETTY_PRINT);
            }
            // If column type is rows return those rows
            if ($column['type'] == 'rows') {
                unset($row['"' . $columnId . '"']);
                $row[$columnId] = $this->model()::findOrFail($id)->hasMany($column['model'])->get(array_keys($column['columns']))->toArray();
            }
            // If column type is pivot return matching ids
            if ($column['type'] == 'pivot') {
                unset($row['"' . $columnId . '"']);
                $ids = [];
                if (!empty($column['morph'])) {
                    $pivotData = $this->model()::findOrFail($id)->morphToMany($column['model'], $column['morph'], $column['using'] ?? null)->get();
                } elseif (isset($column['relationship'])) {
                    $pivotData = $this->model()::findOrFail($id)->{$column['relationship']};
                } else {
                    $pivotData = $this->model()::findOrFail($id)->belongsToMany($column['model'])->get();
                }
                foreach ($pivotData as $pivot) {
                    $ids[] = $pivot->id;
                }
                $row['_pivot.' . $columnId] = implode(',', $ids);
            }
            // If column is a password (and maybe even hidden) return it with a 'masked' values of ********
            if (isset($column['type']) && $column['type'] == 'password' && $row[$columnId]) {
                $row[$columnId] = '********';
            }
            // Show date columns in the configured date format
            if ($column['type'] == 'date' && $row[$columnId]) {
                $row[$columnId] = Carbon::parse($row[$columnId])->format($this->dateFormat());
            }
        }
        return $row;
    }

    // Fetch a file from storage
    public function download($slug, $id, $column, $data)
    {
        $this->checkSlug($slug, 'read');
        $row = @$this->model()::findOrFail($id, $this->filter_pivot($this->columns()))->getOriginal();
        abort_if(empty($row[$column]), 404);
        $file = (object) ($row[$column][$data] ?? []);
        abort_if(empty($file) || !isset($file->name) || !isset($file->type) || !isset($file->size) || !isset($file->store), 404);
        $file_path = rtrim($this->columns($column)['storage_path'] ?? storage_path(), '/') . '/' . $file->store;
        abort_if(!file_exists($file_path), 404);
        return response()->download($file_path, $file->name);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($slug, Request $request, $id)
    {
        $this->checkSlug($slug, 'update');
        $this->normalizeDates($request);
        $request->validate($this->validationRules(['id' => $id]));
        return $this->save($this->model()::findOrFail($id), $request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($slug, $id)
    {
        $this->checkSlug($slug, 'delete');
        try {
            $this->model()::findOrFail($id)->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23000: other records still refer to this one through a foreign key
            if ((string) $e->getCode() !== '23000') {
                throw $e;
            }
            abort(409, trans('admin::base.deleteconstrained'));
        }
    }

    // This method is called after nestedSortable is done and parent changed
    public function changeParent($slug, Request $request, $id)
    {
        $this->checkSlug($slug, 'update');
        $row = $this->model()::findOrFail($id);

        // Get the parent and oldparent from Input as integer
        $parent = (int)$request->input('parent');
        $oldparent = (int)$request->input('oldparent');

        // Check if oldparent matches the actual id for safety
        if ($row->parent != $oldparent) return ('Invalid oldparent "' . $row->parent . '" != "' . $oldparent . '"');

        // Save the new parent
        $row->parent = $parent === 0 ? null : $parent;
        $row->save();

        // Now sort the items too
        $this->sort($slug, $parent, $request);
    }

    // Sort the items
    public function sort($slug, $parent, Request $request)
    {
        $this->checkSlug($slug, 'update');
        $ids = $request->input('ids');
        // Get the row for each id and update the sort
        if ($parent < 1) $parent = null;
        $ids = array_values(array_filter(explode(',', (string) $ids), fn ($id) => $id !== ''));
        if (!$ids) {
            return;
        }
        // Update all rows with one query instead of one query per row
        $model = $this->model();
        $connection = $model->getConnection();
        $cases = '';
        foreach ($ids as $index => $id) {
            $cases .= ' WHEN ' . $connection->getPdo()->quote($id) . ' THEN ' . ($index + 1);
        }
        $connection->table($model->getTable())->whereIn('id', $ids)->update([
            'sort' => DB::raw('CASE ' . $connection->getQueryGrammar()->wrap('id') . $cases . ' END'),
        ]);
    }
}
